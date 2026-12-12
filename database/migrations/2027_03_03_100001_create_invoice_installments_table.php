<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 4 §1. Where the "50% now / 50% on completion" rule
 * actually lives: a fifty_fifty invoice gets two rows (deposit, completion),
 * a full invoice gets one (full) — expressed as data, not branching payment
 * logic scattered across the codebase.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['deposit', 'completion', 'full']);
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->timestamp('paid_at')->nullable();
            $table->string('gateway')->nullable();     // which PaymentGatewayInterface adapter settled it
            $table->string('gateway_reference')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_installments');
    }
};
