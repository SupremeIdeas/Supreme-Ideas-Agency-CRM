{{-- nx:converted (skin tokens) --}}
<div class="mx-auto max-w-4xl">
    <h1 class="text-2xl font-bold text-[rgb(var(--nx-text))]">Cohurt — Funding &amp; Licensing</h1>
    <p class="mt-1 text-sm text-[rgb(var(--nx-text-2))]">
        Approve a fully funded Cohurt circle to release every member's held contribution and issue a
        real license key. Rejecting refunds every contributor in the same step — never a step an admin
        has to remember separately.
    </p>

    <h2 class="mt-6 text-sm font-semibold text-[rgb(var(--nx-text))]">Pending review</h2>
    <div class="mt-3 overflow-x-auto rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] shadow-sm">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[rgb(var(--nx-line))] text-left text-xs uppercase tracking-wide text-[rgb(var(--nx-text-2))]">
                    <th class="px-4 py-3">Group</th>
                    <th class="px-4 py-3">Requested by</th>
                    <th class="px-4 py-3">Contributed</th>
                    <th class="px-4 py-3">Qualifying plan</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pending as $r)
                    <tr class="border-b border-[rgb(var(--nx-line))]" wire:key="cohurt-pending-{{ $r->id }}">
                        <td class="px-4 py-3 text-[rgb(var(--nx-text-2))]">{{ $r->group->name }} <span class="text-xs">({{ $r->group->product->name }})</span></td>
                        <td class="px-4 py-3 text-[rgb(var(--nx-text-2))]">{{ $r->requestedBy?->email ?? '—' }}</td>
                        <td class="px-4 py-3 text-[rgb(var(--nx-text-2))]">${{ number_format($r->group->totalContributedUsd(), 2) }} / ${{ number_format($r->group->funding_target_usd, 2) }}</td>
                        <td class="px-4 py-3 text-[rgb(var(--nx-text-2))]">{{ $r->licensePlan?->name ?? 'None qualifies yet' }}</td>
                        <td class="px-4 py-3">
                            @if ($rejectingId === $r->id)
                                <div class="flex flex-col items-end gap-2">
                                    <input type="text" wire:model="rejectReason" placeholder="Reason for rejection" class="w-56 rounded-lg border border-[rgb(var(--nx-line-strong))] bg-[rgb(var(--nx-surface))] px-2 py-1.5 text-xs text-[rgb(var(--nx-text))]">
                                    @error('rejectReason') <span class="text-[11px] text-[rgb(var(--nx-bad))]">{{ $message }}</span> @enderror
                                    <div class="flex gap-2">
                                        <button type="button" wire:click="cancelReject" class="rounded-lg border border-[rgb(var(--nx-line))] px-3 py-1.5 text-xs font-semibold text-[rgb(var(--nx-text-2))]">Cancel</button>
                                        <button type="button" wire:click="confirmReject" wire:confirm="Refund every contributor and reject this request?" class="nx-btn nx-btn--primary !py-1.5 !text-xs">Confirm reject</button>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" wire:click="approve({{ $r->id }})" wire:confirm="Release contributions and issue a license key for this group?"
                                            class="nx-btn nx-btn--primary !py-1.5 !text-xs">Approve</button>
                                    <button type="button" wire:click="startReject({{ $r->id }})"
                                            class="rounded-lg border border-[rgb(var(--nx-line))] px-3 py-1.5 text-xs font-semibold text-[rgb(var(--nx-text-2))] hover:border-[rgb(var(--nx-bad))] hover:text-[rgb(var(--nx-bad))]">Reject</button>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-[rgb(var(--nx-text-2))]">Nothing awaiting review.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="mt-6 text-sm font-semibold text-[rgb(var(--nx-text))]">Recent decisions</h2>
    <div class="mt-3 overflow-x-auto rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] shadow-sm">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[rgb(var(--nx-line))] text-left text-xs uppercase tracking-wide text-[rgb(var(--nx-text-2))]">
                    <th class="px-4 py-3">Group</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">License key</th>
                    <th class="px-4 py-3">When</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recent as $r)
                    <tr class="border-b border-[rgb(var(--nx-line))] {{ $r->licensedInstance ? 'cursor-pointer hover:bg-[rgb(var(--nx-surface-2))]' : '' }}"
                        wire:key="cohurt-recent-{{ $r->id }}" @if ($r->licensedInstance) wire:click="toggleExpand({{ $r->id }})" @endif>
                        <td class="px-4 py-3 text-[rgb(var(--nx-text-2))]">{{ $r->group->name }}</td>
                        <td class="px-4 py-3">
                            @if ($r->status === 'approved')
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold" style="background:rgb(var(--nx-ok));color:#063016">Approved</span>
                            @else
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold" style="background:rgb(var(--nx-bad));color:#3a0909">Rejected</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[rgb(var(--nx-text-2))]">
                            @if ($r->licensedInstance)
                                Issued (ID #{{ $r->licensedInstance->id }}) — {{ $expandedId === $r->id ? 'hide' : 'view' }} details
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[rgb(var(--nx-text-2))]">{{ $r->reviewed_at?->diffForHumans() ?? $r->updated_at?->diffForHumans() }}</td>
                    </tr>
                    @if ($expanded && $expanded->id === $r->id)
                        <tr wire:key="cohurt-recent-{{ $r->id }}-detail" class="border-b border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface-2))]">
                            <td colspan="4" class="px-4 py-4">
                                <p class="text-xs font-semibold text-[rgb(var(--nx-text))]">License</p>
                                <p class="mt-1 font-mono text-xs text-[rgb(var(--nx-text-2))]">{{ $expanded->licensedInstance->license_key }}</p>
                                <p class="mt-1 text-xs text-[rgb(var(--nx-text-2))]">Tier: {{ ucfirst($expanded->licensedInstance->tier) }} · Status: {{ ucfirst($expanded->licensedInstance->status) }} · Product: {{ $expanded->group->product->name }}</p>

                                @if ($expanded->payment)
                                    <p class="mt-3 text-xs font-semibold text-[rgb(var(--nx-text))]">Revenue recognized</p>
                                    <p class="mt-1 text-xs text-[rgb(var(--nx-text-2))]">${{ number_format($expanded->payment->amount_usd, 2) }} · ref {{ $expanded->payment->payment_reference }} · {{ $expanded->payment->created_at->format('M j, Y') }}</p>
                                @endif

                                <p class="mt-3 text-xs font-semibold text-[rgb(var(--nx-text))]">Contribution ledger</p>
                                <table class="mt-1 w-full text-xs">
                                    <thead>
                                        <tr class="text-left text-[rgb(var(--nx-text-2))]"><th class="py-1 pr-4">Contributor</th><th class="py-1 pr-4">Amount</th><th class="py-1 pr-4">Status</th><th class="py-1">Date</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($expanded->group->contributions as $c)
                                            <tr class="text-[rgb(var(--nx-text-2))]">
                                                <td class="py-1 pr-4">{{ $c->user->name }}</td>
                                                <td class="py-1 pr-4">${{ number_format($c->amount_usd, 2) }}</td>
                                                <td class="py-1 pr-4">{{ ucfirst($c->status) }}</td>
                                                <td class="py-1">{{ $c->created_at->format('M j, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-[rgb(var(--nx-text-2))]">No decisions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
