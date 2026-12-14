<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Native form builder (owner request, 2026-12-14: "build all necessary
 * features into our platform and if I upload the json file of form of
 * fluent form, it should be compatible to work in our platform here").
 *
 * Schema deliberately mirrors FluentForms' own `wp_fluentform_forms` /
 * `wp_fluentform_form_meta` tables closely (studied from the free
 * WordPress.org plugin source, not copied — original Laravel code; see
 * docs/blueprint/SupremeIdeasCRM_FormBuilder_FluentFormsCompat.md) so a
 * FluentForms JSON export can be imported close to losslessly:
 * `form_fields` holds the same {"fields":[...],"submitButton":{...}} shape,
 * and `crm_form_metas` holds the same flat meta_key/value rows (formSettings,
 * notifications, etc.) FluentForms' own export's "metas" array carries.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_forms', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('status')->default('draft'); // draft|published
            $table->string('type')->default('form');
            // {"fields": [...], "submitButton": {...}} — same shape as
            // FluentForms' own `form_fields` column.
            $table->json('form_fields')->nullable();
            $table->json('appearance_settings')->nullable();
            $table->json('conditions')->nullable();
            $table->boolean('has_payment')->default(false);
            // Set when imported from a FluentForms export, for traceability.
            $table->unsignedInteger('imported_from_fluentforms_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('crm_form_metas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained('crm_forms')->cascadeOnDelete();
            $table->string('meta_key');
            $table->longText('value')->nullable();
            $table->timestamps();

            $table->index(['form_id', 'meta_key']);
        });

        Schema::create('crm_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained('crm_forms')->cascadeOnDelete();
            // Flat {"field_name": "value", ...} — keyed by each field's
            // `attributes.name`, matching how the field was rendered.
            $table->json('response')->nullable();
            $table->string('status')->default('completed');
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index(['form_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_form_submissions');
        Schema::dropIfExists('crm_form_metas');
        Schema::dropIfExists('crm_forms');
    }
};
