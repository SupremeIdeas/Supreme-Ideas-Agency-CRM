<div class="mx-auto w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-[#0A1420] sm:p-8">
    @if($submitted)
        <div class="flex flex-col items-center gap-3 py-8 text-center" wire:transition>
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                <svg class="icon h-7 w-7"><use href="#i-check"></use></svg>
            </div>
            <p class="text-base font-semibold text-slate-900 dark:text-white">{{ $confirmationMessage }}</p>
        </div>
    @else
        <h2 class="mb-5 text-xl font-bold text-slate-900 dark:text-white">{{ $form->title }}</h2>

        <form wire:submit="submit" class="space-y-5">
            @foreach($form->fields() as $field)
                @php($partial = $this->partialFor($field['element'] ?? ''))
                @if($partial)
                    @include('livewire.forms.fields.'.$partial, ['field' => $field])
                @else
                    <div class="rounded-lg border border-dashed border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                        Field type "{{ $field['element'] ?? 'unknown' }}" isn't supported yet.
                    </div>
                @endif
            @endforeach

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
            >
                <span wire:loading.remove wire:target="submit">{{ $form->submitButton()['settings']['button_ui']['text'] ?? 'Submit' }}</span>
                <span wire:loading wire:target="submit">Sending...</span>
            </button>
        </form>
    @endif
</div>
