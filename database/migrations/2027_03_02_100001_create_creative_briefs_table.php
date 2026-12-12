<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 3 §1. Created before `projects` even though it reads
 * like a child of it, because `projects.creative_brief_id` has to reference a
 * table that already exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creative_briefs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->json('structured_answers'); // the brief-intake flow's captured Q&A, keyed by step name
            $table->text('ai_summary')->nullable(); // Claude's condensed brief for the CEO
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creative_briefs');
    }
};
