<?php

namespace App\Http\Controllers;

use App\Models\ServicePlan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\Payments\SubscriptionCapableGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Checkout entry for a 'subscription' ServicePlan (owner-locked decision,
 * 2026-12-15: true auto-charge recurring billing, not manual renewal
 * invoices) — Stripe + Paystack only, the two gateways that implement
 * SubscriptionCapableGateway (lane rule: never fall back to a gateway that
 * can't actually run a subscription).
 */
class SubscriptionPurchaseController extends Controller
{
    private const GATEWAYS = ['stripe', 'paystack'];

    public function checkout(Request $request, ServicePlan $plan, string $gateway): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless(in_array($gateway, self::GATEWAYS, true), 404);
        abort_unless($plan->active && $plan->billing_type === ServicePlan::BILLING_SUBSCRIPTION, 404);

        $active = Subscription::where('user_id', $user->id)
            ->where('service_plan_id', $plan->id)
            ->where('status', Subscription::STATUS_ACTIVE)
            ->first();

        if ($active !== null) {
            return redirect()->route('agency.subscriptions.thank-you', $active);
        }

        // Created with a real id BEFORE the gateway call, so success_url
        // (built from it) is a real reachable URL rather than a placeholder
        // patched in afterwards — the hosted checkout page's own URL has no
        // relation to the success_url string we hand the gateway, so there
        // is nothing to retroactively edit once createSubscriptionCheckout
        // returns.
        $subscription = Subscription::firstOrCreate(
            ['user_id' => $user->id, 'service_plan_id' => $plan->id, 'status' => Subscription::STATUS_INCOMPLETE],
            ['gateway' => $gateway],
        );

        /** @var SubscriptionCapableGateway $svc */
        $svc = app("pay.{$gateway}");

        $result = $svc->createSubscriptionCheckout($user, $plan, [
            'success_url' => route('agency.subscriptions.thank-you', $subscription),
            'cancel_url' => url()->previous() ?: route('home'),
            'callback_url' => route('agency.subscriptions.thank-you', $subscription),
        ]);

        $subscription->update(['gateway' => $gateway, 'gateway_reference' => $result['reference']]);

        return redirect()->away($result['redirect_url']);
    }

    public function thankYou(Subscription $subscription): \Illuminate\View\View
    {
        abort_unless($subscription->user_id === Auth::id(), 403);

        return view('agency.subscription-thank-you', ['subscription' => $subscription->fresh(['servicePlan', 'project'])]);
    }
}
