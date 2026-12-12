# Supreme Ideas CRM — Phase 2 Design Proposal (superseded, kept for its code-reality findings)

**Status: superseded by the real `SupremeIdeasCRM_Phase2_LicenseAuthority.md`,** re-sent by the
owner and now committed alongside this file. This document was written before that — from the
one-line phase title alone, plus a full read of the existing code — to avoid guessing at a
foundational schema with no spec at all. Kept rather than deleted because its code-reality
findings turned out to matter: **the real spec's own §0 assumes a `LicenseEntitlement`/
`license_plans`/`license_plan_tiers`/`LicenseFeatureCategories` architecture, from a
"`NaaraSim_Updater_Batch6_LicenseAuthority.md`, inspected directly" — and none of those four
names exist in this fork OR in live NaaraSim (520+ commits past this fork's point; checked
directly).** The real spec's own stated intent — "it takes the one that already exists...
and generalizes its vocabulary," "same tables... widened to cover a products dimension" — only
resolves against what's actually wired in this codebase: `WhiteLabelLicensePlan`,
`WhiteLabelInstance`, `WhiteLabelLicenseService`, `FeatureEntitlements`, `FeatureLocks`. The
implementation in this phase's commits generalizes *those*, applying the real spec's renaming
pattern (§4's `WhiteLabelInstance` → `LicensedInstance` + deprecated alias) and its `products`/
`product_feature_categories` tables (§1–§2, built verbatim) — not the hypothetical classes
§0 names. See `SupremeIdeasCRM_Phase2_LicenseAuthority.md` for the actual spec this phase was
built against; the rest of this document is the original investigation that found the gap.

## What exists today (NaaraSim-specific, all real, all working)

The current "License Authority" is NaaraSim's white-label reseller program — someone pays to run
their own branded deployed copy of NaaraSim. It is substantial, not a toy:

- **`WhiteLabelInstance`** (14 migrations' worth of fields): the registered brand instance. It IS
  the Sanctum tokenable for the instance's own API calls back to master. Carries status
  (pending/active/suspended/rejected/approved_awaiting_funds), `tier` (normal/extended — an
  ordered entitlement, extended ⊇ normal), `entitlement_level`, self-service fields, theme add-on
  choice + snapshotted price, upgrade-installment fields, activation domain fingerprint, approval
  queue timestamp, skin allowance override.
- **`WhiteLabelLicensePlan`**: the seeded, admin-editable plan catalog (`basic`/`medium`/
  `extended`/`extended_v2`), each with a `tier`, `support_level` (standard/priority), and
  Setting-backed resell-open flags + auto-close sale-ceiling thresholds (200/2000 by default).
- **`WhiteLabelLicensePayment`**: payment records tied to a plan + instance.
- **`WhiteLabelLicenseService`** (829 lines): the actual License Authority — `register()`
  (self-service request), `issueLicense()`/`approveAndActivate()` (admin review → wallet charge
  via `WalletService` + `PlatformEarningsService` → key issuance), `activateWithKey()` (exchanges
  a license key for a Sanctum token — the credential-split design: license key = durable
  enrolment credential, Sanctum token = rotatable operational bearer credential), revocation,
  upgrade-installment handling, 8 notification classes for every state transition.
- **`PackageBuilder`/`PackageVerifier`/`PackagePublisher`/`PackageDistribution`/`UpdateApplier`/
  `ThemeInstaller`**: the actual update-package pipeline (sign → verify Ed25519 → distribute →
  apply), gated by `tier` via an ordering (a package requiring `normal` is available to `normal`
  and `extended`; a package requiring `extended` only to `extended`).
- **`config/updater.php`'s `product_identifier`**: already fixed in Phase 1 to
  `supreme-ideas-crm-core` instead of `naarasim-core` — but nothing else in this stack is
  product-aware. There is exactly one implicit product (NaaraSim) baked into every table, every
  service method's business logic (wallet charges, theme add-on pricing, resell ceilings), and
  every notification's copy.

**NaaraSim's own `CLAUDE.md` is explicit that this exact system (`WhiteLabelInstance`/
`WhiteLabelLicensePlan`/`WhiteLabelLicensePayment`, the issuer, the oversight/distribution
registry) was *removed* from NaaraSim's white-label child forks on purpose — children are
consumers, never a hub.** Supreme Ideas CRM is explicitly the opposite: not a child, but intended
to *become* the hub for every product Supreme Ideas Agency sells. That's the whole premise of
"generalize," per this project's own `CLAUDE.md`.

## What "generalize — product-agnostic master registry" most plausibly means

Reading between NaaraSim's existing design and this fork's stated purpose, "generalizing" likely
means: the same credential-split license/token model, the same signed-package pipeline, the same
tier/entitlement ordering — but keyed to a `product_id` instead of having exactly one product
hardcoded everywhere. A white-label instance of *NaaraSim* and (eventually) a licensed install of
some *other* Supreme Ideas product would both be rows in the same tables, distinguished by which
product they belong to, each with their own plan catalog/pricing/resell rules.

**Open questions only the real spec (or the owner) can answer — do not guess past these:**
1. Does every current `WhiteLabel*` field genuinely generalize (e.g. `theme_addon` — is that a
   NaaraSim-only concept, or does every future product get its own per-product add-on catalog)?
2. Do existing NaaraSim rows get migrated into the new generalized shape, or does NaaraSim simply
   become `product_id = 1` with its existing rows untouched and only *new* products use the
   generalized path?
3. Should the renamed-and-generalized models still live under `App\Models\WhiteLabel*` namespacing
   (now misleading for a multi-product registry) or get renamed (e.g. `LicensedInstance`,
   `LicensePlan`, `LicensePayment`) — and if renamed, is that a Phase 2 task or deferred to the
   optional cleanup pass Phase 1 described?
4. Per-product wallet/earnings split: does `PlatformEarningsService` need to know which product a
   charge belongs to, or is all license revenue fungible into one Supreme Ideas Agency ledger
   regardless of product?
5. Does the signed-package pipeline (`PackageBuilder`/`PackageVerifier`) need a *second* signing
   keypair per product, or does Supreme Ideas Agency sign every product's packages with one
   private key regardless of which product the package is for?

## What this session actually implemented — the safe, additive, zero-regression slice

Given the five open questions above, touching `WhiteLabelLicenseService` or its 14-migration
table today would be guessing at answers that materially change the resulting schema — exactly
the kind of expensive, hard-to-undo mistake Phase 1's own revision note was written to avoid
repeating. So this phase's first real commit is deliberately narrow:

- A new `products` table + `Product` model: the literal "master registry" the phase title names.
  Nothing else reads or writes to it yet. Seeded with exactly one row (NaaraSim, product_identifier
  `naarasim-core`, since that's what packages built by the actual NaaraSim master repo will stamp
  into their manifests) plus Supreme Ideas CRM's own row (`supreme-ideas-crm-core`, matching
  `config('updater.product_identifier')`).
- Nothing in `WhiteLabelInstance`/`WhiteLabelLicensePlan`/`WhiteLabelLicensePayment`/
  `WhiteLabelLicenseService` was touched. Zero regression risk, because nothing that exists today
  changed behavior.

This is a foundation to build the real generalization on once the five questions above are
answered — either from the re-sent blueprint doc, or from the owner directly — not the
generalization itself.
