{{-- Single, unconditional root element (Livewire 3 misattaches wire:id to a nested
     child instead of the true wrapper when the component's root element itself sits
     inside a top-level @if/@else with two alternate roots — confirmed by a minimal
     repro during this build. Keep this one outer <div> unconditional. --}}
<div>
@if($form->isConversational())
    <div class="mx-auto w-full max-w-4xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-[#0A1420] lg:flex lg:min-h-[32rem]">
        <div
            class="relative hidden shrink-0 bg-slate-900 lg:block lg:w-2/5"
            @if($form->cover_image) style="background-image:url('{{ $form->cover_image }}');background-size:cover;background-position:center;" @endif
        >
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/40 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-8">
                <p class="text-lg font-bold leading-snug text-white">{{ $form->title }}</p>
            </div>
        </div>

        <div class="flex flex-1 flex-col p-6 sm:p-8">
            @if($submitted)
                <div class="flex flex-1 flex-col items-center justify-center gap-3 py-8 text-center" wire:transition>
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <svg class="icon h-7 w-7"><use href="#i-check"></use></svg>
                    </div>
                    <p class="text-base font-semibold text-slate-900 dark:text-white">{{ $confirmationMessage }}</p>
                </div>
            @else
                <div class="mb-6">
                    <div class="mb-1.5 flex items-center justify-between text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span>Step {{ $currentStep + 1 }} of {{ $this->totalSteps() }}</span>
                        <span>{{ $this->progressPercent() }}%</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-white/10">
                        <div class="h-full rounded-full bg-sky-500 transition-all duration-300" style="width: {{ $this->progressPercent() }}%"></div>
                    </div>
                </div>

                <form wire:submit="submit" class="flex flex-1 flex-col">
                    <div class="flex-1">
                        @php($field = $this->currentField())
                        @if($field)
                            @php($partial = $this->partialFor($field['element'] ?? ''))
                            @if($partial)
                                @include('livewire.forms.fields.'.$partial, ['field' => $field])
                            @else
                                <div class="rounded-lg border border-dashed border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                                    Field type "{{ $field['element'] ?? 'unknown' }}" isn't supported yet.
                                </div>
                            @endif
                        @endif
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-3">
                        <button
                            type="button"
                            wire:click="prevStep"
                            @if($currentStep === 0) disabled @endif
                            class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-500 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-0 dark:text-slate-400 dark:hover:bg-white/5"
                        >
                            Back
                        </button>

                        @if($this->isLastStep())
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                wire:target="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <span wire:loading.remove wire:target="submit">{{ $form->submitButton()['settings']['button_ui']['text'] ?? 'Submit' }}</span>
                                <span wire:loading wire:target="submit">Sending...</span>
                            </button>
                        @else
                            <button
                                type="button"
                                wire:click="nextStep"
                                wire:loading.attr="disabled"
                                wire:target="nextStep"
                                class="inline-flex items-center gap-2 rounded-lg bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                Next
                            </button>
                        @endif
                    </div>
                </form>
            @endif
        </div>
    </div>
@else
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
                @foreach($this->visibleFields() as $field)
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
@endif
</div>
