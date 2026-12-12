<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\InvoiceInstallment;
use App\Models\WebhookLog;
use App\Services\Payments\PaymentGatewayInterface;
use App\Services\Platform\PlatformEarningsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Supreme Ideas CRM Phase 4 §3. Mirrors PaymentWebhookController's own
 * verify-before-touch / log / idempotent-on-reference discipline exactly,
 * but settles to App\Services\Platform\PlatformEarningsService (agency
 * revenue) instead of the client's own wallet — crediting the PAYING
 * client's wallet for paying an invoice would make no sense, and the spec's
 * own §3 naming of App\Services\Credits\CreditService is a different real
 * system (NaaraCredits loyalty points, not money) than what it describes;
 * see PROGRESS.md for the full correction.
 */
class InvoiceInstallmentWebhookController extends Controller
{
    private const GATEWAYS = ['flutterwave', 'paystack', 'stripe', 'paypal', 'binance', 'nowpayments', 'cryptomus', 'coinpayments', 'payssion'];

    public function __invoke(Request $request, string $gateway): JsonResponse
    {
        if (! in_array($gateway, self::GATEWAYS, true)) {
            throw new NotFoundHttpException;
        }

        /** @var PaymentGatewayInterface $svc */
        $svc = app("pay.{$gateway}");
        $verified = $svc->verifySignature($request);

        $log = WebhookLog::create([
            'provider' => $gateway,
            'event_type' => ($request->input('event') ?? $request->input('type')).':invoice_installment',
            'payload' => $request->all(),
            'verified' => $verified,
            'processed' => false,
        ]);

        if (! $verified) {
            return response()->json(['ok' => false, 'error' => 'invalid signature'], 401);
        }

        $event = $svc->parseWebhook($request);
        if ($event !== null && $event->isSuccessful()) {
            // The installment itself is the "intent": its amount was fixed
            // at invoice-approval time and its gateway_reference recorded at
            // initiate() — never trust the webhook's own reported amount for
            // what this installment is worth, only that this reference paid.
            $installment = InvoiceInstallment::where('gateway', $gateway)
                ->where('gateway_reference', $event->reference)
                ->where('status', InvoiceInstallment::STATUS_UNPAID)
                ->first();

            if ($installment !== null) {
                $installment->update([
                    'status' => InvoiceInstallment::STATUS_PAID,
                    'paid_at' => now(),
                ]);

                app(PlatformEarningsService::class)->accrue(
                    (float) $installment->amount,
                    'invoice_installment',
                    $event->reference,
                    "Invoice #{$installment->invoice_id} ({$installment->type}) via {$gateway}",
                );

                $invoice = $installment->invoice;
                $invoice->update(['status' => $invoice->allInstallmentsPaid() ? 'paid' : 'partially_paid']);
                if ($invoice->status === 'paid') {
                    $invoice->project()->update(['status' => \App\Models\Project::STATUS_PAID]);
                }
            }
        }

        $log->update(['processed' => true, 'processed_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
