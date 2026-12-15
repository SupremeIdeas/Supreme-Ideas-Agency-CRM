<?php

namespace App\Services\Payments;

use App\Models\ServicePlan;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * A gateway that can run true auto-charge recurring billing through its own
 * subscription API (owner-locked decision, 2026-12-15: auto-charge on a
 * saved card, not manual renewal invoices). Only Stripe and Paystack
 * implement this — the other 7 PaymentGatewayInterface rails (crypto, PayPal,
 * Flutterwave...) stay one-time-charge only; lane rule: never fall back from
 * a subscription-capable gateway to one that isn't.
 */
interface SubscriptionCapableGateway
{
    /**
     * Start a subscription checkout for the given plan. Returns the gateway
     * reference (Subscription::gateway_reference, matched on the first
     * webhook event) and the redirect URL the client is sent to.
     *
     * @return array{reference: string, redirect_url: string}
     */
    public function createSubscriptionCheckout(User $user, ServicePlan $plan, array $meta = []): array;

    /** Parse a (verified) subscription-lifecycle webhook into a normalised event. */
    public function parseSubscriptionWebhook(Request $request): ?SubscriptionEvent;

    /**
     * Cancel an active subscription on the gateway side (immediately or at
     * period end). `$context` carries gateway-specific extras a cancel may
     * need (Paystack's /subscription/disable requires the subscription's
     * own `email_token` alongside its code — pass it as
     * $context['email_token']; Stripe ignores $context entirely).
     */
    public function cancelSubscription(string $gatewaySubscriptionId, bool $atPeriodEnd = true, array $context = []): bool;
}
