{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Blog & Insights</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">Articles shown on the public "Blog & Insights" page and their own detail pages. Add a new post here — no code change needed; it appears on the live site immediately.</p>

    @if ($saved)
        <div class="mb-6 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <section class="mb-8 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
            <x-icon name="file-text" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> {{ $editingId ? 'Edit post' : 'New post' }}
        </h2>

        <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Title</label>
                <input wire:model="title" type="text" placeholder="80% of Your Profit Comes From These People"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('title') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Author</label>
                <input wire:model="author" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Published date</label>
                <input wire:model="published_at" type="date" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('published_at') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Excerpt (shown on the blog grid card)</label>
                <textarea wire:model="excerpt" rows="2" maxlength="500"
                          class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
                @error('excerpt') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Categories</label>
                <div class="flex flex-wrap gap-3">
                    @foreach ($categoryOptions as $slug => $label)
                        <label class="flex items-center gap-1.5 text-xs text-[rgb(var(--nx-text))]">
                            <input type="checkbox" wire:model="categories" value="{{ $slug }}" class="rounded"> {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Cover image</label>
                <div class="flex items-center gap-3">
                    <div class="flex h-16 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))]">
                        @if ($cover)
                            <img src="{{ $cover->temporaryUrl() }}" class="h-full w-full object-cover">
                        @elseif ($currentCover)
                            <img src="{{ \App\Models\AgencyBlogPost::resolveUrl($currentCover) }}" class="h-full w-full object-cover">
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
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Body (HTML — paragraphs, headings, lists)</label>
                <textarea wire:model="body" rows="14" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 font-mono text-xs text-[rgb(var(--nx-text))]"></textarea>
                @error('body') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Sort order (lower shows first, ties broken by date)</label>
                <input wire:model="sort_order" type="number" min="0"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="flex items-center gap-6 sm:col-span-2">
                <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]"><input type="checkbox" wire:model="featured" class="rounded"> Featured (shown first)</label>
                <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]"><input type="checkbox" wire:model="published" class="rounded"> Published (visible on the public site)</label>
            </div>

            <div class="flex items-end gap-2 sm:col-span-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b))] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
                    <span wire:loading.remove wire:target="save" class="inline-flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> {{ $editingId ? 'Save changes' : 'Create post' }}</span>
                    <span wire:loading wire:target="save" class="inline-flex items-center gap-2"><x-ui.spinner class="h-4 w-4" /> Saving…</span>
                </button>
                @if ($editingId)
                    <button type="button" wire:click="newPost" class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-4 py-2.5 text-sm font-medium text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface-2))]">Cancel</button>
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
                    <th class="px-4 py-2 font-medium">Categories</th>
                    <th class="px-4 py-2 font-medium">Date</th>
                    <th class="px-4 py-2 font-medium">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]">
                @forelse ($posts as $p)
                    <tr wire:key="agency-blog-{{ $p->id }}" class="text-[rgb(var(--nx-text))]">
                        <td class="px-4 py-2.5">
                            <div class="h-10 w-16 overflow-hidden rounded-lg border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))]">
                                @if ($p->cover_url)<img src="{{ $p->cover_url }}" class="h-full w-full object-cover">@endif
                            </div>
                        </td>
                        <td class="px-4 py-2.5 font-semibold">{{ $p->title }} @if($p->featured)<x-icon name="star" class="ml-1 inline h-3.5 w-3.5 text-[rgb(var(--nx-gold-ink))]" />@endif</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">{{ implode(', ', $p->category_labels) }}</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">{{ optional($p->published_at)->format('M j, Y') }}</td>
                        <td class="px-4 py-2.5"><x-ui.tag :variant="$p->published ? 'live' : 'soon'">{{ $p->published ? 'Published' : 'Draft' }}</x-ui.tag></td>
                        <td class="px-4 py-2.5 text-right">
                            <button type="button" wire:click="edit({{ $p->id }})" class="text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">Edit</button>
                            <button type="button" wire:click="toggleFeatured({{ $p->id }})" class="ml-2 text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">{{ $p->featured ? 'Unfeature' : 'Feature' }}</button>
                            <button type="button" wire:click="togglePublished({{ $p->id }})" class="ml-2 text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">{{ $p->published ? 'Unpublish' : 'Publish' }}</button>
                            <button type="button" wire:click="delete({{ $p->id }})" wire:confirm="Delete \"{{ $p->title }}\" permanently?" class="ml-2 text-xs font-medium text-[rgb(var(--nx-bad))] underline hover:text-[rgb(var(--nx-bad))]">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-[rgb(var(--nx-text-2))]">No posts yet — create one above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
