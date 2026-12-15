{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
<div class="mx-auto max-w-5xl">
    <h1 class="mb-1 text-2xl font-bold text-[rgb(var(--nx-text))]">Purchases & Subscriptions</h1>
    <p class="mb-4 text-sm text-[rgb(var(--nx-text-2))]">Every service plan sale, one-time or recurring.</p>

    <div class="mb-6 flex gap-2">
        <button type="button" wire:click="$set('tab', 'purchases')"
                class="rounded-lg px-3 py-1.5 text-sm font-medium {{ $tab === 'purchases' ? 'bg-[rgb(var(--nx-cta-b))] text-[rgb(var(--nx-on-cta-b))]' : 'text-[rgb(var(--nx-text-2))]' }}">
            One-time ({{ $purchases->count() }})
        </button>
        <button type="button" wire:click="$set('tab', 'subscriptions')"
                class="rounded-lg px-3 py-1.5 text-sm font-medium {{ $tab === 'subscriptions' ? 'bg-[rgb(var(--nx-cta-b))] text-[rgb(var(--nx-on-cta-b))]' : 'text-[rgb(var(--nx-text-2))]' }}">
            Subscriptions ({{ $subscriptions->count() }})
        </button>
    </div>

    @if ($tab === 'purchases')
        <section class="overflow-hidden rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[rgb(var(--nx-line))] text-left text-xs uppercase tracking-wider text-[rgb(var(--nx-text-3))]">
                        <th class="px-4 py-3">Client</th>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3">Kind</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Gateway</th>
                        <th class="px-4 py-3">Project</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchases as $p)
                        <tr class="border-b border-[rgb(var(--nx-line))] last:border-0">
                            <td class="px-4 py-3">{{ $p->user->name }}</td>
                            <td class="px-4 py-3">{{ $p->servicePlan->name }} <span class="text-xs text-[rgb(var(--nx-text-3))]">({{ $p->servicePlan->agencyService->nav_title }})</span></td>
                            <td class="px-4 py-3 capitalize">{{ $p->kind }}</td>
                            <td class="px-4 py-3">{{ $p->currency }} {{ number_format((float) $p->amount, 2) }}</td>
                            <td class="px-4 py-3">
                                @if ($p->status === 'paid')
                                    <x-nx.pill variant="best">Paid</x-nx.pill>
                                @elseif ($p->status === 'failed')
                                    <span class="text-sm font-medium" style="color:rgb(var(--nx-bad))">Failed</span>
                                @else
                                    <span class="text-sm text-[rgb(var(--nx-text-2))]">Pending</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 capitalize">{{ $p->gateway }}</td>
                            <td class="px-4 py-3">
                                @if ($p->project)
                                    <a href="{{ route('agency.tracker', $p->workspace_id) }}" class="text-[rgb(var(--nx-teal-ink))] underline">{{ $p->project->title }}</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-[rgb(var(--nx-text-2))]">No purchases yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @else
        <section class="overflow-hidden rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))]">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[rgb(var(--nx-line))] text-left text-xs uppercase tracking-wider text-[rgb(var(--nx-text-3))]">
                        <th class="px-4 py-3">Client</th>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Renews</th>
                        <th class="px-4 py-3">Gateway</th>
                        <th class="px-4 py-3">Project</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subscriptions as $s)
                        <tr class="border-b border-[rgb(var(--nx-line))] last:border-0">
                            <td class="px-4 py-3">{{ $s->user->name }}</td>
                            <td class="px-4 py-3">{{ $s->servicePlan->name }} <span class="text-xs text-[rgb(var(--nx-text-3))]">({{ $s->servicePlan->agencyService->nav_title }})</span></td>
                            <td class="px-4 py-3">
                                @if ($s->status === 'active')
                                    <x-nx.pill variant="best">Active</x-nx.pill>
                                @elseif ($s->status === 'past_due')
                                    <span class="text-sm font-medium" style="color:rgb(var(--nx-bad))">Past due</span>
                                @elseif ($s->status === 'canceled')
                                    <span class="text-sm text-[rgb(var(--nx-text-2))]">Canceled</span>
                                @else
                                    <span class="text-sm text-[rgb(var(--nx-text-2))]">Incomplete</span>
                                @endif
                                @if ($s->cancel_at_period_end && $s->status === 'active')
                                    <span class="ml-1 text-xs text-[rgb(var(--nx-text-3))]">(ending)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $s->current_period_end?->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3 capitalize">{{ $s->gateway }}</td>
                            <td class="px-4 py-3">
                                @if ($s->project)
                                    <a href="{{ route('agency.tracker', $s->workspace_id) }}" class="text-[rgb(var(--nx-teal-ink))] underline">{{ $s->project->title }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($s->status === 'active' && ! $s->cancel_at_period_end)
                                    <button type="button" wire:click="cancelSubscription({{ $s->id }})"
                                            wire:confirm="Cancel this subscription at the end of its current period?"
                                            class="text-xs font-medium text-[rgb(var(--nx-bad))] underline">Cancel</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-[rgb(var(--nx-text-2))]">No subscriptions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endif
</div>
