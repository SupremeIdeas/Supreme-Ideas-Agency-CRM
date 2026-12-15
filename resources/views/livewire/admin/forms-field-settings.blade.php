@php
    $def = $this->fieldDefinitions()[$field['element']] ?? ['label' => $field['element']];
    $hasOptions = in_array($field['element'], ['select', 'input_checkbox', 'input_radio'], true);
    $logic = $field['settings']['conditional_logics'] ?? null;
    $otherNames = $this->otherFieldNames($index);
@endphp
<div wire:key="settings-{{ $index }}" class="space-y-4">
    <div class="flex items-center gap-2 border-b border-[rgb(var(--nx-line))] pb-2">
        <x-icon :name="$def['icon'] ?? 'edit'" class="h-4 w-4 shrink-0 text-[rgb(var(--nx-teal-ink))]" />
        <p class="text-xs font-semibold text-[rgb(var(--nx-text))]">{{ $def['label'] ?? $field['element'] }}</p>
    </div>

    <div>
        <label class="mb-1 block text-[11px] font-medium text-[rgb(var(--nx-text-2))]">Label</label>
        <input type="text" value="{{ $field['settings']['label'] ?? '' }}"
               wire:change="updateFieldSetting({{ $index }}, 'settings.label', $event.target.value)"
               class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]">
    </div>

    @if (in_array($field['element'], ['input_text', 'input_email', 'input_url', 'input_number', 'input_password', 'textarea'], true))
        <div>
            <label class="mb-1 block text-[11px] font-medium text-[rgb(var(--nx-text-2))]">Placeholder</label>
            <input type="text" value="{{ $field['settings']['placeholder'] ?? '' }}"
                   wire:change="updateFieldSetting({{ $index }}, 'settings.placeholder', $event.target.value)"
                   class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]">
        </div>
    @endif

    <div>
        <label class="mb-1 block text-[11px] font-medium text-[rgb(var(--nx-text-2))]">Help text</label>
        <input type="text" value="{{ $field['settings']['help_message'] ?? '' }}"
               wire:change="updateFieldSetting({{ $index }}, 'settings.help_message', $event.target.value)"
               class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]">
    </div>

    @unless (in_array($field['element'], ['section_break', 'custom_html', 'input_hidden'], true))
        <label class="flex items-center gap-2 text-xs text-[rgb(var(--nx-text-2))]">
            <input type="checkbox" wire:click="updateFieldSetting({{ $index }}, 'settings.validation_rules.required.value', {{ ($field['settings']['validation_rules']['required']['value'] ?? false) ? 'false' : 'true' }})"
                   @checked($field['settings']['validation_rules']['required']['value'] ?? false)
                   class="h-3.5 w-3.5 rounded border-[rgb(var(--nx-line-strong))]">
            Required
        </label>
    @endunless

    @if ($hasOptions)
        <div class="border-t border-[rgb(var(--nx-line))] pt-3">
            <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">Options</p>
            <div class="space-y-1.5">
                @foreach (($field['settings']['advanced_options'] ?? []) as $oi => $option)
                    <div class="flex items-center gap-1.5" wire:key="opt-{{ $index }}-{{ $oi }}">
                        <input type="text" value="{{ $option['label'] ?? '' }}"
                               wire:change="updateOption({{ $index }}, {{ $oi }}, 'label', $event.target.value)"
                               class="min-w-0 flex-1 rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2 py-1 text-xs text-[rgb(var(--nx-text))]">
                        <button type="button" wire:click="removeOption({{ $index }}, {{ $oi }})" class="shrink-0 rounded-md p-1 text-[rgb(var(--nx-bad))] hover:bg-[rgb(var(--nx-surface))]">
                            <x-icon name="trash" class="h-3.5 w-3.5" />
                        </button>
                    </div>
                @endforeach
            </div>
            <button type="button" wire:click="addOption({{ $index }})"
                    class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-[rgb(var(--nx-teal-ink))] hover:underline">
                <x-icon name="plus" class="h-3 w-3" /> Add option
            </button>
        </div>
    @endif

    <div class="border-t border-[rgb(var(--nx-line))] pt-3">
        <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">Conditional logic</p>
        @if (count($otherNames) === 0)
            <p class="text-xs text-[rgb(var(--nx-text-3))]">Add another field first to reference it here.</p>
        @else
            <label class="mb-2 flex items-center gap-2 text-xs text-[rgb(var(--nx-text-2))]">
                <input type="checkbox" wire:click="updateFieldSetting({{ $index }}, 'settings.conditional_logics.status', {{ !empty($logic['status']) ? 'false' : 'true' }})"
                       @checked(!empty($logic['status']))
                       class="h-3.5 w-3.5 rounded border-[rgb(var(--nx-line-strong))]">
                Only show this field if...
            </label>

            @if (!empty($logic['status']))
                <div class="space-y-2">
                    @foreach (($logic['conditions'] ?? []) as $ci => $cond)
                        <div class="flex flex-wrap items-center gap-1.5 rounded-lg border border-[rgb(var(--nx-line))] p-2" wire:key="cond-{{ $index }}-{{ $ci }}">
                            <select wire:change="updateFieldSetting({{ $index }}, 'settings.conditional_logics.conditions.{{ $ci }}.field', $event.target.value)"
                                    class="rounded-md border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-1.5 py-1 text-[11px] text-[rgb(var(--nx-text))]">
                                @foreach ($otherNames as $fieldName => $fieldLabel)
                                    <option value="{{ $fieldName }}" @selected(($cond['field'] ?? '') === $fieldName)>{{ $fieldLabel }}</option>
                                @endforeach
                            </select>
                            <select wire:change="updateFieldSetting({{ $index }}, 'settings.conditional_logics.conditions.{{ $ci }}.operator', $event.target.value)"
                                    class="rounded-md border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-1.5 py-1 text-[11px] text-[rgb(var(--nx-text))]">
                                <option value="=" @selected(($cond['operator'] ?? '=') === '=')>is</option>
                                <option value="!=" @selected(($cond['operator'] ?? '') === '!=')>is not</option>
                                <option value="contains" @selected(($cond['operator'] ?? '') === 'contains')>contains</option>
                            </select>
                            <input type="text" value="{{ $cond['value'] ?? '' }}"
                                   wire:change="updateFieldSetting({{ $index }}, 'settings.conditional_logics.conditions.{{ $ci }}.value', $event.target.value)"
                                   class="min-w-0 flex-1 rounded-md border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-1.5 py-1 text-[11px] text-[rgb(var(--nx-text))]">
                            <button type="button" wire:click="removeCondition({{ $index }}, {{ $ci }})" class="shrink-0 rounded-md p-1 text-[rgb(var(--nx-bad))] hover:bg-[rgb(var(--nx-surface))]">
                                <x-icon name="trash" class="h-3 w-3" />
                            </button>
                        </div>
                    @endforeach
                </div>
                <button type="button" wire:click="addCondition({{ $index }})"
                        class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-[rgb(var(--nx-teal-ink))] hover:underline">
                    <x-icon name="plus" class="h-3 w-3" /> Add condition
                </button>
            @endif
        @endif
    </div>
</div>
