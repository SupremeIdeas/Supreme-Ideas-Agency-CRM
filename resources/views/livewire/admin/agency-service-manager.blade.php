{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Agency Services</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">The real "What We Do" service-detail pages (<code>/web-design</code>, <code>/authentic-branding</code>, …). Add a new one here — no code change needed; it gets its own live page immediately. Remember to also add a link to it from Admin → Agency Navigation so it's reachable from the menu.</p>

    @if ($saved)
        <div class="mb-6 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <section class="mb-8 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
            <x-icon name="layers" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> {{ $editingId ? 'Edit '.$nav_title : 'New service' }}
            @if ($editingId)<span class="font-normal text-[rgb(var(--nx-text-3))]">— /{{ $slug }}</span>@endif
        </h2>

        <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Nav / menu title</label>
                <input wire:model="nav_title" type="text" placeholder="Website Design/Dev"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('nav_title') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Eyebrow (small label above the H1)</label>
                <input wire:model="eyebrow" type="text" placeholder="Website Design / Dev"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Page title (H1)</label>
                <input wire:model="title" type="text" placeholder="Websites Built For Serious Growth."
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('title') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Subtitle</label>
                <textarea wire:model="subtitle" rows="2" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Portfolio tags (comma-separated — links to matching Our Work projects)</label>
                <input wire:model="portfolio_tags_csv" type="text" placeholder="Website, WebApp"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wider text-[rgb(var(--nx-text-3))]">Manifesto strip</h3>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Lead-in (plain text)</label>
                <input wire:model="manifesto_lead" type="text" placeholder="Pretty isn't the job."
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('manifesto_lead') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Accent (highlighted colour)</label>
                <input wire:model="manifesto_accent" type="text" placeholder="Converting is."
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('manifesto_accent') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Manifesto paragraphs (one per line)</label>
                <textarea wire:model="manifesto_body_lines" rows="3" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
                @error('manifesto_body_lines') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Highlighted callout line (optional)</label>
                <input wire:model="manifesto_highlight" type="text"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wider text-[rgb(var(--nx-text-3))]">Problem / solution</h3>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Problem heading</label>
                <input wire:model="problem_title" type="text"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Problem body</label>
                <textarea wire:model="problem_body" rows="2" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Solution body (the dark callout box)</label>
                <textarea wire:model="solution_body" rows="2" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wider text-[rgb(var(--nx-text-3))]">What's included</h3>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Specs section heading</label>
                <input wire:model="specs_title" type="text" placeholder="What's Included."
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Included items (one per line)</label>
                <textarea wire:model="specs_items_lines" rows="4" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <h3 class="mb-2 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-[rgb(var(--nx-text-3))]">
                    FAQs
                    <button type="button" wire:click="addFaq" class="text-xs font-medium normal-case text-[rgb(var(--nx-teal-ink))] hover:underline">+ Add question</button>
                </h3>
            </div>
            @foreach ($faqs as $i => $faq)
                <div wire:key="faq-{{ $i }}" class="sm:col-span-2 rounded-lg border border-[rgb(var(--nx-line))] p-3">
                    <div class="flex items-start gap-2">
                        <div class="flex-1 space-y-2">
                            <input wire:model="faqs.{{ $i }}.q" type="text" placeholder="Question"
                                   class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
                            <textarea wire:model="faqs.{{ $i }}.a" rows="2" placeholder="Answer"
                                      class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
                        </div>
                        <button type="button" wire:click="removeFaq({{ $i }})" class="shrink-0 text-[rgb(var(--nx-bad))]"><x-icon name="delete" class="h-4 w-4" /></button>
                    </div>
                </div>
            @endforeach

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <h3 class="mb-2 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-[rgb(var(--nx-text-3))]">
                    Closing stat strip (optional — e.g. "800% average growth")
                    <button type="button" wire:click="addStat" class="text-xs font-medium normal-case text-[rgb(var(--nx-teal-ink))] hover:underline">+ Add stat</button>
                </h3>
            </div>
            @foreach ($stats as $i => $stat)
                <div wire:key="stat-{{ $i }}" class="flex items-center gap-2">
                    <input wire:model="stats.{{ $i }}.value" type="text" placeholder="800%" class="w-24 shrink-0 rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm font-bold text-[rgb(var(--nx-text))]">
                    <input wire:model="stats.{{ $i }}.label" type="text" placeholder="Average organic growth" class="flex-1 rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    <button type="button" wire:click="removeStat({{ $i }})" class="shrink-0 text-[rgb(var(--nx-bad))]"><x-icon name="delete" class="h-4 w-4" /></button>
                </div>
            @endforeach

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wider text-[rgb(var(--nx-text-3))]">Closing section (optional — e.g. "Reliable Machines.")</h3>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Closing heading</label>
                <input wire:model="closer_title" type="text"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div class="sm:col-span-2 flex items-center justify-between">
                <span class="text-xs font-medium text-[rgb(var(--nx-text-2))]">Closing points</span>
                <button type="button" wire:click="addCloserItem" class="text-xs font-medium text-[rgb(var(--nx-teal-ink))] hover:underline">+ Add point</button>
            </div>
            @foreach ($closer_items as $i => $item)
                <div wire:key="closer-{{ $i }}" class="sm:col-span-2 flex items-start gap-2">
                    <div class="flex-1 space-y-2">
                        <input wire:model="closer_items.{{ $i }}.title" type="text" placeholder="Title" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
                        <textarea wire:model="closer_items.{{ $i }}.body" rows="2" placeholder="Body" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
                    </div>
                    <button type="button" wire:click="removeCloserItem({{ $i }})" class="shrink-0 text-[rgb(var(--nx-bad))]"><x-icon name="delete" class="h-4 w-4" /></button>
                </div>
            @endforeach

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wider text-[rgb(var(--nx-text-3))]">Advanced (optional, raw JSON)</h3>
                <p class="mb-2 text-xs text-[rgb(var(--nx-text-3))]">Only needed for the "What makes it different" grid or a multi-step process band. Leave blank to skip that section entirely. Shape: <code>{"type":"cards","title":"...","items":[{"title":"...","sub":"...","body":"...","tag":"..."}]}</code> or <code>{"type":"phases","title":"...","items":[{"n":"01","title":"...","body":"..."}]}</code>.</p>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Differentiator block (JSON)</label>
                <textarea wire:model="differentiator_json" rows="4" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 font-mono text-xs text-[rgb(var(--nx-text))]"></textarea>
                @error('differentiator_json') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Process block (JSON — <code>{"title":"...","body":"...","items":[{"n":"01","title":"...","body":"..."}]}</code>)</label>
                <textarea wire:model="process_json" rows="4" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 font-mono text-xs text-[rgb(var(--nx-text))]"></textarea>
                @error('process_json') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2 border-t border-[rgb(var(--nx-line))] pt-4">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">CTA heading (bottom of page, above "Start A Project")</label>
                <input wire:model="cta_title" type="text" placeholder="Ready to build something that actually works?"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Sort order (lower shows first in nav)</label>
                <input wire:model="sort_order" type="number" min="0"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="flex items-center gap-6 sm:col-span-2">
                <label class="flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]"><input type="checkbox" wire:model="published" class="rounded"> Published (page is live)</label>
            </div>

            <div class="flex items-end gap-2 sm:col-span-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b))] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[rgb(var(--nx-cta-a))] disabled:opacity-60">
                    <span wire:loading.remove wire:target="save" class="inline-flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> {{ $editingId ? 'Save changes' : 'Create service' }}</span>
                    <span wire:loading wire:target="save" class="inline-flex items-center gap-2"><x-ui.spinner class="h-4 w-4" /> Saving…</span>
                </button>
                @if ($editingId)
                    <button type="button" wire:click="newService" class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-4 py-2.5 text-sm font-medium text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface-2))]">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <div class="overflow-hidden rounded-xl border border-[rgb(var(--nx-line))]">
        <table class="w-full text-left text-sm">
            <thead class="bg-[rgb(var(--nx-surface-2))] text-[rgb(var(--nx-text-2))]">
                <tr>
                    <th class="px-4 py-2 font-medium">Service</th>
                    <th class="px-4 py-2 font-medium">Address</th>
                    <th class="px-4 py-2 font-medium">Order</th>
                    <th class="px-4 py-2 font-medium">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]">
                @forelse ($services as $s)
                    <tr wire:key="service-{{ $s->id }}" class="text-[rgb(var(--nx-text))]">
                        <td class="px-4 py-2.5 font-semibold">{{ $s->nav_title }}</td>
                        <td class="px-4 py-2.5 text-xs text-[rgb(var(--nx-text-2))]">/{{ $s->slug }}</td>
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-1">
                                {{ $s->sort_order }}
                                <button type="button" wire:click="move({{ $s->id }}, 'up')" class="text-[rgb(var(--nx-text-3))] hover:text-[rgb(var(--nx-teal-ink))]"><x-icon name="chevron-right" class="h-3.5 w-3.5 -rotate-90" /></button>
                                <button type="button" wire:click="move({{ $s->id }}, 'down')" class="text-[rgb(var(--nx-text-3))] hover:text-[rgb(var(--nx-teal-ink))]"><x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-90" /></button>
                            </div>
                        </td>
                        <td class="px-4 py-2.5"><x-ui.tag :variant="$s->published ? 'live' : 'soon'">{{ $s->published ? 'Published' : 'Draft' }}</x-ui.tag></td>
                        <td class="px-4 py-2.5 text-right">
                            <button type="button" wire:click="edit({{ $s->id }})" class="text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">Edit</button>
                            <button type="button" wire:click="togglePublished({{ $s->id }})" class="ml-2 text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">{{ $s->published ? 'Unpublish' : 'Publish' }}</button>
                            <button type="button" wire:click="delete({{ $s->id }})" wire:confirm="Delete &quot;{{ $s->nav_title }}&quot; permanently? Its live page will 404." class="ml-2 text-xs font-medium text-[rgb(var(--nx-bad))] underline hover:text-[rgb(var(--nx-bad))]">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-[rgb(var(--nx-text-2))]">No services yet — create one above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
