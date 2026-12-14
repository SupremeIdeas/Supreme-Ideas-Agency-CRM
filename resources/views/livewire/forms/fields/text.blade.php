@php
    $name = $field['attributes']['name'] ?? $field['uniqElKey'];
    $type = match ($field['element']) {
        'input_email' => 'email',
        'input_url' => 'url',
        'input_number' => 'number',
        'input_password' => 'password',
        'input_date' => 'date',
        default => 'text',
    };
@endphp
<div class="ff-field">
    <label class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-white">
        {{ $field['settings']['label'] ?? 'Field' }}
        @if(($field['settings']['validation_rules']['required']['value'] ?? false))
            <span class="text-rose-500">*</span>
        @endif
    </label>
    <input
        type="{{ $type }}"
        wire:model="data.{{ $name }}"
        placeholder="{{ $field['attributes']['placeholder'] ?? '' }}"
        class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 transition focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 dark:border-white/10 dark:bg-[#0A1420] dark:text-white"
    >
    @if(!empty($field['settings']['help_message']))
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $field['settings']['help_message'] }}</p>
    @endif
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
