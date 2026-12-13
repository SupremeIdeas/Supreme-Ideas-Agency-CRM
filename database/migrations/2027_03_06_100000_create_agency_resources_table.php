<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The Global Widget's "Resources Digital Library" grid (owner request,
 * 2026-12-13: "Make sure our global widget is editable for the resources
 * section when we are adding more resource like our brand books etc").
 * Admin-manageable from the first commit — same shape as `portfolios`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agency_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description', 500)->nullable();
            $table->string('image')->nullable();
            // A resource links out either to a URL (a live page on the site) or to an
            // uploaded file (a brand book PDF etc. stored via MediaStorage) — never both.
            $table->enum('link_type', ['url', 'file'])->default('url');
            $table->string('link_url')->nullable();
            $table->string('file_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_resources');
    }
};
