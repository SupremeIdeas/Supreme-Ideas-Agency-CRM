<?php

namespace App\Services\Payments;

use App\Models\ServicePlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Paystack (blueprint Section 14.2). Amounts are in minor units (kobo/cents)
 * on the wire; normalised to major units here. Webhook signature is
 * HMAC-SHA512 of the raw body with the secret key (header x-paystack-signature).
 */
class PaystackGateway implements DisputeAwareGateway, PaymentGatewayInterface, RefundableGateway, SubscriptionCapableGateway
{
    /** ServicePlan::interval -> Paystack plan interval. */
    private const INTERVAL_MAP = [
        'monthly' => 'monthly',
        'quarterly' => 'quarterly',
        'yearly' => 'annually',
    ];
    public function name(): string
    {
        return 'paystack';
    }

    /**
     * Refund a settled charge (BUILD-2 §7.1). Paystack's POST /refund takes the
     * original transaction reference; an amount (in kobo) makes it partial, else
     * it's a full refund. Bounded timeout like every provider call. Returns the
     * provider refund id on success, a safe error otherwise — the caller only
     * reverses the wallet ledger when this is ok.
     */
    public function refund(string $reference, float $amount, string $currency, array $context = []): RefundResult
    {
        $secret = (string) config('services.paystack.secret_key');
        if ($secret === '') {
            return RefundResult::fail('Paystack is not configured.');
        }

        try {
            $res = Http::withToken($secret)->acceptJson()
                ->timeout(15)->connectTimeout(3)
                ->post(rtrim((string) config('services.paystack.base_url'), '/').'/refund', [
                    'transaction' => $reference,
                    'amount' => (int) round($amount * 100), // kobo
                ]);
        } catch (\Throwable $e) {
            return RefundResult::fail('Could not reach Paystack to refund.');
        }

        if (! $res->successful() || data_get($res->json(), 'status') !== true) {
            return RefundResult::fail((string) (data_get($res->json(), 'message') ?: 'Paystack refused the refund.'));
        }

        return RefundResult::ok((string) data_get($res->json(), 'data.id'));
    }

    public function initialize(User $user, float $amount, string $currency, array $meta = []): array
    {
        $reference = 'NAARA-'.Str::uuid();

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->acceptJson()
            ->post(rtrim(config('services.paystack.base_url'), '/').'/transaction/initialize', [
                'email' => $user->email,
                'amount' => (int) round($amount * 100), // kobo
                'currency' => strtoupper($currency),
                'reference' => $reference,
                'metadata' => ['user_id' => $user->id] + $meta,
            ] + (isset($meta['callback_url']) ? ['callback_url' => (string) $meta['callback_url']] : []))->throw()->json();

        return [
            'reference' => $reference,
            'redirect_url' => (string) data_get($response, 'data.authorization_url', ''),
        ];
    }

