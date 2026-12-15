@php($name = $field['attributes']['name'] ?? $field['uniqElKey'])
@php($safeTnc = \App\Support\Forms\FormHtmlSanitizer::sanitize($field['settings']['tnc_html'] ?? null))
<div class="ff-field">
    <label class="flex items-start gap-2 text-sm text-slate-700 dark:text-slate-200">
        <input
            type="checkbox"
            wire:model="data.{{ $name }}"
            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-sky-500 focus:ring-sky-400/40 dark:border-white/20"
        >
        <span class="prose prose-sm max-w-none text-slate-700 dark:prose-invert dark:text-slate-200">
            @if($safeTnc)
                {!! $safeTnc !!}
            @else
                {{ $field['settings']['label'] ?? 'I agree to the terms and conditions.' }}
            @endif
        </span>
    </label>
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
