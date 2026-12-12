<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supreme Ideas CRM Phase 4 §1 (docs/blueprint/SupremeIdeasCRM_Phase4_InvoicingPaymentsHandoff.md). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('split_type', ['full', 'fifty_fifty'])->default('fifty_fifty');
            $table->enum('status', ['draft', 'pending_approval', 'sent', 'partially_paid', 'paid', 'void'])->default('draft');
            $table->foreignId('generated_by')->nullable()->constrained('users'); // null when AI-drafted, set once CEO approves
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
