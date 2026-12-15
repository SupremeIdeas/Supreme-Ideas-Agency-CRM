<?php

namespace App\Livewire\Forms;

use App\Models\Forms\Form;
use App\Models\Forms\FormSubmission;
use App\Services\Forms\FormFieldCatalog;
use App\Support\Forms\ConditionalLogicEvaluator;
use App\Support\Forms\FormNotificationMailer;
use App\Support\MediaStorage;
use Illuminate\Http\UploadedFile;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Public-facing renderer + submission handler for a native CRM form (see
 * App\Services\Forms\FluentFormsImporter for how these get created from an
 * imported FluentForms export). Renders only the field types
 * FormFieldCatalog::isSupported() covers; anything else shows an honest
 * "not yet supported" placeholder rather than guessing at a render.
 *
 * input_file uploads are moved to PRIVATE storage (MediaStorage::storePrivate())
 * on submit, never storePublic() — some imported forms collect sensitive
 * uploads (payment proof, hosting/domain logins) that must stay admin-only.
 */
class FormRenderer extends Component
{
    use WithFileUploads;

    public Form $form;

    public array $data = [];

    public bool $submitted = false;

    public string $confirmationMessage = '';

    /** Only used when $this->form->isConversational() — index into steps(). */
    public int $currentStep = 0;

    public function mount(string $slug): void
    {
        $this->form = Form::published()->where('slug', $slug)->firstOrFail();

        foreach ($this->form->fields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if (!$name) {
                continue;
            }

            $this->data[$name] = match ($field['element']) {
                'input_checkbox' => [],
                'input_name' => array_fill_keys(array_keys($field['fields'] ?? ['first_name' => [], 'last_name' => []]), ''),
                'input_file' => null,
                default => '',
            };
        }
    }

    public function partialFor(string $element): ?string
    {
        return FormFieldCatalog::partialFor($element);
    }

    /**
     * Fields whose conditional_logics (if any) currently evaluates true against
     * $this->data — what the submitter should actually see right now. Recomputed
     * on every render, so it reacts as soon as a .live-bound trigger field changes.
     */
    public function visibleFields(): array
    {
        return array_values(array_filter(
            $this->form->fields(),
            fn (array $field) => ConditionalLogicEvaluator::isVisible($field, $this->data)
        ));
    }

    /** One field = one screen, in the field's own order — matches FluentForms' own conversational mode (there's no explicit step marker in the export; it's purely a per-form rendering mode). */
    public function steps(): array
    {
        return $this->visibleFields();
    }

    public function totalSteps(): int
    {
        return count($this->steps());
    }

    public function currentField(): ?array
    {
        return $this->steps()[$this->currentStep] ?? null;
    }

    public function progressPercent(): int
    {
        $total = $this->totalSteps();

        return $total > 0 ? (int) round((($this->currentStep + 1) / $total) * 100) : 0;
    }

    public function isLastStep(): bool
    {
        return $this->currentStep >= $this->totalSteps() - 1;
    }

    public function nextStep(): void
    {
        $field = $this->currentField();
        $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

        if ($name) {
            $this->validateOnly("data.{$name}");
        }

        if (!$this->isLastStep()) {
            $this->currentStep++;
        }
    }

    public function prevStep(): void
    {
        if ($this->currentStep > 0) {
            $this->currentStep--;
        }
    }

    protected function rules(): array
    {
        $rules = [];

        foreach ($this->visibleFields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if (!$name) {
                continue;
            }

            $validation = $field['settings']['validation_rules'] ?? [];
            $required = (bool) ($validation['required']['value'] ?? false);

            // FluentForms stores max_file_size in raw bytes; Laravel's file "max" rule
            // wants kilobytes. Default to 10MB when the imported field carries no limit.
            $maxFileBytes = (int) ($validation['max_file_size']['value'] ?? (10 * 1024 * 1024));
            $maxFileKb = (int) ceil($maxFileBytes / 1024);

            $rules["data.{$name}"] = match ($field['element']) {
                'input_checkbox' => $required ? ['required', 'array', 'min:1'] : ['array'],
                'input_email' => array_filter([$required ? 'required' : 'nullable', 'email']),
                'input_url' => array_filter([$required ? 'required' : 'nullable', 'url']),
                'input_number' => array_filter([$required ? 'required' : 'nullable', 'numeric']),
                'gdpr_agreement', 'terms_and_condition' => $required ? ['accepted'] : ['nullable'],
                'ratings' => array_filter([$required ? 'required' : 'nullable', 'integer', 'between:1,5']),
                'custom_html' => ['nullable'],
                'input_file' => array_filter([$required ? 'required' : 'nullable', 'file', 'max:'.$maxFileKb]),
                default => [$required ? 'required' : 'nullable', 'max:5000'],
            };
        }

        return $rules;
    }

    /** Friendly field labels for error messages, so "The data.email field..." reads as "Email Address...". */
    protected function validationAttributes(): array
    {
        $attributes = [];

        foreach ($this->visibleFields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if ($name) {
                $attributes["data.{$name}"] = $field['settings']['label'] ?? $name;
            }
        }

        return $attributes;
    }

    /** Prefer the field's own imported message (FluentForms exports carry one per rule) where present. */
    protected function messages(): array
    {
        $messages = [];

        foreach ($this->visibleFields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;
            $requiredMessage = $field['settings']['validation_rules']['required']['message'] ?? null;

            if ($name && $requiredMessage) {
                $messages["data.{$name}.required"] = $requiredMessage;
            }
        }

        return $messages;
    }

    public function submit(): void
    {
        $this->validate();

        foreach ($this->form->fields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if ($name && $this->data[$name] instanceof UploadedFile) {
                $this->data[$name] = MediaStorage::storePrivate($this->data[$name], 'form-uploads');
            }
        }

        $submission = FormSubmission::create([
            'form_id' => $this->form->id,
            'response' => $this->data,
            'ip_address' => request()->ip(),
            'user_agent' => (string) request()->userAgent(),
        ]);

        FormNotificationMailer::maybeSend($this->form, $this->data, $submission);

        $confirmation = $this->form->getMeta('formSettings')['confirmation'] ?? null;
        $this->confirmationMessage = is_array($confirmation) && !empty($confirmation['messageToShow'])
            ? $confirmation['messageToShow']
            : 'Thanks — your submission was received.';

        $this->reset('data');
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.forms.form-renderer');
    }
}
