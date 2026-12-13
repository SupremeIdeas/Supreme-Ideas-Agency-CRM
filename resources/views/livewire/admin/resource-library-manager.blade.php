{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Resource Library</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">Brand books, guides and swipe files shown in the Global Widget's Resources tab. Add one here — no code change needed; it appears on the live site immediately.</p>

    @if ($saved)
        <div class="mb-6 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <section class="mb-8 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
            <x-icon name="book" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> {{ $editingId ? 'Edit resource' : 'New resource' }}
        </h2>

        <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Title</label>
                <input wire:model="title" type="text" placeholder="The Supreme Ideas Growth Blueprint"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('title') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Short description (optional)</label>
                <input wire:model="description" type="text" maxlength="500" placeholder="A step-by-step framework for scaling your brand."
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Cover image</label>
                <div class="flex items-center gap-3">
                    <div class="flex h-16 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))]">
                        @if ($cover)
                            <img src="{{ $cover->temporaryUrl() }}" class="h-full w-full object-cover">
                        @elseif ($currentCover)
                            <img src="{{ \App\Models\AgencyResource::resolveUrl($currentCover) }}" class="h-full w-full object-cover">
                        @else
                            <x-icon name="image" class="h-6 w-6 text-[rgb(var(--nx-text-3))]" />
                        @endif
                    </div>
                    <div class="flex-1">
                        <input type="file" wire:model="cover" accept="image/webp,image/png,image/jpeg"
                               class="block w-full text-xs text-[rgb(var(--nx-text-2))] file:mr-3 file:rounded-lg file:border-0 file:bg-[rgb(var(--nx-cta-b)/0.1)] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[rgb(var(--nx-teal-ink))]">
                        @error('cover') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                    </div>
                    @if ($currentCover)
                        <button type="button" wire:click="removeCover" wire:confirm="Remove the cover image?"
                                class="shrink-0 text-xs font-medium text-[rgb(var(--nx-bad))] hover:underline">Remove</button>
                    @endif
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Links to</label>
                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]"><input type="radio" wire:model.live="link_type" value="url"> A web page (URL)</label>
                    <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]"><input type="radio" wire:model.live="link_type" value="file"> An uploaded file (PDF)</label>
                </div>
            </div>

            @if ($link_type === 'url')
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Destination URL</label>
                    <input wire:model="link_url" type="url" placeholder="https://www.supremeideas.agency/the-supreme-ideas-growth-blueprint/"
                           class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    @error('link_url') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                </div>
            @else
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">PDF file (max 20MB)</label>
                    <input type="file" wire:model="fileUpload" accept="application/pdf"
                           class="block w-full text-xs text-[rgb(var(--nx-text-2))] file:mr-3 file:rounded-lg file:border-0 file:bg-[rgb(var(--nx-cta-b)/0.1)] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[rgb(var(--nx-teal-ink))]">
                    @error('fileUpload') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                    @if ($currentFilePath)
                        <p class="mt-1 text-xs text-[rgb(var(--nx-text-2))]">Current file: <a href="{{ \App\Models\AgencyResource::resolveUrl($currentFilePath) }}" target="_blank" class="underline">view</a> — upload a new one to replace it.</p>
                    @endif
                </div>
            @endif

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Sort order (lower shows first)</label>
                <input wire:model="sort_order" type="number" min="0"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div class="flex items-center">
                <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]"><input type="checkbox" wire:model="published" class="rounded"> Published (visible in the widget)</label>
            </div>

            <div class="flex items-end gap-2 sm:col-span-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="save,cover,fileUpload"
                        class="inline-flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b))] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
                    <span wire:loading.remove wire:target="save" class="inline-flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> {{ $editingId ? 'Save changes' : 'Add resource' }}</span>
                    <span wire:loading wire:target="save" class="inline-flex items-center gap-2"><x-ui.spinner class="h-4 w-4" /> Saving…</span>
                </button>
                @if ($editingId)
                    <button type="button" wire:click="newResource" class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-4 py-2.5 text-sm font-medium text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface-2))]">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <div class="overflow-hidden rounded-xl border border-[rgb(var(--nx-line))]">
        <table class="w-full text-left text-sm">
            <thead class="bg-[rgb(var(--nx-surface-2))] text-[rgb(var(--nx-text-2))]">
                <tr>
                    <th class="px-4 py-2 font-medium">Cover</th>
                    <th class="px-4 py-2 font-medium">Title</th>
                    <th class="px-4 py-2 font-medium">Links to</th>
                    <th class="px-4 py-2 font-medium">Order</th>
                    <th class="px-4 py-2 font-medium">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]">
                @forelse ($resources as $r)
                    <tr wire:key="resource-{{ $r->id }}" class="text-[rgb(var(--nx-text))]">
                        <td class="px-4 py-2.5">
                            <div class="h-10 w-16 overflow-hidden rounded-lg border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))]">
                                @if ($r->image_url)<img src="{{ $r->image_url }}" class="h-full w-full object-cover">@endif
                            </div>
                        </td>
                        <td class="px-4 py-2.5 font-semibold">{{ $r->title }}</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">{{ $r->link_type === 'file' ? 'Uploaded PDF' : 'URL' }}</td>
                        <td class="px-4 py-2.5">{{ $r->sort_order }}</td>
                        <td class="px-4 py-2.5"><x-ui.tag :variant="$r->published ? 'live' : 'soon'">{{ $r->published ? 'Published' : 'Draft' }}</x-ui.tag></td>
                        <td class="px-4 py-2.5 text-right">
                            <button type="button" wire:click="edit({{ $r->id }})" class="text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">Edit</button>
                            <button type="button" wire:click="togglePublished({{ $r->id }})" class="ml-2 text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">{{ $r->published ? 'Unpublish' : 'Publish' }}</button>
                            <button type="button" wire:click="delete({{ $r->id }})" wire:confirm="Delete \"{{ $r->title }}\" permanently?" class="ml-2 text-xs font-medium text-[rgb(var(--nx-bad))] underline hover:text-[rgb(var(--nx-bad))]">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-[rgb(var(--nx-text-2))]">No resources yet — add one above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
