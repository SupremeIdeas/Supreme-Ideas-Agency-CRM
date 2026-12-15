<?php

namespace App\Livewire\Admin;

use App\Models\Forms\Form;
use App\Models\Forms\FormSubmission;
use App\Services\Forms\FormFieldCatalog;
use App\Services\Forms\FluentFormsImporter;
use App\Support\Auditor;
use App\Support\MediaStorage;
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
 * JSON import via FluentFormsImporter, and a basic add/edit/remove/reorder
 * field builder. This is NOT a drag-and-drop canvas — that is explicitly
 * deferred; see docs/blueprint/SupremeIdeasCRM_FormBuilder_FluentFormsCompat.md
 * "Phase 2".
 */
#[Layout('components.layouts.admin')]
class FormsManager extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public string $title = '';

    /** @var array<int, array<string, mixed>> */
    public array $fields = [];

    public string $newFieldType = 'input_text';

    public string $layoutStyle = 'standard';

    public $coverImageUpload = null;

    public $importFile = null;

    public ?int $viewingSubmissionsFor = null;

    public ?string $saved = null;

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
        $this->reset(['editingId', 'title', 'fields', 'layoutStyle', 'coverImageUpload']);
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

    public function addField(): void
    {
        $this->requireAdmin();

        if (!$this->editingId) {
            return;
        }

        $this->fields[] = FormFieldCatalog::blankField($this->newFieldType);
        $this->persistFields();
    }

    public function removeField(int $index): void
    {
        $this->requireAdmin();
        unset($this->fields[$index]);
        $this->fields = array_values($this->fields);
        $this->persistFields();
    }

    public function moveField(int $index, int $direction): void
    {
        $this->requireAdmin();
        $target = $index + $direction;

        if (!isset($this->fields[$index]) || !isset($this->fields[$target])) {
            return;
        }

        [$this->fields[$index], $this->fields[$target]] = [$this->fields[$target], $this->fields[$index]];
        $this->persistFields();
    }

    public function updateFieldLabel(int $index, string $label): void
    {
        $this->requireAdmin();

        if (isset($this->fields[$index])) {
            $this->fields[$index]['settings']['label'] = $label;
            $this->persistFields();
        }
    }

    public function toggleFieldRequired(int $index): void
    {
        $this->requireAdmin();

        if (isset($this->fields[$index])) {
            $current = (bool) ($this->fields[$index]['settings']['validation_rules']['required']['value'] ?? false);
            $this->fields[$index]['settings']['validation_rules']['required'] = [
                'value' => !$current,
                'message' => 'This field is required.',
            ];
            $this->persistFields();
        }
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

    public function viewSubmissions(int $id): void
    {
        $this->viewingSubmissionsFor = $id;
    }

    public function closeSubmissions(): void
    {
        $this->viewingSubmissionsFor = null;
    }

    public function render()
    {
        return view('livewire.admin.forms-manager', [
            'forms' => Form::withCount('submissions')->orderByDesc('id')->get(),
            'submissions' => $this->viewingSubmissionsFor
                ? FormSubmission::where('form_id', $this->viewingSubmissionsFor)->latest()->limit(50)->get()
                : collect(),
        ]);
    }
}
