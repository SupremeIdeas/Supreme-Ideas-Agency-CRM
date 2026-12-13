<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Agency portfolio / case-study entries shown on the public "Our Work" page
 * and its detail pages. Admin-manageable (owner request, 2026-12-13: "this is
 * a portfolio website, everything should be manageable in admin dashboard
 * plus adding more portfolios too") — replaces the hardcoded case list that
 * shipped with the initial site-rebuild commit.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('client_name')->nullable();
            // JSON list of short tags shown as pills + used for the public filter ("Website", "Branding", ...).
            $table->json('tags')->nullable();
            $table->string('summary', 500)->nullable();
            $table->text('challenge')->nullable();
            $table->text('strategy')->nullable();
            $table->text('outcome')->nullable();
            $table->string('cover_image')->nullable();
            // JSON list of image URLs shown in the detail-page gallery, in display order.
            $table->json('gallery')->nullable();
            $table->string('external_url')->nullable();
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
