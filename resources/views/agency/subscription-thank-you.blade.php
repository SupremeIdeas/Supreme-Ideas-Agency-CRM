<x-layouts.customer>
<x-nx.page>
    <div class="ns-card ns-ring" style="margin-top:20px;max-width:560px;margin-left:auto;margin-right:auto;text-align:center;padding:32px 24px">
        @if ($subscription->status === 'active')
            <h1 class="ns-h1">You're subscribed</h1>
            <p class="ns-sub" style="margin-top:8px">
                Your <b>{{ $subscription->servicePlan->name }}</b> subscription is active. You'll be billed
                automatically each {{ $subscription->servicePlan->interval }} until you cancel.
            </p>

            @if ($subscription->workspace_id)
                <a href="{{ route('agency.tracker', $subscription->workspace_id) }}" class="nx-btn nx-btn-primary" style="margin-top:20px;display:inline-flex">
                    Go to your project
                </a>
            @endif
        @else
            <h1 class="ns-h1">Setting up your subscription</h1>
            <p class="ns-sub" style="margin-top:8px">
                We're confirming your <b>{{ $subscription->servicePlan->name }}</b> subscription now — this page
                will update automatically once it's active. If this doesn't update within a few minutes, contact
                support with reference <code>{{ $subscription->gateway_reference }}</code>.
            </p>
        @endif
    </div>
</x-nx.page>
</x-layouts.customer>
