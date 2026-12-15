<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionCharge;
use App\Models\WebhookLog;
use App\Services\Agency\ServicePlanProvisioningService;
use App\Services\Payments\SubscriptionCapableGateway;
use App\Services\Payments\SubscriptionEvent;
use App\Services\Platform\PlatformEarningsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Subscription lifecycle (owner-locked decision: true auto-charge via the
 * gateway's own API). Same verify-before-touch / WebhookLog / settle-to-
 * PlatformEarningsService discipline as every other webhook in this fork,
 * spread across four event types instead of one because a subscription has
 * a real lifecycle (activate once, renew repeatedly, maybe fail, maybe
 * cancel) that a one-time purchase doesn't.
 */
class SubscriptionWebhookController extends Controller
{
    private const GATEWAYS = ['stripe', 'paystack'];

    public function __invoke(Request $request, string $gateway, ServicePlanProvisioningService $provisioning): JsonResponse
    {
        if (! in_array($gateway, self::GATEWAYS, true)) {
            throw new NotFoundHttpException;
        }

        /** @var SubscriptionCapableGateway $svc */
        $svc = app("pay.{$gateway}");
        $verified = $svc->verifySignature($request);

        $log = WebhookLog::create([
            'provider' => $gateway,
            'event_type' => ($request->input('event') ?? $request->input('type')).':subscription',
            'payload' => $request->all(),
            'verified' => $verified,
            'processed' => false,
        ]);

        if (! $verified) {
            return response()->json(['ok' => false, 'error' => 'invalid signature'], 401);
        }

        $event = $svc->parseSubscriptionWebhook($request);
        if ($event !== null) {
            match ($event->type) {
                SubscriptionEvent::ACTIVATED => $this->activate($event, $gateway, $provisioning),
                SubscriptionEvent::RENEWED => $this->renew($event, $gateway),
                SubscriptionEvent::PAYMENT_FAILED => $this->failPayment($event, $gateway),
                SubscriptionEvent::CANCELED => $this->cancel($event, $gateway),
                default => null,
            };
        }

        $log->update(['processed' => true, 'processed_at' => now()]);

        return response()->json(['ok' => true]);
    }

    private function activate(SubscriptionEvent $event, string $gateway, ServicePlanProvisioningService $provisioning): void
    {
        $subscription = Subscription::where('gateway', $gateway)
            ->where('gateway_reference', $event->reference)
            ->where('status', Subscription::STATUS_INCOMPLETE)
            ->first();

        if ($subscription === null) {
            return; // already activated (idempotent replay) or an event we have no pending row for
        }

        $subscription->update([
            'status' => Subscription::STATUS_ACTIVE,
            'gateway_subscription_id' => $event->gatewaySubscriptionId ?: $subscription->gateway_subscription_id,
            'gateway_customer_id' => $event->gatewayCustomerId ?: $subscription->gateway_customer_id,
            'current_period_end' => $event->currentPeriodEnd,
        ]);

        $project = $provisioning->provisionFor($subscription->user, $subscription->servicePlan);
        $subscription->update(['workspace_id' => $project->workspace_id, 'project_id' => $project->id]);

        if ($event->amount > 0) {
            SubscriptionCharge::create([
                'subscription_id' => $subscription->id,
                'amount' => $event->amount,
                'currency' => $event->currency,
                'gateway_reference' => $event->reference,
                'status' => SubscriptionCharge::STATUS_PAID,
                'charged_at' => now(),
            ]);

            app(PlatformEarningsService::class)->accrue(
                $event->amount,
                'subscription_activation',
                "sub-activate-{$gateway}-{$event->reference}",
                "Subscription #{$subscription->id} activation via {$gateway}",
            );
        }
    }

    /**
     * subscription.create (Paystack) arrives separately from the
     * reference-bearing charge.success and only carries the gateway's own
     * subscription id/customer id, no reference — find the row by
     * whichever identifier the event actually gave us.
     */
    private function findActiveOrIncomplete(SubscriptionEvent $event, string $gateway): ?Subscription
    {
        $query = Subscription::where('gateway', $gateway);

        if ($event->gatewaySubscriptionId) {
            $query->where('gateway_subscription_id', $event->gatewaySubscriptionId);
        } elseif ($event->gatewayCustomerId) {
            $query->where('gateway_customer_id', $event->gatewayCustomerId);
        } else {
            return null;
        }

        return $query->first();
    }

    private function renew(SubscriptionEvent $event, string $gateway): void
    {
        $subscription = $this->findActiveOrIncomplete($event, $gateway);
        if ($subscription === null) {
            return;
        }

        // Idempotent on period end: a given billing cycle renews exactly
        // once, so a replayed webhook for the same cycle is a safe no-op
        // rather than a double accrual.
        if ($event->currentPeriodEnd !== null
            && $subscription->charges()->where('charged_at', $event->currentPeriodEnd)->exists()) {
            return;
        }

        $subscription->update([
            'status' => Subscription::STATUS_ACTIVE,
            'current_period_end' => $event->currentPeriodEnd ?? $subscription->current_period_end,
        ]);

        if ($event->gatewayCancelToken) {
            $subscription->update(['gateway_cancel_token' => $event->gatewayCancelToken]);
        }

        SubscriptionCharge::create([
            'subscription_id' => $subscription->id,
            'amount' => $event->amount,
            'currency' => $event->currency,
            'status' => SubscriptionCharge::STATUS_PAID,
            'charged_at' => $event->currentPeriodEnd ?? now(),
        ]);

        app(PlatformEarningsService::class)->accrue(
            $event->amount,
            'subscription_renewal',
            "sub-renew-{$subscription->id}-".($event->currentPeriodEnd?->format('Y-m-d') ?? now()->format('Y-m-d-His')),
            "Subscription #{$subscription->id} renewal via {$gateway}",
        );
    }

    private function failPayment(SubscriptionEvent $event, string $gateway): void
    {
        $subscription = $this->findActiveOrIncomplete($event, $gateway);
        if ($subscription === null) {
            return;
        }

        $subscription->update(['status' => Subscription::STATUS_PAST_DUE]);

        SubscriptionCharge::create([
            'subscription_id' => $subscription->id,
            'amount' => $event->amount,
            'currency' => $event->currency,
            'status' => SubscriptionCharge::STATUS_FAILED,
            'charged_at' => now(),
        ]);
    }

    private function cancel(SubscriptionEvent $event, string $gateway): void
    {
        $subscription = $this->findActiveOrIncomplete($event, $gateway);
        if ($subscription === null) {
            return;
        }

        $subscription->update([
            'status' => Subscription::STATUS_CANCELED,
            'canceled_at' => now(),
            'gateway_cancel_token' => $event->gatewayCancelToken ?: $subscription->gateway_cancel_token,
        ]);
    }
}
