# CLAUDE.md — Supreme Ideas Agency CRM Project Brief

> Claude Code reads this file automatically at the start of every session.
> It is the permanent context for this project. Do not delete it.
> The phase blueprints are `docs/blueprint/SupremeIdeasCRM_Phase1..10_*.md` in this repo.
> This codebase is a **fork of NaaraSim** (SupremeIdeas/NaaraSim, commit `7d062b7`, 2026-10-20).
> **Never push to, or otherwise modify, the NaaraSim repo from this project.** This fork exists
> so Supreme Ideas CRM can reuse NaaraSim's generic infrastructure (wallet, payments, KYC,
> merchants, support, theming, admin shell, the Updater/License-Authority system, etc.)
> without touching the source repo in any way.

---

## HOW WE BUILD (read this first)

- **You are the single developer.** No multi-agent orchestration. Build **one phase at a time**,
  in the order listed in `docs/blueprint/` (Phase 1 → 10), and in `PROGRESS.md`'s NEXT section.
- **Never start a phase whose dependency phase isn't finished** and passing its own deliverable
  checklist (each blueprint file ends with one).
- **After every task, update `PROGRESS.md`** (move finished work to DONE, put the exact next
  step at the top of NEXT) — same discipline NaaraSim used.
- **Test money paths on SANDBOX keys only.**

## WHY THIS FORK EXISTS

NaaraSim sells eSIM data plans and virtual/verification phone numbers. Supreme Ideas CRM is a
**full product fork of that same codebase** — not a white-label instance of NaaraSim — intended
to become Supreme Ideas Agency's own internal agency-operations platform (client workspaces,
briefs, timelines, invoicing, group collaboration, and eventually the master license authority
for every SaaS product Supreme Ideas sells, NaaraSim included). See
`docs/blueprint/SupremeIdeasCRM_Phase1_ForkAndStrip.md` for the full rationale.

**Owner:** Frank Charles Ebubedike, Supreme Ideas Agency, Onitsha, Nigeria.

## DISCONNECT-FIRST, NOT DELETE-FIRST (Phase 1 — done, 2026-11-16)

Phase 1 is complete. eSIM/Numbers/GiftCards/NCI code was **disconnected, not deleted**: routes
commented out, nav entries removed, the two eSIM/gift feature flags removed from the registry,
provider-dependent scheduled jobs unscheduled, and two Preloader Studio page-type registrations
removed. The actual service code (`app/Services/eSIM`, `SMS`, `NCI`, `Voice`, `Routing`,
`GiftCards` and their models/migrations) is **untouched on disk** — it is dormant, not deleted.

**Two exceptions kept deliberately live** (`numbers` and `numbers.messages` routes): the
onboarding Wizard, Business Suite's dashboard/compose button, and N2N chat's "text this
contact" action all call these route names unconditionally. Disconnecting them would have 500'd
those *kept* features instead of just hiding a dead link, so `GetNumber`/`Messages` stay
reachable — they're just not marketed anywhere (no nav entry, no dashboard showcase card).

**Do not re-enable eSIM/Numbers/GiftCards navigation, feature flags, or scheduled jobs** without
re-reading `docs/blueprint/SupremeIdeasCRM_Phase1_ForkAndStrip.md` §2 first — it lists exactly
what this phase does *not* do (does not delete the service folders, their models, their DB
tables/migrations, or their tests).

**The optional cleanup path** (physically deleting a dormant folder) is one folder per session,
only after confirming nothing routes to, imports, or schedules anything in it — see
`SupremeIdeasCRM_Phase1_ForkAndStrip.md` §6. Not urgent; dormant code is a cosmetic cost, not a
correctness or security one.

## LICENSE AUTHORITY IS NOW PRODUCT-SCOPED (Phase 2 — done, 2026-12-12)

