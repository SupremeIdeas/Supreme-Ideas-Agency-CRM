<?php

namespace App\Services\Forms;

use App\Models\Forms\Form;
use App\Models\Forms\FormMeta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Imports a FluentForms "Export Forms" JSON file (an array of form objects)
 * into our own crm_forms/crm_form_metas tables. Schema confirmed against the
 * real plugin's app/Services/Transfer/TransferService.php exportForms()/
 * importForms() round-trip and the example payloads in
 * app/Models/Traits/PredefinedForms.php — see docs/blueprint/
 * SupremeIdeasCRM_FormBuilder_FluentFormsCompat.md.
 *
 * This is original code: no FluentForms source was copied, only its public
 * JSON export shape was studied so a real export file from that plugin can
 * be dropped in here and come out usable.
 */
class FluentFormsImporter
{
    /** @return array{imported: array<int, array{id: int, title: string, unsupported_fields: array<int, string>}>, skipped: array<int, string>} */
    public function importFromJson(string $json, ?int $createdBy = null): array
    {
        $decoded = json_decode($json, true);

        if (JSON_ERROR_NONE !== json_last_error()) {
            throw new RuntimeException('That file is not valid JSON: '.json_last_error_msg());
        }

        $forms = $this->normalizeToFormsList($decoded);

        if ([] === $forms) {
            throw new RuntimeException('No recognizable form objects were found in that file.');
        }

        $imported = [];
        $skipped = [];

        DB::transaction(function () use ($forms, $createdBy, &$imported, &$skipped) {
            foreach ($forms as $i => $raw) {
                if (!is_array($raw) || !isset($raw['title'])) {
                    $skipped[] = "Entry #{$i}: missing a \"title\" field, skipped.";

                    continue;
                }

                $fields = $this->extractFieldsStruct($raw);

                if (null === $fields) {
                    $skipped[] = sprintf('"%s": no usable fields payload, skipped.', $raw['title']);

                    continue;
                }

                $unsupported = $this->unsupportedElements($fields);

                $form = Form::create([
                    'slug' => $this->uniqueSlug((string) $raw['title']),
                    'title' => $this->sanitizeText((string) $raw['title']),
                    'status' => 'published' === ($raw['status'] ?? null) ? 'published' : 'draft',
                    'type' => is_string($raw['type'] ?? null) ? $raw['type'] : 'form',
                    'form_fields' => $fields,
                    'appearance_settings' => $this->decodeMaybeJson($raw['appearance_settings'] ?? null),
                    'conditions' => $this->decodeMaybeJson($raw['conditions'] ?? null),
                    'has_payment' => (bool) ($raw['has_payment'] ?? false),
                    'imported_from_fluentforms_id' => isset($raw['id']) && is_numeric($raw['id']) ? (int) $raw['id'] : null,
                    'created_by' => $createdBy,
                ]);

                $isConversational = false;

                foreach ((array) ($raw['metas'] ?? []) as $meta) {
                    if (!is_array($meta) || !isset($meta['meta_key'])) {
                        continue;
                    }

                    FormMeta::create([
                        'form_id' => $form->id,
                        'meta_key' => (string) $meta['meta_key'],
                        'value' => is_string($meta['value'] ?? null) ? $meta['value'] : json_encode($meta['value'] ?? null),
                    ]);

                    // FluentForms marks a "conversational" (one-field-per-screen) form with
                    // this meta — carry that rendering mode over on import so it doesn't
                    // land flattened into our standard layout.
                    if ('conv_form_per_step_save' === $meta['meta_key'] && !empty($meta['value'])) {
                        $isConversational = true;
                    }
                }

                if ($isConversational) {
                    $form->update(['layout_style' => 'conversational']);
                }

                $imported[] = [
                    'id' => $form->id,
                    'title' => $form->title,
                    'unsupported_fields' => $unsupported,
                ];
            }
        });

        return ['imported' => $imported, 'skipped' => $skipped];
    }

    /** Accepts either a bare array of forms, or {"forms": [...]} wrapper some exports use. */
    private function normalizeToFormsList(mixed $decoded): array
    {
        if (is_array($decoded) && array_is_list($decoded)) {
            return $decoded;
        }

        if (is_array($decoded) && isset($decoded['forms']) && is_array($decoded['forms'])) {
            return $decoded['forms'];
        }

        if (is_array($decoded) && isset($decoded['title'])) {
            return [$decoded];
        }

        return [];
    }

    /**
     * FluentForms stores the fields payload under "form_fields" (current) or
     * the legacy key "form" (older exports), always as either a JSON string
     * or an already-decoded {"fields": [...], "submitButton": {...}} array.
     */
    private function extractFieldsStruct(array $raw): ?array
    {
        $candidate = $raw['form_fields'] ?? $raw['form'] ?? null;

        if (is_string($candidate)) {
            $candidate = json_decode($candidate, true);
        }

        if (!is_array($candidate) || !isset($candidate['fields']) || !is_array($candidate['fields'])) {
            return null;
        }

        return [
            'fields' => $candidate['fields'],
            'submitButton' => is_array($candidate['submitButton'] ?? null) ? $candidate['submitButton'] : null,
        ];
    }

    private function decodeMaybeJson(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && '' !== $value) {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : null;
        }

        return null;
    }

    /** @return array<int, string> element types present that we don't yet render. */
    private function unsupportedElements(array $fields): array
    {
        $found = [];

        foreach ($fields['fields'] as $field) {
            $element = $field['element'] ?? null;

            if (is_string($element) && !FormFieldCatalog::isSupported($element) && !in_array($element, $found, true)) {
                $found[] = $element;
            }
        }

        return $found;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'form';
        $slug = $base;
        $n = 1;

        while (Form::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$n);
        }

        return $slug;
    }

    /** Strip tags from freeform imported text — this is untrusted user-uploaded content. */
    private function sanitizeText(string $value): string
    {
        return trim(strip_tags($value));
    }
}
