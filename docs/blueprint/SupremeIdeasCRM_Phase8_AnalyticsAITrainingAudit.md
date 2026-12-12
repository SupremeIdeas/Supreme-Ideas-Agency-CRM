# Supreme Ideas CRM — Master Build Blueprint
## Phase 8 of 10 — CEO/Admin Analytics, AI Training Panel & Audit Log

**Companion to:** Phases 1–7. This phase gives the CEO the two dashboards the vision doc named (revenue analytics, AI voice/tone training) and consolidates every audit trail Phases 3–7 have been writing into one place to actually look at.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. Core Agency OS ✅
4. Invoicing, Deposit-Split Payments & Confidential Handoff ✅
5. Cohurt — Groups & WhatsApp-style Collaboration Layer ✅
6. Cohurt — Funding, Approval & License Issuance Loop ✅
7. Multi-Product Catalogue & Per-Product API Contract ✅
8. **CEO/Admin Analytics, AI Training Panel & Audit Log** ← this document
9. Update/Patch Distribution to Installed Products (multi-product Updater)
10. Hardening Pass

---

## 0. Read this first — one more correction, plus a real open question

**Correction to Phase 1's blanket "Analytics is generic, keep it all":** direct inspection for this phase found `app/Services/Analytics/` actually holds **two** services, not one uniform engine — `PlatformAnalyticsService` (genuinely generic) and `ConnectivityAnalyticsService`, whose own docblock and imports (`EsimOrder`, `EsimPlan`, `EsimUsageSnapshot`, `SmsOrder`) confirm it's eSIM/Numbers-specific. **`ConnectivityAnalyticsService` should have been in Phase 1's removal list and was missed.** Flagged here rather than left silently wrong: if Phase 1 has already run, delete it now as a follow-up before building on `PlatformAnalyticsService` in §1. This is the same kind of miss as Phase 5's WhatsApp correction — caught by actually re-checking the code for the phase that touches it, not assumed correct because an earlier phase said so.

**Open question for Frank, not silently decided:** the pasted vision doc's schema names `agency_settings: trained voice_id, AI tone, branding` — worded as if **each deployment might itself be white-labeled to a different agency**, each training their own voice. Is Supreme Ideas CRM staying single-tenant (only ever run by Supreme Ideas Agency itself), or could it later be sold/white-labeled to other agencies the way NaaraSim is? `ElevenLabsVoice` today reads one global `config('services.elevenlabs.voice_id')` — fine for single-tenant, wrong shape if this CRM itself becomes a resold product. §2 below is written single-tenant (matches what exists today and what Frank has described building this CRM *for*, not to resell) — but this is flagged explicitly so the decision is made on purpose, not discovered as a limitation later.

---

## 1. CEO Analytics Dashboard — built on `PlatformAnalyticsService`, not a new engine

New `Admin\CeoAnalytics` Livewire component, same admin-layout/role-gate pattern as every other admin screen in this build. Widgets, each backed by a method on the existing `PlatformAnalyticsService` (extended with new query methods, not a new service class):

