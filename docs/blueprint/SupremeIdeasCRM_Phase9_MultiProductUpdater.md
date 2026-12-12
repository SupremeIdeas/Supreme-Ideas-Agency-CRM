# Supreme Ideas CRM — Master Build Blueprint
## Phase 9 of 10 — Update/Patch Distribution to Installed Products (Multi-Product Updater)

**Companion to:** Phase 6 §5 (Cohurt update-request escalation), Phase 7 (generalized catalogue/API contract), and NaaraSim Updater Batches 1–3 (package format, apply engine, theme installer) and Batch 5 (subscriber-side updater screen) — this phase generalizes the *subscriber* side of the Updater the same way Phase 7 generalized the *publisher* side, and closes the loop back to Cohurt's ticket system.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. Core Agency OS ✅
4. Invoicing, Deposit-Split Payments & Confidential Handoff ✅
5. Cohurt — Groups & WhatsApp-style Collaboration Layer ✅
6. Cohurt — Funding, Approval & License Issuance Loop ✅
7. Multi-Product Catalogue & Per-Product API Contract ✅
8. CEO/Admin Analytics, AI Training Panel & Audit Log ✅
9. **Update/Patch Distribution to Installed Products** ← this document
10. Hardening Pass

---

## 0. Read this first — what's already safe to build on, and the one gap this phase exists to close

Batch 2's apply pipeline (verify → compatibility check → pre-flight → snapshot → maintenance mode → apply files → run migrations → health-check gate → exit maintenance) and its rollback mechanism are **already product-agnostic by construction** — they operate on whatever payload a `.naaraupdate` file contains and whatever backup `spatie/laravel-backup` snapshot it rolled back from. Nothing about that pipeline needs to change for a second, third, or tenth product. Phase 9 does not touch Batch 2.

The one real gap, confirmed by inspection: Batch 1's manifest schema has `"product": "naarasim-core"` as a **literal string**, and Batch 5's subscriber-side `WhiteLabelUpdateClient` never checks it against anything — because when there was only one product, there was nothing to check it against. **This is the safety hole this phase exists to close:** without a check, a package built for one product could theoretically be applied to an installation of a different product, because nothing on the subscriber side today would stop it. Phase 7 already added `product_id` to the publisher-side `distributed_packages` table; this phase adds the matching subscriber-side guard.

---

## 1. Subscriber-side product identity check — the critical addition

