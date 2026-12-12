<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supreme Ideas CRM Phase 5 §1/§2. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cohurt_invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invited_by')->constrained('users');
            $table->string('token')->unique();
            $table->string('email')->nullable(); // invite target, if known ahead of registration
            $table->enum('status', ['pending', 'accepted', 'expired'])->default('pending');
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohurt_invites');
    }
};