- **Revenue** — from `invoices`/`invoice_installments` (Phase 4): paid vs. pending, deposit vs. completion split breakdown, revenue by product (joins through `projects` → `workspaces`, and separately through Cohurt's `licensed_instances` → `products` for SaaS license revenue) — the two revenue streams named in the vision doc (agency services + SaaS license sales) shown side by side, not blended into one number that hides which business line is actually working.
- **Subscription/growth (KPIs)** — active `workspaces`, `projects` by status, `cohurt_groups` by status (forming/funded/approved), member growth over time.
- **Project pipeline** — a funnel view of `projects.status` counts (brief_intake → timeline_generated → invoiced → paid → in_progress → in_review → completed), surfacing where projects are actually getting stuck.
- **License/product health** — from Phase 7's catalogue: active `licensed_instances` per product, tier distribution, and a simple staleness flag (`last_checked_in_at` older than N days) — an installed product that's stopped calling `/v1/license/verify` is worth the CEO knowing about, independent of anything being wrong with its license status.

All chart data goes through `chart_display_v0`-style inline charts consistent with the rest of the app's existing dashboard visual language — no new charting library introduced for this one screen.

## 2. AI Training Panel — voice, tone, and the Claude "brain" configuration

New `Admin\AiTrainingPanel` Livewire component:

- **Voice cloning (ElevenLabs):** reuses the existing `voice_replies` feature flag and `ElevenLabsVoice` service exactly as-is — this screen just adds an upload-a-voice-sample-to-clone flow (ElevenLabs' own voice-cloning API call, wrapped in this same service) and writes the resulting `voice_id` to `config('services.elevenlabs.voice_id')` via `Setting::setValue()`, the same settings-storage convention every other provider key already uses. No new voice pipeline — the existing `SupportReply`/`ElevenLabsVoice` code that already turns Claude's text into spoken chat replies (confirmed live in the fork) is what plays this cloned voice back; this screen only controls *which* voice it uses.
- **Tone/training data:** a text area (or structured prompt-template fields) stored as a `Setting` value, injected into the system prompt of every AI-driven interaction that exists so far — the Brief-Intake Wizard's chat shell (Phase 3), Cohurt update-request ticket replies (Phase 6 §5), and the client-facing landing chat (vision doc's "AI Chat landing page," a screen this phase adds as a thin front-end onto the existing `Support` engine, reusing its qualification/reply logic rather than building a second chat engine for lead capture specifically).
- **Guardrail visibility, not just configuration:** this screen also surfaces, read-only, which AI actions currently require human approval (`ai_actions_log.required_approval` rows, Phase 3 §5, plus the financial/confidential-file guardrails already hard-coded in Phases 3–4) — so the CEO can see the safety boundaries in one place even though this phase doesn't add a UI to loosen them. Loosening those guardrails is explicitly out of scope for any phase in this build; see Phase 10.

## 3. Consolidated Audit Log — two existing tables, one screen, not one merged table

Confirmed by inspection: `App\Support\Auditor::log()` (writing to a general-purpose `AuditLog` model) already exists and is the platform-wide admin/staff action trail. Phase 3 separately built `ai_actions_log` specifically for AI-authored actions with an approval workflow (`required_approval`/`approved_by`/`approved_at`). **These stay two separate tables** — they answer different questions (`AuditLog`: "what did a human do," `ai_actions_log`: "what did the AI do and was it approved") and merging them would blur exactly the CEO-vs-AI distinction the vision doc's guardrails are built around.

New `Admin\AuditTrail` Livewire component presents both as two tabs of one screen:
- **Staff/Admin Actions** tab — reads `AuditLog`, filterable by user, action, date range. Every mutation Phases 4–7 perform through `Auditor::log()` (invoice approval, confidential handoff release, Cohurt customization approval, license payment approval) already writes here with zero new instrumentation needed — confirming Phases 4–7's design choice to call `Auditor::log()` at each of those points was the right one, and it pays off exactly here.
- **AI Actions** tab — reads `ai_actions_log`, filterable by `action_type`, `required_approval`, and whether it's still pending vs. approved. This is where the CEO actually exercises the review Phase 3 built the gate for.

## 4. Testing this phase

- Confirm `ConnectivityAnalyticsService` is fully removed (or flagged in a tracked follow-up ticket if Phase 1 already shipped to production) before this phase's dashboard code is written against `PlatformAnalyticsService` — don't accidentally leave a dead import path lying around.
- Confirm the revenue widget correctly separates agency-service revenue (via `projects`) from SaaS-license revenue (via `licensed_instances`) and that the two numbers, summed, equal the platform-wide total shown elsewhere (e.g. the wallet ledger total) — a reconciliation check, not just a rendering check.
- Clone a test voice via the AI Training Panel, confirm the resulting `voice_id` actually plays back correctly the next time `SupportReply` synthesizes a spoken reply — not just that the setting saved.
- Confirm the Audit Trail's two tabs never show cross-contaminated rows (an `AuditLog` row never appears in the AI Actions tab and vice versa) and confirm filtering by date range works identically on both tabs.

---

*The `ConnectivityAnalyticsService` correction and the single-tenant-vs-white-label open question are both flagged here because this phase is the first one to actually open `app/Services/Analytics/` and the voice-synthesis code closely enough to notice them — consistent with the standing practice in this build of correcting an earlier phase's assumption openly rather than quietly building around it. Phase 9 builds the multi-product Updater that ships patches to every `licensed_instances` row this phase's dashboard now reports on.*
