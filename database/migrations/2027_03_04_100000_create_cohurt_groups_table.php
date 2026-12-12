<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supreme Ideas CRM Phase 5 §1 (docs/blueprint/SupremeIdeasCRM_Phase5_CohurtGroups.md). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cohurt_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('product_id')->constrained(); // which SaaS platform they're crowdfunding for
            $table->foreignId('owner_id')->constrained('users');
            $table->decimal('funding_target_usd', 10, 2);
            $table->boolean('is_open')->default(false); // discoverable to users without an invite
            $table->enum('status', ['forming', 'funded', 'pending_approval', 'approved'])->default('forming');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohurt_groups');
    }
};
