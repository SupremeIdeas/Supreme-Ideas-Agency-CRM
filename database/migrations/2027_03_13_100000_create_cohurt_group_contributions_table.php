<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supreme Ideas CRM Phase 6 §1 (docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cohurt_group_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->decimal('amount_usd', 10, 2);
            $table->foreignId('wallet_debit_transaction_id')->nullable()->constrained('wallet_transactions');
            $table->foreignId('wallet_refund_transaction_id')->nullable()->constrained('wallet_transactions');
            $table->enum('status', ['held', 'released', 'refunded'])->default('held');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohurt_group_contributions');
    }
};
