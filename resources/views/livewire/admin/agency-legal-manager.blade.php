{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Agency Legal Pages</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">The real Supreme Ideas Agency legal &amp; governance pages
        (Terms, Privacy, Cookie &amp; Consent, Ethics Policy, and the rest) shown under <code class="text-xs">/resources/{slug}</code>.
        Edit the real site text here — changes go live immediately, no code change needed.</p>

    @if ($saved)
        <div class="mb-6 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <section class="mb-8 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
            <x-icon name="shield-check" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> {{ $editingId ? 'Edit page' : 'New page' }}
        </h2>

        <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Slug (URL — /resources/&lt;slug&gt;)</label>
                <input wire:model="slug" type="text" placeholder="terms-and-condition" {{ $editingId ? 'disabled' : '' }}
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))] disabled:opacity-60">
                @error('slug') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Style</label>
                <select wire:model="style" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    <option value="statement">Statement (original 8 — eyebrow, numbered sections)</option>
                    <option value="numbered">Numbered (editorial standards — coded sections, closing statement)</option>
                </select>
                @error('style') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Eyebrow (optional — e.g. "LEGAL")</label>
                <input wire:model="eyebrow" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Last updated (optional — free text, e.g. "December 2026")</label>
                <input wire:model="last_updated" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Title — line 1</label>
                <input wire:model="title_line_1" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('title_line_1') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Title — line 2 (optional)</label>
                <input wire:model="title_line_2" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Intro (plain text — blank line between paragraphs, lines starting with "- " become a bullet list)</label>
                <textarea wire:model="intro" rows="3" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
                @error('intro') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Contact email</label>
                <input wire:model="contact_email" type="email" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('contact_email') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Sort order (lower shows first in the chip nav)</label>
                <input wire:model="sort_order" type="number" min="0" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('sort_order') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Pull-quote (optional — italic callout)</label>
                <textarea wire:model="quote" rows="2" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>

            {{-- Repeatable sections --}}
            <div class="sm:col-span-2">
                <div class="mb-2 flex items-center justify-between">
                    <label class="block text-xs font-medium text-[rgb(var(--nx-text-2))]">Sections</label>
                    <button type="button" wire:click="addSection" class="inline-flex items-center gap-1 rounded-lg border border-[rgb(var(--nx-line-strong))] px-2.5 py-1 text-xs font-medium text-[rgb(var(--nx-teal-ink))] hover:bg-[rgb(var(--nx-surface-2))]">
                        <x-icon name="plus" class="h-3.5 w-3.5" /> Add section
                    </button>
                </div>
                @error('sections') <span class="mb-2 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror

                <div class="space-y-3">
                    @foreach ($sections as $i => $section)
                        <div wire:key="section-{{ $i }}" class="rounded-xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))] p-3">
                            <div class="mb-2 flex items-center justify-between">
                                <span class="text-xs font-semibold text-[rgb(var(--nx-text-2))]">Section {{ $i + 1 }}</span>
                                <div class="flex items-center gap-1">
                                    <button type="button" wire:click="moveSection({{ $i }}, 'up')" {{ $i === 0 ? 'disabled' : '' }}
                                            class="rounded p-1 text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface))] disabled:opacity-30">
                                        <x-icon name="chevron-right" class="h-3.5 w-3.5 -rotate-90" />
                                    </button>
                                    <button type="button" wire:click="moveSection({{ $i }}, 'down')" {{ $i === count($sections) - 1 ? 'disabled' : '' }}
                                            class="rounded p-1 text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface))] disabled:opacity-30">
                                        <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-90" />
                                    </button>
                                    <button type="button" wire:click="removeSection({{ $i }})" wire:confirm="Remove this section?"
                                            class="ml-1 text-xs font-medium text-[rgb(var(--nx-bad))] hover:underline">Remove</button>
                                </div>
                            </div>
                            <div class="grid gap-2 sm:grid-cols-3">
                                <div>
                                    <label class="mb-1 block text-[11px] text-[rgb(var(--nx-text-2))]">Number (e.g. "1" or "01")</label>
                                    <input wire:model="sections.{{ $i }}.number" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="mb-1 block text-[11px] text-[rgb(var(--nx-text-2))]">Code label (optional — numbered style only, e.g. "COMMITMENT")</label>
                                    <input wire:model="sections.{{ $i }}.code" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="mb-1 block text-[11px] text-[rgb(var(--nx-text-2))]">Heading</label>
                                    <input wire:model="sections.{{ $i }}.heading" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]">
                                    @error('sections.'.$i.'.heading') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="mb-1 block text-[11px] text-[rgb(var(--nx-text-2))]">Body (plain text — blank line between paragraphs, lines starting with "- " become a bullet list)</label>
                                    <textarea wire:model="sections.{{ $i }}.body" rows="4" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2.5 py-1.5 text-sm text-[rgb(var(--nx-text))]"></textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Closing block --}}
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Closing eyebrow (optional — e.g. "#StandardOfExcellence")</label>
                <input wire:model="closing_eyebrow" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Closing heading (optional)</label>
                <input wire:model="closing_heading" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Closing body (optional)</label>
                <textarea wire:model="closing_body" rows="2" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Closing statement (optional — final all-caps line, numbered style)</label>
                <input wire:model="closing_statement" type="text" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="flex items-center gap-6 sm:col-span-2">
                <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]"><input type="checkbox" wire:model="published" class="rounded"> Published (visible on the public site)</label>
            </div>

            <div class="flex items-end gap-2 sm:col-span-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b))] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
                    <span wire:loading.remove wire:target="save" class="inline-flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> {{ $editingId ? 'Save changes' : 'Create page' }}</span>
                    <span wire:loading wire:target="save" class="inline-flex items-center gap-2"><x-ui.spinner class="h-4 w-4" /> Saving…</span>
                </button>
                @if ($editingId)
                    <button type="button" wire:click="newPage" class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-4 py-2.5 text-sm font-medium text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface-2))]">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <div class="overflow-hidden rounded-xl border border-[rgb(var(--nx-line))]">
        <table class="w-full text-left text-sm">
            <thead class="bg-[rgb(var(--nx-surface-2))] text-[rgb(var(--nx-text-2))]">
                <tr>
                    <th class="px-4 py-2 font-medium">Title</th>
                    <th class="px-4 py-2 font-medium">Slug</th>
                    <th class="px-4 py-2 font-medium">Style</th>
                    <th class="px-4 py-2 font-medium">Sections</th>
                    <th class="px-4 py-2 font-medium">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]">
                @forelse ($pages as $p)
                    <tr wire:key="agency-legal-{{ $p->id }}" class="text-[rgb(var(--nx-text))]">
                        <td class="px-4 py-2.5 font-semibold">{{ $p->title_line_1 }} {{ $p->title_line_2 }}</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">/resources/{{ $p->slug }}</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">{{ ucfirst($p->style) }}</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">{{ count($p->sections ?? []) }}</td>
                        <td class="px-4 py-2.5"><x-ui.tag :variant="$p->published ? 'live' : 'soon'">{{ $p->published ? 'Published' : 'Draft' }}</x-ui.tag></td>
                        <td class="px-4 py-2.5 text-right">
                            <button type="button" wire:click="edit({{ $p->id }})" class="text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">Edit</button>
                            <button type="button" wire:click="togglePublished({{ $p->id }})" class="ml-2 text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">{{ $p->published ? 'Unpublish' : 'Publish' }}</button>
                            <button type="button" wire:click="delete({{ $p->id }})" wire:confirm="Delete &quot;{{ $p->title_line_1 }} {{ $p->title_line_2 }}&quot; permanently?" class="ml-2 text-xs font-medium text-[rgb(var(--nx-bad))] underline hover:text-[rgb(var(--nx-bad))]">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-[rgb(var(--nx-text-2))]">No pages yet — create one above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
