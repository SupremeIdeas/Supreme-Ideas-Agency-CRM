<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Support\FeatureLocks;
use Illuminate\Database\Seeder;

/**
 * Supreme Ideas CRM Phase 2 §1/§2. Seeds the master product registry with the
 * one product this license system was originally built for (naarasim, carried
 * forward whole in Phase 1) and this fork's own product (supreme_ideas_crm),
 * then migrates FeatureLocks::catalog() — the real, actively-used feature
 * vocabulary (not the hypothetical LicenseFeatureCategories the blueprint
 * names, which was never built in code on this fork or on live NaaraSim) —
 * into product_feature_categories against the naarasim row, as data.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $naarasim = Product::firstOrCreate(
            ['key' => Product::NAARASIM],
            ['name' => 'NaaraSim', 'description' => 'Pan-African eSIM + virtual/verification numbers SaaS — the original product this license system was built for.', 'is_active' => true]
        );

        Product::firstOrCreate(
            ['key' => Product::SUPREME_IDEAS_CRM],
            ['name' => 'Supreme Ideas CRM', 'description' => 'Supreme Ideas Agency\'s own agency-operations platform — this fork.', 'is_active' => true]
        );

        foreach (FeatureLocks::catalog() as $key => $label) {
            $naarasim->featureCategories()->firstOrCreate(['key' => $key], ['label' => $label]);
        }
    }
}
