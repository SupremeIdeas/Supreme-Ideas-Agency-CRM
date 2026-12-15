@php($name = $field['attributes']['name'] ?? $field['uniqElKey'])
<div class="ff-field">
    <span class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-white">
        {{ $field['settings']['label'] ?? 'Rating' }}
        @if(($field['settings']['validation_rules']['required']['value'] ?? false))
            <span class="text-rose-500">*</span>
        @endif
    </span>
    <div class="flex flex-row-reverse justify-end gap-1">
        @for ($i = 5; $i >= 1; $i--)
            <label class="cursor-pointer text-slate-300 transition hover:text-amber-400 peer-checked:text-amber-400 dark:text-white/15">
                <input type="radio" wire:model="data.{{ $name }}" value="{{ $i }}" class="peer sr-only">
                <svg class="h-7 w-7"><use href="#i-star"/></svg>
            </label>
        @endfor
    </div>
    @php($showText = in_array($field['settings']['show_text'] ?? null, ['yes', '1', 1, true], true))
    @if($showText && !empty($data[$name] ?? null))
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $data[$name] }} / 5</p>
    @endif
    @error('data.'.$name)
        <p class="mt-1 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
