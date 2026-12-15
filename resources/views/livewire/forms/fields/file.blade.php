@php($name = $field['attributes']['name'] ?? $field['uniqElKey'])
<div class="ff-field" wire:key="file-{{ $name }}">
    <label class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-white">
        {{ $field['settings']['label'] ?? 'Upload a file' }}
        @if(($field['settings']['validation_rules']['required']['value'] ?? false))
            <span class="text-rose-500">*</span>
        @endif
    </label>
    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-600 transition hover:border-sky-400 hover:bg-sky-50/40 dark:border-white/15 dark:bg-white/5 dark:text-slate-300 dark:hover:border-sky-400/60">
        <svg class="h-5 w-5 shrink-0 text-slate-400 dark:text-slate-500"><use href="#i-upload"/></svg>
        <span>
            {{ $field['settings']['btn_text'] ?? 'Choose a file' }}
            @if(is_object($data[$name] ?? null))
                — {{ $data[$name]->getClientOriginalName() }}
            @endif
        </span>
        <input type="file" wire:model="data.{{ $name }}" class="sr-only">
    </label>
    <div wire:loading wire:target="data.{{ $name }}" class="mt-1 text-xs text-slate-400">Uploading…</div>
    {{-- FluentForms stores max_file_size in raw bytes (the imported "_valueFrom": "MB"
         just records what unit the admin originally typed it in as). --}}
    @php($maxFileBytes = (int) ($field['settings']['validation_rules']['max_file_size']['value'] ?? 0))
    @if($maxFileBytes > 0)
        <p class="mt-1 text-xs text-slate-400 dark:text-slate-500">
            Max file size: {{ round($maxFileBytes / 1048576, 1) }}MB.
        </p>
    @endif
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
