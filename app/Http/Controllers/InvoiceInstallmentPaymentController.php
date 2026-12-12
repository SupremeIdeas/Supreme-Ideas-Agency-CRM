<?php

namespace App\Http\Controllers;

use App\Models\InvoiceInstallment;
use App\Services\Payments\PaymentGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Supreme Ideas CRM Phase 4 §3 (docs/blueprint/SupremeIdeasCRM_Phase4_InvoicingPaymentsHandoff.md).
 * Routed through the same App\Services\Payments\PaymentGatewayInterface
 * every other gateway integration in this fork already uses — a separate
 * controller/webhook pair from the existing wallet top-up flow
 * (PaymentWebhookController), not a modification of it: that controller is
 * hard-wired to "credit the paying user's own wallet" (TopUpIntent,
 * CreditWalletJob), which is the wrong outcome for an invoice payment (the
 * agency earns the money, the paying client's own wallet balance has
 * nothing to do with it) and is live, working, money-critical code this
 * phase has no reason to risk.
 */
class InvoiceInstallmentPaymentController extends Controller
{
    public function initiate(Request $request, InvoiceInstallment $installment, string $gateway): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 403);
        abort_unless($installment->invoice->project->workspace->client_id === $user->id, 403);
        abort_if($installment->status === InvoiceInstallment::STATUS_PAID, 409);

        /** @var PaymentGatewayInterface $svc */
        $svc = app("pay.{$gateway}");

        $result = $svc->initialize($user, (float) $installment->amount, $installment->invoice->currency, [
            'invoice_installment_id' => $installment->id,
        ]);

        // The reference is recorded NOW, before the gateway redirect, so the
        // webhook can look this exact installment up by it rather than
        // trusting anything the webhook payload itself claims about amount
        // or purpose (money-safety rule: never trust the gateway's reported
        // figure over what was locked at initiation).
        $installment->update(['gateway' => $gateway, 'gateway_reference' => $result['reference']]);

        return response()->json($result);
    }
}
