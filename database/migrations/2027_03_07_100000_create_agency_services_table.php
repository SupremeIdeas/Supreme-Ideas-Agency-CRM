<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Replaces the hardcoded `App\Support\AgencyServices` catalog (10 real
 * service-detail pages) with a DB-backed one (owner request, 2026-12-13:
 * "make everything editable in admin panel were we can add and remove
 * service"). The 10 bespoke pages don't share one fixed shape (some use a
 * 'differentiator' block, some 'process'; only some have 'stats'/'closer_items'),
 * so the variable-shape sections are kept as one `content` JSON blob rather
 * than a column per possible field — the scalar fields every page actually
 * has (title, subtitle, cta...) get real columns for the admin form.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agency_services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('nav_title');
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->string('cta_title')->nullable();
            // JSON list of short tag strings (links this service to matching Our Work portfolio tags).
            $table->json('portfolio_tags')->nullable();
            // JSON list of {q, a} pairs shown in the page's FAQ accordion.
            $table->json('faqs')->nullable();
            // Everything else that varies in shape per page (manifesto_*, problem_*,
            // solution_body, differentiator, specs, process, stats, closer_title,
            // closer_items) — see AgencyService::CONTENT_KEYS for the known keys.
            $table->json('content')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_services');
    }
};
