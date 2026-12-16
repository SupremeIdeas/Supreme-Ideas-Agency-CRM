<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Supreme Ideas CRM Phase 2 §1 (docs/blueprint/SupremeIdeasCRM_Phase2_LicenseAuthority.md).
 * The master product registry: every SaaS product Supreme Ideas builds, NaaraSim
 * included, is exactly one row here. The license system this phase generalizes
 * (WhiteLabelLicensePlan, LicensedInstance) keys off `id`/`key` so it can serve
 * more than one product without a parallel system per product.
 */
class Product extends Model
{
    /** The product this fork's own Updater identifies as (config('updater.product_identifier')). */
    public const SUPREME_IDEAS_CRM = 'supreme_ideas_crm';

    /** The original product this license system was built for, carried forward from Phase 1. */
    public const NAARASIM = 'naarasim';

    protected $fillable = [
        'key', 'name', 'description', 'is_active', 'api_base_url', 'getting_started_pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function featureCategories(): HasMany
    {
        return $this->hasMany(ProductFeatureCategory::class);
    }

    public function licensePlans(): HasMany
    {
        return $this->hasMany(WhiteLabelLicensePlan::class);
    }

    public function licensedInstances(): HasMany
    {
        return $this->hasMany(LicensedInstance::class);
    }

    public static function findByKey(string $key): ?self
    {
        return static::where('key', $key)->first();
    }
}
