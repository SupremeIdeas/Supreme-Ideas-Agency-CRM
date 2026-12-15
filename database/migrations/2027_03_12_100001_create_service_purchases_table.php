<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One client's purchase of a one_time ServicePlan. Mirrors
 * invoice_installments' gateway/gateway_reference/status shape (the
 * existing Phase 4 pattern this reuses) but is its own purchase record
 * rather than an invoice, since no invoice/approval step precedes it — a
 * plan purchase is a direct checkout, not a staff-drafted invoice.
 *
 * On payment, ServicePurchaseWebhookController auto-provisions a
 * Workspace+Project (Phase 3 Core Agency OS) for the client — that's what
 * workspace_id/project_id record, nullable until the webhook fires.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_plan_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3);
            // 'deposit' when the plan splits via deposit_percent; the
            // completion installment is a second row of its own.
            $table->enum('kind', ['full', 'deposit', 'completion'])->default('full');
            $table->foreignId('parent_purchase_id')->nullable()->constrained('service_purchases')->nullOnDelete();
            $table->string('gateway');
            $table->string('gateway_reference')->nullable();
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('workspace_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['gateway', 'gateway_reference']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_purchases');
    }
};
