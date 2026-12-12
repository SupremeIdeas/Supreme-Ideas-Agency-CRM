<?php

namespace App\Livewire\Admin;

use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Supreme Ideas CRM Phase 4 §2 (docs/blueprint/SupremeIdeasCRM_Phase4_InvoicingPaymentsHandoff.md).
 * The CEO/staff-only approval screen for AI-drafted invoices. approve() is
 * the ONLY call site anywhere in the app for Invoice::markSentAndSplit() —
 * confirmed by reading every reference to that method.
 */
#[Layout('components.layouts.admin')]
class InvoiceApproval extends Component
{
    public function mount(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin', 'staff']), 403);
    }

    public function approve(int $invoiceId): void
    {
        $invoice = Invoice::find($invoiceId);
        if ($invoice === null) {
            return;
        }

        $invoice->markSentAndSplit(Auth::user());
    }

    public function render()
    {
        return view('livewire.admin.invoice-approval', [
            'pending' => Invoice::with('project')->where('status', Invoice::STATUS_PENDING_APPROVAL)->latest()->get(),
            'sent' => Invoice::with(['project', 'installments'])->where('status', '!=', Invoice::STATUS_PENDING_APPROVAL)->latest()->limit(20)->get(),
        ]);
    }
}
