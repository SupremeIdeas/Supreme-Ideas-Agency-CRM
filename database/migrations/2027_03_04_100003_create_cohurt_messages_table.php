<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 5 §1. The three attachment columns intentionally
 * mirror SupportMessage's field names/semantics — same upload validation,
 * same Blade partial for rendering an attachment bubble, pointed at a new
 * table ("reuse the pattern, not the table", per §0/§1).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cohurt_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->text('body')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_mime')->nullable();
            $table->string('attachment_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohurt_messages');
    }
};
