<?php

namespace App\Livewire\Forms;

use App\Models\Forms\Form;
use App\Models\Forms\FormSubmission;
use App\Services\Forms\FormFieldCatalog;
use Livewire\Component;

/**
 * Public-facing renderer + submission handler for a native CRM form (see
 * App\Services\Forms\FluentFormsImporter for how these get created from an
 * imported FluentForms export). Renders only the field types
 * FormFieldCatalog::isSupported() covers; anything else shows an honest
 * "not yet supported" placeholder rather than guessing at a render.
 */
class FormRenderer extends Component
{
    public Form $form;

    public array $data = [];

    public bool $submitted = false;

    public string $confirmationMessage = '';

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
                default => '',
            };
        }
    }

    public function partialFor(string $element): ?string
    {
        return FormFieldCatalog::partialFor($element);
    }

    protected function rules(): array
    {
        $rules = [];

        foreach ($this->form->fields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if (!$name) {
                continue;
            }

            $validation = $field['settings']['validation_rules'] ?? [];
            $required = (bool) ($validation['required']['value'] ?? false);

            $rules["data.{$name}"] = match ($field['element']) {
                'input_checkbox' => $required ? ['required', 'array', 'min:1'] : ['array'],
                'input_email' => array_filter([$required ? 'required' : 'nullable', 'email']),
                'input_url' => array_filter([$required ? 'required' : 'nullable', 'url']),
                'input_number' => array_filter([$required ? 'required' : 'nullable', 'numeric']),
                'gdpr_agreement' => $required ? ['accepted'] : ['nullable'],
                default => [$required ? 'required' : 'nullable', 'max:5000'],
            };
        }

        return $rules;
    }

    /** Friendly field labels for error messages, so "The data.email field..." reads as "Email Address...". */
    protected function validationAttributes(): array
    {
        $attributes = [];

        foreach ($this->form->fields() as $field) {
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

        foreach ($this->form->fields() as $field) {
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

        FormSubmission::create([
            'form_id' => $this->form->id,
            'response' => $this->data,
            'ip_address' => request()->ip(),
            'user_agent' => (string) request()->userAgent(),
        ]);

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
