<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 2 §3. white_label_license_plans is this fork's real
 * plan-catalog table (the blueprint's hypothetical `license_plans` was never
 * built in code — see the Phase 2 doc's §0 and the design-proposal note).
 * Backfilled to the naarasim product row so the add is provably non-breaking:
 * every plan that exists today keeps working exactly as it did, now scoped
 * to the one product it was always implicitly for. Left nullable at the
 * schema level (no doctrine/dbal in this project, so no ->change() to
 * enforce NOT NULL after the backfill) — WhiteLabelLicensePlan's own
 * validation is the real enforcement point for new rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('white_label_license_plans', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('id')->constrained();
        });

        $naarasimId = Product::where('key', Product::NAARASIM)->value('id');
        if ($naarasimId) {
            DB::table('white_label_license_plans')->whereNull('product_id')->update(['product_id' => $naarasimId]);
        }
    }

    public function down(): void
    {
        Schema::table('white_label_license_plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
        });
    }
};
