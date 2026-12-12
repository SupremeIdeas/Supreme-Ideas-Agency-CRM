{{-- Supreme Ideas CRM Phase 4 §2 — AI-drafted invoices wait here,
     invisible to the client, until a CEO/staff approve() click. --}}
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-[rgb(var(--nx-text))]">Invoices awaiting approval</h1>
        <p class="text-sm text-[rgb(var(--nx-text-2))]">AI-drafted. Nothing here has been sent to a client — review the amount before approving.</p>
    </div>

    @forelse ($pending as $invoice)
        <div wire:key="inv-{{ $invoice->id }}" class="mb-3 flex items-center justify-between rounded-xl border border-[rgb(var(--nx-line))] px-4 py-3">
            <div>
                <b class="text-[rgb(var(--nx-text))]">{{ $invoice->project->title }}</b>
                <p class="text-sm text-[rgb(var(--nx-text-2))]">{{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }} · {{ $invoice->split_type === 'fifty_fifty' ? '50% deposit / 50% on completion' : 'full payment' }}</p>
            </div>
            <button type="button" wire:click="approve({{ $invoice->id }})" wire:loading.attr="disabled" wire:target="approve({{ $invoice->id }})" class="rounded-full bg-[rgb(var(--nx-cta-b))] px-4 py-2 text-sm font-semibold text-white">
                <span wire:loading.remove wire:target="approve({{ $invoice->id }})">Approve &amp; send</span>
                <span wire:loading wire:target="approve({{ $invoice->id }})">Sending…</span>
            </button>
        </div>
    @empty
        <p class="text-sm text-[rgb(var(--nx-text-2))]">Nothing waiting on you.</p>
    @endforelse

    <h2 class="mb-2 mt-8 text-sm font-semibold text-[rgb(var(--nx-text))]">Recent invoices</h2>
    @forelse ($sent as $invoice)
        <div wire:key="sent-{{ $invoice->id }}" class="mb-2 flex items-center justify-between rounded-xl border border-[rgb(var(--nx-line))] px-4 py-3 text-sm">
            <div>
                <b class="text-[rgb(var(--nx-text))]">{{ $invoice->project->title }}</b>
                <span class="ml-2 text-[rgb(var(--nx-text-2))]">{{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }}</span>
            </div>
            <span class="rounded-full bg-[rgb(var(--nx-surface-3))] px-2.5 py-0.5 text-xs font-semibold uppercase text-[rgb(var(--nx-text-2))]">{{ str_replace('_', ' ', $invoice->status) }}</span>
        </div>
    @empty
    @endforelse
</div>
