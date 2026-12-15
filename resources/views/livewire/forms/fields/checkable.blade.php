@php
    $name = $field['attributes']['name'] ?? $field['uniqElKey'];
    $isCheckbox = 'input_checkbox' === $field['element'];
    $inputType = $isCheckbox ? 'checkbox' : 'radio';
    $bindPath = $isCheckbox ? "data.{$name}" : "data.{$name}";
@endphp
<div class="ff-field">
    <span class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-white">
        {{ $field['settings']['label'] ?? 'Field' }}
        @if(($field['settings']['validation_rules']['required']['value'] ?? false))
            <span class="text-rose-500">*</span>
        @endif
    </span>
    <div class="space-y-2">
        @foreach(($field['settings']['advanced_options'] ?? []) as $i => $option)
            @php($value = $option['value'] ?? $option['label'] ?? '')
            <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200">
                {{-- .live, not deferred: radio/checkbox are the realistic conditional-logic trigger
                     controls (confirmed on a real imported form) — visibility must react immediately. --}}
                <input
                    type="{{ $inputType }}"
                    value="{{ $value }}"
                    wire:model.live="{{ $bindPath }}"
                    class="h-4 w-4 rounded border-slate-300 text-sky-500 focus:ring-sky-400/40 dark:border-white/20"
                >
                {{ $option['label'] ?? $value }}
            </label>
        @endforeach
    </div>
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
