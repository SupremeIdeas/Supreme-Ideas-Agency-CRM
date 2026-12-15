<?php

namespace App\Livewire\Admin;

use App\Models\ServicePurchase;
use App\Models\Subscription;
use App\Services\Payments\SubscriptionCapableGateway;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Admin → Purchases & Subscriptions (owner request, 2026-12-15). Read-only
 * visibility into every ServicePlan sale plus a cancel action for an active
 * Subscription, routed through the same SubscriptionCapableGateway the
 * checkout flow uses — never a direct DB status flip, since the gateway
 * must actually stop billing the client's card.
 */
#[Layout('components.layouts.admin')]
class ServicePurchasesManager extends Component
{
    public string $tab = 'purchases';

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function cancelSubscription(int $id): void
    {
        $this->requireAdmin();

        $subscription = Subscription::findOrFail($id);
        if (! $subscription->isActive() || ! $subscription->gateway_subscription_id) {
            return;
        }

        /** @var SubscriptionCapableGateway $svc */
        $svc = app("pay.{$subscription->gateway}");
        $ok = $svc->cancelSubscription($subscription->gateway_subscription_id, true, [
            'email_token' => $subscription->gateway_cancel_token,
        ]);

        if ($ok) {
            $subscription->update(['cancel_at_period_end' => true]);
            $this->dispatch('nx-toast', type: 'success', message: 'Subscription will cancel at the end of the current period.');
        } else {
            $this->dispatch('nx-toast', type: 'error', message: 'Could not reach the gateway to cancel this subscription.');
        }
    }

    public function render()
    {
        return view('livewire.admin.service-purchases-manager', [
            'purchases' => ServicePurchase::with(['user', 'servicePlan.agencyService'])
                ->latest()->limit(100)->get(),
            'subscriptions' => Subscription::with(['user', 'servicePlan.agencyService'])
                ->latest()->limit(100)->get(),
        ]);
    }
}
