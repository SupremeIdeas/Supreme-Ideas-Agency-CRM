<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agency_legal_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('style')->default('statement'); // 'statement' (original 8) | 'numbered' (the 6 numbered-section pages)
            $table->string('eyebrow')->nullable();
            $table->string('title_line_1');
            $table->string('title_line_2')->nullable();
            $table->text('intro')->nullable();
            $table->string('last_updated')->nullable();
            $table->string('contact_email')->default('support@supremeideas.agency');
            $table->text('quote')->nullable();
            $table->json('sections'); // [{number, code, heading, body}]
            $table->string('closing_eyebrow')->nullable();
            $table->string('closing_heading')->nullable();
            $table->text('closing_body')->nullable();
            $table->string('closing_statement')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_legal_pages');
    }
};
