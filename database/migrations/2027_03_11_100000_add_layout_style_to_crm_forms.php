<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Owner request (2026-12-14): some imported forms are FluentForms
 * "conversational" forms (one field per screen, per-step save) and should
 * render that way here too, with a desktop image panel on one side —
 * see App\Livewire\Forms\FormRenderer's step logic.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crm_forms', function (Blueprint $table) {
            $table->string('layout_style')->default('standard')->after('type'); // standard|conversational
            $table->string('cover_image')->nullable()->after('layout_style');
        });
    }

    public function down(): void
    {
        Schema::table('crm_forms', function (Blueprint $table) {
            $table->dropColumn(['layout_style', 'cover_image']);
        });
    }
};