    public function verifySignature(Request $request): bool
    {
        $signature = $request->header('x-paystack-signature');
        $secret = (string) config('services.paystack.secret_key');

        // An empty secret must never validate: hash_hmac(..., '') is computable
        // by anyone (the key is "known" to be blank), so without this guard an
        // unconfigured Paystack could have forged webhooks accepted and credit
        // an attacker's own wallet for free.
        if (! is_string($signature) || $secret === '') {
            return false;
        }

        $expected = hash_hmac('sha512', $request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Dispute/chargeback events (BUILD-2 §7.2). Paystack sends
     * charge.dispute.create when one is logged and charge.dispute.resolve on
     * resolution — data.resolution "merchant-accepted" (or a refund_amount)
     * means we lost, otherwise we kept the money. Returns null for anything
     * else (e.g. charge.dispute.remind) so the normal path is untouched.
     */
    public function parseDispute(Request $request): ?DisputeEvent
    {
        $event = (string) $request->input('event');
        if (! in_array($event, ['charge.dispute.create', 'charge.dispute.resolve'], true)) {
            return null;
        }

        $data = $request->input('data', []);
        $status = DisputeEvent::OPEN;
        if ($event === 'charge.dispute.resolve') {
            $lost = data_get($data, 'resolution') === 'merchant-accepted'
                || (float) data_get($data, 'refund_amount', 0) > 0;
            $status = $lost ? DisputeEvent::LOST : DisputeEvent::WON;
        }

        // The disputed amount is in kobo on the transaction (fallback refund_amount).
        $amount = (float) (data_get($data, 'transaction.amount') ?? data_get($data, 'refund_amount', 0)) / 100;

        return new DisputeEvent(
            gateway: $this->name(),
            providerDisputeId: (string) data_get($data, 'id', ''),
            reference: (string) (data_get($data, 'transaction.reference') ?? data_get($data, 'transaction_reference') ?? ''),
            amount: $amount,
            currency: strtoupper((string) (data_get($data, 'transaction.currency') ?? 'NGN')),
            status: $status,
            raw: $request->all(),
        );
    }

    public function parseWebhook(Request $request): ?PaymentEvent
    {
        $data = $request->input('data', []);
        $success = ($request->input('event') === 'charge.success')
            && (data_get($data, 'status') === 'success');

        return new PaymentEvent(
            gateway: $this->name(),
            reference: (string) data_get($data, 'reference', ''),
            userId: ($uid = data_get($data, 'metadata.user_id')) !== null ? (int) $uid : null,
            amount: (float) data_get($data, 'amount', 0) / 100, // kobo -> major
            currency: strtoupper((string) data_get($data, 'currency', 'NGN')),
            status: $success ? 'success' : 'failed',
            raw: $request->all(),
        );
    }

    public function createSubscriptionCheckout(User $user, ServicePlan $plan, array $meta = []): array
    {
        $reference = 'NAARA-SUB-'.Str::uuid();
        $planCode = $this->resolvePlanCode($plan);

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->acceptJson()
            ->post(rtrim(config('services.paystack.base_url'), '/').'/transaction/initialize', [
                'email' => $user->email,
                'amount' => (int) round((float) $plan->price * 100), // kobo
                'currency' => strtoupper($plan->currency),
                'reference' => $reference,
                'plan' => $planCode,
                'metadata' => ['user_id' => $user->id, 'service_plan_id' => $plan->id],
            ] + (isset($meta['callback_url']) ? ['callback_url' => (string) $meta['callback_url']] : []))->throw()->json();

        return [
            'reference' => $reference,
            'redirect_url' => (string) data_get($response, 'data.authorization_url', ''),
        ];
    }

    /**
     * Paystack has no "find plan by criteria" endpoint, so the plan_code for
     * a given ServicePlan/price/interval is created once via POST /plan and
     * cached forever (a price change on the plan creates a new cached code
     * under its own key rather than mutating a plan other subscribers are
     * already tied to — Paystack plan amounts aren't meant to be edited
     * retroactively for existing subscribers anyway).
     */
    private function resolvePlanCode(ServicePlan $plan): string
    {
        $amount = (int) round((float) $plan->price * 100);
        $cacheKey = "paystack:plan-code:{$plan->id}:{$amount}:{$plan->interval}";

        return Cache::rememberForever($cacheKey, function () use ($plan, $amount) {
            $response = Http::withToken(config('services.paystack.secret_key'))
                ->acceptJson()
                ->post(rtrim(config('services.paystack.base_url'), '/').'/plan', [
                    'name' => $plan->name." (plan #{$plan->id})",
                    'amount' => $amount,
                    'interval' => self::INTERVAL_MAP[$plan->interval] ?? 'monthly',
                    'currency' => strtoupper($plan->currency),
                ])->throw()->json();

            return (string) data_get($response, 'data.plan_code', '');
        });
    }

    /**
     * Paystack's subscription lifecycle is spread across several webhook
     * events, unlike Stripe's tidier set — verified against real sandbox
     * traffic in the end-to-end pass, not just the docs:
     *   - charge.success (with `data.plan` present) carries OUR OWN checkout
     *     reference, so it's the only reliable ACTIVATED signal.
     *   - invoice.update with data.status success/failed is Paystack's own
     *     renewal-attempt record, citing `data.subscription.subscription_code`
     *     directly — used for RENEWED/PAYMENT_FAILED instead of the plainer
     *     but subscription-code-less charge.success.
     *   - subscription.disable is the cancellation event.
     */
    public function parseSubscriptionWebhook(Request $request): ?SubscriptionEvent
    {
        $event = (string) $request->input('event');
        $data = $request->input('data', []);

        if ($event === 'charge.success' && data_get($data, 'plan.plan_code') !== null) {
            return new SubscriptionEvent(
                gateway: $this->name(),
                type: SubscriptionEvent::ACTIVATED,
                reference: (string) data_get($data, 'reference'),
                gatewaySubscriptionId: null, // not known until subscription.create/invoice.update arrives
                gatewayCustomerId: (string) data_get($data, 'customer.customer_code'),
                amount: (float) data_get($data, 'amount', 0) / 100,
                currency: strtoupper((string) data_get($data, 'currency', 'NGN')),
                currentPeriodEnd: null,
                raw: $request->all(),
            );
        }

        if ($event === 'invoice.update') {
            $status = data_get($data, 'status');
            $nextPayment = data_get($data, 'subscription.next_payment_date');

            return new SubscriptionEvent(
                gateway: $this->name(),
                type: $status === 'success' ? SubscriptionEvent::RENEWED : SubscriptionEvent::PAYMENT_FAILED,
                reference: null,
                gatewaySubscriptionId: (string) data_get($data, 'subscription.subscription_code'),
                gatewayCustomerId: (string) data_get($data, 'customer.customer_code'),
                amount: (float) data_get($data, 'amount', 0) / 100,
                currency: strtoupper((string) data_get($data, 'currency', 'NGN')),
                currentPeriodEnd: is_string($nextPayment) ? new \DateTimeImmutable($nextPayment) : null,
                raw: $request->all(),
                gatewayCancelToken: (string) data_get($data, 'subscription.email_token'),
            );
        }

        if ($event === 'subscription.disable') {
            return new SubscriptionEvent(
                gateway: $this->name(),
                type: SubscriptionEvent::CANCELED,
                reference: null,
                gatewaySubscriptionId: (string) data_get($data, 'subscription_code'),
                gatewayCustomerId: (string) data_get($data, 'customer.customer_code'),
                amount: 0.0,
                currency: 'NGN',
                currentPeriodEnd: null,
                raw: $request->all(),
                gatewayCancelToken: (string) data_get($data, 'email_token'),
            );
        }

        return null;
    }

    /**
     * Paystack's /subscription/disable needs the subscription's own
     * email_token alongside its code — not the code twice. The caller must
     * pass it as $context['email_token'] (captured off an earlier
     * subscription.disable/invoice.update webhook and persisted on the
     * Subscription row); without it this safely fails rather than guessing.
     */
    public function cancelSubscription(string $gatewaySubscriptionId, bool $atPeriodEnd = true, array $context = []): bool
    {
        $secret = (string) config('services.paystack.secret_key');
        $emailToken = (string) ($context['email_token'] ?? '');
        if ($secret === '' || $gatewaySubscriptionId === '' || $emailToken === '') {
            return false;
        }

        try {
            $res = Http::withToken($secret)->acceptJson()->timeout(15)->connectTimeout(3)
                ->post(rtrim((string) config('services.paystack.base_url'), '/').'/subscription/disable', [
                    'code' => $gatewaySubscriptionId,
                    'token' => $emailToken,
                ]);
        } catch (\Throwable) {
            return false;
        }

        return $res->successful() && data_get($res->json(), 'status') === true;
    }
}
