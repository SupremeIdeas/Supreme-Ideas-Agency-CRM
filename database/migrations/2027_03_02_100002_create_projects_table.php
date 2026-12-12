<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 3 §1. Deliberately stops at a paid-or-not-paid
 * `status` enum — `invoices`/`payments`/`completion_reports`/`feedback` are
 * Phase 4's job, so the deposit-split logic doesn't get half-built twice.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('status', ['brief_intake', 'timeline_generated', 'invoiced', 'paid', 'in_progress', 'in_review', 'completed'])->default('brief_intake');
            $table->foreignId('creative_brief_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
