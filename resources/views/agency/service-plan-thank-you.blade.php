<x-layouts.customer>
<x-nx.page>
    <div class="ns-card ns-ring" style="margin-top:20px;max-width:560px;margin-left:auto;margin-right:auto;text-align:center;padding:32px 24px">
        @if ($purchase->status === 'paid')
            <h1 class="ns-h1">You're all set</h1>
            <p class="ns-sub" style="margin-top:8px">
                Your payment for <b>{{ $purchase->servicePlan->name }}</b>
                @if ($purchase->kind === 'deposit') (deposit) @elseif ($purchase->kind === 'completion') (final payment) @endif
                has been received.
            </p>

            @if ($purchase->workspace_id)
                <a href="{{ route('agency.tracker', $purchase->workspace_id) }}" class="nx-btn nx-btn-primary" style="margin-top:20px;display:inline-flex">
                    Go to your project
                </a>
            @endif
        @else
            <h1 class="ns-h1">Payment processing</h1>
            <p class="ns-sub" style="margin-top:8px">
                We're confirming your payment for <b>{{ $purchase->servicePlan->name }}</b> now — this page will
                update automatically once it's through. If you were charged and this doesn't update within a few
                minutes, contact support with reference <code>{{ $purchase->gateway_reference }}</code>.
            </p>
        @endif
    </div>
</x-nx.page>
</x-layouts.customer>
