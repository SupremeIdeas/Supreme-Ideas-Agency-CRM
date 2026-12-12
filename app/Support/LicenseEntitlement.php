<?php

namespace App\Support;

use App\Models\Product;

/**
 * Supreme Ideas CRM Phase 2 §5 (docs/blueprint/SupremeIdeasCRM_Phase2_LicenseAuthority.md).
 *
 * The spec sketches `$instance->licensePlan->tiers()->where('sort_order', ...)`
 * and `unlocks_feature_categories` — a `license_plan_tiers` child-table shape
 * that was never built in code, here or on live NaaraSim (see the Phase 2 doc's
 * own §0 and docs/blueprint/SupremeIdeasCRM_Phase2_DESIGN-PROPOSAL.md). This
 * fork's real enforcement chokepoint is App\Support\FeatureEntitlements (runs on
 * every deployment, inert on the canonical/master install) backed by
 * App\Support\FeatureLocks (the master-side catalog + per-level lock lists,
 * keyed by LicensedInstance::entitlement_level, not a tier sort_order). This
 * class adds exactly the one thing Phase 2 calls for on top of that real
 * mechanism — a product-identity check — rather than inventing the
 * never-built tier/category-join API.
 *
 * `App\Support\FeatureFlags::enabled()` / `App\Support\ProviderStatus::isActive()`
 * are untouched (Phase 2 §6: "what does NOT change") — this class is additive,
 * for new product-aware call sites, not a replacement of either.
 */
class LicenseEntitlement
{
    /**
     * True on $productKey's own canonical/original install (never gated against
     * itself); on a licensed instance, true only if $category isn't in that
     * instance's resolved lock list AND this deployment is actually licensed
     * for $productKey (never for a different product's license to leak
     * entitlement into a category key that happens to collide).
     */
    public static function categoryUnlocked(string $productKey, string $category): bool
    {
        if (self::isCanonicalInstallOf($productKey)) {
            return true;
        }

        if (! self::isLicensedFor($productKey)) {
            return false;
        }

        return FeatureEntitlements::allowed($category);
    }

    /**
     * Is this deployment the canonical/original install of $productKey — the
     * platform itself, never a licensed instance of it? Generalizes
     * FeatureEntitlements::isMaster(), which only ever checked the single
     * hardcoded 'naarasim-core' identifier from before this phase.
     */
    public static function isCanonicalInstallOf(string $productKey): bool
    {
        $product = Product::findByKey($productKey);
        if (! $product) {
            return false;
        }

        return self::productKeyForThisInstall() === $product->key;
    }

    /**
     * Is this deployment currently operating as a LICENSED (non-canonical)
     * instance of $productKey? Mirrors FeatureEntitlements' own "no stored
     * lock list yet" fail-open posture: unknown is never asserted as true.
     */
    public static function isLicensedFor(string $productKey): bool
    {
        if (self::isCanonicalInstallOf($productKey)) {
            return false; // canonical, not licensed
        }

        // This fork has no local concept yet of "which product's licensed
        // instance am I" beyond FeatureEntitlements' own lock-list presence
        // (Phase 2 doesn't change how a fork identifies itself to the
        // master — that's PRODUCT_KEY in .env per §5, wired in a later
        // phase alongside the rest of the multi-product Updater, Phase 9).
        // Until then: a non-canonical install is assumed licensed for
        // whichever product it was built from, i.e. productKeyForThisInstall().
        return self::productKeyForThisInstall() === $productKey;
    }

    /**
     * This install's own product key, derived from config('updater.product_identifier')
     * (e.g. 'naarasim-core' -> 'naarasim', 'supreme-ideas-crm-core' -> 'supreme_ideas_crm').
     * Assumes the existing '{key-with-hyphens}-core' / '{key-with-hyphens}-whitelabel'
     * convention every product_identifier value observed in this codebase follows;
     * Phase 9 (multi-product Updater) is where this mapping gets formalized properly
     * if a future product's identifier doesn't fit it.
     */
    public static function productKeyForThisInstall(): string
    {
        $identifier = (string) config('updater.product_identifier', '');
        $key = preg_replace('/-(core|whitelabel)$/', '', $identifier) ?? $identifier;

        return str_replace('-', '_', $key);
    }
}
