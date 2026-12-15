<?php

namespace App\Services\Forms;

/**
 * The field element types this builder can render, validate, and let an
 * admin add via the builder UI — a deliberate subset of FluentForms' full
 * ~30-type catalogue (address, ratings, range, chained_select, tabular_grid,
 * repeater_field, multi-step forms, payment fields, and file uploads are
 * NOT yet supported — see docs/blueprint/
 * SupremeIdeasCRM_FormBuilder_FluentFormsCompat.md "Phase 2"). An imported
 * form that uses an unsupported type keeps that field in form_fields (so
 * nothing is lost) but FormFieldRenderer shows a clearly-labelled "field
 * type not yet supported" placeholder instead of silently dropping it or
 * guessing at a render — per this project's "no half-finished
 * implementations" rule, never pretend support that isn't really there.
 *
 * custom_html / terms_and_condition render their imported HTML through
 * App\Support\Forms\FormHtmlSanitizer — never raw {!! !!} of the export's
 * own markup, which can carry <script>/<style>/hotlinked assets. input_file
 * is stored PRIVATE (App\Support\MediaStorage::storePrivate()) since real
 * imported forms collect sensitive uploads (payment proof, hosting logins).
 */
class FormFieldCatalog
{
    public const SUPPORTED = [
        'input_text', 'input_email', 'input_url', 'input_number', 'input_password',
        'input_checkbox', 'input_radio', 'input_hidden', 'input_date',
        'select', 'select_country', 'textarea', 'input_name', 'section_break',
        'gdpr_agreement', 'custom_html', 'ratings', 'terms_and_condition', 'input_file',
    ];

    /** Element -> [label, icon sprite name, blade partial, default settings]. */
    public static function definitions(): array
    {
        return [
            'input_text' => ['label' => 'Single Line Text', 'icon' => 'edit', 'partial' => 'text'],
            'input_email' => ['label' => 'Email Address', 'icon' => 'mail', 'partial' => 'text'],
            'input_url' => ['label' => 'Website URL', 'icon' => 'globe', 'partial' => 'text'],
            'input_number' => ['label' => 'Number', 'icon' => 'hash', 'partial' => 'text'],
            'input_password' => ['label' => 'Password', 'icon' => 'lock', 'partial' => 'text'],
            'textarea' => ['label' => 'Paragraph Text', 'icon' => 'file-text', 'partial' => 'textarea'],
            'input_checkbox' => ['label' => 'Checkboxes', 'icon' => 'check-circle', 'partial' => 'checkable'],
            'input_radio' => ['label' => 'Radio Buttons', 'icon' => 'circle', 'partial' => 'checkable'],
            'select' => ['label' => 'Dropdown', 'icon' => 'list', 'partial' => 'select'],
            'select_country' => ['label' => 'Country', 'icon' => 'globe', 'partial' => 'select'],
            'input_date' => ['label' => 'Date', 'icon' => 'calendar', 'partial' => 'text'],
            'input_hidden' => ['label' => 'Hidden Field', 'icon' => 'eye-off', 'partial' => 'hidden'],
            'input_name' => ['label' => 'Name Fields', 'icon' => 'user', 'partial' => 'name'],
            'section_break' => ['label' => 'Section Break', 'icon' => 'minimize', 'partial' => 'section-break'],
            'gdpr_agreement' => ['label' => 'Terms Agreement', 'icon' => 'shield-check', 'partial' => 'gdpr'],
            'custom_html' => ['label' => 'Custom HTML', 'icon' => 'code', 'partial' => 'custom-html'],
            'ratings' => ['label' => 'Star Rating', 'icon' => 'star', 'partial' => 'ratings'],
            'terms_and_condition' => ['label' => 'Terms & Conditions', 'icon' => 'badge-check', 'partial' => 'terms-condition'],
            'input_file' => ['label' => 'File Upload', 'icon' => 'upload', 'partial' => 'file'],
        ];
    }

    public static function isSupported(string $element): bool
    {
        return in_array($element, self::SUPPORTED, true);
    }

    public static function partialFor(string $element): ?string
    {
        return self::definitions()[$element]['partial'] ?? null;
    }

    /** A blank field array for the builder's "add field" action. */
    public static function blankField(string $element): array
    {
        $uniqKey = 'el_'.now()->valueOf().random_int(100, 999);
        $def = self::definitions()[$element] ?? ['label' => 'Field'];

        $base = [
            'element' => $element,
            'attributes' => ['name' => $element.'_'.random_int(1000, 9999)],
            'settings' => [
                'label' => $def['label'],
                'admin_field_label' => '',
                'placeholder' => '',
                'help_message' => '',
                'validation_rules' => [
                    'required' => ['value' => false, 'message' => 'This field is required.'],
                ],
            ],
            'editor_options' => ['title' => $def['label']],
            'uniqElKey' => $uniqKey,
        ];

        if (in_array($element, ['select', 'input_checkbox', 'input_radio'], true)) {
            $base['settings']['advanced_options'] = [
                ['label' => 'Option 1', 'value' => 'Option 1'],
                ['label' => 'Option 2', 'value' => 'Option 2'],
            ];
        }

        if ('input_email' === $element) {
            $base['settings']['validation_rules']['email'] = ['value' => true, 'message' => 'Enter a valid email address.'];
        }

        return $base;
    }
}