The white-label license system (`WhiteLabelLicensePlan`, `WhiteLabelLicenseService`,
`FeatureEntitlements`/`FeatureLocks`) now keys off a `products` table instead of having exactly
one implicit product baked in. **Read `docs/blueprint/SupremeIdeasCRM_Phase2_LicenseAuthority.md`
before touching any of it** — its own §0 describes a `LicenseEntitlement`/`license_plans`/
`LicenseFeatureCategories` architecture that was never actually built (checked directly against
this fork and live NaaraSim); what was actually generalized is the real classes above, via the
spec's own stated intent and its §4 renaming pattern. `docs/blueprint/
SupremeIdeasCRM_Phase2_DESIGN-PROPOSAL.md` has the full reasoning for that gap.

- `App\Models\WhiteLabelInstance` is now a `@deprecated` alias of `App\Models\LicensedInstance`
  (table `licensed_instances`, renamed from `white_label_instances`). **New code should use
  `LicensedInstance` directly; do not add new behavior to the `WhiteLabelInstance` alias class.**
- `App\Support\LicenseEntitlement::categoryUnlocked(string $productKey, string $category)` is the
  new product-aware entry point. It wraps the existing `FeatureEntitlements`/`FeatureLocks`
  enforcement — those two classes are unmodified and still the real mechanism on an actual
  white-label fork; `LicenseEntitlement` just adds the product-identity check.
- `App\Models\Product` is the master registry (`naarasim`, `supreme_ideas_crm` seeded so far).
  A new product this agency builds gets a row here before anything else references it.
- **Open decision the owner still needs to make before Phase 9** (multi-product Updater): does
  the original NaaraSim installation keep running its own independent copy of the license
  system for its own subscribers, or does it call out to this CRM as the one master for every
  product? See `PROGRESS.md` NEXT — nothing built in Phase 2 forecloses either answer.

## CORE AGENCY OS IS LIVE (Phase 3 — done, 2026-12-12)

`workspaces` → `creative_briefs`/`projects` → `milestones`/`tasks`, plus `ai_actions_log` as the
audit trail for every autonomous AI write. **Read
`docs/blueprint/SupremeIdeasCRM_Phase3_CoreAgencyOS.md` before touching this area** — its own
§0 reuse map names `app/Services/Wizard`, `app/Services/Builder` and `app/Services/Support` as
things to repoint; two of those three turned out, on direct inspection, to do something
unrelated to what §0 claims (Wizard is an eSIM/Numbers purchase-option classifier, Builder is
the marketing-site CMS page builder) — do not assume any phase's reuse map is accurate without
checking the real code first, the way Phase 1's own direct-inspection audit did.

- **`App\Livewire\Agency\BriefIntake`** is a small, self-contained step machine — it does not
  use Wizard. **`App\Jobs\GenerateProjectTimeline`** calls `App\Services\AI\AnthropicClient`
  directly — it does not use Builder's `PageBuilderService`.
- **The AI-assisted task-assignee suggestion never writes `tasks.assignee_id` by itself** —
  only the CEO's own `confirmAssignee()` click does. Keep that split if this flow is ever
  touched again; it's the one guardrail Phase 3's own §6 testing section calls out by name.
- `ai_actions_log.required_approval` is `false` for `generate_timeline` (nothing money-moving)
  and `true` for the assignee suggestion. Phase 4 is where this flag starts actually gating a
  money or file-release action — don't assume it already does.

## INVOICING + CONFIDENTIAL HANDOFF ARE LIVE (Phase 4 — done, 2026-12-12)

**Two load-bearing corrections to remember, both confirmed by reading the real code:**
`App\Services\Credits\CreditService` is NaaraCredits — non-monetary loyalty points
(check-ins, referral rewards) — **never use it for real money.** The actual USD wallet is
`App\Services\Wallet\WalletService`, but even that is the wrong target for an invoice
payment: it would credit the *paying client's own* spending power, which makes no sense for
money the agency earned. Invoice/installment money goes through
`App\Services\Platform\PlatformEarningsService::accrue()` instead — agency revenue, not
anyone's wallet.

- **`InvoiceInstallmentWebhookController` is a separate webhook from `PaymentWebhookController`**
  (the existing wallet top-up one) on purpose — do not merge them. The existing one is
  hard-wired to credit a wallet; this one settles to platform earnings. Both verify signatures
  and log to the same `webhook_logs` table, independently.
- **`Invoice::markSentAndSplit()` is the only code path that may set `status = 'sent'`** or
  create `invoice_installments` rows. If a future phase needs to send an invoice some other
  way, route it through this method — don't duplicate its logic.
- **`ConfidentialHandoffController`'s expiry check and download-logging live in one method** —
  keep them together if this is ever touched. An expired handoff is a plain 404 regardless of
  role, and only a successful serve writes a `confidential_handoff_downloads` row.

## COHURT GROUPS + CHAT ARE LIVE (Phase 5 — done, 2026-12-12)

**Never reuse `x-nia-glow-wrapper` outside the Nia/support-chat experience** — its own
docblock says so explicitly, and Cohurt's typing indicator already needed a plain
cache-backed equivalent instead (`CohurtGroupChat`'s `typingCacheKey()`/`whoIsTyping()`).
Same caution applies to any future reuse of a component whose docblock names what it's
*for* — check that list before assuming it fits a new use.

- **`CohurtInviteService::accept()` is the one shared path** both invite entry points
  (`CohurtInviteController` for an already-registered user, `RegisterResponse` for a brand
  new one) call. Don't duplicate its logic in either place.
- **`RegisterResponse` now has two session-flag redirects stacked** (the Cohurt pending
  invite, checked first, then the pre-existing white-label funnel continuation). If a future
  phase adds a third, keep the same "pull from session, redirect if present" shape — it's
  the established pattern for "this registration should land somewhere other than the
  default destination."
- **No broadcasting driver is configured in this fork** (`BROADCAST_CONNECTION=log`) —
  Cohurt chat polls (`wire:poll.2s`), same as the existing support chat. Don't introduce
  Reverb/Pusher for a single feature; if a future phase needs real broadcasting for a good
  reason, that's a platform-wide decision, not a per-feature one.
- **`cohurt_groups.is_open` groups have no funding progress shown yet on purpose** — Phase 6
  supplies the real numbers. Don't add a progress bar before then.

## PUBLIC SITE IS NOW THE REAL SUPREME IDEAS AGENCY SITE (owner request, 2026-12-13, in progress — see Portfolio section below for the current state)

`/`, `/about` and `/contact` serve `resources/views/agency/*` (a new `layouts.agency` shell),
not NaaraSim's `marketing.home`/`marketing.about`/`marketing.contact` (SiteContent CMS,
eSIM-flavoured mega menu, Wizard widget). Route **names** (`home`/`about`/`contact`) are
unchanged on purpose — only the views moved — so nothing elsewhere that calls `route('home')`
etc. broke.

- **Don't retrofit `layouts.marketing` for agency content.** It's deeply eSIM/Numbers-specific
  (Wizard widget, Naara-chat/brain/white-label mega-menu entries, convai support widget,
  SiteContent's `PAGES` constant, the 40-theme `ThemePreset` section-swap system). None of that
  applies to a creative agency's own site. `layouts.agency` only reuses the generic outer shell
  (`x-layouts.app` — doctype, fonts, dark mode, PWA/favicon) and writes its own header/mega-menu/
  footer from scratch.
- **Real scraped content, not CMS-editable.** Unlike the rest of the marketing site, agency
  pages are plain static Blade (hard-coded copy + `public/images/agency/*` assets) — not wired
  into `SiteContent`/the admin Pages editor/Section Builder. If this ever needs admin editing,
  that's a deliberate follow-up decision, not an oversight.
- **`/resources/{slug}` is the catch-all "coming soon" route** for every mega-menu/footer link
  to a page not yet built (legal policies, FAQ, Career, Blog, Affiliate, Become A Partner,
  Client Stories, the "More" policy list). Add a real page and drop its slug from that route
  when it's built — don't leave both a real route and the coming-soon fallback registered for
  the same slug.
- **Never fabricate legal policy text.** The 8 legal/policy pages (Terms, Privacy, Cookie,
  Refund, Disclaimer, Security, IP/DMCA, Acceptable Use) are coming-soon stubs on purpose — get
  the owner's real policy text (or the live site's actual source, not an invented rewrite)
  before writing these for real.
- **Service detail pages don't exist yet** — the mega-menu/footer "What We Do" links anchor into
  Home's `#services` grid instead of 404ing. Case-study detail pages DO now exist — see Portfolio
  below.
- **Images are committed, resized/re-encoded WebP** under `public/images/agency/{shared,home,
  about,on-demand,accelerator,work,portfolio}/` — same "no live hotlinks" rule as
  `public/images/themes/`. Pulled from `www.supremeideas.agency/wp-content/uploads/`; if more
  pages get built, keep the same pipeline (curl → Pillow resize ≤1600px wide → WebP q80-82 →
  commit).

### Portfolio (case studies) is admin-manageable (owner request, 2026-12-13, done)

The "Our Work" page and its detail pages are now DB-driven, not hard-coded Blade — the owner's
explicit instruction was "everything should be manageable in admin dashboard plus adding more
portfolios too." `App\Models\Portfolio` (migration `2027_03_05_100000_create_portfolios_table`)
holds `slug`, `title`, `client_name`, `tags` (json), `summary`, `challenge`/`strategy`/`outcome`,
`cover_image`, `gallery` (json), `external_url`, `featured`, `sort_order`, `published`.

- **`App\Livewire\Admin\PortfolioManager`** (`/{adminPath}/portfolio`, nav entry under the
  Journey Goals group) is the full CRUD: create/edit/delete, cover + multi-image gallery upload
  via `MediaStorage::storePublic()`, publish/unpublish, feature/unfeature, reorder via
  `sort_order`. New projects appear on the live site immediately, no code change needed.
- **Always render images through `Portfolio::resolveUrl()`/the `cover_url`/`gallery_urls`
  accessors, never the raw `cover_image`/`gallery` column values.** Seeded rows store
  app-relative paths (`images/agency/portfolio/...`); `MediaStorage::storePublic()` uploads
  store full URLs. Rendering a raw column value directly breaks the seeded rows' images (404) —
  this exact bug shipped once in the admin list/edit-form views and was caught by a Playwright
  visual QA pass before commit, not by the curl smoke tests (which only check HTTP status, not
  whether an `<img>` actually resolves). Any new view that shows a portfolio image must go
  through the accessor/helper, not the model attribute.
- `resources/views/agency/our-work.blade.php` is the showcase grid (Alpine category-pill filter,
  asymmetric feature-card-first layout, hover-reveal gradient overlays, scroll-reveal via a raw
  `IntersectionObserver` — this project has no Alpine Intersect plugin loaded, so never use
  `x-intersect`) and `agency/portfolio-show.blade.php` is the per-project detail page
  (`/our-work/{slug}`, `App\Http\Controllers\PortfolioShowController`, with prev/next case nav).
  The Case Studies mega-menu column (`agency/partials/mega-menu-cs.blade.php`) links straight to
  real `agency.portfolio.show` routes now, not anchors into the Our Work page.
### Site content and navigation are now admin-manageable (owner request, 2026-12-13, done)

Following "everything should be manageable in admin dashboard," the mega menu, footer, and the
hero section of all 6 static pages (Home, About, Contact/Talk-To-Us, On-Demand, Growth
Accelerator) are now DB-driven, not hard-coded Blade. Two parallel systems, deliberately kept
separate since they solve different shapes of content:

- **`App\Support\AgencyContent`** — a key/value override store for freeform hero/footer *copy*
  (strings): eyebrow/title/subtitle/body/CTA-label per page, plus the footer's
  tagline/addresses/operator-line/copyright-suffix. A single `fields()` registry (key → label/
  group/type/default) drives both the blade views (`AgencyContent::get($key)`) and the admin
  form — one input per field, grouped by page, at `App\Livewire\Admin\AgencyContentManager`
  (`/{adminPath}/agency-content`). An unedited install renders identically to before, since
  every key has a hardcoded default; `agency_content_blocks` only stores overrides.
  **Dot-notation trap (read before touching this component):** `wire:model="values.{{ $key }}"`
  where `$key` itself contains dots (e.g. `home.hero.title`) makes Livewire bind to a *nested*
  array path, not a flat array key — `$values['home']['hero']['title']`, not
  `$values['home.hero.title']`. Built wrong once: inputs displayed the right text via their
  `placeholder` attribute (which looks almost identical to a real filled value) while the real
  bound `value` was empty, so any admin edit would be silently discarded on save — caught only
  by a Playwright DOM check comparing `el.value` against the screenshot, not by the screenshot
  alone. `mount()`/`save()` must build/read `$this->values` as a genuinely nested array via
  `Illuminate\Support\Arr::set()`/`Arr::get()`, never index it with a dotted string.
- **`App\Models\AgencyNavLink`** — one generic repeatable-link-list model/table (not one table
  per column), with a `group` string column and a `GROUPS` const metadata map (label,
  `has_description`, `icon_type`: image/sprite/none). Replaced the hardcoded PHP arrays in the
  mega-menu partials and footer partial. Groups: `services` and `legal` are each **shared**
  between the mega-menu and footer columns that already duplicated the same list on the live
  site (edit once, both places update); `mega_agency`/`mega_communities`/`mega_more` are the
  mega-menu "Agency" column's 3 sub-groups; `footer_agency` is the footer's own, separately
  composed "Agency" column (kept distinct on purpose — its real content genuinely differs);
  `social` is the footer's social icons (`icon_type: 'sprite'`, an icon-sprite name, not an
  upload). Admin CRUD at `App\Livewire\Admin\AgencyNavManager` (`/{adminPath}/agency-navigation`,
  group-tabbed). Seeded via `AgencyNavLinkSeeder` with the exact pre-existing hardcoded content,
  so behavior is unchanged until an admin edits something.
- **Deliberately still hard-coded, not an oversight:** the mega-menu's two promo banner cards
  ("Supreme Ideas On Demand", "Apply For The Growth Accelerator") — unique card markup (image +
  badge), not a plain link-list item, so not modeled as nav-link rows. The footer's own "What We
  Do" column keeps an extra static "Supreme Ideas On Demand" line appended after its DB-driven
  loop for the same reason. Body-section copy *below* each page's hero (not the hero itself) is
  still hard-coded Blade — a further increment of this same instruction, not yet started; a
  simple key-value settings panel (same shape as `AgencyContent`, not NaaraSim's eSIM-specific
  `SiteContent`/Section Builder) is the likely approach when that's picked up.
- Both admin screens live under "More Apps" in the admin header (top-right grid icon), same as
  Portfolio — they do not appear in the primary left sidebar; that's existing behavior, not a
  routing bug.
- **Use Playwright for a real visual check, not just curl/HTTP-status smoke tests**, whenever a
  page layout or admin CRUD view changes — curl only proves the route didn't 500; it would never
  have caught the broken cover-image path above. Screenshot at desktop + mobile; a `fullPage`
  screenshot can show the brand preloader (`components/brand-preloader.blade.php`, `#nx-preloader`)
  or the `x-splash` component still fading out if you screenshot immediately after `networkidle` —
  wait for `#nx-preloader` to detach (and/or pre-seed `sessionStorage.naara_splash_shown`) before
  judging a screenshot, that overlay is working as designed, not a bug.

### Real legal/governance pages are admin-manageable (owner correction, 2026-12-13, done 2026-12-16)

The page-by-page live-site review (task #25/#26) found 14 real Supreme Ideas Agency legal/
governance pages that existed on the live site but were only coming-soon stubs in this fork.
Per this file's own standing rule — *never fabricate legal policy text* — these were built from
the real site's own extracted text, not invented: Terms & Conditions, Privacy & Policy, Cookie &
Consent, Cancellation & Refund Policy, The Honest Disclaimer, Security & Compliance Policy,
Intellectual Property (IP/DMCA) Policy, Acceptable Use Policy (the "original 8", statement style),
plus Publishing Principles, Feedback Policy, Diversity Report (staffing), Corrections Policy,
Ethics Policy, Diversity Policy (6 "editorial standards" pages, numbered/coded style).

- **`App\Models\AgencyLegalPage`** (table `agency_legal_pages`) is a separate, new model —
  **not** the generic inherited NaaraSim `App\Support\LegalContent` module (5 generic "best
  practice, not legal advice" docs at `/legal/*`). The agency's own 14 pages have genuinely
  different content, voice, slugs and structure, so they get their own model; `LegalContent` is
  untouched and still serves its own generic routes.
- Two styles share one `sections` JSON schema (`number`, `code`, `heading`, `body` per row):
  `STYLE_STATEMENT` (eyebrow + 2-line title + intro + last-updated/contact meta + pull-quote +
  plain-numbered sections, numbers sometimes skip exactly as the live site's own numbering) and
  `STYLE_NUMBERED` (same shell, plus a short all-caps `code` tag per section and a `#Hashtag`
  closing eyebrow + all-caps `closing_statement`). `AgencyLegalPage::bodyBlocks()` parses a
  section's plain-text `body` into paragraphs/bullets at render time (blank line = new
  paragraph, a line starting `"- "` = a bullet) — the same "plain text in, parsed blocks out"
  convention as `AgencyContent`, so the admin form is one textarea per section, not nested JSON.
- Public routes are registered dynamically at `/resources/{realSlug}` (one named route per
  published page, via `->defaults('slug', ...)` since the slug is baked into the literal path,
  not a `{slug}` placeholder) **before** the existing `/resources/{slug}` coming-soon catch-all —
  route order matters here. `AgencyLegalShowController` + `agency/legal-show.blade.php` render
  the page; the homepage link in its hero uses `route('home')` (NOT `agency.home` — the
  homepage keeps its original route name per this file's Public Site section above).
- Admin CRUD at `App\Livewire\Admin\AgencyLegalManager` (`/{adminPath}/agency-legal`, "More
  Apps" nav, same pattern as Portfolio/AgencyBlog/AgencyFaq), with a repeatable sections editor
  (add/remove/reorder rows). Verified end-to-end via Playwright: list (14 rows), edit form (all
  sections populate correctly), and a full create → public-page-200 → delete smoke cycle.
- **Deliberately out of scope for this pass** (left as coming-soon stubs, same
  `/resources/{slug}` fallback): Career, Become A Partner, Affiliate Program, Ownership &
  Funding, Client & Customer Stories — these 5 are substantial bespoke marketing pages, not
  legal/governance pages, and a different, larger build than this one.

## Tech stack (inherited from NaaraSim — do not substitute)

- **Laravel 12** (PHP 8.2+), TALL stack: **Livewire 3** + **Alpine.js 3** + **Tailwind 3.4** (`darkMode: 'class'`)
- **MySQL 8** (utf8mb4, strict) · **Redis** (queue/cache/session) · **Horizon**
- **Sanctum** + **Fortify** (2FA/TOTP) + **Spatie Permission** (roles)
- **Wasabi S3** for all file storage (never local disk)
- Deploy: BOTH VPS and shared cPanel, installable like a CodeCanyon product

## MONEY-SAFETY RULES (non-negotiable — carried forward from NaaraSim, still binding)

These rules governed NaaraSim's Wallet/Payments/Payouts system, which Supreme Ideas CRM keeps
and builds on (invoicing, deposit-split payments, Cohurt funding — see Phases 4 and 6). They
apply to every money path in this codebase, old or new:

1. **Golden Rule:** Retail/charge amounts flow one way: quoted price → charged price. Never
   reversed, never silently adjusted downward after the fact.
2. **Never expose cost/net prices** in any user-facing response, template, or payload where a
   margin exists.
3. **All prices flow through the pricing engine.** No price literals scattered in code.
4. **Wallet debits/credits atomic.** DB transaction + `lockForUpdate()`; write
   `wallet_transactions` with `balance_before`/`after`.
5. **Never charge without delivering.** Orphan-charge guard: charged but downstream save
   failed → auto-refund + release.
6. **Money actions never blind-retry.** Failed order/debit → refund + alert. Idempotency keys
   on money-moving jobs.
7. **Every external API call is a queued job** (Horizon, retry+backoff) — never synchronous in
   the request cycle.
8. **Verify every webhook** with HMAC + `hash_equals()` before touching the payload. Idempotency
   on provider refs.
9. **No secrets in code.** Keys in `.env` via `config()`.

## UI RULES (non-negotiable — carried forward)

- **SVG icons only — no emoji anywhere.** Inline sprite (`resources/views/partials/icon-sprite.blade.php`).
- **Dark mode on every element.** Every bg/text/border/shadow has a `dark:` variant (or uses the
  skin-token system — see below).
- **Every action shows a loading state.** Money actions disable their button while in flight.

## APPLE HIG DESIGN DISCIPLINE (owner standing rule, 2026-12-13)

Owner request, same session as the Global Widget build: fold Apple's Human Interface Guidelines
into standing design discipline for this project's UI/UX — not a mood board, concrete and
checkable rules every new interactive surface is held to.

- **Motion has one named curve, not ad hoc values.** Easing is
  `cubic-bezier(0.32, 0.72, 0, 1)` (the Global Widget's `--mms-ease` — HIG's signature
  decelerate-no-overshoot feel). Reuse that token for new animated UI instead of inventing a
  curve per component. Duration: ~0.3–0.5s for a sheet/modal, ~0.2s for a toggle/button state.
  Every animated component respects reduced motion — degrade cleanly under the widget's own
  "Pause Animations" toggle (`html[data-a11y-pause="true"] * { animation: none !important;
  transition: none !important; }`) and under `prefers-reduced-motion` generally.
- **Materials (blur/glass) are a deliberate accent, not wallpaper.** `backdrop-filter: blur(..)
  saturate(180%)` over a translucent surface (`.mms-glass` in `resources/css/agency-widget.css`
  is the reference) is reserved for floating/overlay chrome — a hub, a modal, a toast — never a
  full-page background or a large content area. Every glass surface needs a solid fallback color
  for contexts where `backdrop-filter` isn't supported.
- **Controls are native-feeling, never a bespoke reinvention.** A toggle is a pill-shaped track +
  circular thumb that slides (`.mms-toggle`/`.mms-toggle::after`), a segmented control is a
  pill-shaped group with one active solid segment (`.mms-seg`) — never a bare checkbox/radio
  styled as a button. Minimum tap target 44×44px on anything tappable (buttons, icon-only
  controls, list rows); pad the hit area if the visual glyph is smaller.
- **Typography: one system stack, a real type scale, never ad hoc font-sizes.**
  `-apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Helvetica Neue",
  sans-serif` (the Global Widget's stack; this fork's own `font-agency`/Supreme Display treatment
  plays the same role on the agency site). New UI reuses the existing Tailwind text-* scale
  rather than a one-off px value; headings get real weight contrast (700/800), not just a size
  bump.
- **Color is semantic before it's decorative.** A status, a toggle's on/off state, or a selected
  segment must be readable from shape/position/label alone — never color-only (WCAG SC 1.4.1).
  Pair every "accent-colored = active" pattern with a position/weight/icon change too (see
  `.mms-seg button.active`, `.mms-toggle.active`).
- **Every new interactive surface ships an accessibility story day one, not as a retrofit.** At
  minimum: a real `aria-label` on icon-only buttons, a visible focus state, and — for anything
  that overlays or blocks content (a modal, a hub menu) — both a click-outside/backdrop-click
  close AND an explicit close button, matching the Global Widget's own modal pattern
  (`.mms-modal-wrap` backdrop click + `.mms-modal-close`).
- **The Global Widget is the reference implementation** of all of the above —
  `resources/views/components/agency-widget.blade.php` + `resources/css/agency-widget.css`.
  Before inventing a new motion curve, toggle, or glass treatment anywhere in the agency site,
  check whether it already exists there first.

## FEATURE SWITCHES AND SKINS (carried forward, still binding)

- **Every new screen is skin-aware from its first commit.** Build it from the `x-nx.*` kit and
  `--nx-*` tokens (no hex, no Tailwind palette classes, no per-element `dark:` colour), wrap
  pages in `<x-nx.page>` (inside a single plain Livewire root).
- **A switched-off feature never answers a bare 404 to a person.** Use `App\Support\ComingSoon`
  / `feature.live:<key>` middleware for a friendly "Coming soon" sheet. Webhooks/API/JSON/
  Livewire updates/images/POSTs stay a plain 404.

## Graphify Rules

Graphify maps this codebase into a queryable knowledge graph under `graphify-out/` (gitignored —
see `.gitignore` / `.claudeignore`). Built with `graphify extract . --code-only` (no LLM, no API
cost) + `graphify cluster-only . --no-label --no-viz` (29,710 nodes / 82,598 edges as of the
Phase 1 fork commit). Use it as the primary architectural navigation layer for this large,
highly-interconnected platform.

- Before broad multi-file exploration or cascading searches, use Graphify when architectural
  relationships would materially speed up the investigation.
- Consult `graphify-out/GRAPH_REPORT.md` for entry points, architectural boundaries, dependency
  relationships, and the most-connected files ("God Nodes").
- Use `graphify query "..."`, `graphify explain "X"`, and `graphify path "A" "B"` when the graph
  answers a relationship question faster than a broad repository search.
- Use Graphify to decide **where** to start, then read the actual source directly — never a
  substitute for reading implementation code, tests, config, schemas, or docs.
- Do not blindly modify a highly-connected file. Before changing one, inspect its callers,
  dependencies, side effects, tests, and downstream impact — this is doubly true for the
  money-path hubs (`WalletService`, the pricing engine) and the `User`/`Setting` god nodes.
- Prefer the smallest relevant search scope when the target is already known.
- When the graph is stale (code changed since built — compare `git rev-parse HEAD` to the
  report's build commit), run `graphify update .` before relying on it (no API cost, no LLM).
- The community labels are placeholders (`Community N`) — built with `--no-label` to avoid any
  LLM cost. Run `graphify label .` later if named communities become worth the spend.

## Inherited documentation

- `docs/inherited-from-naarasim/NAARASIM-CLAUDE-ARCHIVE.md` — NaaraSim's own CLAUDE.md at the
  moment of the fork. Historical reference only; superseded by this file for this repo.
- `docs/inherited-from-naarasim/NAARASIM-PROGRESS-ARCHIVE.md` — NaaraSim's full build log
  (9000+ lines) up to the fork point. Explains *why* a given piece of inherited infrastructure
  looks the way it does; not a to-do list for this project.
- `docs/inherited-from-naarasim/NAARASIM-CHANGELOG-ARCHIVE.md` — ditto, NaaraSim's changelog.