Every installed product already has a `PRODUCT_KEY` env var (set at install time, per Phase 2 §5). `WhiteLabelUpdateClient` is renamed `LicensedUpdateClient` (matching Phase 7's `v1/license/*` routes, with the same deprecated-alias transition period) and gains exactly one new guard, inserted **before** Batch 2's apply pipeline is ever invoked:

```php
class LicensedUpdateClient
{
    public function apply(string $packagePath): ApplyResult
    {
        $manifest = UpdatePackage::readManifest($packagePath); // Batch 1's existing reader

        if ($manifest['product'] !== config('app.product_key')) {
            throw new MismatchedProductException(
                "Refusing to apply a '{$manifest['product']}' package to a '"
                . config('app.product_key') . "' installation."
            );
        }

        return app(UpdaterEngine::class)->apply($packagePath); // Batch 2, untouched
    }
}
```

This single check is the entire generalization this phase needed to make the subscriber side safe for a world with more than one product — everything after it is Batch 2's already-proven pipeline, called exactly as before.

## 2. Publisher-side: turning a Cohurt update request into a shipped package

This is the workflow that makes Phase 6 §5's `cohurt_update_requests` ticket actually resolve into something real, rather than sitting open forever:

1. CEO reviews an open `cohurt_update_requests` ticket (or a general product bug/feature backlog item — tickets aren't the only source of updates) inside the Phase 7 Product Catalogue screen's per-product tab.
2. Claude Code builds the fix/feature against that product's codebase and runs Batch 1's existing package-build Artisan command, scoped to that product's `key` (populates `manifest.product` correctly — no manual editing of the manifest, the build command reads it from the same `products.key` Phase 2/7 already established as the source of truth).
3. CEO uploads the resulting `.naaraupdate` file through the Product Catalogue screen (extends Phase 7 §4's per-product tab with an "Upload Update Package" action) — this creates the `distributed_packages` row with `product_id` already set correctly from context, not typed in by hand.
4. **Targeting** — a new nullable `target_licensed_instance_id` column on `distributed_packages`:
   - `null` → broadcast: any `licensed_instances` row of the matching `product_id` and eligible tier picks this up on its next `v1/license/updates/check` poll (Phase 7's existing filtered query, unchanged).
   - set → targeted hotfix: only that one specific instance sees this package, which is what a Cohurt-ticket-driven fix usually wants (the group that reported the problem gets the fix first, without pushing an unreviewed patch to every other customer on that product).
5. If linked to a `cohurt_update_requests` row, that row's `status` flips from `open` to `shipped` at the moment the package is published — not when it's downloaded or applied, since "shipped" describes the CEO's action, not the installed product's.

## 3. Closing the loop — outcome reporting ties back to the ticket

Batch 5 §4 already built an outcome-report endpoint (the installed product posts back success/failure after attempting to apply a package). This phase adds exactly one thing to it: if the applied package's `distributed_packages.target_licensed_instance_id` links to a `cohurt_update_requests` row, the outcome report updates that ticket automatically —

- **Success** → ticket status confirmed `shipped` (already set in §2.5) gets a `resolved_at` timestamp and an internal note recording the applied version.
- **Failure/rollback** (Batch 2 §2's auto-rollback fired) → the ticket automatically **reopens** to `open` with the rollback reason attached as an internal note, so the CEO sees "this fix didn't apply cleanly" inside the same ticket thread the request came from, rather than having to cross-reference the Updater's own logs against the Cohurt ticket list separately.

This is the "revert and back up feature in case anything goes wrong so they create tickets again" mechanism Frank described — except it doesn't require the customer to manually re-open a ticket, because a failed apply reopens it automatically from data the platform already has.

## 4. What this phase deliberately does not touch

- Batch 2's apply/rollback/health-check pipeline — zero changes, per §0.
- Batch 3's theme installer — gets the identical §1 product-identity guard (same `LicensedUpdateClient` gate covers both code packages and theme packages, since both carry the same `manifest.product` field), but no other change.
- Phase 7's `v1/license/updates/check`/`download` endpoints — already correctly filtered by `product_id` and tier from Phase 7; this phase's `target_licensed_instance_id` addition is one more optional `WHERE` clause on the same existing query, not a new endpoint.

## 5. Testing this phase

- Attempt to apply a package with `manifest.product = 'naarasim'` against an installation configured with `PRODUCT_KEY=supreme_ideas_crm_whitelabel`; confirm `MismatchedProductException` fires and confirm Batch 2's pipeline is never invoked (no snapshot taken, no maintenance mode entered) — the guard must short-circuit before any of Batch 2's side effects begin, not just fail loudly partway through.
- Publish a targeted package against one specific `licensed_instances` row; confirm no other instance of the same product ever sees it in their `updates/check` response.
- Simulate a successful targeted apply linked to an open `cohurt_update_requests` row; confirm the ticket shows `resolved_at` and the correct version note.
- Simulate a failed apply (forced rollback) on the same setup; confirm the ticket reopens automatically with the rollback reason visible, and confirm the `licensed_instances` row itself is left in its pre-update, rolled-back state exactly as Batch 2 already guarantees.
- Confirm a broadcast (untargeted) package still reaches every eligible instance of the correct product/tier exactly as Phase 7's existing filtered query already proved.

---

*The one substantive addition this phase makes to a mature, already-tested seven-batch Updater system is the product-identity guard in §1 — a gap that only became a real risk once Phase 2 introduced the possibility of more than one product, and is closed here rather than left for whoever builds the second real product to discover the hard way. Phase 10 is the final hardening pass across everything Phases 1–9 have built.*
