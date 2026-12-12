# Supreme Ideas CRM — Master Build Blueprint
## Phase 7 of 10 — Multi-Product Catalogue & Per-Product API Contract

**Companion to:** Phase 2 (generalized License Authority), Phase 6 (Cohurt funding/licensing), and NaaraSim Updater Batch 4 (Update Distribution API + registry) — this phase generalizes Batch 4's endpoint contract from "NaaraSim white-label forks only" to "any Supreme Ideas SaaS product," and gives the admin (and Cohurt buyers) an actual catalogue UI that Phases 5–6 assumed would exist but never built.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. Core Agency OS ✅
4. Invoicing, Deposit-Split Payments & Confidential Handoff ✅
5. Cohurt — Groups & WhatsApp-style Collaboration Layer ✅
6. Cohurt — Funding, Approval & License Issuance Loop ✅
7. **Multi-Product Catalogue & Per-Product API Contract** ← this document
8. CEO/Admin Analytics, AI Training Panel & Audit Log
9. Update/Patch Distribution to Installed Products (multi-product Updater)
10. Hardening Pass

---

## 0. Read this first — Batch 4 already built the hard part; this phase widens it

Batch 4's own opening section names the exact reusable primitive: `App\Models\ApiClient` as a **Sanctum tokenable** (not a `User`), with scopes as token abilities, plus a generic `ApiScope` middleware confirmed "tokenable-agnostic" — written once, already reused for `WhiteLabelInstance` in Batch 4, and reused again here for the same instance model (now `LicensedInstance` per Phase 2's rename) with zero changes to `ApiScope` itself.

What Batch 4 built narrowly, scoped to one product:
- `distributed_packages.product` is a **literal string column** hardcoded to `'naarasim-whitelabel'` — this phase turns it into a real `product_id` foreign key.
- The route prefix `v1/white-label/*` and its two middleware (`EnsureWhiteLabelApiEnabled`, `EnsureWhiteLabelInstanceUsable`) are named after the one product they were built for.
- There is no verification/heartbeat endpoint distinct from the update-check endpoint — every installed product needs one, per Frank's original ask: *"all saas project will be talking to supreme ideas CRM through API for license verification signature."*
- There is no customer-facing catalogue page — Phase 6's Cohurt flow assumes a user can "select the SaaS platform from the list of SaaS platforms," but nothing builds that list's UI yet.

This phase closes exactly those four gaps — nothing else. It does not touch the actual package-build/signing/apply engine (Batches 1–3), which stays product-agnostic already since it operates on files, not on which product owns them; that engine's *distribution* is what's being generalized here, and its multi-product *shipping cadence* is Phase 9's job.

---

## 1. `distributed_packages` — literal string becomes a real relationship

```php
Schema::table('distributed_packages', function (Blueprint $table) {
    $table->foreignId('product_id')->after('id')->constrained();
});
```

Backfill migration: every existing row's `product` string `'naarasim-whitelabel'` resolves to the `naarasim` row in Phase 2's `products` table (the same product row Phase 2's `licensed_instances` backfill already pointed every pre-existing instance at — this phase's backfill and that one agree by construction, not by coincidence). Once backfilled, drop the old `product` string column — one clean migration, not two competing sources of truth left sitting side by side.

`WhiteLabelUpdateController::check`'s existing filter logic (Batch 4 §3.1) gains exactly one more `WHERE` clause: `distributed_packages.product_id = $instance->product_id`, alongside its existing version and tier filters. Nothing else about that method's logic changes.

## 2. Generalized routes and middleware

```php
Route::prefix('v1/license')
    ->middleware(['throttle:api', 'license.api.enabled', 'auth:sanctum', 'license.instance.usable'])
    ->group(function () {
        Route::get('verify', [LicenseVerificationController::class, 'verify'])->middleware('api.scope:license.verify');
        Route::get('updates/check', [LicensedUpdateController::class, 'check'])->middleware('api.scope:updates.check');
        Route::get('updates/{package}/download', [LicensedUpdateController::class, 'download'])->middleware('api.scope:updates.download');
        Route::get('themes/check', [LicensedThemeController::class, 'check'])->middleware('api.scope:themes.check');
        Route::get('themes/{package}/download', [LicensedThemeController::class, 'download'])->middleware('api.scope:themes.download');
    });
```

`v1/white-label/*` stays live as a **deprecated alias** pointing at the same controllers (route-level alias, not a code fork) for one release cycle, so nothing already deployed against the old path breaks the moment this phase ships — same non-breaking-rename discipline Phase 2 used for `WhiteLabelInstance extends LicensedInstance`.

