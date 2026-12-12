<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Supreme Ideas CRM Phase 2 §2 — a product-scoped feature-category vocabulary
 * entry. See Product and docs/blueprint/SupremeIdeasCRM_Phase2_LicenseAuthority.md.
 */
class ProductFeatureCategory extends Model
{
    public $timestamps = false;

    protected $fillable = ['product_id', 'key', 'label'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
