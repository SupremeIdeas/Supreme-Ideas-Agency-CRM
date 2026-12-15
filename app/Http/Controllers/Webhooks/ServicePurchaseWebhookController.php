<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\ServicePurchase;
use App\Models\WebhookLog;
use App\Services\Agency\ServicePlanProvisioningService;
use App\Services\Payments\PaymentGatewayInterface;
use App\Services\Platform\PlatformEarningsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Mirrors InvoiceInstallmentWebhookController exactly (verify-before-touch,
 * WebhookLog, idempotent on reference, settle to PlatformEarningsService —
 * agency revenue, not the paying client's own wallet) but for a direct
 * ServicePlan checkout rather than a staff-drafted invoice. The first
 * successful payment on a purchase (full, or the deposit half of a split)
 * is what provisions the client's Workspace+Project; a completion payment
 * just marks itself paid against the project that already exists.
 */
class ServicePurchaseWebhookController extends Controller
{
    private const GATEWAYS = ['stripe', 'paystack'];

    public function __invoke(Request $request, string $gateway, ServicePlanProvisioningService $provisioning): JsonResponse
    {
        if (! in_array($gateway, self::GATEWAYS, true)) {
            throw new NotFoundHttpException;
        }

        /** @var PaymentGatewayInterface $svc */
        $svc = app("pay.{$gateway}");
        $verified = $svc->verifySignature($request);

        $log = WebhookLog::create([
            'provider' => $gateway,
            'event_type' => ($request->input('event') ?? $request->input('type')).':service_purchase',
            'payload' => $request->all(),
            'verified' => $verified,
            'processed' => false,
        ]);

        if (! $verified) {
            return response()->json(['ok' => false, 'error' => 'invalid signature'], 401);
        }

        $event = $svc->parseWebhook($request);
        if ($event !== null && $event->isSuccessful()) {
            $purchase = ServicePurchase::where('gateway', $gateway)
                ->where('gateway_reference', $event->reference)
                ->where('status', ServicePurchase::STATUS_PENDING)
                ->first();

            if ($purchase !== null) {
                $purchase->update(['status' => ServicePurchase::STATUS_PAID, 'paid_at' => now()]);

                app(PlatformEarningsService::class)->accrue(
                    (float) $purchase->amount,
                    'service_purchase',
                    $event->reference,
                    "Service plan #{$purchase->service_plan_id} ({$purchase->kind}) via {$gateway}",
                );

                $plan = $purchase->servicePlan;

                if ($purchase->kind !== ServicePurchase::KIND_COMPLETION) {
                    $project = $provisioning->provisionFor($purchase->user, $plan);
                    $purchase->update(['workspace_id' => $project->workspace_id, 'project_id' => $project->id]);

                    // The sibling completion row (if this was the deposit half)
                    // tracks the same project, so its own thank-you page and
                    // any future admin view can show it too.
                    ServicePurchase::where('parent_purchase_id', $purchase->id)
                        ->update(['workspace_id' => $project->workspace_id, 'project_id' => $project->id]);
                }
            }
        }

        $log->update(['processed' => true, 'processed_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
