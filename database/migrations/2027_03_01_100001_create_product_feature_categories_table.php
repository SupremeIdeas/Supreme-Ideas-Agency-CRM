<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 2 §2. Replaces a hardcoded, single-product feature
 * vocabulary (in this fork that's App\Support\FeatureLocks::catalog(), the real
 * class wired into the white-label entitlement system — Batch 6's hypothetical
 * `LicenseFeatureCategories` const registry never existed in code, here or on
 * live NaaraSim) with a per-product, DB-backed one. Seeded from that catalog
 * against the `naarasim` product row so nothing is lost; a future product
 * defines its own categories without touching any shared PHP const array.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_feature_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('key');   // e.g. 'gift_cards' for naarasim
            $table->string('label');
            $table->unique(['product_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_feature_categories');
    }
};
