{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Agency Service Plans</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">Pricing cards for each service page — one-time packages or auto-charge subscriptions (e.g. On-Demand). Pick a service, then add its plans below.</p>

    @if ($saved)
        <div class="mb-6 flex items-center gap-2 rounded-lg bg-[rgb(var(--nx-cta-b)/0.1)] p-3 text-sm text-[rgb(var(--nx-teal-ink))]">
            <x-icon name="badge-check" class="h-4 w-4 shrink-0" /> {{ $saved }}
        </div>
    @endif

    <div class="mb-6">
        <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Service</label>
        <select wire:model.live="agencyServiceId" class="w-full max-w-md rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            @foreach ($services as $s)
                <option value="{{ $s->id }}">{{ $s->nav_title }}</option>
            @endforeach
        </select>
    </div>

    <section class="mb-8 rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-[rgb(var(--nx-text))]">
            <x-icon name="tag" class="h-4 w-4 text-[rgb(var(--nx-teal-ink))]" /> {{ $editingId ? 'Edit '.$name : 'New plan' }}
        </h2>

        <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Plan name</label>
                <input wire:model="name" type="text" placeholder="Launch Suite"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('name') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Description</label>
                <textarea wire:model="description" rows="2" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Price</label>
                <input wire:model="price" type="number" step="0.01" min="0"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                @error('price') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Currency</label>
                <select wire:model="currency" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    <option value="USD">USD</option>
                    <option value="GBP">GBP</option>
                    <option value="NGN">NGN</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Billing</label>
                <select wire:model.live="billing_type" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    <option value="one_time">One-time</option>
                    <option value="subscription">Subscription (auto-charge)</option>
                </select>
            </div>

            @if ($billing_type === 'subscription')
                <div>
                    <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Bills every</label>
                    <select wire:model="interval" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                        <option value="monthly">Month</option>
                        <option value="quarterly">Quarter</option>
                        <option value="yearly">Year</option>
                    </select>
                    @error('interval') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                </div>
            @else
                <div>
                    <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Deposit % (leave blank to require full payment)</label>
                    <input wire:model="deposit_percent" type="number" min="1" max="99" placeholder="50"
                           class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
                    @error('deposit_percent') <span class="mt-1 block text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                </div>
            @endif

            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Badge (optional, e.g. "Most Popular")</label>
                <input wire:model="badge" type="text" maxlength="40"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Sort order</label>
                <input wire:model="sort_order" type="number" min="0"
                       class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
            </div>

            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-medium text-[rgb(var(--nx-text-2))]">Feature lines (one per line, shown on the pricing card)</label>
                <textarea wire:model="features_lines" rows="4" placeholder="5-page website&#10;Mobile responsive&#10;2 rounds of revisions" class="w-full rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]"></textarea>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <input wire:model="active" type="checkbox" id="plan-active" class="h-4 w-4 rounded border-[rgb(var(--nx-line-strong))]">
                <label for="plan-active" class="text-sm text-[rgb(var(--nx-text-2))]">Active (shown on the live page)</label>
            </div>

            <div class="sm:col-span-2 flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-[rgb(var(--nx-cta-b))] px-4 py-2.5 text-sm font-semibold text-[rgb(var(--nx-on-cta-b))]">
                    {{ $editingId ? 'Save changes' : 'Add plan' }}
                </button>
                @if ($editingId)
                    <button type="button" wire:click="newPlan" class="rounded-lg border border-[rgb(var(--nx-line-strong))] px-4 py-2.5 text-sm font-medium text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface-2))]">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-6">
        <h2 class="mb-4 text-sm font-semibold text-[rgb(var(--nx-text))]">Plans for this service</h2>
        <div class="space-y-3">
            @forelse ($plans as $p)
                <div class="flex items-center justify-between rounded-lg border border-[rgb(var(--nx-line))] px-4 py-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-[rgb(var(--nx-text))]">{{ $p->name }}</span>
                            @if ($p->badge)
                                <x-nx.pill variant="gold">{{ $p->badge }}</x-nx.pill>
                            @endif
                            @unless ($p->active)
                                <span class="text-xs text-[rgb(var(--nx-text-3))]">(inactive)</span>
                            @endunless
                        </div>
                        <div class="mt-0.5 text-xs text-[rgb(var(--nx-text-2))]">
                            {{ $p->currency }} {{ number_format((float) $p->price, 2) }}
                            {{ $p->billing_type === 'subscription' ? '/'.$p->interval : ($p->deposit_percent ? " ({$p->deposit_percent}% deposit)" : '') }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="edit({{ $p->id }})" class="text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">Edit</button>
                        <button type="button" wire:click="toggleActive({{ $p->id }})" class="text-xs font-medium text-[rgb(var(--nx-text-2))] underline hover:text-[rgb(var(--nx-teal-ink))]">{{ $p->active ? 'Deactivate' : 'Activate' }}</button>
                        <button type="button" wire:click="delete({{ $p->id }})" wire:confirm="Delete &quot;{{ $p->name }}&quot; permanently?" class="text-xs font-medium text-[rgb(var(--nx-bad))] underline">Delete</button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-[rgb(var(--nx-text-2))]">No plans yet for this service.</p>
            @endforelse
        </div>
    </section>
</div>
