@php($name = $field['attributes']['name'] ?? $field['uniqElKey'])
<div class="ff-field">
    <label class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-white">
        {{ $field['settings']['label'] ?? 'Field' }}
        @if(($field['settings']['validation_rules']['required']['value'] ?? false))
            <span class="text-rose-500">*</span>
        @endif
    </label>
    {{-- .live, not deferred: a select is a realistic conditional-logic trigger — visibility must react immediately. --}}
    <select
        wire:model.live="data.{{ $name }}"
        class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 transition focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 dark:border-white/10 dark:bg-[#0A1420] dark:text-white"
    >
        <option value="">{{ $field['attributes']['placeholder'] ?? 'Select...' }}</option>
        @foreach(($field['settings']['advanced_options'] ?? []) as $option)
            <option value="{{ $option['value'] ?? $option['label'] ?? '' }}">{{ $option['label'] ?? $option['value'] ?? '' }}</option>
        @endforeach
    </select>
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
