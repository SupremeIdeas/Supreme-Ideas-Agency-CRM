# Supreme Ideas CRM — Master Build Blueprint
## Phase 2 of 10 — Generalize the License Authority

**Companion to:** Phase 1 (Fork & Strip), and the NaaraSim Updater/License Authority batches (1–7) this phase generalizes in place. Read Phase 1 first — this phase assumes the fork exists and the eSIM/Numbers/GiftCards code is already gone.

**Full phase roadmap:**
1. Fork & Strip ✅
2. **Generalize the License Authority** ← this document
3. Core Agency OS
4. Invoicing, Deposit-Split Payments & Confidential Handoff
5. Cohurt — Groups & WhatsApp-style Collaboration Layer
6. Cohurt — Funding, Approval & License Issuance Loop
7. Multi-Product Catalogue & Per-Product API Contract
8. CEO/Admin Analytics, AI Training Panel & Audit Log
9. Update/Patch Distribution to Installed Products (multi-product Updater)
10. Hardening Pass

---

## 0. Read this first — an architectural decision this phase is built on

The Batch 6 document (`NaaraSim_Updater_Batch6_LicenseAuthority.md`, inspected directly) built `LicenseEntitlement`, `WhiteLabelInstance`, `license_plans`/`license_plan_tiers`, and a `LicenseFeatureCategories::CATEGORIES` vocabulary — but every part of it is scoped to **one product**: NaaraSim white-label forks, gating eSIM-shaped categories (`esim_data`, `full_esim`, `numbers`, `verification`, `gift_cards`, `merchant_program`).

Frank's own words on this fork — *"we will later fork the master original NaaraSim Platform that supplies the license to reuse all the code inside it"* — confirm the intent: **Supreme Ideas CRM does not build a second, parallel license system next to NaaraSim's.** It takes the one that already exists (carried forward whole in Phase 1) and **generalizes its vocabulary from "NaaraSim's eSIM categories" to "any product's feature categories."** Same tables, same `FeatureFlags`/`ProviderStatus` chokepoint, same admin-approval-to-unlock flow — widened to cover a `products` dimension that didn't need to exist when there was only one product.

**Open decision Frank needs to confirm before this phase ships to production** (flagged rather than silently assumed): once this fork becomes the generalized master, does the *original* NaaraSim installation keep running its own independent copy of Batches 1–7 for its own white-label subscribers, or does it start calling out to this CRM as the one true master for every product, NaaraSim included? Nothing below forecloses either answer — the schema is additive and product-scoped either way — but the API base URL every installed product points at (§4) depends on which one you pick.

---

## 1. New table: `products` — the catalog this whole system was missing

```php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('key')->unique();      // e.g. 'naarasim', 'supreme_ideas_crm', 'future_product_x'
    $table->string('name');
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->string('api_base_url')->nullable(); // where THIS product's installed instances call home, if self-hosted per-product
    $table->timestamps();
});
```

Every SaaS product Supreme Ideas builds — NaaraSim itself included — gets exactly one row here. This is the "admin will register newly built SaaS project id" step from Frank's Cohurt description, arriving two phases early because the license vocabulary needs it now.

## 2. `product_feature_categories` replaces the hardcoded `LicenseFeatureCategories::CATEGORIES`

```php
Schema::create('product_feature_categories', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->string('key');   // e.g. 'esim_data' for naarasim, 'ai_brief_intake' for a future product
    $table->string('label');
    $table->unique(['product_id', 'key']);
});
```

`App\Support\LicenseFeatureCategories` (the old const registry) is retired. In its place, each product defines its own vocabulary — NaaraSim's existing six categories get **migrated as data**, seeded against the `naarasim` product row, not lost. A brand-new product built next year defines its own categories without touching any shared PHP const array.

## 3. `license_plans` / `license_plan_tiers` gain a product dimension

```php
Schema::table('license_plans', function (Blueprint $table) {
    $table->foreignId('product_id')->after('id')->constrained();
});
```

`license_plan_tiers.unlocks_feature_categories` keeps its existing JSON-array-of-strings shape — but validation now checks those strings against `product_feature_categories` **scoped to that plan's `product_id`**, not a single global list. A `founding_cohort_v1` plan tied to `naarasim` can never accidentally reference a category that only exists on a different product.

