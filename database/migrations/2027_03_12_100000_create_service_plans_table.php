<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pricing plans attached to an AgencyService (owner request, 2026-12-15:
 * "add plans by service and any subscription plans like the on demand
 * service"). billing_type 'one_time' plans may optionally split into a
 * deposit/completion pair (mirrors Invoice::SPLIT_FIFTY_FIFTY, the existing
 * Phase 4 pattern) via deposit_percent; 'subscription' plans auto-charge on
 * `interval` via the gateway's own subscription API (owner-locked decision:
 * auto-charge, not manual renewal invoices).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('billing_type', ['one_time', 'subscription'])->default('one_time');
            $table->enum('interval', ['monthly', 'quarterly', 'yearly'])->nullable();
            // Null/0 = pay in full. Otherwise splits a one_time purchase into
            // a deposit now + completion installment, same shape as
            // Invoice::markSentAndSplit()'s fifty_fifty rows.
            $table->unsignedTinyInteger('deposit_percent')->nullable();
            // JSON list of short feature-line strings shown on the pricing card.
            $table->json('features')->nullable();
            // Short highlight chip, e.g. "Most Popular" — rendered via the
            // shared ns-pill component, never a bare label (PILL RULE).
            $table->string('badge')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->unique(['agency_service_id', 'slug']);
            $table->index(['agency_service_id', 'active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_plans');
    }
};
