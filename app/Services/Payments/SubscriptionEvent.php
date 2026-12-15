<?php

namespace App\Services\Payments;

/**
 * Normalised subscription-lifecycle webhook event, produced only after the
 * gateway's signature check has passed. `reference` is OUR checkout
 * reference (Subscription::gateway_reference) — the only thing guaranteed
 * present on the very first event, before the gateway's own subscription id
 * exists to match on; later events carry gatewaySubscriptionId instead and
 * `reference` is null.
 */
class SubscriptionEvent
{
    public const ACTIVATED = 'activated';

    public const RENEWED = 'renewed';

    public const PAYMENT_FAILED = 'payment_failed';

    public const CANCELED = 'canceled';

    public function __construct(
        public readonly string $gateway,
        public readonly string $type,
        public readonly ?string $reference,
        public readonly ?string $gatewaySubscriptionId,
        public readonly ?string $gatewayCustomerId,
        public readonly float $amount,
        public readonly string $currency,
        public readonly ?\DateTimeInterface $currentPeriodEnd,
        public readonly array $raw = [],
        // Paystack-only: the `email_token` its own /subscription/disable
        // endpoint requires alongside the subscription code — null on every
        // other gateway, which cancels by id alone.
        public readonly ?string $gatewayCancelToken = null,
    ) {}
}
