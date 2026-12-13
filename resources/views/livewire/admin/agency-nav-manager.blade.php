{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-4xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Agency Navigation</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">The mega menu and footer link lists on the public agency site. Changes are live immediately. Hero/section copy is managed separately under Admin &rsaquo; Agency Site Content.</p>

    @if ($saved)
        <div class="mb-6 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach (\App\Models\AgencyNavLink::GROUPS as $group => $meta)
            <button type="button" wire:click="switchGroup('{{ $group }}')"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeGroup === $group ? 'bg-[rgb(var(--nx-cta-b))] text-white' : 'bg-[rgb(var(--nx-surface-2))] text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-line))]' }}">
                {{ $meta['label'] }}
            </button>
        @endforeach
    </div>

    {{-- Create / edit --}}
    <section class="mb-8 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
            <x-icon name="link" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> {{ $editingId ? 'Edit link' : 'Add link' }}
        </h2>

        <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Label</label>
                <input wire:model="label" type="text" placeholder="e.g. Website Design/Dev"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('label') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Link (internal path like <code>/about</code> or <code>/#services</code>, or a full URL)</label>
                <input wire:model="href" type="text" placeholder="/resources/guides"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('href') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            @if ($groupMeta['has_description'])
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Description (shown under the label in the mega menu)</label>
                    <input wire:model="description" type="text" placeholder="One short line"
                           class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    @error('description') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                </div>
            @endif

            @if ($groupMeta['icon_type'] === 'image')
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Icon image</label>
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))]">
                            @if ($icon)
                                <img src="{{ $icon->temporaryUrl() }}" class="h-full w-full object-cover">
                            @elseif ($currentIcon)
                                <img src="{{ $currentIcon }}" class="h-full w-full object-cover">
                            @else
                                <x-icon name="image" class="h-5 w-5 text-[rgb(var(--nx-text-3))]" />
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" wire:model="icon" accept="image/webp,image/png,image/jpeg"
                                   class="block w-full text-xs text-[rgb(var(--nx-text-2))] file:mr-3 file:rounded-lg file:border-0 file:bg-[rgb(var(--nx-cta-b)/0.1)] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[rgb(var(--nx-teal-ink))]">
                            @error('icon') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                        </div>
                        @if ($currentIcon)
                            <button type="button" wire:click="removeIcon" wire:confirm="Remove this icon?"
                                    class="shrink-0 text-xs font-medium text-[rgb(var(--nx-bad))] hover:underline">Remove</button>
                        @endif
                    </div>
                </div>
            @elseif ($groupMeta['icon_type'] === 'sprite')
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Icon (name from the icon sprite, e.g. <code>camera</code>, <code>globe</code>, <code>at-sign</code>)</label>
                    <input wire:model="icon" type="text" placeholder="camera"
                           class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    @error('icon') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                </div>
            @endif

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Sort order (lower shows first)</label>
                <input wire:model="sort_order" type="number" min="0"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('sort_order') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <label class="flex items-center gap-2 self-end pb-2 text-sm text-[rgb(var(--nx-text))]">
                <input wire:model="published" type="checkbox" class="rounded border-[rgb(var(--nx-line-strong))]"> Published
            </label>

            <div class="flex items-center gap-3 sm:col-span-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b))] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">{{ $editingId ? 'Save changes' : 'Add link' }}</span>
                    <span wire:loading wire:target="save">Saving…</span>
                </button>
                @if ($editingId)
                    <button type="button" wire:click="newLink" class="text-sm font-medium text-[rgb(var(--nx-text-2))] hover:underline">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    {{-- List --}}
    <div class="overflow-x-auto rounded-2xl border border-[rgb(var(--nx-line))]">
        <table class="w-full text-left text-sm">
            <thead class="bg-[rgb(var(--nx-surface-2))] text-xs uppercase tracking-wide text-[rgb(var(--nx-text-2))]">
                <tr>
                    <th class="px-4 py-2 font-medium">Label</th>
                    <th class="px-4 py-2 font-medium">Link</th>
                    <th class="px-4 py-2 font-medium">Order</th>
                    <th class="px-4 py-2 font-medium">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]">
                @forelse ($links as $l)
                    <tr wire:key="nav-link-{{ $l->id }}" class="text-[rgb(var(--nx-text))]">
                        <td class="px-4 py-2.5 font-semibold">{{ $l->label }}</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">{{ $l->href }}</td>
                        <td class="px-4 py-2.5">{{ $l->sort_order }}</td>
                        <td class="px-4 py-2.5">
                            <x-ui.tag :variant="$l->published ? 'live' : 'soon'">{{ $l->published ? 'Published' : 'Hidden' }}</x-ui.tag>
                        </td>
                        <td class="px-4 py-2.5 text-right text-xs">
                            <button type="button" wire:click="edit({{ $l->id }})" class="font-medium text-[rgb(var(--nx-teal-ink))] hover:underline">Edit</button>
                            <button type="button" wire:click="togglePublished({{ $l->id }})" class="ml-3 font-medium text-[rgb(var(--nx-text-2))] hover:underline">{{ $l->published ? 'Hide' : 'Publish' }}</button>
                            <button type="button" wire:click="delete({{ $l->id }})" wire:confirm="Delete this link?" class="ml-3 font-medium text-[rgb(var(--nx-bad))] hover:underline">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-[rgb(var(--nx-text-2))]">No links in this group yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
