<?php

namespace App\Livewire\Admin;

use App\Models\Forms\Form;
use App\Models\Forms\FormSubmission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Admin -> Forms -> Submissions (FormBuilder blueprint "Phase 3" — task #87).
 * The Forms list page (FormsManager) only ever had a quick inline "last 50,
 * raw field-name dump" peek with no pagination and no way to inspect one
 * submission's full answers or download its uploaded files from a list view.
 * This is the dedicated screen: paginated, field-label-aware detail view,
 * and a streamed CSV export (App\Http\Controllers\Admin\
 * FormSubmissionExportController) — kept as a separate controller for the
 * same reason FormSubmissionDownloadController is: a browser download is a
 * plain GET, not a Livewire action.
 */
#[Layout('components.layouts.admin')]
class FormSubmissionManager extends Component
{
    use WithPagination;

    public Form $form;

    public ?int $viewingId = null;

    public function mount(Form $form): void
    {
        $this->requireAdmin();
        $this->form = $form;
    }

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function view(int $id): void
    {
        $this->viewingId = $id;
    }

    public function closeDetail(): void
    {
        $this->viewingId = null;
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();

        FormSubmission::where('form_id', $this->form->id)->where('id', $id)->delete();

        if ($this->viewingId === $id) {
            $this->viewingId = null;
        }
    }

    /** field name -> human label, so the detail view reads "Email Address" not "email_38213". */
    public function fieldLabels(): array
    {
        $labels = [];

        foreach ($this->form->fields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if ($name) {
                $labels[$name] = $field['settings']['label'] ?? $name;
            }
        }

        return $labels;
    }

    /** Field names stored as a MediaStorage::storePrivate() "disk::path" token, not plain text. */
    public function fileFieldNames(): array
    {
        $names = [];

        foreach ($this->form->fields() as $field) {
            if ('input_file' === ($field['element'] ?? null)) {
                $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

                if ($name) {
                    $names[] = $name;
                }
            }
        }

        return $names;
    }

    public function render()
    {
        return view('livewire.admin.form-submission-manager', [
            'submissions' => FormSubmission::where('form_id', $this->form->id)->latest()->paginate(20),
            'viewing' => $this->viewingId ? FormSubmission::find($this->viewingId) : null,
        ]);
    }
}
