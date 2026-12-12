<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Supreme Ideas CRM Phase 3 §5 — this phase's most important addition: the
 * audit trail for every autonomous AI write, starting now rather than being
 * retrofitted in Phase 10. Nothing built in Phase 3 writes money or releases
 * files, so required_approval stays false for every row this phase produces;
 * Phase 4 is where that flag starts actually gating anything.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_actions_log', function (Blueprint $table) {
            $table->id();
            $table->string('action_type'); // 'generate_timeline', 'summarize_brief', 'draft_followup', etc.
            $table->nullableMorphs('subject'); // polymorphic: Project, CreativeBrief, Task, etc.
            $table->json('payload'); // what Claude produced
            $table->boolean('required_approval')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_actions_log');
    }
};
