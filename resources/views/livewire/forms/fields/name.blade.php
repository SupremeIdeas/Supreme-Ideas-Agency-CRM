@php($name = $field['attributes']['name'] ?? $field['uniqElKey'])
<div class="ff-field">
    <span class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-white">
        {{ $field['settings']['label'] ?? 'Name' }}
        @if(($field['settings']['validation_rules']['required']['value'] ?? false))
            <span class="text-rose-500">*</span>
        @endif
    </span>
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        @foreach((($field['fields'] ?? ['first_name' => [], 'last_name' => []])) as $sub => $subField)
            <input
                type="text"
                wire:model="data.{{ $name }}.{{ $sub }}"
                placeholder="{{ $subField['settings']['label'] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', $sub)) }}"
                class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 transition focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 dark:border-white/10 dark:bg-[#0A1420] dark:text-white"
            >
        @endforeach
    </div>
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
