# Supreme Ideas CRM — Master Build Blueprint
## Phase 10 of 10 — Hardening Pass

**Companion to:** all nine preceding phases. This phase does not add new features — it closes every open flag raised along the way, verifies every guardrail actually holds end-to-end rather than just at the one point it was built, and produces the master QA runbook for taking this build to production.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. Core Agency OS ✅
4. Invoicing, Deposit-Split Payments & Confidential Handoff ✅
5. Cohurt — Groups & WhatsApp-style Collaboration Layer ✅
6. Cohurt — Funding, Approval & License Issuance Loop ✅
7. Multi-Product Catalogue & Per-Product API Contract ✅
8. CEO/Admin Analytics, AI Training Panel & Audit Log ✅
9. Update/Patch Distribution to Installed Products ✅
10. **Hardening Pass** ← this document

---

## 0. Read this first — every open flag from Phases 1–9, in one place

Nine documents each corrected or flagged something rather than silently assuming. None of them get resolved by default — this section is the checklist to actually close them before go-live:

| Raised in | Open item | Resolution needed this phase |
|---|---|---|
| Phase 2 | Does the original NaaraSim keep its own independent license system, or does everything point at this CRM as the one master? | **Decision required from Frank before §3 below is finalized** — affects every installed instance's `api_base_url` |
| Phase 4 | Deliberately skipped Spatie Media Library and Laravel Cashier (named in the vision doc) in favor of what already exists | Confirm no later phase quietly re-introduced either package as a dependency; grep `composer.json` before sign-off |
| Phase 5 | `app/Services/WhatsApp` is a Cloud API client, not a group-chat framework — corrected | Confirm Phase 6's optional "send invite via real WhatsApp" idea (noted as a future nice-to-have) was not accidentally half-built anywhere; it wasn't scoped into any phase, so it should not exist in the codebase yet |
| Phase 8 | `ConnectivityAnalyticsService` was missed in Phase 1's strip list | **Verify deletion actually happened** — if Phase 1 already shipped before this was caught, this is a follow-up removal, not just a note |
| Phase 8 | Single-tenant vs. future white-label CRM — affects `agency_settings`/voice-cloning shape | **Decision required from Frank** — if the CRM itself may later be resold, `ElevenLabsVoice`'s single global `voice_id` needs to become per-tenant before that day, not after |

Ship this phase's remaining sections regardless of the two decisions above — nothing below depends on their answer — but do not consider the build production-ready until both are explicitly resolved.

---

## 1. Guardrail audit — every financial or confidential AI action, checked against the vision doc's own rule

The vision doc's guardrail is explicit: *"The AI must have human-approval checkpoints for anything financial... and for releasing confidential files."* Phases 3–4 built the first instances of this (`ai_actions_log.required_approval`, invoice `pending_approval` status, confidential handoff with no AI-reachable code path). This phase is the audit that confirms it holds **everywhere**, not just at the two places it was first built:

- [ ] `DraftInvoiceFromProject` (Phase 4) — confirmed cannot reach `sent` without a CEO action. Re-verify after Phase 8's AI Training Panel changes (tone/prompt edits should never be able to change *what gets auto-approved*, only *how something is worded*).
- [ ] Cohurt customization approval (Phase 6 §3) — already human-only (`CohurtApprovalService::approve()` is an admin controller action, not an AI job). Confirm no Phase 8 dashboard shortcut or bulk-action was added that could approve multiple pending requests without individual review.
- [ ] Confidential handoff (Phase 4 §4) — confirmed no automation entry point exists. Re-confirm after Phase 6's PDF-attachment and Phase 9's package-upload features, since both involve file handling and are easy places to accidentally reuse a permissive upload path.
- [ ] Product Catalogue price/plan edits (Phase 7 §4) — this is "changing prices," named explicitly in the vision doc's guardrail. Confirm this admin screen requires the same CEO/staff role gate as confidential handoff, and add an `Auditor::log()` call on every plan/tier price change if one isn't already there (Phase 7's document didn't explicitly specify this — treat its absence as a gap to close now, not an oversight to carry forward).
- [ ] License API `/verify` endpoint (Phase 7 §3) — read-only by design, cannot itself change tier or price; confirm no write path was accidentally exposed on this route during Phase 9's integration work.

## 2. Transactional integrity — multi-step flows that must succeed or fail as one unit

Several flows across this build perform multiple database writes that must not be allowed to partially complete:

