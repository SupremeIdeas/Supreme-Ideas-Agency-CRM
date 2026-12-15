<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A client's recurring subscription to a 'subscription' ServicePlan
 * (e.g. the On-Demand service) — true auto-charge via the gateway's own
 * subscription API (owner-locked decision), not manual renewal invoices.
 * gateway_subscription_id/gateway_customer_id are the provider's own ids
 * (Stripe `sub_...`/`cus_...`, Paystack subscription_code/customer_code),
 * needed to cancel or look the subscription up later on the gateway side.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_plan_id')->constrained()->cascadeOnDelete();
            $table->string('gateway');
            // The reference WE generate at checkout time (createSubscriptionCheckout()) —
            // the only thing the gateway's very first webhook event is guaranteed to echo
            // back (Stripe's client_reference_id / Paystack's charge reference), before
            // the gateway's own subscription id even exists yet to match on.
            $table->string('gateway_reference')->nullable();
            $table->string('gateway_subscription_id')->nullable();
            $table->string('gateway_customer_id')->nullable();
            // Paystack-only: its own /subscription/disable needs this alongside
            // the subscription code; null on every other gateway.
            $table->string('gateway_cancel_token')->nullable();
            $table->enum('status', ['incomplete', 'active', 'past_due', 'canceled'])->default('incomplete');
            $table->timestamp('current_period_end')->nullable();
            $table->boolean('cancel_at_period_end')->default(false);
            $table->timestamp('canceled_at')->nullable();
            $table->foreignId('workspace_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['gateway', 'gateway_subscription_id']);
            $table->index(['gateway', 'gateway_reference']);
        });

        Schema::create('subscription_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3);
            $table->string('gateway_reference')->nullable();
            $table->enum('status', ['paid', 'failed'])->default('paid');
            $table->timestamp('charged_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_charges');
        Schema::dropIfExists('subscriptions');
    }
};
