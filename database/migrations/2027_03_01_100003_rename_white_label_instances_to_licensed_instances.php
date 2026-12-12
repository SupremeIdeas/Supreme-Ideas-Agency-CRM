<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 2 §4. A proper rename, not a drop/recreate — this
 * table carries real production data on the original NaaraSim platform, per
 * Batch 6's own testing section, so this migration must be provably
 * non-breaking: every existing row keeps every column and gets product_id
 * backfilled to naarasim. App\Models\WhiteLabelInstance stays a
 * backward-compatible alias of the new App\Models\LicensedInstance so
 * nothing already built against it (routes, the 829-line
 * WhiteLabelLicenseService, its controller, its notifications, admin views)
 * needs to change this phase.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('white_label_instances', 'licensed_instances');

        Schema::table('licensed_instances', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('id')->constrained();
        });

        $naarasimId = Product::where('key', Product::NAARASIM)->value('id');
        if ($naarasimId) {
            DB::table('licensed_instances')->whereNull('product_id')->update(['product_id' => $naarasimId]);
        }
    }

    public function down(): void
    {
        Schema::table('licensed_instances', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
        });

        Schema::rename('licensed_instances', 'white_label_instances');
    }
};
