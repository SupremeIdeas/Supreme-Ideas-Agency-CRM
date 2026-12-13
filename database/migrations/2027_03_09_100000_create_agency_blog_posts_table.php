<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Real Supreme Ideas Agency blog posts for the public "Blogs & Insights"
 * section (owner request, 2026-12-13: "make sure all our blog and articles
 * are exactly context" — matched to the 29 real posts live on
 * supremeideas.agency, crawled and scraped post-by-post). Admin-manageable,
 * same shape as `portfolios` — categories are a flat JSON array (WP's own
 * taxonomy slugs), not a separate table, since no post needs more than a
 * couple of tags and a join table would be pure overhead here.
 *
 * Distinct from NaaraSim's inherited `blog_posts`/`Blog`/`Posts` (40
 * eSIM-flavored marketing posts at /blog) — that feature is untouched and
 * unrelated; this is the real agency's own blog at a different route.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agency_blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('excerpt', 500)->nullable();
            $table->longText('body');
            $table->string('cover_image')->nullable();
            // JSON list of WP taxonomy slugs, e.g. ["scaling-and-automation"].
            $table->json('categories')->nullable();
            $table->string('author')->default('Supreme Ideas');
            $table->date('published_at')->nullable();
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_blog_posts');
    }
};