- **Cohurt customization approval (Phase 6 §3, steps 1–8)** — releasing contributions, creating the `licensed_instances` row, computing tier, generating the license key, and writing the ledger row must be wrapped in a single `DB::transaction()`. If key generation fails after contributions are already marked `released`, that's a real money-and-trust problem — wrap it now.
- **Cohurt rejection + refund (Phase 6 §3)** — refunding every `held` contribution must also be one transaction; a partial refund on failure is the same class of problem as above.
- **Update package apply (Batch 2, unchanged)** — already transactionally safe by design (snapshot + rollback); no action needed, listed here only to confirm it was checked, not skipped.
- **Registration-with-invite redirect (Phase 5 §2)** — user creation and `cohurt_group_members` row creation should be one transaction; a user who registers but fails to join their intended group due to a mid-request failure is a confusing, hard-to-diagnose support burden.

## 3. Security review

- **Token-to-product binding is already safe by construction, confirmed:** a Sanctum token belongs to one specific `licensed_instances` row, which has a fixed `product_id` from creation — there is no code path where a valid token for one product's instance can be presented against another product's data, independent of Phase 9's manifest-content check. Phase 9's guard protects against a *mismatched package being applied*; this note confirms the *API layer itself* was never actually at risk of cross-product access — two different protections, both now verified, neither redundant.
- **Rate limiting** — confirm `throttle:api` (already present on Phase 7's routes) has sane limits for a public-facing endpoint like `/v1/license/verify`, which every installed product calls on a schedule; too aggressive a throttle breaks legitimate heartbeat traffic, too loose invites abuse. Set this deliberately, don't leave it at a framework default without checking.
- **Cohurt open-group browse (Phase 5 §3)** is genuinely public/low-friction by design (that's the point — new users without an invite can find a group). Confirm it exposes group name/description/product/member-count only — never contribution amounts or any contributor's identity, which stay behind the `cohurt_group_members` authorization check.
- **Card data / PCI boundary (Phase 4 §3)** — the verification that no raw card field passes through any gateway adapter should not remain a one-time manual grep. Add an automated CI check (a simple regex test scanning the diff for field names like `card_number`, `cvv`, `cvc`, `expiry` outside of the vendor gateway SDKs themselves) so this stays true as the codebase keeps growing past this ten-phase build.

## 4. Data retention — flagged as an open decision, not invented here

This build accumulates several categories of sensitive records: KYC data (reused service, Phase 1), confidential handoff files and their download logs (Phase 4), full Cohurt contribution ledgers (Phase 6), and AI action logs containing brief/proposal content (Phase 3). No retention policy was specified anywhere in the source material for this build, and none is invented here — this is a decision for Frank (and potentially a lawyer, given KYC and financial records are involved) rather than a default this document should silently pick. Recommendation: resolve this before the platform holds real client KYC/financial data at scale, not after.

## 5. Master go-live QA runbook — every phase's testing section, in one pass

Before this build goes to production, run the full testing checklist from every phase's own document, in this order (later phases depend on earlier ones being genuinely correct, not just individually tested in isolation):

1. Phase 1 — fresh boot, login, Features screen, Preloader Studio, no dead nav links
2. Phase 2 — cross-product category isolation, rename migration integrity, independent tier gating per product
3. Phase 3 — Wizard flow integrity, queued timeline generation, client/CEO board visibility separation
4. Phase 4 — invoice approval gate, wallet settlement, confidential handoff access control + expiry
5. Phase 5 — invite redirect flow, open-group discovery filtering, group chat authorization
6. Phase 6 — funding threshold trigger, approval issuing a correct license, rejection refunding every contributor, solo-vs-group parity
7. Phase 7 — package/product backfill integrity, `/verify` tier accuracy, suspended-instance behavior, catalogue listing correctness
8. Phase 8 — analytics reconciliation, voice-clone playback, audit trail tab separation
9. Phase 9 — product-mismatch rejection, targeted-vs-broadcast delivery, ticket auto-resolve/reopen
10. This phase's own checklist items (§1–§3) — run last, since they depend on every other phase's features existing to audit

Only once every item across all ten phases passes together, on the same environment, in the same run, is this build ready to carry real client money and real licensed customers.

---

*This phase closes the ten-phase Supreme Ideas CRM build exactly as scoped at the start: a forked, stripped, and generalized NaaraSim codebase carrying an agency operating system, a group-funded SaaS licensing layer, and a multi-product license/update authority — with every deviation, correction, and open decision along the way surfaced plainly rather than smoothed over, per the standing "no mistakes" instruction this build was run under from Phase 1 onward.*
