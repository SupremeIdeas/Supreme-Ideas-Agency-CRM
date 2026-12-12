<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supreme Ideas CRM Phase 5 §1. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cohurt_group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->enum('role', ['owner', 'member'])->default('member');
            $table->foreignId('invited_by')->nullable()->constrained('users');
            $table->timestamp('joined_at');
            $table->unique(['cohurt_group_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohurt_group_members');
    }
};
