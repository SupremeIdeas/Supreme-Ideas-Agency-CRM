<?php

namespace App\Livewire\Admin;

use App\Models\Forms\Form;
use App\Services\Forms\FormFieldCatalog;
use App\Services\Forms\FluentFormsImporter;
use App\Support\Auditor;
use App\Support\MediaStorage;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use RuntimeException;
use Throwable;

/**
 * Admin -> Forms (owner request, 2026-12-14: a FluentForms-compatible native
 * form builder — "if I upload the json file of form of fluent form, it should
 * be compatible to work in our platform"). List/create/delete/publish-toggle,
 * JSON import via FluentFormsImporter, and a real drag-and-drop canvas
 * (palette / canvas / settings panel — see docs/blueprint/
 * SupremeIdeasCRM_FormBuilder_FluentFormsCompat.md "Phase 2", done 2026-12-15).
 */
#[Layout('components.layouts.admin')]
class FormsManager extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public string $title = '';

    /** @var array<int, array<string, mixed>> */
    public array $fields = [];

    /** Index into $fields currently shown in the right-hand settings panel. */
    public ?int $selectedIndex = null;

    public string $layoutStyle = 'standard';

    public $coverImageUpload = null;

    public $importFile = null;

    public ?string $saved = null;

    public ?int $notifEditingFor = null;

    public bool $notifEnabled = false;

    public string $notifSendTo = '';

    public string $notifSubject = '';

    public string $notifMessage = '';

    /** @var list<string> */
    public array $importReport = [];

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function fieldDefinitions(): array
    {
        return FormFieldCatalog::definitions();
    }

    public function newForm(): void
    {
        $this->reset(['editingId', 'title', 'fields', 'layoutStyle', 'coverImageUpload', 'selectedIndex']);
    }

    public function create(): void
    {
        $this->requireAdmin();

        $this->validate(['title' => 'required|string|max:160']);

        $slug = $this->uniqueSlug($this->title);

        $form = Form::create([
            'slug' => $slug,
            'title' => $this->title,
            'status' => 'draft',
            'type' => 'form',
            'form_fields' => ['fields' => [], 'submitButton' => [
                'uniqElKey' => 'el_submit',
                'element' => 'button',
                'attributes' => ['type' => 'submit'],
                'settings' => ['button_ui' => ['text' => 'Submit']],
            ]],
            'created_by' => Auth::id(),
        ]);

        Auditor::log('forms.created', Form::class, $form->id, ['title' => $form->title]);
        $this->editForm($form->id);
        $this->saved = "\"{$form->title}\" created — add fields below, then publish when ready.";
    }

    public function editForm(int $id): void
    {
        $form = Form::findOrFail($id);
        $this->editingId = $form->id;
        $this->title = $form->title;
        $this->fields = $form->fields();
        $this->layoutStyle = $form->layout_style ?? 'standard';
        $this->selectedIndex = null;
    }

    /**
     * Admin-editable "New submission" notification (task #85 — a real
     * FluentForms export's own notifications meta was always preserved on
     * import, but nothing ever let an admin see or change it). Deliberately
     * only the fields a real admin needs day-to-day: on/off, recipient,
     * subject, message — sendTo.type/conditionals/fromName/bcc stay as the
     * import left them (merged back untouched on save), since no real
     * imported form uses them.
     */
    public function editNotifications(int $id): void
    {
        $this->requireAdmin();

        $form = Form::findOrFail($id);
        $notif = $form->getMeta('notifications') ?? [];

        $this->notifEditingFor = $id;
        $this->notifEnabled = (bool) ($notif['enabled'] ?? false);
        $this->notifSendTo = (string) ($notif['sendTo']['email'] ?? '');
        $this->notifSubject = (string) ($notif['subject'] ?? 'New Form Submission');
        $this->notifMessage = (string) ($notif['message'] ?? '<p>{all_data}</p>');
    }

    public function saveNotifications(): void
    {
        $this->requireAdmin();

        $this->validate([
            'notifSendTo' => 'nullable|string|max:255',
            'notifSubject' => 'required|string|max:255',
            'notifMessage' => 'required|string|max:10000',
        ]);

        $form = Form::findOrFail($this->notifEditingFor);
        $notif = $form->getMeta('notifications') ?? [];
        $notif['enabled'] = $this->notifEnabled;
        $notif['sendTo'] = array_merge($notif['sendTo'] ?? [], ['type' => 'email', 'email' => $this->notifSendTo]);
        $notif['subject'] = $this->notifSubject;
        $notif['message'] = $this->notifMessage;
        $form->setMeta('notifications', $notif);

        $this->saved = 'Notification settings saved.';
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
        $this->closeNotifications();
    }

    public function closeNotifications(): void
    {
        $this->notifEditingFor = null;
    }

    public function setLayoutStyle(string $style): void
    {
        $this->requireAdmin();

        if (!in_array($style, ['standard', 'conversational'], true) || !$this->editingId) {
            return;
        }

        $this->layoutStyle = $style;
        Form::findOrFail($this->editingId)->update(['layout_style' => $style]);
    }

    public function uploadCoverImage(): void
    {
        $this->requireAdmin();

        if (!$this->editingId) {
            return;
        }

        $this->validate(['coverImageUpload' => 'required|image|max:4096']);

        $url = MediaStorage::storePublic($this->coverImageUpload, 'form-covers');
        Form::findOrFail($this->editingId)->update(['cover_image' => $url]);
        $this->coverImageUpload = null;
        $this->saved = 'Cover image updated.';
    }

    /**
     * Drop a palette field onto the canvas. $atIndex is the position it was
     * dropped at (null/out-of-range appends to the end). Selects the new
     * field so its settings open immediately in the right-hand panel.
     */
    public function addFieldAt(string $type, ?int $atIndex = null): void
    {
        $this->requireAdmin();

        if (!$this->editingId || !FormFieldCatalog::isSupported($type)) {
            return;
        }

        $field = FormFieldCatalog::blankField($type);

        if (null === $atIndex || $atIndex >= count($this->fields) || $atIndex < 0) {
            $this->fields[] = $field;
            $this->selectedIndex = count($this->fields) - 1;
        } else {
            array_splice($this->fields, $atIndex, 0, [$field]);
            $this->selectedIndex = $atIndex;
        }

        $this->persistFields();
    }

    public function removeField(int $index): void
    {
        $this->requireAdmin();
        unset($this->fields[$index]);
        $this->fields = array_values($this->fields);

        if ($this->selectedIndex === $index) {
            $this->selectedIndex = null;
        } elseif (null !== $this->selectedIndex && $this->selectedIndex > $index) {
            $this->selectedIndex--;
        }

        $this->persistFields();
    }

    /** Reorder: drag an existing canvas row from $from to $to. */
    public function moveFieldTo(int $from, int $to): void
    {
        $this->requireAdmin();

        if (!isset($this->fields[$from]) || $from === $to) {
            return;
        }

        $moved = $this->fields[$from];
        $remaining = $this->fields;
        array_splice($remaining, $from, 1);
        $to = max(0, min($to, count($remaining)));
        array_splice($remaining, $to, 0, [$moved]);
        $this->fields = array_values($remaining);
        $this->selectedIndex = $to;
        $this->persistFields();
    }

    public function selectField(?int $index): void
    {
        $this->selectedIndex = (null !== $index && isset($this->fields[$index])) ? $index : null;
    }

    /**
     * Generic nested setter for the settings panel — $path is a dot path
     * inside the field array, e.g. "settings.label" or
     * "settings.validation_rules.required.value".
     */
    public function updateFieldSetting(int $index, string $path, mixed $value): void
    {
        $this->requireAdmin();

        if (!isset($this->fields[$index])) {
            return;
        }

        Arr::set($this->fields[$index], $path, $value);
        $this->persistFields();
    }

    public function addOption(int $index): void
    {
        $this->requireAdmin();

        if (!isset($this->fields[$index])) {
            return;
        }

        $opts = $this->fields[$index]['settings']['advanced_options'] ?? [];
        $n = count($opts) + 1;
        $opts[] = ['label' => "Option {$n}", 'value' => "Option {$n}"];
        $this->fields[$index]['settings']['advanced_options'] = $opts;
        $this->persistFields();
    }

    public function removeOption(int $index, int $optIndex): void
    {
        $this->requireAdmin();

        if (!isset($this->fields[$index]['settings']['advanced_options'][$optIndex])) {
            return;
        }

        $opts = $this->fields[$index]['settings']['advanced_options'];
        unset($opts[$optIndex]);
        $this->fields[$index]['settings']['advanced_options'] = array_values($opts);
        $this->persistFields();
    }

    public function updateOption(int $index, int $optIndex, string $key, string $value): void
    {
        $this->requireAdmin();

        if (!isset($this->fields[$index]['settings']['advanced_options'][$optIndex])) {
            return;
        }

        $this->fields[$index]['settings']['advanced_options'][$optIndex][$key] = $value;
        $this->persistFields();
    }

    /**
     * Conditional logic ("show this field only if..."), stored per-field at
     * settings.conditional_logics (preserved losslessly on import; just not
     * evaluated until now — see FormBuilder blueprint "Phase 2").
     */
    public function addCondition(int $index): void
    {
        $this->requireAdmin();

        if (!isset($this->fields[$index])) {
            return;
        }

        $logic = $this->fields[$index]['settings']['conditional_logics'] ?? ['status' => false, 'type' => 'all', 'conditions' => []];
        $otherNames = $this->otherFieldNames($index);
        $logic['conditions'][] = ['field' => $otherNames[0] ?? '', 'operator' => '=', 'value' => ''];
        $this->fields[$index]['settings']['conditional_logics'] = $logic;
        $this->persistFields();
    }

    public function removeCondition(int $index, int $condIndex): void
    {
        $this->requireAdmin();
        $conds = $this->fields[$index]['settings']['conditional_logics']['conditions'] ?? [];

        if (!isset($conds[$condIndex])) {
            return;
        }

        unset($conds[$condIndex]);
        $this->fields[$index]['settings']['conditional_logics']['conditions'] = array_values($conds);
        $this->persistFields();
    }

    /** Field "name" attributes a condition can reference — every field except the one being configured. */
    public function otherFieldNames(int $index): array
    {
        $names = [];

        foreach ($this->fields as $i => $f) {
            if ($i === $index) {
                continue;
            }

            $name = $f['attributes']['name'] ?? null;

            if ($name && in_array($f['element'] ?? '', ['input_text', 'input_email', 'input_number', 'select', 'select_country', 'input_radio', 'input_checkbox', 'input_name'], true)) {
                $names[$name] = $f['settings']['label'] ?? $name;
            }
        }

        return $names;
    }

    private function persistFields(): void
    {
        $form = Form::findOrFail($this->editingId);
        $formFields = $form->form_fields ?? ['fields' => [], 'submitButton' => null];
        $formFields['fields'] = $this->fields;
        $form->update(['form_fields' => $formFields]);
    }

    public function renameForm(): void
    {
        $this->requireAdmin();
        $this->validate(['title' => 'required|string|max:160']);

        $form = Form::findOrFail($this->editingId);
        $form->update(['title' => $this->title]);
        $this->saved = 'Title updated.';
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'form';
        $slug = $base;
        $i = 2;

        while (Form::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function togglePublished(int $id): void
    {
        $this->requireAdmin();
        $form = Form::findOrFail($id);
        $form->update(['status' => 'published' === $form->status ? 'draft' : 'published']);
        Auditor::log('forms.toggled', Form::class, $form->id, ['status' => $form->status]);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        $form = Form::findOrFail($id);
        Auditor::log('forms.deleted', Form::class, $form->id, ['title' => $form->title]);
        $form->delete();

        if ($this->editingId === $id) {
            $this->newForm();
        }
    }

    public function importJson(): void
    {
        $this->requireAdmin();

        $this->validate(['importFile' => 'required|file|mimes:json,txt|max:5120']);

        try {
            $json = file_get_contents($this->importFile->getRealPath());
            $result = (new FluentFormsImporter())->importFromJson($json, Auth::id());

            $report = [];
            foreach ($result['imported'] as $imported) {
                $line = "Imported \"{$imported['title']}\".";
                if ($imported['unsupported_fields'] !== []) {
                    $line .= ' Not yet rendered: '.implode(', ', $imported['unsupported_fields']).'.';
                }
                $report[] = $line;
                Auditor::log('forms.imported', Form::class, $imported['id'], ['title' => $imported['title']]);
            }
            foreach ($result['skipped'] as $skip) {
                $report[] = 'Skipped: '.$skip;
            }

            $this->importReport = $report;
            $this->importFile = null;
            $this->saved = count($result['imported']).' form(s) imported.';
            $this->dispatch('nx-toast', type: 'success', message: $this->saved);
        } catch (Throwable $e) {
            $this->addError('importFile', $e instanceof RuntimeException ? $e->getMessage() : 'Import failed: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.forms-manager', [
            'forms' => Form::withCount('submissions')->orderByDesc('id')->get(),
        ]);
    }
}
