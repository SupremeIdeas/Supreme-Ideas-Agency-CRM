<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supreme Ideas CRM Phase 4 §1/§4. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('confidential_handoffs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('released_by')->constrained('users'); // always a CEO/staff user, never nullable
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_mime');
            $table->boolean('watermarked')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('confidential_handoff_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('confidential_handoff_id')->constrained()->cascadeOnDelete();
            $table->foreignId('downloaded_by')->constrained('users');
            $table->timestamp('downloaded_at');
            $table->string('ip_address')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('confidential_handoff_downloads');
        Schema::dropIfExists('confidential_handoffs');
    }
};
