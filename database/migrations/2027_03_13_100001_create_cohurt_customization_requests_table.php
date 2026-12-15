<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supreme Ideas CRM Phase 6 §3 (docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cohurt_customization_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users');
            $table->foreignId('license_plan_id')->nullable()->constrained('white_label_license_plans');
            $table->foreignId('licensed_instance_id')->nullable()->constrained('licensed_instances');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::table('cohurt_groups', function (Blueprint $table) {
            $table->string('cohurt_public_id', 20)->nullable()->unique()->after('status');
            $table->string('cohurt_secret_token', 64)->nullable()->after('cohurt_public_id');
        });
    }

    public function down(): void
    {
        Schema::table('cohurt_groups', function (Blueprint $table) {
            $table->dropColumn(['cohurt_public_id', 'cohurt_secret_token']);
        });
        Schema::dropIfExists('cohurt_customization_requests');
    }
};
