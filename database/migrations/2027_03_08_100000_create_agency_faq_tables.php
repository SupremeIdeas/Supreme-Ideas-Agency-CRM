<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agency_faq_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('blurb', 300)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['published', 'sort_order']);
        });

        Schema::create('agency_faq_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_faq_category_id')->constrained('agency_faq_categories')->cascadeOnDelete();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['agency_faq_category_id', 'published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_faq_items');
        Schema::dropIfExists('agency_faq_categories');
    }
};
