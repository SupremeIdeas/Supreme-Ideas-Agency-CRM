<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 2 §1 (docs/blueprint/SupremeIdeasCRM_Phase2_LicenseAuthority.md).
 * The master product registry — every SaaS product Supreme Ideas builds, NaaraSim
 * included, gets exactly one row here. Everything else in this phase widens the
 * existing white-label license system to key off this table's `id`.
 *
 * The naarasim/supreme_ideas_crm rows are inserted here, not left to
 * ProductSeeder alone: `php artisan migrate` never implies a seed run, and
 * the very next two migrations in this phase (adding/backfilling product_id
 * on white_label_license_plans and licensed_instances) need the naarasim
 * row to exist the moment they run, on a bare `migrate` with no `--seed`.
 * ProductSeeder's own firstOrCreate() calls stay harmless no-ops if it does
 * run afterward.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();       // e.g. naarasim, supreme_ideas_crm
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('api_base_url')->nullable(); // where this product's installed instances call home, if self-hosted per-product
            $table->timestamps();
        });

        DB::table('products')->insert([
            ['key' => 'naarasim', 'name' => 'NaaraSim', 'description' => 'Pan-African eSIM + virtual/verification numbers SaaS — the original product this license system was built for.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'supreme_ideas_crm', 'name' => 'Supreme Ideas CRM', 'description' => "Supreme Ideas Agency's own agency-operations platform — this fork.", 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