## 4. `white_label_instances` → `licensed_instances`, generalized

Rename the table (with a proper migration, not a drop/recreate — this table has live production data per Batch 6's own testing section):

```php
Schema::rename('white_label_instances', 'licensed_instances');

Schema::table('licensed_instances', function (Blueprint $table) {
    $table->foreignId('product_id')->after('id')->constrained();
});
```

Backfill migration: every existing row gets `product_id` set to the `naarasim` product row — this is the one-line data migration that makes the rename provably non-breaking. `WhiteLabelInstance` the Eloquent model becomes `LicensedInstance`; keep a `WhiteLabelInstance extends LicensedInstance` subclass purely as a backward-compatible alias so nothing in the already-shipped Batches 1–7 code breaks on rename — mark it `@deprecated` in a docblock, don't delete it this phase.

## 5. `LicenseEntitlement`, generalized

```php
class LicenseEntitlement
{
    /**
     * True on the product's own canonical/original install (never gated
     * against itself); tier-checked on a licensed instance of any product.
     */
    public static function categoryUnlocked(string $productKey, string $category): bool
    {
        if (! self::isLicensedInstance()) {
            return true; // the canonical install of a product is never gated against itself
        }

        $instance = self::currentInstance(); // resolved from local instance identity, cached
        if (! $instance || ! $instance->licensePlan || $instance->product->key !== $productKey) {
            return false;
        }

        $unlockedTiers = $instance->licensePlan->tiers()
            ->where('sort_order', '<=', $instance->current_tier_sort_order)
            ->get();

        return $unlockedTiers->pluck('unlocks_feature_categories')
            ->flatten()
            ->contains($category);
    }
}
```

The only real change from Batch 6's version is the added `$productKey` parameter and the product-identity check. **Every installed instance of any product knows its own product key** — set once, at install time, as `PRODUCT_KEY=naarasim` (or `supreme_ideas_crm_whitelabel`, or whatever a future product's slug is) in that instance's `.env`, written by the same `Installer::writeEnv()` helper Batch 5 already built. `FeatureFlags::enabled()` and `ProviderStatus::isActive()` pass their own product's key automatically — call sites inside a given product's codebase never need to know or care what `PRODUCT_KEY` resolves to; they just keep calling `FeatureFlags::enabled('some_feature')` exactly as before.

## 6. What does NOT change

- The admin-approval-to-unlock flow (§3 of Batch 6) — a human still confirms payment before `current_tier_sort_order` advances. This phase does not add or remove any human checkpoint.
- The "visible but disabled, not hidden" rule for locked feature configuration screens.
- Every existing call site of `FeatureFlags::enabled()` / `ProviderStatus::isActive()` — they keep their exact current signatures. The product-key resolution happens inside the class, not at every call site, which is the entire point of generalizing at the chokepoint instead of the edges.

## 7. Testing this phase

- Seed two `products` rows (`naarasim`, `supreme_ideas_crm`) each with their own `product_feature_categories`, confirm a `license_plan` scoped to one product cannot be assigned a tier referencing the other product's category (should fail validation, not silently succeed).
- Confirm the `WhiteLabelInstance` → `LicensedInstance` rename migration runs cleanly against a copy of real data with zero row loss and `product_id` correctly backfilled to `naarasim` on every existing row.
- Confirm `LicenseEntitlement::categoryUnlocked('naarasim', 'esim_data')` and a hypothetical `categoryUnlocked('supreme_ideas_crm', 'some_crm_feature')` resolve independently — unlocking one product's tier must never affect another product's gating.
- Re-run every test from Batches 1–7 unmodified; all must still pass, since this phase is a generalization, not a rewrite, of the system they built.

---

*Every structural choice above extends, renames, or adds a product dimension to tables and classes confirmed present by direct inspection of `NaaraSim_Updater_Batch6_LicenseAuthority.md` — nothing here replaces Batch 6/7's design. Phase 3 begins the Core Agency OS on top of this now-generalized foundation.*
