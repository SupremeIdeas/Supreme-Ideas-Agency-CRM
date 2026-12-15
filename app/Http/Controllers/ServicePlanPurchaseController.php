<?php

namespace App\Http\Controllers;

use App\Models\ServicePlan;
use App\Models\ServicePurchase;
use App\Models\User;
use App\Services\Payments\PaymentGatewayInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Checkout entry for a one_time ServicePlan — Paystack + Stripe only
 * (owner-locked gateway choice, 2026-12-15). Mirrors
 * InvoiceInstallmentPaymentController's shape (record the gateway reference
 * BEFORE redirecting, so the webhook looks the purchase up by it rather than
 * trusting anything the webhook payload itself claims) but for a direct
 * client checkout rather than a staff-drafted invoice — there's no
 * approval step preceding this one.
 */
class ServicePlanPurchaseController extends Controller
{
    private const GATEWAYS = ['stripe', 'paystack'];

    public function checkout(Request $request, ServicePlan $plan, string $gateway): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless(in_array($gateway, self::GATEWAYS, true), 404);
        abort_unless($plan->active && $plan->billing_type === ServicePlan::BILLING_ONE_TIME, 404);

        $purchase = $this->nextUnpaidPurchase($user, $plan, $gateway);

        /** @var PaymentGatewayInterface $svc */
        $svc = app("pay.{$gateway}");

        $result = $svc->initialize($user, (float) $purchase->amount, $purchase->currency, [
            'success_url' => route('agency.service-plans.thank-you', $purchase),
            'cancel_url' => url()->previous() ?: route('home'),
            'callback_url' => route('agency.service-plans.thank-you', $purchase),
        ]);

        $purchase->update(['gateway' => $gateway, 'gateway_reference' => $result['reference']]);

        return redirect()->away($result['redirect_url']);
    }

    public function thankYou(ServicePurchase $purchase): \Illuminate\View\View
    {
        abort_unless($purchase->user_id === Auth::id(), 403);

        return view('agency.service-plan-thank-you', ['purchase' => $purchase->fresh(['servicePlan', 'project'])]);
    }

    /**
     * Reuses an existing not-yet-paid row for this user+plan (an abandoned
     * checkout retried, possibly on a different gateway) instead of piling
     * up duplicate pending purchases. A deposit-split plan creates both
     * installment rows up front, same shape as Invoice::markSentAndSplit(),
     * and this always returns the deposit one first — the completion row is
     * only ever paid once the deposit one already shows STATUS_PAID.
     */
    private function nextUnpaidPurchase(User $user, ServicePlan $plan, string $gateway): ServicePurchase
    {
        $existing = ServicePurchase::where('user_id', $user->id)
            ->where('service_plan_id', $plan->id)
            ->where('status', '!=', ServicePurchase::STATUS_PAID)
            ->orderBy('id')
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        if ($plan->deposit_percent) {
            $deposit = ServicePurchase::create([
                'user_id' => $user->id,
                'service_plan_id' => $plan->id,
                'amount' => $plan->depositAmount(),
                'currency' => $plan->currency,
                'kind' => ServicePurchase::KIND_DEPOSIT,
                'gateway' => $gateway,
                'status' => ServicePurchase::STATUS_PENDING,
            ]);

            ServicePurchase::create([
                'user_id' => $user->id,
                'service_plan_id' => $plan->id,
                'amount' => $plan->completionAmount(),
                'currency' => $plan->currency,
                'kind' => ServicePurchase::KIND_COMPLETION,
                'parent_purchase_id' => $deposit->id,
                'gateway' => $gateway,
                'status' => ServicePurchase::STATUS_PENDING,
            ]);

            return $deposit;
        }

        return ServicePurchase::create([
            'user_id' => $user->id,
            'service_plan_id' => $plan->id,
            'amount' => $plan->price,
            'currency' => $plan->currency,
            'kind' => ServicePurchase::KIND_FULL,
            'gateway' => $gateway,
            'status' => ServicePurchase::STATUS_PENDING,
        ]);
    }
}
