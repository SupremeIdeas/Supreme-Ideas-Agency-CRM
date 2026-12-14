@php($name = $field['attributes']['name'] ?? $field['uniqElKey'])
<div class="ff-field">
    <label class="flex items-start gap-2 text-sm text-slate-700 dark:text-slate-200">
        <input
            type="checkbox"
            wire:model="data.{{ $name }}"
            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-sky-500 focus:ring-sky-400/40 dark:border-white/20"
        >
        <span>{{ $field['settings']['label'] ?? 'I agree to the terms.' }}</span>
    </label>
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
