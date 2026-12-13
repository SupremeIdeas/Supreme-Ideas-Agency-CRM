{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-4xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Agency Site Content</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">Hero copy for the public agency site's 6 pages, and the footer's text blocks. Changes are live on the site immediately — no deploy needed. Mega menu and footer links are managed separately under Admin &rsaquo; Agency Navigation.</p>

    @if ($saved)
        <div class="mb-6 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        @foreach ($groups as $groupLabel => $fields)
            <section class="rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
                <h2 class="mb-4 text-sm font-semibold text-[rgb(var(--nx-text))]">{{ $groupLabel }}</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($fields as $key => $field)
                        <div class="{{ $field['type'] === 'textarea' ? 'sm:col-span-2' : '' }}">
                            <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">{{ $field['label'] }}</label>
                            @if ($field['type'] === 'textarea')
                                <textarea wire:model="values.{{ $key }}" rows="3" placeholder="{{ $field['default'] }}"
                                          class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
                            @else
                                <input wire:model="values.{{ $key }}" type="text" placeholder="{{ $field['default'] }}"
                                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                            @endif
                            @error('values.'.$key) <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="inline-flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b))] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
            <span wire:loading.remove wire:target="save">Save all content</span>
            <span wire:loading wire:target="save">Saving…</span>
        </button>
    </form>
</div>