`EnsureWhiteLabelApiEnabled` → `EnsureLicenseApiEnabled` (checks a generalized `Setting::getValue('license_api.enabled', false)`, product-agnostic — one global on/off, not per-product, since there's no scenario where the API is on for one product's instances and off for another's). `EnsureWhiteLabelInstanceUsable` → `EnsureLicensedInstanceUsable` (identical logic, `$request->user() instanceof LicensedInstance`, same `last_checked_in_at` stamp, same `WhiteLabelActivityLogger::record()` call — renamed to `LicensedInstanceActivityLogger` for consistency, table renamed `white_label_api_logs` → `licensed_instance_api_logs` via the same rename-with-backfill discipline as everywhere else in this build).

## 3. New: `LicenseVerificationController::verify` — the heartbeat every installed product actually needs

This is the endpoint Frank described and Batch 4 never built (it only built update-checking, not general entitlement verification):

```php
class LicenseVerificationController extends Controller
{
    public function verify(Request $request)
    {
        $instance = $request->user(); // the LicensedInstance, resolved via Sanctum

        return response()->json([
            'product' => $instance->product->key,
            'status' => $instance->status,
            'tier_sort_order' => $instance->current_tier_sort_order,
            'unlocked_categories' => $instance->licensePlan?->tiers()
                ->where('sort_order', '<=', $instance->current_tier_sort_order)
                ->get()
                ->pluck('unlocks_feature_categories')
                ->flatten()
                ->unique()
                ->values(),
            'checked_at' => now()->toIso8601String(),
        ]);
    }
}
```

Every installed product (NaaraSim fork or any future Supreme Ideas SaaS) calls this on boot and on a scheduled interval (e.g. daily, via that product's own scheduler) — this is what "unblock the full capabilities on demand" actually means mechanically: the installed product caches the `unlocked_categories` list locally and feeds it into its own local copy of `FeatureFlags::enabled()`-style gating, refreshed every time this endpoint answers. If the instance's `status` ever flips away from `active` (suspended, e.g. for a disputed payment), the very next scheduled `verify` call is what actually locks the installed product back down — no separate "revoke" push mechanism needed, since every installed product is already polling this endpoint on its own schedule.

## 4. Admin: the Product Catalogue screen — CRUD on Phase 2's `products` table

New `Admin\ProductCatalogue` Livewire component, same `#[Layout('components.layouts.admin')]` + role gate as every other sensitive admin screen (Batch 4 §2's exact pattern):

- List/create/edit `products` rows: `key`, `name`, `description`, `is_active`, `api_base_url`.
- Manage that product's `product_feature_categories` (Phase 2 §2) inline — add/rename/retire categories scoped to this one product.
- Manage that product's `license_plans`/`license_plan_tiers` (Phase 2 §3) — this is literally "admin can create and assign flexible monetization options" from the vision doc, now correctly scoped per-product instead of a single global plan list.
- Upload/replace the `products.getting_started_pdf_path` file (Phase 6 §4's PDF requirement) — one upload field, reusing the same file-storage convention Phase 4 settled on for confidential handoffs.
- A read-only tab showing every `licensed_instances` row for this product (drill-down into that instance's `licensed_instance_api_logs` and `license_payment_transactions`, exactly matching Batch 4 §2's "everything about this brand in one place" design instinct — just now filterable by product instead of assuming there's only one).

## 5. Customer-facing: the "Ready-Made SaaS Platforms" catalogue page

- New public/authenticated page listing every `products` row where `is_active = true` **and** it has at least one published `license_plan` — a product with no pricing plan yet isn't sellable, so it's correctly absent from this list rather than showing a broken "buy" button.
- Each card: product name/description, its lowest tier's price as a "starting from," and two actions — **"Start a Cohurt"** (creates a new `cohurt_groups` row per Phase 5, `product_id` pre-filled) and **"Browse open groups for this product"** (pre-filters Phase 5's `/cohurt/browse` by this `product_id`).
- This is the missing first step in the funnel Phases 5–6 assumed existed: a user reads about NaaraSim (or whatever product is listed) here, then either starts or joins a Cohurt group for it — this page is where that journey actually begins.

## 6. Testing this phase

- Confirm `distributed_packages` backfill correctly resolves the old literal `'naarasim-whitelabel'` string to the `naarasim` product row with zero orphaned rows, and confirm the column is genuinely dropped afterward (not just deprecated).
- Hit `v1/license/verify` with a valid token for a licensed instance at tier 1 of a 3-tier plan; confirm `unlocked_categories` contains exactly tier 1's categories, not tier 2/3's.
- Suspend a `licensed_instances` row (`status = suspended`), confirm the next `verify` call reflects that status change, and confirm `EnsureLicensedInstanceUsable` actually blocks the update/theme endpoints for a suspended instance while still allowing `verify` itself to answer (a suspended instance needs to be able to ask why it's suspended, not get a blanket 403 that looks like a network fault).
- Confirm the old `v1/white-label/updates/check` alias route still functions identically to `v1/license/updates/check` for this transition period.
- Confirm the customer-facing catalogue page never lists a product with zero published `license_plans`, and confirm both its action buttons pre-fill the correct `product_id` on the resulting Cohurt screens from Phase 5.

---

*The Sanctum-tokenable/scopes pattern, the `ApiClient`/`ApiScope` reuse, and the registry-plus-activity-log design are Batch 4's confirmed, already-proven architecture — this phase widens their scope to `product_id` rather than replacing any of it. Phase 8 builds the CEO analytics dashboard, AI training panel, and the consolidated audit log across everything Phases 1–7 have produced.*
