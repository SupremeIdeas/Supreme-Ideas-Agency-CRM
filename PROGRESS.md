# PROGRESS.md — Supreme Ideas CRM Build Log (our save point)

> Read this at the start of every session. It says exactly where we stopped.
> After every task: move finished work to DONE, keep the next step at the TOP of NEXT.
> Full detail per phase: `docs/blueprint/SupremeIdeasCRM_Phase1..10_*.md`.
> We are building WITHOUT multi-agent orchestration — single developer, one phase at a time.

---

## NEXT

0aa. **Built the 14 real Supreme Ideas Agency legal/governance pages (task #26's remaining gap).**
   The page-by-page live-site review (`0b` below) found these existed on the live site but were
   only `/resources/{slug}` coming-soon stubs in this fork. Per CLAUDE.md's standing rule — never
   fabricate legal text — built them from the real site's own extracted text (already captured in
   a prior session's scratchpad), not invented copy:
   - **New model** `App\Models\AgencyLegalPage` (table `agency_legal_pages`, migration
     `2026_12_16_075100_create_agency_legal_pages_table`) — deliberately separate from the
     generic inherited NaaraSim `App\Support\LegalContent` module, since these pages have
     genuinely different real content/voice/structure. One `sections` JSON schema serves both the
     "original 8" statement-style pages (Terms & Conditions, Privacy & Policy, Cookie & Consent,
     Cancellation & Refund Policy, The Honest Disclaimer, Security & Compliance Policy, IP/DMCA
     Policy, Acceptable Use Policy) and the 6 "editorial standards" numbered-style pages
     (Publishing Principles, Feedback Policy, Diversity Report, Corrections Policy, Ethics Policy,
     Diversity Policy) via a `style` column (`statement`/`numbered`).
   - `AgencyLegalPageSeeder::class` added to `DatabaseSeeder`, ran via
     `php artisan db:seed --class=AgencyLegalPageSeeder --force` — verified 14 rows.
   - **Public routes** registered dynamically at `/resources/{realSlug}` — one named route per
     published slug via `->defaults('slug', $slug)` (the path is a literal string per route, not
     a `{slug}` placeholder, so Laravel's implicit binding needs the default supplied explicitly)
     — registered BEFORE the existing `/resources/{slug}` coming-soon catch-all so order doesn't
     break it. `AgencyLegalShowController` + `resources/views/agency/legal-show.blade.php` render
     the page (hero with eyebrow/title/intro/meta, rounded-seam body with numbered sections and
     an italic pull-quote, optional closing CTA, "more legal pages" chip nav).
   - **Admin CRUD** at `App\Livewire\Admin\AgencyLegalManager` (`/{adminPath}/agency-legal`,
     "More Apps" nav entry, same shape as Portfolio/AgencyBlog/AgencyFaq) with a repeatable
     sections editor (add/remove/move-up/move-down per section row).
   - **Verified end-to-end**: `php -l` on both new files; `route:list --name=agency.legal` shows
     all 14 real routes ahead of the catch-all; curl confirmed all 14 real slugs return 200 and an
     unknown slug still falls through to coming-soon; Playwright confirmed the public page renders
     correctly in light + dark mode (after fixing two bugs found this way — see below); a full
     logged-in admin Playwright pass (password reset to a temp value then restored and confirmed
     via tinker, per this project's standing discipline) confirmed the list (14 rows), the edit
     form (all sections/fields populate correctly from a real record), and a full
     create-page → public-page-200 → delete smoke cycle with no server errors.
   - **Two bugs caught and fixed during verification, not before shipping**: (1) a route
     registered from a literal path string has no `{slug}` placeholder to bind, so the controller
     threw `ArgumentCountError` until `->defaults('slug', $legalSlug)` was added; (2) the new
     Blade view's "Back home" link used `route('agency.home')`, which doesn't exist — per
     CLAUDE.md, the homepage keeps its original route name `home` even though it serves an
     `agency/*` view now.
   - **Deliberately deferred, not forgotten**: Career, Become A Partner, Affiliate Program,
     Ownership & Funding, Client & Customer Stories — 5 larger, bespoke marketing pages (not
     legal/governance content) also found in the same live-site review, left on the generic
     coming-soon fallback for a future pass. Task #26 stays in-progress until those (plus the
     smaller `0b` gaps: per-case-study accent colors, the accessibility widget, a real 404 page)
     are addressed.

0z. **Fixed the reseeded logo's tagline position/scale to match the original lockup.** Follow-up to
   `0y` below — after the font-corrected lockup shipped, owner flagged the tagline ("mastermind
   behind your brand...") sat flush-left under "Supreme" and read small: *"Position the tagline
   well as before and scale it Abit."* Measured the actual pre-reseed lockup (`git show` the prior
   commit's PNG, numpy dark-pixel bounding-box detection) to get the real proportions rather than
   eyeballing a fix: tagline height ≈29.8% of wordmark height, gap ≈13.8% of wordmark height, and
   the tagline's right edge flush with the wordmark's right edge (i.e. right-aligned under
   "Ideas", not left-aligned under "Supreme"). Applied those exact ratios to the supreme-display.ttf
   composition and re-verified live via Playwright (`.ns-more__brand` on `/adminheavens`, both
   themes) with the same password reset/restore discipline as the entries below.

0y. **Reseeded the Supreme Ideas logo files with the correct wordmark font.** Owner flagged that
   `public/brand/supreme-ideas-light.png`/`supreme-ideas-dark.png`'s "Supreme Ideas" text wasn't
   set in the real current brand font, with a (low-res, 183x49) reference screenshot showing the
   correct one. Rather than upscale that blurry reference (which would look soft at any real
   display size) or guess a close-enough Google Font, built the new lockup from real assets:
   - Cropped the actual colorful icon mark at full resolution from the live site's own high-res
     logo export (`supremeideas.agency`'s `Supreme-ideas-Logo-2025-Landscape-1-scaled.webp`,
     2560x765) — the icon itself was never wrong, only the wordmark font next to it.
   - Typeset "Supreme Ideas" + "mastermind behind your brand..." using the platform's OWN existing
     custom brand font, `public/fonts/supreme-display.ttf` (the "Supreme Display" font already
     registered as `--font-display` in `app.css` and used for headings site-wide) — confirmed
     correct by the owner directly ("Yes this font") after an initial attempt with a close-looking
     Google Font (Baloo 2) was correctly rejected ("this is not the font... use our custom font of
     this platform").
   - Composited icon + text into new high-resolution PNGs (1714x420, transparent background),
     black text for `supreme-ideas-light.png`, white text for `supreme-ideas-dark.png` — crisp at
     any in-app display size, no upscale blur.
   - Verified live via Playwright (screenshot of the actual rendered `.ns-more__brand` element in
     both themes on `/adminheavens`) rather than just eyeballing the source PNGs. Same password
     reset/restore discipline as the two entries above.
   - The favicon (`supreme-ideas-favicon.png`, icon-only, no text) was never affected and needed
     no change.

0x. **Dashboard theme v2: navy-blue/black dark mode, sky-blue/milk-white light mode, aurora
   accent spectrum sampled straight from the logo itself.** Owner follow-up to `0w` below, after
   seeing the live dashboard still read too flat/teal: *"Please supreme ideas dashboard should be
   shades of navy blue and back[k], then if on light mode is shades of light [sky], milk white and,
   slight Aurora style agency style with the accent mirroring all colors from the Logo itself."*
   Sampled the real logo (`public/brand/supreme-ideas-light.png`, dominant-pixel histogram over its
   icon mark) to get real stops instead of guessing: orange `#F05000`, gold `#F0C000`, teal-green
   `#10C090`, sky `#00B0E0`, deep blue `#004090` — now `--nx-aurora-1..5` in
   `resources/css/nx-tokens.css`, plus a `--nx-aurora-grad` convenience var, shared by both themes
   (brand identity, not a neutral tone, so defined once in `:root`).
   - **`.dark`'s canvas/surface/line/text steps rebuilt so every step is strictly blue-dominant
     (B > G > R)** — the old values (e.g. surface `8 32 47`) had G close enough to B to read as
     cyan/teal, not navy. New progression runs `5 7 13` (near-black) → `11 19 38` → `22 35 63`
     (true navy, no green cast).
   - **`:root`'s canvas/surface/line steps rebuilt as a sky-blue-tinted milk white** (old values
     were a grayish-mint neutral) — canvas `227 242 253` (sky-100ish) up through pure white
     `255 255 255` cards, with text kept a proper near-navy-black for contrast.
   - **`.ns-app`'s ambient radial gained a second, very low-opacity multi-stop layer** using
     `--nx-aurora-1/3/5` (orange → teal → deep blue at 5-6% opacity) alongside the existing single-
     hue teal radial — the "slight Aurora style" instruction, kept subtle on purpose, not a
     wall-to-wall rainbow wash.
   - **The admin Overview revenue hero card** (`.ns-adm__rev` in `nx-layout.css`) went from a flat
     two-stop blue→ink gradient to a 3-stop sky-cyan → blue → near-black-ink gradient (now visibly
     reads as an aurora wash, not a flat fill).
   - **The Revenue split donut + legend** (`PlatformAnalyticsService::revenueBreakdown()`) had its
     4 segment colors changed to genuinely mirror the logo: eSIM data = sky-blue `#0284C7`, Virtual
     numbers = gold `#FACC15` (both already correct from `0w`), Verification `#4C9F9F` (a stray,
     non-brand teal the earlier pass's literal-hex grep couldn't catch since it didn't match any of
     the 4 old Naara hex values) → `#10C090` (the real logo teal-green), Naara Gift `#1D1D1F` →
     `#EA580C` (the logo's orange), so the legend dots now literally run the same spectrum as the
     mark. Cleared the 10-minute analytics cache after the change.
   - **Deliberately left untouched**: the pre-baked per-route 3D menu-icon PNGs
     (`App\Support\MasterMarketing\MenuIcons`, `public/images/master-marketing/menu-icons/`) that
     color each nav tile (teal shield, green person, gold book, etc.) — these are static image
     assets, not CSS tokens, already span a similar multi-hue family, and read well against both
     new backgrounds in the verification screenshots; recoloring dozens of baked icon images is a
     separate, much larger asset-regeneration task, not what "colors" asked for here.
   - Verified via Playwright against `/adminheavens` (admin dashboard "Overview" with the side
     pane docked): dark mode screenshot shows a true navy/near-black shell throughout with the new
     aurora-wash revenue card and the 4-color logo-matched legend; light mode (forced via
     `classList.remove('dark')` + re-screenshot) shows the sky-tinted milk-white canvas with the
     same aurora card. `getComputedStyle` confirmed the new token values were actually live
     (`--nx-canvas: 5 7 13` dark / `227 242 253` light). Same password-reset/restore discipline as
     `0w` (`TempVerify123!` for the login check, restored to the real hash immediately after,
     confirmed via a tinker `MATCH` comparison).

0w. **Dashboard-wide rebrand: NaaraSim teal/gold/navy → Supreme Ideas Agency blue/yellow/ink.**
   Owner request this pass: *"match our supreme Ideas branding colors and save for our dashboard
   so it doesn't use Naara Brand colors anymore."* New palette (reuses hex already established in
   `agency-brand.css`'s `--agency-sky`/`--agency-yellow`/`--agency-ink`/`--agency-red` tokens and
   the already-shipped `nx-accents-agency.css` preset): `--brand-primary #0284C7` (sky-600),
   `--brand-primary-dark #02679B`, `--brand-accent #FACC15`, `--brand-accent-dark #854D0E`
   (WCAG-checked 4.5:1 on white), `--brand-navy #1D1D1F`, `--brand-action #EF4444`. Turned out to
   be THREE independent color systems, not one — each only surfaced once the previous was fixed:
   1. **`app.css`'s `:root` + `BrandSettings::COLOR_DEFAULTS`/`PALETTES`** (added a new `'Supreme
      Ideas'` palette entry, kept `'Naara Teal'`/`'Graphite Gold'` as legitimate alternate presets;
      added `--brand-accent-dark` auto-emission to `themeCss()`, mirroring the existing
      `-primary-dark` pattern, for when `color_accent` is ever overridden via admin).
   2. **`nx-tokens.css`'s base `:root`/`.dark` tokens** (`--nx-teal`/`--nx-cta-a/b`/`--nx-acc-a/b/c`)
      — the real driver behind the `x-nx.*` skin-kit buttons/CTAs on every page including
      pre-auth/guest ones; the existing `nx-accents-agency.css` "agency" preset only applies once
      `data-nx-accent="agency"` is set, which never happens for a guest, so the base tokens
      themselves had to change to the same agency values for consistency everywhere.
   3. **Three.js login scene** (`resources/js/webgl/login-scene.js` + shared `webgl/lines.js`) —
      hardcoded hex *numbers* in JS, invisible to any CSS/PHP grep; only caught by actually looking
      at a rendered screenshot (still-teal 3D globe after all CSS fixes). Fixed the named
      `TEAL`/`TEAL_LIGHT`/`GOLD` constants, a stray un-named `AmbientLight(0x0d1b2a,...)` literal,
      and `lines.js`'s separate lattice-wireframe palette.
   Two real **DB-side** fixes were also needed (correcting an earlier assumption that none would
   be): re-seeded `theme_presets`' built-in `naara-official` row (`ThemePresetSeeder`, idempotent
   `updateOrCreate`) with the new `tokens.colors`, and found+corrected a genuine stored override
   in the `Setting` row for key `'appexport'` (`theme_color`/`background_color` were saved as
   `#0A6E6E`/`#0D1B2A`, not just defaulted) — this is what was still feeding the login page's
   `<meta name="theme-color">` tag (via `AuthFooterTone::primaryHex()`) even after every code
   default was fixed. Also swept ~90 further "LIVE" files (confirmed reachable by a background
   audit agent, vs. genuinely dormant/orphaned NaaraSim marketing pages which were left alone —
   see exclusions below) for the same 4 literal hex/rgb values across PHP/Blade/CSS/JS: chart.js
   palettes (`lines-analytics-charts.js`, `usage-chart.js`), the shared Composer/N2N voice-color
   fallbacks, mail templates, PDF exports, error-page shell, and dozens of `master-marketing/*`
   partials.
   - **Deliberately left untouched** (not bugs, don't re-touch without re-reading this entry):
     `app/Console/Commands/MasterMarketingSeedBrandsCommand.php` (seeds a demo brand literally
     named "Naara" with a matching color — changing the color alone would desync the seed data);
     `BrandSettings::PALETTES`' `'Naara Teal'`/`'Graphite Gold'` entries (real alternate presets);
     everything under `marketing/home*`, `marketing/about.blade.php`,
     `master-marketing/gift.blade.php`/`_about-infrastructure.blade.php`, and
     `webgl/hero-scene.js` (all confirmed DORMANT — orphaned since `/`/`/about` now serve
     `agency.*` views, GiftCards routes commented out per Phase 1); the WordPress plugin bundles
     under `resources/omni/wordpress/` and `resources/merchant-widget/wordpress/` (out of scope,
     separate distribution artifacts); migration files' literal column `->default('#0A6E6E')`
     values (historical record of what a column defaulted to at creation time, not a live-render
     path — editing these after the fact changes nothing for existing rows).
   - Verified via: Playwright screenshots + `getComputedStyle` at `/login` (guest) and
     `/dashboard` (authenticated, `/adminheavens`) showing full blue/yellow/ink theming with no
     residual teal/gold anywhere in chrome, buttons, or the WebGL scene; `php -l` on every
     touched `.php` file (all clean — `vendor/bin/phpunit` isn't installed in this checkout, so
     this plus live browser verification stood in for the test suite); a tinker byte-comparison
     confirming the temporarily-reset admin password (`TempVerify123!`, used only for the
     Playwright login check) was correctly restored to its real hash afterward.
   - **Explicitly NOT done, flagged for the owner as a separate decision**: the login/marketing
     pages still show the literal "Naara" wordmark/logo image, the "Stay Connected. No Borders.
     No Swaps." tagline, eSIM/Numbers product copy, and a "© 2026 Naara. Made with love by
     Supreme Ideas Agency." footer line — all name/logo/copy content, not a color-token issue, so
     left alone pending an explicit go-ahead (a Supreme Ideas logo asset already exists at
     `BrandSettings::LOGO_DEFAULTS['agency_light'/'agency_dark']` if/when that's approved).

0v. **Phase 6 is now fully built (§1-5 all done) — the Cohurt Funding & Licensing blueprint has
   nothing left outstanding.** Two things happened this pass, in order:
   1. **Fixed a real revenue-recognition gap in the §1-3 work committed in `0u` below**, found
      while re-reading `WhiteLabelLicenseService::approveAndActivate()` to scope §4-5: that method
      ALWAYS pairs a wallet charge with a `WhiteLabelLicensePayment` row AND a
      `PlatformEarningsService::accrue()` call, but `CohurtApprovalService::approve()` did neither —
      money had genuinely been collected and marked `released`, but it was invisible to
      `amountPaidTotal()`/`balanceToExtended()` (would read $0 paid) and never recognized in the
      platform earnings ledger at all. Fixed: `approve()` now writes a `WhiteLabelLicensePayment`
      row (new `KIND_COHURT_FUNDING` constant, included in `amountPaidTotal()`'s whereIn — it's
      genuinely license payment, unlike `theme_addon` which stays excluded) and calls
      `$this->earnings->accrue(...)` with the exact same `'plat-earn:'.$ref` idempotency convention
      every other acquisition path uses. Verified via tinker: `amountPaidTotal()` now correctly
      shows the funded amount, the earnings ledger balance moves by exactly that amount, and a
      simulated double-approve doesn't double-count (the existing STATUS_PENDING guard already
      prevented re-entry, confirmed the ledger call is never reached twice).
   2. **Built §4-5**: a `products.getting_started_pdf_path` column + a real dompdf-generated
      "Getting Started" PDF per product (`php artisan products:generate-getting-started-pdf`,
      reusable/idempotent, reusing the exact `Barryvdh\DomPDF\Facade\Pdf` + brand-color Blade
      convention `pdf/white-label-project-intake.blade.php` already established) — one static
      document per PRODUCT, not per instance, matching the blueprint's "every purchasing team or
      individual gets the same transparent next-steps document" literally. The Cohurt group page
      now shows, once `approved`: the real license key (copy-to-clipboard, Alpine pattern lifted
      from the existing `developer-code.blade.php` component) + tier/status + the PDF download
      link. Admin's `CohurtApprovalManager` "Recent decisions" rows are now clickable
      (`toggleExpand()`) into the "everything about this licensed group in one place" oversight
      view the blueprint's §4 asks for: license key, the revenue-recognition payment row, and the
      full per-contributor contribution ledger together. §5's escalation surface is a new
      `cohurt_update_requests` table/model (`open`/`shipped`/`closed`) that reuses
      `SupportConversation`/`SupportMessage` as its actual ticket engine exactly as the blueprint
      says to (escalated=true, `escalation_reason: cohurt_update_request`) — confirmed by both
      tinker AND Playwright that a submitted request shows up unmodified in the existing staff
      `Admin\SupportQueue` ("Escalated conversations land here"), so zero new admin surface was
      needed for staff to see and act on these. Resolution/shipping is still explicitly Phase 9's
      job, not built here, per the blueprint's own scoping.
   - **Verified two ways again**: a tinker run covering the full funded→approved→update-request
     chain (license key present, product PDF path present, payment row + earnings delta correct,
     conversation escalated and queue-visible, `updateRequests()` relation correct), AND a full
     Playwright pass through the real browser (member sees license key + copy button + PDF link +
     submits an update request → admin's recent-decisions row expands into the full oversight
     view with revenue-recognized line + contribution ledger → the escalated ticket shows up in
     `Admin\SupportQueue` under the requester's name). Every seeded test user/group/instance/
     conversation was deleted afterward and the admin password hash was restored and confirmed
     byte-for-byte equal to its original value.

0u. **Phase 6 §1-3 (Cohurt Funding & Licensing) built and verified end-to-end: the funding-pool
   mechanic, the customization-request/approval loop, and real license issuance.** Read
   `docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md` in full before touching this —
   its own §0 names the reuse ("Batch 6/7's already-built design... generalized"), but its §3.6 draft
   named a primitive this fork does not actually have: **checked directly against the real code
   before writing anything** (same "verify before reusing" discipline Phase 2's own DESIGN-PROPOSAL
   doc already applied once to a different blueprint claim) — `SignedEntitlement` (Ed25519 token
   signing) exists only in the NaaraSim reference repo, for a different purpose (proving entitlement
   to an already-deployed fork), and was never ported here. The real, already-built mechanism this
   fork actually has is `App\Services\Updater\WhiteLabelLicenseService::issueLicense()` — a license
   key + Sanctum token exchange — so Phase 6's approval step reuses THAT, not an invented primitive.
   - **Schema**: `cohurt_group_contributions` (`held`/`released`/`refunded`, FKs to
     `wallet_transactions` for both the debit and, on refund, the credit) and
     `cohurt_customization_requests` (`pending`/`approved`/`rejected`, FKs to
     `white_label_license_plans` and `licensed_instances`); `cohurt_groups` gains
     `cohurt_public_id`/`cohurt_secret_token` (generated once, on first approval).
   - **`App\Services\Cohurt\CohurtFundingService`** — `contribute()` debits the contributor's OWN
     wallet (via the existing `WalletService::debit()`, already atomic/row-locked/idempotent-on-
     reference) into a `held` row inside one `DB::transaction` — no member ever pays another member,
     structurally, not just by policy. The moment a contribution crosses `funding_target_usd`, the
     group flips `forming` → `funded` in the same transaction. `releaseAll()`/`refundAll()` back the
     approval/rejection paths; `refundAll()` credits each contributor's own wallet individually, one
     `WalletService::refund()` per row — never a lump sum to the group owner, who never held the
     money.
   - **`App\Services\Cohurt\CohurtApprovalService`** — modeled directly on the confirmed
     `KycService::approve()`/`reject()` "admin reviews, system reacts" shape.
     `requestCustomization()` (owner-only, funded-only, blocks a second pending request) creates the
     request and flips the group to `pending_approval`. `approve()` picks the highest active
     `WhiteLabelLicensePlan` for the group's product whose price the total contribution covers,
     creates a `WhiteLabelInstance` row (the real subclass `issueLicense()` type-hints —
     `LicensedInstance` is its generalized parent and shares the same table, so everything still
     queries correctly), issues the license via the real `WhiteLabelLicenseService`, releases every
     held contribution, and generates the group's `cohurt_public_id`. Idempotent: a second approve
     call on an already-approved request is a silent no-op (verified — a simulated "two open admin
     tabs" double-click creates exactly one `LicensedInstance`, never two). `reject()` — because
     Cohurt holds real member money in escrow — refunds every contributor and reverts the group to
     `forming` IN THE SAME CALL, never two steps an admin has to remember separately (a rejected
     group isn't a dead end; it goes back to actively collecting).
   - **New `LicensedInstance::ACQUISITION_COHURT_FUNDING`** constant (plain string column, no DB
     enum to fight) distinguishes a Cohurt-funded license from an admin-provisioned or self-service
     one in the existing ledger, with zero change to either of those other paths.
   - **UI**: `CohurtGroupChat` (the Phase 5 group page) gained a funding-progress bar + contribute
     form (shown while `forming`) and a member-visible "Request Customization" button (owner-only,
     shown once `funded`) — the exact spot Phase 5's own entry flagged as "left out on purpose until
     Phase 6 supplies real numbers." New admin screen `Admin\CohurtApprovalManager`
     (`/{adminPath}/cohurt-approvals`, nav entry under "Money & partners") lists pending requests
     with Approve/Reject (reject takes a required reason, confirmed via `wire:confirm`), and recent
     decisions with a solid-background status pill (the Pill Rule's letter, not the pre-existing
     `.ns-pill--rec/best` tinted-transparent CSS already in this codebase, which predates and
     violates that rule — not fixed here, out of this entry's scope).
   - **Verified two ways**: a tinker simulation covering every §6 test case the blueprint itself
     names (3 members crossing the exact target, double-approve guard, solo-group parity, full
     rejection-refund correctness — contributor balances net to exactly zero after a reject), AND a
     full Playwright run through the real browser UI end-to-end (contribute → fully funded → request
     → admin approves → member sees "Approved — cohurt ID COHURT-XXXXXXXX" with a real issued license
     key), with every seeded test group/user/instance cleaned up afterward and the admin password
     hash restored to its original value.
   - **§4-5 (getting-started PDF, admin oversight view, update-request escalation surface) were
     deliberately scoped out of THIS pass to keep it verifiable in one go — see `0v` above for
     where they were built next, including a real revenue-recognition gap this pass's own approval
     path left behind.**

0t. **Form Builder Phase 2/3 batch (tasks #83-88) complete: conditional field logic now actually
   evaluates, submission notification emails actually send, and a dedicated submissions
   list/detail/CSV-export screen replaced the old inline peek panel — done.** Scoped against the 4
   real imported FluentForms exports (`database/seeders/data/forms/*.json`) rather than built
   speculatively, same discipline as the rest of this batch:
   - **#83 (remaining field types) needed no new work** — a Python pass dumping every `'element'`
     key across all 4 real exports confirmed `FormFieldCatalog::SUPPORTED` already covers them all.
   - **#84 (conditional logic)**: the admin builder UI already existed from an earlier session; the
     *runtime* evaluator did not — a field with `conditional_logics.status: true` was silently
     always shown, rules and all. Confirmed this was a live bug on real owner data first: form id 13
     (`project-slot-payment-confirmation`) has 4 genuinely active conditions, all gated on which
     plan radio the payer selected. Built `App\Support\Forms\ConditionalLogicEvaluator` (reusable
     `evaluate()` core + an `isVisible()` wrapper for fields), wired a new
     `FormRenderer::visibleFields()` into `steps()`/`rules()`/`validationAttributes()`/`messages()`
     so a hidden field's `required` rule can never block submission, and switched the real
     trigger controls (`checkable`/`select` field partials) to `wire:model.live` — deferred binding
     on those specifically would need an extra interaction before a dependent field reacts. Text
     inputs/textareas stay on default deferred binding; they're never realistic triggers.
   - **#85 (email notifications)**: built `App\Mail\FormSubmissionNotificationMail` (queued
     Mailable, follows the existing `MerchantWidgetShopperCodeMail` shape) +
     `App\Support\Forms\FormNotificationMailer::maybeSend()`, called from `FormRenderer::submit()`
     right after the submission row is created. Reuses `ConditionalLogicEvaluator::evaluate()`
     against the *notification's own* `conditionals` block (same FluentForms shape as a field's).
     Recipient resolves `sendTo.email`, falling back to the super_admin's real email when blank or
     still carrying the imported WordPress placeholder `{wp.admin_email}`. Supports the
     `{inputs.field_name}`, `{all_data}`, `{embed_post.permalink}` shortcodes a real imported form
     actually uses — deliberately does NOT support FluentForms' `sendTo.type === 'field'` (dynamic
     recipient from a submitted answer), since no real form uses it. Mail-header-injection safety
     built in from the first draft: every substituted value is stripped of CR/LF before use in a
     subject or address, `{all_data}` values are HTML-escaped, and `sendTo`/`replyTo` go through
     `filter_var(..., FILTER_VALIDATE_EMAIL)`. New admin "Notify" modal on `FormsManager` (enabled
     toggle, send-to email, subject, message) persists via a new `Form::setMeta()` helper. All 4 real
     forms' imported `notifications.enabled` is currently false/null, so this ships with zero
     behavior change until an admin explicitly turns one on.
     **Verified genuinely end-to-end**, not just `php -l`: confirmed `MAIL_MAILER=log` /
     `QUEUE_CONNECTION=database` in `.env`, temporarily flipped form 13's real `notifications.enabled`
     to `true` via tinker, called `FormNotificationMailer::maybeSend()` with real-shaped sample data,
     drained the queue (`php artisan queue:work --stop-when-empty`), and confirmed in
     `storage/logs/laravel.log` that the subject (`[Jane, Doe] New Form Submission`, shortcode
     substituted) and body (`{all_data}` expanded to every real field label + value, HTML-escaped)
     rendered correctly with zero failed jobs — then restored form 13's `notifications` meta to its
     original imported state (confirmed byte-for-byte via a second tinker read) so no real data was
     left mutated.
   - **#87 (submissions screen)**: replaced `FormsManager`'s old non-paginated inline "last 50"
     expand-panel (raw field-name dump, no labels) with a dedicated routed screen —
     `App\Livewire\Admin\FormSubmissionManager` at `admin.forms.submissions`
     (`/{adminPath}/forms/{form}/submissions`) — paginated, real field labels, a detail modal with
     file-field download links (reusing the existing `FormSubmissionDownloadController`, not
     duplicated), and delete. CSV export is a separate streamed controller
     (`FormSubmissionExportController`, plain GET so a browser can actually download it — a Livewire
     action can't drive a file download), columns headed by real field labels, file fields rendered
     as the real admin download URL, array answers (checkboxes) joined with `; `.
     Verified via Playwright against form 13 with a throwaway seeded submission (view modal, file
     download link, CSV export via a real browser `download` event with correct filename/headers/
     content), then deleted the test row.
   **Real regression found and fixed along the way, unrelated to forms but surfaced by testing
   them**: the shared `<x-more-sheet :always="true">` component (the desktop docked side-pane from
   task #90) was silently swallowing every click on the main content column whenever the pane was
   docked open — its outer `fixed inset-0` wrapper never got `pointer-events:none` for the
   ≥1024px docked case, so the now-transparent scrim underneath it ate clicks across the whole
   viewport. Caught via a Playwright click timeout ("subtree intercepts pointer events") while
   testing the new submissions screen's "View" button. First fix attempt (removing the scrim
   markup for the `$always` case) was wrong and reverted — that same instance is also the real
   mobile full-screen bottom sheet, which still needs scrim click-to-dismiss. Correct fix is CSS-only,
   scoped inside the existing `@media (min-width: 1024px)` block in `nx-layout.css`:
   `.is-pane { pointer-events: none }` + `.is-pane > * { pointer-events: auto }`, with the scrim
   itself staying non-interactive in the docked case (closing a docked pane is the rail toggle or
   the sheet's own close button, never tap-outside). Re-verified via Playwright that the same click
   now works.
   **Not done in this batch**: #86 (a money-safe payment field for forms) — deliberately deferred,
   real design work (PricingEngine-equivalent integration, webhook idempotency) rather than a quick
   wire-up; next up when form-builder work resumes.
   `npm run build` passed clean; final Playwright pass over forms list + Notify modal + submissions
   screen + the public conditional-logic form showed no regression.

0r. **Clay is now the CRM's own signature skin, paired with a real Supreme Ideas accent, and the
   customer-dashboard header logo bug (siblng of the admin one fixed earlier the same day) is fixed too
   (owner request, 2026-12-15: "I choose Clay... add a tag to your best skin perks so if user love to
   test the perks on their dashboard they can test it") — done.**
   NaaraSim's full 35-skin "Appearance" system (`config/appearance.php`, `resources/css/nx-skins/*.css`,
   `App\Livewire\Account\Appearance` at `/account/appearance`, admin equivalents) was already fully
   inherited into this fork, wired, and working — nobody had ever pointed it at Clay/an agency-real
   colour, that's all. Changed: `default_skin` → `clay`, `default_accent` → a new `agency` preset (the
   real `--agency-sky`/`--agency-blue` from `resources/css/agency-brand.css`, not NaaraSim's teal), and
   flipped the live `appearance_presets` DB rows (the seeder is additive-only by design, so a straight
   config edit alone would not have changed anyone's actual default — see `AppearancePresetSeeder`'s own
   docblock). Tagged Clay `'tag' => 'Agency Pick'` and Glass/Noir `'tag' => 'Recommended'` in the skins
   array; the picker's existing per-card live mini-preview (`data-nx-preview`) already IS the "test the
   perks on their dashboard" mechanism the owner asked for — just needed the tag pill rendered
   (`ns-pill--rec`, already an existing shared pill variant, no new CSS).
   **Real bug caught and fixed, not just a config change**: accents are NOT computed from config at
   request time — `nx-accents.css` is a *generated* file (`GENERATED by scripts/nx_accents.py... do not
   edit by hand`) with one static `[data-nx-accent=KEY]{--nx-teal:...}` rule per existing key, and this
   fork has no working copy of that generation pipeline. Adding `'agency'` to config alone set the
   `data-nx-accent="agency"` HTML attribute correctly but matched **no CSS rule**, so every actual colour
   (`--nx-teal`, `--nx-cta-a/b`, `--nx-acc-a/b/c`) silently kept rendering as Naara teal — caught by
   computed-style verification (`getComputedStyle(...).getPropertyValue('--nx-teal')`), not just an
   on/off attribute check, after a screenshot looked suspiciously still-teal. Fixed with a small
   hand-maintained `resources/css/nx-accents-agency.css` (not touching the generated file), loaded right
   after `nx-accents.css`, matching its exact rule shape — a future real regeneration of that file can
   absorb the entry with zero visual change. Re-verified via `getComputedStyle` (now `14 165 233`) and
   screenshot (clearly, distinctly blue, not teal) before calling it done.
   **Second real bug found via the same screenshot, same root cause as the admin-logo fix earlier
   today**: the customer dashboard's own header STILL showed the Naara umbrella wordmark, because
   `App\Support\BrandContext`'s route table only special-cased `admin.*`/`catalogue`/`numbers.*`/
   `gift-cards.*` and fell back to the inherited `'family'` (Naara) variant for literally everything
   else — home, wallet, rewards, account, support, the appearance picker itself. This fork is not a
   multi-brand umbrella like NaaraSim; every screen is Supreme Ideas's own. Changed the fallback from
   `'family'` to `'agency'` (one line) and fixed the now-stale assertions in the pre-existing
   `tests/Feature/HeaderBrandContextTest.php` (it was already failing before this change too — its
   `'product'` variant test still expected the label `'NaaraSim'` when the code has said `'Supreme Ideas
   CRM'` since task #27; this environment has no working `vendor/bin/phpunit`, see below, so nobody had
   run it to notice). Verified via Playwright: dashboard header now serves `supreme-ideas-light/dark.png`
   with `alt="Supreme Ideas CRM"`, not `naara-logo-*`.
   **Environment note for next session**: `vendor/phpunit/phpunit` is an empty directory in this
   sandbox (package declared in `composer.json`, not actually downloaded) and `php artisan test` isn't
   registered either — there is no way to run PHPUnit here. The established substitute this whole build
   has used (tinker simulation + Playwright) is the real acceptance gate in this environment; a test file
   can be corrected for internal consistency but not actually executed until a future environment has
   the package.
   **Left deliberately alone, now tracked separately (admin-nav declutter, task #92 in this session's
   tracker)**: the customer dashboard's "More" sheet still shows plenty of inherited NaaraSim content
   (the "What brings you to Naara?" onboarding wizard, a NaaraSim "Refer & Earn" promo banner, eSIM/
   Numbers dashboard banners) — real, separate cleanup, not touched by this entry.

0s. **Admin nav declutter: ~25 live, clickable NaaraSim-product-only screens removed from the admin
   side-pane (owner directive, 2026-12-15, "begin the fire until you are done with all builds and
   orchestration") — done.** This is a different problem from Phase 1's "disconnect-first" strip: Phase
   1 covered *public/customer* routes (eSIM, Numbers, GiftCards). The *admin* nav array in
   `resources/views/components/layouts/admin.blade.php` had never had the same pass — it still linked
   to dozens of screens that only make sense for a NaaraSim product install, confirmed one-by-one via
   each component's own docblock before removal (not guessed): eSIM Control Center, "Price with Claude"
   (eSIM/Numbers PricingEngine-specific — unrelated to the new agency `ServicePlan` pricing built this
   session), eSIM/Numbers hero+cards, Bento icons + Product lines (both explicitly homepage-showcase
   tools for NaaraSim's own marketing CMS, which this fork's real public site — hardcoded `agency/*`
   Blade + `AgencyContent`/`AgencyNavLink` — never uses), NaaraCredits, Naara Gift + Gift hero, "More
   from Naara banners", Social Hunt + Hunt hero, NaaraBrain + AI costs (CLAUDE.md's own "master-only
   naming" rule flags `brain` in a path), the 3-screen Business Suite block and all 8 N2N screens (both
   PERMANENTLY MASTER-ONLY per CLAUDE.md), Merchant Widgets (ditto), Installers/Marketing
   videos/Content protection (all `MasterMarketing\*`, ditto), Handbooks (CLAUDE.md's own "HANDBOOK
   EDITORIAL STANDARD... master only"), Naara Pro trials, Follow rewards, "Who pays?" simulator, and the
   whole "Operations (NCI)" admin group (Provider Registry/Health Monitor/Routing Console/Wallets — the
   eSIM/Numbers/SMS provider-ops backend) plus the delegated-eSIM-manager nav branch that fed it.
   **Kept on purpose**: White Label (relevant to this fork's own Phase 2 License Authority roadmap, not
   master-only oversight-of-others content), and every genuinely generic screen — Payment Gateways,
   Payouts/Payout health/settings, Refunds & Disputes, Reconciliation, Analytics, KYC, Merchants, GIF
   library, Developer API, Partners, Branding/Theme/Legal/Cookies, all the real Agency* admin screens.
   This is purely additive nav-array-line removal (the Phase 1 pattern) — no route, Livewire component,
   model, or migration was touched; every removed screen's underlying class stays completely intact and
   reachable if visited directly, it's just no longer advertised in the nav. Verified via Playwright
   (logged in as the seeded super_admin, screenshotted `/adminheavens`, scraped every visible nav
   label): none of the ~25 removed labels appear anywhere in the panel; everything kept (incl. White
   Label) still renders. **Note for future sessions**: this repo's `ADMIN_PATH` env value is
   `adminheavens`, not the `adminmaster` CLAUDE.md uses as its generic example — check `.env` before
   assuming the path.
   **Still open, not part of this entry** (per the prior entry's own note, task #92's original scope
   doesn't cover it): the *customer*-facing dashboard "More" sheet still shows the Naara onboarding
   wizard, a "Refer & Earn" banner, and eSIM/Numbers banners — separate cleanup, customer side not admin
   side.

0q. **Pricing plans + subscriptions system (owner request, 2026-12-15, "we can be able to add plans
   by service and any subscription plans... with payment gateway and project tracking and all") —
   core build done; sandbox-key live verification is NEXT.** Locked-in scoping answers from the
   owner this session: Paystack (NGN/Africa) + Stripe (GBP/USD, international); reuse the existing
   Phase 3 Core Agency OS for project tracking rather than a new data model; true auto-charge
   recurring billing via the gateway's own subscription API (not manual renewal invoices); the
   admin visual form-builder rebuild was also approved but deliberately deferred — this pricing
   work was called out as the thing to do first.
   **Major discovery that avoided duplicate work**: before writing anything, confirmed a full
   `App\Services\Payments\PaymentGatewayInterface` abstraction already exists with 9 working
   gateways (`app('pay.stripe')`, `app('pay.paystack')`, etc. — see `AppServiceProvider`), that
   `App\Services\Platform\PlatformEarningsService` is already the live, idempotent, atomic agency-
   revenue ledger used by `InvoiceInstallmentWebhookController` (Phase 4), and that
   `App\Livewire\Agency\ProjectTracker` (`agency.tracker`) already IS the client-facing read-only
   project portal the owner wanted reused — all three were reused as-is, not rebuilt.
   **Built**: `service_plans`/`service_purchases`/`subscriptions`/`subscription_charges` tables +
   models (`ServicePlan`, `ServicePurchase`, `Subscription`, `SubscriptionCharge`); a
   `SubscriptionCapableGateway` interface implemented only on `StripeGateway`/`PaystackGateway`
   (same selective-capability-interface pattern as the existing `RefundableGateway`); a one-time
   purchase flow (`ServicePlanPurchaseController` + `ServicePurchaseWebhookController`, deposit/
   completion split mirroring `Invoice::markSentAndSplit()`); a subscription flow
   (`SubscriptionPurchaseController` + `SubscriptionWebhookController`, activate/renew/fail/cancel);
   `App\Services\Agency\ServicePlanProvisioningService` as the single shared provisioning point both
   webhooks call (creates a `Workspace`+`Project` at `status=paid`, no fabricated milestones — staff
   adds those normally); admin CRUD (`ServicePlanManager` per service, `ServicePurchasesManager`
   read-only list with a gateway-routed cancel action, never a direct DB status flip); a real
   pricing-card section on every generic service page (`agency/services/show.blade.php`) and a real
   "Sign in to subscribe" CTA on `/on-demand` wired to 3 real `ServicePlan` subscription rows
   (Core/Growth/Scale Partnership, same prices as the old hardcoded copy) attached to a new,
   deliberately **unpublished** `AgencyService` row (`slug=on-demand`) — unpublished so it stays out
   of `AgencyServices::slugs()`/the services nav grid (On Demand already has its own dedicated route
   and mega-menu entry) while still giving `ServicePlan.agency_service_id` a valid FK target and
   showing up in the admin plan-manager's service picker like any other service.
   **Verified via `php artisan tinker` simulation** (no live gateway keys exist yet — see below):
   deposit/completion split math, full one-time-purchase→provisioning→earnings-accrual path,
   subscription activate→provision→charge→accrual path, renewal-matching idempotency (same
   `current_period_end` is not double-charged), and `PlatformEarningsService::accrue()` replay
   idempotency (same `reference` does not double-count) — all test ledger rows were deleted
   afterward so the dev-DB "real" earnings balance stayed at its true 0.
   **Gotcha for next session — real Blade compiler bug, not a content mistake**: a multi-line
   `@php ... @endphp` block in `agency/services/show.blade.php` silently failed to compile at all
   (Blade's directive compiler desynced partway through the file and passed the raw `@if`/`@php`/
   `@endphp` text straight through as literal uncompiled text, while everything before and after it
   in the same file compiled fine) — this produced a genuinely misleading "Undefined variable
   $gridClass" runtime error even though the raw source and every brace/paren looked completely
   correct. `php artisan tinker`'s own `view()->render()` only ever surfaced this as a non-fatal
   PHP warning (tinker's error_reporting swallows it), so the bug was invisible until tested over
   real HTTP, where Laravel's `HandleExceptions` converts the same warning into a hard 500. Fixed
   by replacing every multi-line `@php ... @endphp` block in that file with one-statement
   `@php($var = ...)` directives instead — do the same if this resurfaces elsewhere rather than
   re-debugging the block's content for a typo that isn't there.
   **NEXT**: request real Paystack + Stripe **test-mode** secret keys (the in-session credential
   form came back `not_saved` — no form was completed on this surface this time; ask the owner
   directly, or they can add `STRIPE_SECRET_KEY`/`STRIPE_PUBLIC_KEY`/`STRIPE_WEBHOOK_SECRET`/
   `PAYSTACK_SECRET_KEY`/`PAYSTACK_PUBLIC_KEY` via the environment's own settings) and re-verify the
   full checkout → webhook → provisioning path against the real sandbox APIs, not just a tinker
   simulation, before this goes anywhere near real money. The admin visual form-builder rebuild
   (owner-approved, not started) is the other standing NEXT item after that.

0p. **Native FluentForms-compatible form builder — Phase 1 (owner request, 2026-12-14, "build all
   necessary features into our platform and if I upload the json file of form of fluent form, it
   should be compatible to work in our platform") — done; Phase 2/3 are NEXT.** Full detail:
   `docs/blueprint/SupremeIdeasCRM_FormBuilder_FluentFormsCompat.md`. Downloaded the real free/GPL
   FluentForms WordPress plugin into an isolated scratchpad dir, read (never copied) its actual
   export/import schema (`TransferService::exportForms()`/`importForms()`, `PredefinedForms.php`'s
   real example payloads) to design original, compatible models. Built: `crm_forms`/
   `crm_form_metas`/`crm_form_submissions` tables + `App\Models\Forms\{Form,FormMeta,
   FormSubmission}`; `App\Services\Forms\FormFieldCatalog` (the 14 element types this build
   actually renders — an unsupported imported type is kept in `form_fields`, never dropped, and
   shows an honest placeholder, not a guess); `App\Services\Forms\FluentFormsImporter` (parses a
   real export file, handles both current/legacy field-payload keys and string-or-array JSON,
   sanitizes imported text since it's untrusted upload content); `App\Livewire\Forms\FormRenderer`
   (public `/forms/{slug}`, dynamic validation, writes `FormSubmission`, shows the real
   `formSettings.confirmation` message); `App\Livewire\Admin\FormsManager` (`/{adminPath}/forms` —
   JSON-upload import with a visible report, create/rename/publish/delete, a basic add/edit-label/
   toggle-required/remove/reorder field list — **not** a drag-and-drop canvas, deliberately
   deferred to Phase 2) + admin nav entry ("More Apps" group, icon `clipboard-check`).
   Round-trip-verified with a real-shaped sample export (the "Contact Form Demo" fields: a
   composite `input_name`, `input_email`, `input_text`, `textarea`, plus `formSettings`/
   `notifications` metas) via `php artisan tinker` and end-to-end via Playwright (import → publish
   → add a field → fill and submit the public form in both themes → confirm the submission shows
   in admin). **Gotcha for next session:** the admin view's first draft invented two skin tokens
   that don't exist anywhere else in the codebase (`--nx-good`, `--nx-on-cta`) before being
   corrected against `docs/appearance/SKIN-CONTRACT.md` and a real button in
   `agency-blog-manager.blade.php` — the real tokens are `--nx-ok`/`--nx-warn`/`--nx-bad` and the
   CTA-button convention is `bg-[rgb(var(--nx-cta-b))] text-white hover:bg-[rgb(var(--nx-cta-a))]`,
   never a `--nx-on-cta`-style "text on CTA" token. Grep an existing admin view for the real token
   before inventing one. **NEXT**: Phase 2 (drag-and-drop canvas, the remaining ~10 field types —
   address/ratings/range/net_promoter/chained_select/tabular_grid/repeater_field/multi-step/file-
   upload, conditional-logic UI, real notification-email sending, a payment field routed through
   `PlatformEarningsService` per the money-safety rules) and Phase 3 (a real submissions
   list/detail screen + CSV export) — see the blueprint doc's own Phase 2/3 sections. Not started.

0o. **FAQ search panel → claymorphism (owner request, 2026-12-14, "the other search panel should
   be clay morphism") — done.** Confirmed with the owner this meant `.af-search-inner`, the
   knowledge-base search pill at the top of `/frequently-asked-question`. Replaced its single flat
   drop shadow with the real claymorphism recipe — no border stroke; a large soft outer shadow
   (lift off the ink hero) + a tight contact shadow, paired with an inset top highlight and inset
   bottom shade so the pill reads as a convex, sculpted "clay" surface instead of a flat card. Gave
   the "Search" button the same inset-highlight/inset-shade treatment on its existing brand
   gradient. Added a `:focus-within` lift (translateY + intensified shadow + brand-colour ring) per
   this project's Apple HIG motion rule (standing rule: named easing curve, guarded by
   `prefers-reduced-motion` and the site's `data-a11y-pause` toggle — both added here). Verified via
   Playwright (padded-region screenshots, since an exact element screenshot clips the shadow itself)
   in both themes — identical in light/dark since this box always sits on the fixed-ink hero by
   design, confirmed intentional, not a dark-mode miss.

0n. **Second footer fidelity pass — owner said 0m "still looks off, compare yourself" (2026-12-14) —
   done.** Did a rigorous side-by-side: screenshotted the real site and ours at matching scroll
   positions in the same script, which 0m's one-off screenshots hadn't done precisely enough to
   catch these:
   - **Wordmark wasn't actually cropped.** 0m's `overflow-hidden` wrapper had auto height, so the
     text just rendered at a big-but-whole size — no clipping happened. Real site's glyphs are
     genuinely taller than their wrapper, cut off top and bottom. Fixed with a *fixed-height* flex
     wrapper (`h-24 sm:h-36 lg:h-48`) and a font-size well past that (`text-[7rem] sm:text-[10.5rem]
     lg:text-[14rem]`), centered — the only way to get real clipping instead of a big heading.
   - **Watermark was nearly invisible.** `text-white/[0.06]` read as "just an empty black box" —
     almost certainly the actual root of "funny black and white." Real site's "SPA" is solid,
     full-opacity white and dominates the band's height. Changed to `text-white` at full opacity,
     moved from `absolute` to in-flow (so it adds real height to the band instead of needing it
     pre-sized), with two low-opacity brand-colour blurred blooms added for depth since we don't
     have rights to the real site's own crystal/prism product photo.
   - **One real content bug + one bug I introduced fixing it.** Real site's "What We Do" column
     says "Digital Branding" (ours said "Authentic Branding") and has a 9th item, "Website
     Maintenance" (routed to `/#services` like "Business Planning", since no dedicated service
     anchor exists for it yet). Fixed in `AgencyNavLinkSeeder`. **Gotcha for later:**
     `updateOrCreate(['group','label'], ...)` matches by label, so renaming a label in the seeder
     creates a NEW row instead of updating the old one — the old "Authentic Branding" row was left
     behind as an orphan duplicate until caught by a follow-up screenshot and deleted manually.
     Renaming a seeded label always needs a manual cleanup pass of the old row, not just a re-seed.
   - **Sector Spotlight order was flipped** vs. the real site for same-day/same-featured posts
     (both "Membership Mastery" and "Surprise & Delight" tie on `featured`+`published_at`). Added
     `orderBy('id')` ascending as the footer-specific tiebreak (not the shared `scopeOrdered()`,
     which other views still want `id` DESC for) — matches the real site's exact order.
   - **Verification**: re-ran the same matched-position screenshot comparison after each fix
     (desktop light/dark + mobile dark) until the structure, content, and visual weight lined up;
     `npm run build` clean.

0m. **Footer rebuilt to match the real site's actual structure (owner feedback, 2026-12-14, "our
   footer that has funny black and white, the footer is not even like the supremeideas.agency") —
   done.** 0l's footer fix only patched one missing `dark:` class; the owner's real complaint was
   structural — our footer crammed everything into one monolithic dark `<footer>` with a looping
   video background, while the real site splits it into three visually distinct zones. Screenshotted
   `www.supremeideas.agency` directly via this environment's pre-installed Playwright (WebFetch
   returns no visual/CSS info, confirmed unusable for this) to see the real structure precisely.
   - **Rebuilt `resources/views/agency/partials/footer.blade.php`** into the real three-zone layout:
     (1) unchanged ink "Welcome to the Future" section; (2) one continuous light surface
     (`bg-white dark:bg-[#0A1420]`) holding the "Start A Project" CTA, a new oversized cropped
     sky→blue gradient "Supreme Ideas" wordmark banner, and a `md:grid-cols-6` nav-columns grid
     (logo/tagline/address, Agency, What We Do, Resources, and a new real **Sector Spotlight**
     column pulling 2 live `AgencyBlogPost` teasers — not filler); (3) a slimmed-down final
     `<footer>` that is now the ONE genuinely dark/black band on the page, with a huge faint
     watermark (`footer.watermark_initials`, default "SPA"), the social icons, and the copyright
     line. Added `footer.wordmark_text`/`footer.watermark_initials` to `AgencyContent::fields()`.
   - **Real brand social icons added.** Confirmed via `php artisan tinker` that the seeded `social`
     group icons were generic/mismatched lucide names (`at-sign`, `camera`, `globe`, `briefcase`,
     `film` standing in for X/Instagram/Facebook/LinkedIn/TikTok) and that no real brand marks
     existed anywhere in `icon-sprite.blade.php` (`grep` for twitter/instagram/facebook/linkedin/
     tiktok returned nothing). Added 5 real solid-fill brand symbols (`i-brand-x`,
     `i-brand-instagram`, `i-brand-facebook`, `i-brand-linkedin`, `i-brand-tiktok`,
     `fill="currentColor"`, same convention as the existing `i-play`/`i-story-ring` symbols) and
     corrected `database/seeders/AgencyNavLinkSeeder.php`'s `social` group + the live DB rows to
     reference them.
   - **Rainbow-ring graphic: opaque screenshot → real cutout.** The repositioned
     `rainbow-ring-poster.webp` (bleeding in behind the logo column, matching the real site) was a
     flat opaque RGB frame grabbed from `rainbow-ring.mp4` — fine against the old `bg-white`
     section, but a jarring stark-gray rectangle in dark mode once that section correctly started
     following `dark:bg-[#0A1420]`. This is exactly the "floating cutout with no card frame" case
     CLAUDE.md's bg-removal rule covers, so ran it through `rembg` (the `u2net` model specifically —
     the default `bria-rmbg-2.0` model bit a dark artifact notch out of the glass interior; `u2net`
     cut the backdrop cleanly with the glass disc intact) and re-saved it as an RGBA WebP. Now
     bleeds correctly into both the light and dark surface instead of showing a box.
   - **Verification**: `npm run build` clean; Playwright screenshots of the full rebuilt footer in
     both light and dark mode (desktop) confirm the real site's structure — wordmark banner, real
     Sector Spotlight teasers, transparent ring bleed, real brand social icons, single black
     watermark bar — with no stray colour-boundary regressions.

0l. **Three more owner-flagged polish items from the same FAQ/footer pass — done.** Owner sent two
   phone screenshots with red arrows: (1) a stark white "Start A Project" CTA band in the global
   footer with no dark-mode variant at all, sandwiched between two dark `bg-agency-ink` sections —
   a real bug (not the earlier Playwright full-page-screenshot stitching artifact 0k already ruled
   out), visible live on-device; (2) the FAQ hero's "100% No Fluff" stat, marked for removal;
   (3) "find a good hero from webflow to upgrade it" — the flat-ink hero from 0k still read as
   underwhelming on its own.
   - **Footer fix**: `resources/views/agency/partials/footer.blade.php`'s "Start A Project" `<section>`
     was `bg-white py-14` with zero `dark:` class — added `dark:bg-[#0A1420]` (the same real global
     dark-surface token 0k standardized on), kept deliberately distinct from the `bg-agency-ink`
     sections above/below it so the rounded-corner "sheet" seam (THEME VISUAL REBUILD rule) still
     has two different colours to reveal instead of flattening to one shade.
   - **Stat removal**: dropped the `100%` / "No Fluff" `.af-stat` + its divider from
     `agency/faq.blade.php`'s `af-hero-stats` row — 2 stats remain (Topics, Real Answers).
   - **Hero upgrade, researched not guessed**: used WebSearch + this environment's own pre-installed
     Playwright to actually screenshot real pages (WebFetch alone only returns stripped text, no
     CSS/visual info) — Webflow's own community showcase at webflow.com/made-in-webflow/hero section,
     specifically its "Floating Dots" example (scattered dot/star constellation texture over
     near-black, oversized bold type) and Jasper.ai's live homepage (thin structural grid-line
     background behind floating geometric accents). Combined both into the still-flat `--af-ink`
     base from 0k (never reverting to a gradient banner): a faint `56px` grid (`rgba(255,255,255,
     0.05)` lines) masked to fade out toward the hero's edges, plus a two-layer scattered dot
     pattern (`170px`/`110px` tiled radial-gradients, offset from each other) over it, with the
     existing sky/yellow corner blooms switched to `mix-blend-mode: screen` so they blend into the
     texture instead of sitting flat on top of it. Everything stays static (no canvas/JS, no new
     motion to gate behind `prefers-reduced-motion`) and very low-opacity, same restraint both
     reference pages use against their own black backgrounds.
   - **Verification**: `npm run build` clean. Playwright confirmed (desktop/mobile × light/dark):
     hero shows the new grid+dot texture under legible white text in both themes; stats row shows
     exactly 2 items with no orphaned divider; the footer CTA band now reads as one continuous dark
     surface in dark mode (screenshotted both the CTA band and the real `<footer>` immediately
     below it) with zero visual change in light mode (still plain white, confirmed via a same-page
     light-mode screenshot).

0k. **FAQ hero redesigned off the dated gradient banner + dark-mode tokens aligned to the real
   site's global dark surface (owner feedback, 2026-12-13, "find a better hero for our general FAQ
   this one is too funny and old fashioned... take the bg gradient dark tokens for our dark mode so
   our global dark mode won't be too funny") — done.** 0j's hero (below) used a loud three-stop
   diagonal gradient (`#1d1d1f → #0c4a6e → #0ea5e9`) behind a frosted-glass copy panel — a dated
   "2018 SaaS landing page" look the owner correctly flagged, and nothing like the flat, restrained
   hero sections already live elsewhere on this same site.
   - **New hero**: replaced the gradient banner with the real site's own established pattern —
     `home.blade.php`'s white/`dark:bg-[#0A1420]` surface + two small blurred corner blooms, and
     `about.blade.php`'s flat `bg-agency-ink` "always-dark" section for a hero that's dark
     regardless of theme. Landed on the latter (flat `--af-ink`, same in light/dark) since the hero
     carries the search bar and needs to read the same way in both themes; glow blooms shrunk from
     giant half-hero ellipses to two small `blur(70px)` corner circles, same restrained scale as
     Home's. Dropped the frosted-glass `af-hero-copy` wrapper entirely — text now sits directly on
     the ink surface like About's, one less "glassmorphism" layer.
   - **Pill Rule compliance caught in the same pass**: the hero's eyebrow badge (`af-badge`) was a
     translucent `rgba(255,255,255,0.12)` glass chip — a direct violation of CLAUDE.md's standing
     Pill Rule ("plain solid background, never glass... contrast is fixed, not inherited"). Fixed
     to a solid white pill + `--af-ink` text, matching About's own real badge
     (`bg-white ... text-agency-ink`). The hero-stats pill row lost its `backdrop-filter` for the
     same reason (now a flat tinted/bordered strip).
   - **Dark-mode token consistency**: this file's `html.dark` block invented its own near-black
     scale (`#0f1115`/`#15171d`) instead of reusing `#0A1420` — the real site's actual global
     dark-surface token, used 30+ times across every other agency view
     (`dark:bg-[#0A1420]`). Replaced `--af-white`/`--af-off`/`.af-overlap`'s dark value with
     `#0A1420`-derived tones so this page's dark mode reads as the same surface as every other page,
     not a slightly-off shade that looks inconsistent when navigating between pages.
   - **Search box made theme-independent**: since the hero is now a fixed ink surface in both
     themes, the search input (which lives only inside the hero) was de-coupled from the page's
     `--af-white`/`--af-dark-text` dark-mode variables (previously would have gone near-black-on-
     near-black and vanished) and hardcoded to stay a white box with ink text regardless of theme —
     removed its now-redundant `html.dark .af-search-inner` override entirely.
   - **Verification**: `npm run build` clean. Playwright screenshots across desktop/mobile ×
     light/dark (explicit `colorScheme` context option + pre-seeded `localStorage.theme`, not
     relying on the environment's default `prefers-color-scheme`) confirmed: flat ink hero renders
     identically in both themes, white badge/search legible in both, body/sidebar/accordion below
     the hero correctly flips white (light) ↔ `#0A1420` (dark) and matches the rest of the site's
     dark surfaces. A `fullPage` screenshot showed what looked like a duplicated hero further down
     the page; confirmed via DOM query (exactly one `[placeholder*="knowledge base"]` element
     exists) and a real scroll-to-that-position screenshot (showed the actual footer teaser
     content, nothing hero-shaped) that this was a Playwright/Chromium `fullPage` + sticky-element
     tile-stitching artifact, not a real duplication — pre-existing tooling quirk, not a regression.
     No console/page errors beyond the known dev-environment CookieYes domain-mismatch notice.

0j. **Agency FAQ rebuilt with premium UI/UX to match the inherited /faq page (owner feedback,
   2026-12-13, "this FAQ you did now is not having the fab features... check naara.app or the
   GitHub repo you will see how premium the general FAQ UI/UX and behavior looks like") — done.**
   The first build of `/frequently-asked-question` (0h, below) was functionally complete — real
   92-question content, admin CRUD — but a plain Alpine accordion with pill filters, nowhere near
   the inherited `/faq` page's (`resources/views/marketing/faq.blade.php` +
   `resources/css/faq.css` + `resources/js/faq-page.js`, master's own dedicated SaaS-app FAQ) rich
   interaction design. Read that page's actual CSS/JS directly (not guessed from memory) and
   ported its full feature set, reskinned to Supreme Ideas Agency's own real brand tokens
   (`--agency-ink`/sky/blue/yellow from `agency-brand.css`) instead of NaaraSim's teal/gold —
   new, parallel files, the inherited page itself untouched (same "separate feature for a
   different audience" discipline as 0h).
   - **New files**: `resources/css/agency-faq.css` (scoped `.agency-faq-page`, `af-` prefixed
     classes — glass hero-copy panel w/ pulsing badge dot, radial glow blooms, frosted stats
     pill, sticky sidebar w/ active-link glow + quick-links, mobile floating "scrubber" rail,
     solo-open accordion w/ left accent bar + rotating toggle, `<mark>` search highlighting,
     floating back-to-top button, glowing gradient CTA — plus `prefers-reduced-motion` and
     `data-a11y-pause` guards per the HIG motion-discipline rule); `resources/js/agency-faq-page.js`
     (vanilla JS port of `faq-page.js`'s exact behavior: single-active-section switching with
     smooth-scroll, live search that highlights matches in both question and answer while
     preserving original un-highlighted HTML via `dataset.orig`, auto-opens a match longer than 3
     chars, solo-open accordion that auto-scrolls an opened item into view if it's off-screen,
     IntersectionObserver-driven mobile-scrubber show/hide between the hero and the CTA, and a
     scroll-triggered back-to-top button) — mounted via the exact same lazy-import +
     destroy-then-remount contract already used site-wide for `initFaqPage`/`initTimedTabSwitchers`
     (`DOMContentLoaded` + `livewire:navigated`, so a Livewire SPA re-navigation gets a fresh,
     non-duplicated set of listeners).
   - **Content wiring, not new content**: reused the existing `AgencyFaqContent`/`AgencyFaqCategory`/
     `AgencyFaqItem` stack untouched — this was a presentation-layer rebuild of
     `resources/views/agency/faq.blade.php` only, no schema or admin-CRUD change needed.
   - **Real cross-links, not generic filler**: each of the 9 topics gets a "See our X service"
     button in its category header when a matching real service page exists — 8 of 9 topic slugs
     map directly to a real `AgencyService` slug (`website-design→web-design`,
     `social-media→social-media-management`, etc.), the 9th (`on-demand`) links to
     `/on-demand`; guarded with `Route::has()` so a missing mapping degrades silently instead of a
     broken link. The sidebar's "Explore" quick-links point to About/Our Work/Blog & Insights/Talk
     To Us — this site's own equivalent of the inherited page's pricing/wallet/refund/status/
     support list.
   - **Verification**: `npm run build` clean, confirmed the lazy `agency-faq-page` JS chunk
     actually split out; Playwright-driven real interaction tests (not just screenshots) across
     desktop/mobile × light/dark confirmed: sidebar topic switch correctly swaps the active
     section; solo-open accordion correctly closes a previously-open item when a second one opens;
     search for "hosting" correctly narrows to 1 visible item with 3 `<mark>` highlights; the
     back-to-top button appears past a 700px scroll threshold and scrolls to the top on click;
     zero console/page errors in any of the 4 configurations. Full regression curl across
     home/about/our-work/on-demand/growth-accelerator/FAQ/blog-insights/talk-to-us confirmed no
     breakage from the `app.js`/`app.css` changes (both are shared, global files touched by this
     work). `/faq` (the inherited master-only page) correctly still 404s in this dev fork — that
     is pre-existing, deliberate `FeatureEntitlements::isMaster()` gating per CLAUDE.md's standing
     rule, not a regression from this change.

0i. **Real blog/articles built at /blog-insights — 29 real posts (owner request, 2026-12-13,
   "make sure all our blog and articles are exactly context") — done.** The user explicitly
   chose "Full match" scope via a clarifying question: crawl the live site's full blog archive,
   find every real post, build a model + admin CRUD (same pattern as Portfolio/Resources/
   Services/FAQ), seed all real posts with real images, build index + detail pages.
   - **Discovery, not a guess**: crawled all 3 pages of `supremeideas.agency/blog` (pagination
     confirmed — `page/4` 404s), extracted every internal post link via `grep`/`sed`, filtered
     out known non-post slugs (services, portfolio, policy, utility pages) — arrived at exactly
     29 real posts, not an assumed round number.
   - **Two post-template eras, both handled**: Elementor posts (`data-widget_type="text-editor"`
     widgets hold the body) and older/legacy posts predating the Elementor template (plain
     WP block-editor HTML directly in `.entry-content`, zero Elementor widgets) — the extraction
     script tries Elementor first, falls back to raw `.entry-content` when no widgets are found.
     One post (`rebranding-redefined-...`) needed the fallback; confirmed its body now extracts
     cleanly (a full article, not empty).
   - **Real taxonomy, not a guessed sidebar list**: categories come from the article's own WP
     `category-*` CSS classes on each post — 11 raw slugs, 9 "specific" ones shown as filter
     pills (`AgencyBlogPost::CATEGORY_LABELS`), excluding the umbrella
     (`startup-and-growth-architecture`) and WP-noise (`uncategorized`) slugs. An earlier,
     unconfirmed scrape of a "TOPICS" sidebar text list didn't match anything on the rendered
     pages and was discarded in favor of this directly-observed taxonomy.
   - **Cloudflare email obfuscation decoded, not left as garbage text**: two posts had
     `__cf_email__` anchors (`[email protected]` placeholder text without Cloudflare's own JS
     decoder) used as illustrative example addresses in the prose — decoded via the standard
     XOR scheme and inlined as plain text before seeding, instead of shipping literal
     "[email&#160;protected]" to readers.
   - **One missing image, handled with judgment, not a shortcut**: `rebranding-redefined-...` has
     no real featured image on the live site; its only fallback (`og:image`) was a generic
     screenshot of the site's own homepage, not a photo relevant to the article — confirmed by
     actually opening the downloaded file, not just trusting the URL. Reused an already-committed,
     genuinely on-brand asset instead (`images/agency/home/interstitial-brand-system.webp`, a real
     branding/positioning infographic) rather than ship the irrelevant screenshot or fetch an
     unrelated new stock photo. Verified via Playwright screenshot that the substitution reads as
     a strong content fit, not a placeholder.
   - **Schema**: `agency_blog_posts` (slug/title/excerpt/body/cover_image/categories json/author/
     published_at/featured/sort_order/published) — categories are a flat JSON array, not a join
     table, mirroring `Portfolio.tags`'s precedent that a handful of tags per row doesn't need
     full normalization. `AgencyBlogPost` model, distinct from NaaraSim's own inherited
     `blog_posts`/`Blog`/`Posts` (40 eSIM-flavored marketing posts at `/blog`, untouched).
   - **Seed format reused an existing precedent, not inline PHP arrays**: each post is a real
     HTML file with a small front-matter block in `database/seeders/agency_blog_posts/`, same
     shape as the existing master-only `MasterMarketingBlogSeeder`'s markdown-file convention —
     appropriate here because post bodies run 6,700–32,400 characters each, far too large for a
     readable inline PHP array literal the way `AgencyFaqSeeder` could get away with for Q&A text.
   - **Admin body field is a plain textarea, not Trix**: investigated reusing the Trix rich-text
     editor already wired into Email Broadcast (`resources/js/email-composer.js`) — it's a bespoke
     component built specifically for that screen's own inline-image-upload and deep-link-picker
     needs. Blog posts are seeded with already-clean extracted HTML and don't need that, so the
     body field matches `AgencyFaqItem::answer`'s simpler "admin-trusted raw HTML, no rich editor"
     convention instead.
   - **No `prose` typography plugin installed in this fork** (confirmed: `tailwind.config.js`
     has `plugins: []`, no `@tailwindcss/typography` in `package.json` — the one existing
     `class="prose"` reference, in the admin Email Broadcast Trix editor, is a silent no-op).
     Added a scoped `.blog-article` typography block to `resources/css/agency-brand.css` instead,
     covering exactly the real scraped posts' own tag set (p/h2/h3/ul/ol/li/strong/em/blockquote/
     hr) in both light and dark mode.
   - **Admin CRUD**: `Admin\AgencyBlogManager` (`/{adminPath}/agency-blog`, "More Apps" grid) —
     close adaptation of `PortfolioManager` (list/create/edit/delete/reorder/publish-toggle/
     featured-toggle, cover upload via `MediaStorage`), with a category checkbox group instead of
     a tags CSV field.
   - **Public pages**: `/blog-insights` (NOT `/blog` — that's NaaraSim's own inherited route,
     untouched) is the index — hero, Alpine-driven live search + category filter pills (same
     wire:navigate consideration as the FAQ page: Alpine re-binds on `livewire:navigated`, a plain
     `<script>` wouldn't), a featured-posts spotlight row, then the full grid *excluding* featured
     posts (a duplication bug — featured posts appearing in both the spotlight row and the main
     grid — was caught and fixed before commit via a Playwright screenshot, not left in). Detail
     page at `/blog-insights/{slug}` (`AgencyBlogShowController`, mirrors `PortfolioShowController`'s
     prev/next pattern) adds a related-posts row (shared category, same-category `whereJsonContains`
     query) and full article render.
   - **Verification**: `npm run build` clean; curled all 29 real post slugs individually (all 200,
     none missing); curled a nonexistent slug (404, confirmed `firstOrFail`); curled the full
     regression set (home/about/our-work/on-demand/growth-accelerator/FAQ/blog-insights/talk-to-us,
     all 200, no breakage); confirmed the "Blogs And Insights" dead mega-menu/footer link
     (previously `/resources/blog`, a coming-soon stub) now resolves to `/blog-insights` via a
     rendered-HTML grep of the home page; admin CRUD verified credential-free via `tinker` +
     `Auth::loginUsingId()` (admin login is still broken in this dev environment, unrelated to
     this feature, not touched) — full edit/save/revert and publish-toggle/revert round trips,
     both confirmed persisted and then confirmed reverted; Playwright screenshots across
     desktop/mobile × light/dark confirmed correct rendering, zero console/page errors, working
     live search (narrows both pills and grid), and the one image-substitution decision reading
     as a genuine content fit rather than a placeholder.

0h. **Real FAQ knowledge base built at /frequently-asked-question (owner request, 2026-12-13,
   "please this our general FAQ in supremeideas.agency, I hope you know in this code base we
   have the same UI/UX we can just swap context to supreme ideas own") — done.** The mega-menu/
   footer's "FAQ House" hotlink already pointed at `url('/frequently-asked-question')`, but no
   route existed for it — a plain 404. Fixed by scraping the real content and building a proper
   admin-editable page, reusing this fork's own established FAQ accordion UI/UX (the same pattern
   already used on each service-detail page) rather than NaaraSim's inherited, unrelated `/faq`
   page (that one is master's own dedicated SaaS-app FAQ for eSIM/Numbers customers — correctly
   left untouched; its `FaqCategory`/`FaqItem`/`FaqManager`/`FaqContent` stack is a different
   feature for a different audience, not something to repurpose for the public marketing site).
   - **Real content, not invented**: the live page's `/frequently-asked-question` embeds its own
     92-question knowledge base as plain `<details>/<summary>` HTML inside an Elementor HTML
     widget (confirmed via `curl` + direct HTML parsing, not DOM-click scraping) — 9 topics
     (Website Design 12, Content Creation 11, Authentic Branding 12, Video Creation 12, Digital
     Marketing 7, Business Planning 12, Social Media 12, AI Integration 8, Supreme Ideas On
     Demand 6), each with a one-line blurb, each question/answer extracted verbatim with a
     Python regex parser (not re-paraphrased) — same blunt "chaotic good" brand voice as the rest
     of the site. A prior session's scrape of this same page (`live-text/frequently-asked-
     question.txt`) had only captured the default-open "Website Design" tab's question titles
     with no answers and no other topic — re-scraped properly this time by reading the page's
     own embedded HTML source directly rather than relying on a DOM click-through capture.
   - **Schema**: `AgencyFaqCategory` (slug/title/blurb/sort_order/published) +
     `AgencyFaqItem` (question/answer/sort_order/published), deliberately separate tables from
     the inherited `FaqCategory`/`FaqItem` (different feature, different audience — conflating
     them would mean the public marketing site and the SaaS app's own in-product FAQ share one
     admin screen and one content set, which is wrong). `AgencyFaqContent` is the cached read
     path, same `Cache::rememberForever` + manual-flush-on-save convention as `FaqContent`.
   - **Admin CRUD**: `Admin\AgencyFaqManager` (`/{adminPath}/agency-faq`, in the "More Apps" grid)
     is a close adaptation of the proven two-panel `Admin\FaqManager` pattern (topics left,
     questions right, swap-neighbour reordering) — answers render escaped plain text (`{{ }}`),
     not raw HTML like the inherited FaqItem, since this content carries no admin-authored inline
     markup by convention.
   - **Public page** (`agency/faq.blade.php`, route name `agency.faq`) under `layouts.agency`
     (NOT `layouts.marketing` — same "don't retrofit the eSIM-flavoured marketing layout for
     agency content" rule this file already states): hero with a live search input, a topic
     quick-jump pill row with per-topic counts, then one section per topic reusing the exact
     accordion markup/Alpine pattern from `agency/services/show.blade.php`'s own FAQ block. Live
     search is Alpine-only (`x-show` driven off a reactive `query`/`activeTopics` computed state
     built from a flat search index passed via `Illuminate\Support\Js::from()`), deliberately
     NOT vanilla JS + `DOMContentLoaded` — this site navigates via `wire:navigate`, and a plain
     `<script>`+listener approach would silently stop re-binding after an in-app navigation to
     this page; Alpine already re-initializes correctly on `livewire:navigated` the way every
     other interactive piece on this site already relies on. Verified via Playwright (desktop +
     mobile, light + dark): hero/pills/accordion render correctly, search live-narrows both the
     pill row and the topic sections to only matching results, accordion open/close works, no
     console/page errors beyond the already-documented harmless CookieYes domain-mismatch notice.
   - **Fixed two already-broken nav links** while here: `AgencyNavLinkSeeder`'s `mega_agency` and
     `footer_agency` FAQ rows pointed at `/resources/faq` and `/resources/general-faq` (both
     coming-soon stubs) instead of the real page — both corrected to `/frequently-asked-question`
     and re-seeded (the seeder's `updateOrCreate` fixes already-seeded rows too, not just fresh
     installs).
   - Migration/models/support class/seeder/admin CRUD/public page/routes/nav-entry/dead-link fix
     all committed in this pass. Admin screen verified via the same credential-free `tinker`
     method as the Services work above (admin login in this dev environment is still broken,
     unrelated to this feature — see 0g's own note on that).

0g. **"What We Do" services made admin-editable (owner request, 2026-12-13, "make the services
   admin-editable like we talked about") — done.** Replaced the hardcoded 499-line
   `App\Support\AgencyServices` catalog array (10 service-detail pages: web-design,
   authentic-branding, digital-marketing, social-media-management, content-creation,
   video-creation, business-planning, ai-integration, managed-website-hosting, growth-overview)
   with a DB-backed `App\Models\AgencyService` + full admin CRUD, using the same "thin
   compatibility shim" pattern as `AgencyResource`/`Portfolio`:
   - **Schema split**: universally-present scalars (`nav_title`, `eyebrow`, `title`, `subtitle`,
     `cta_title`) and simple lists (`portfolio_tags`, `faqs`) are real columns; everything else
     (manifesto, problem/solution, the variable-shape `differentiator`/`process`/`stats`/
     `closer_title`/`closer_items` blocks — these 10 pages do NOT share one fixed schema) folds
     into one `content` JSON column keyed by `AgencyService::CONTENT_KEYS`.
   - **`App\Support\AgencyServices::all()/find()/slugs()` kept as a shim** returning the exact
     same nested array shape the old hardcoded class produced, so the two existing call sites
     (`AgencyHotlinks.php`, the `routes/web.php` per-slug route registration) needed zero changes.
     All three methods wrapped in `try/catch (\Throwable)` — needed because `routes/web.php` now
     calls `AgencyServices::slugs()` at route-boot time, which runs *during* `php artisan migrate`
     itself, before the new table exists; without the catch, migrate crashed with "no such table:
     agency_services" (same defensive pattern as `ConvaiWidget::current()`).
   - **Admin CRUD**: `App\Livewire\Admin\AgencyServiceManager` (`/{adminPath}/agency-services`,
     registered in the real "More Apps" admin-header grid array in
     `components/layouts/admin.blade.php` — NOT the unrelated, confusingly-named end-user-facing
     `App\Livewire\Admin\MoreApps` component, which manages a different master-only product-
     cross-promotion carousel entirely). Repeater UI for `faqs`/`closer_items`/`stats`; raw
     pretty-printed-JSON textareas for the two genuinely variable-shape blocks (`differentiator`/
     `process`) rather than bespoke nested repeaters — a deliberate scope line, with an inline
     shape-example help note in the form. `RESERVED_SLUGS` guards against an admin accidentally
     shadowing a real top-level route (`about`, `contact`, `our-work`, etc.) since service routes
     are now registered dynamically from DB slugs.
   - **Real bug found and fixed via tinker-based reproduction** (admin login is currently broken —
     see below): creating a new service via the admin form with the manifesto/problem/solution
     fields left blank saved successfully but then **500'd on that service's own live page**
     (`ErrorException: Undefined array key "manifesto_lead"` in `agency/services/show.blade.php`,
     which — unlike `differentiator`/`process`/`stats`/etc. — accesses `manifesto_lead`,
     `manifesto_accent`, `manifesto_body`, `problem_title`, `problem_body`, `solution_body`,
     `nav_title`, `eyebrow`, `title`, `subtitle`, `faqs`, and `cta_title` **unconditionally, with
     no `!empty()` guard**). Root cause: the admin form builds `content` via
     `array_filter(..., fn ($v) => $v !== null && $v !== [])`, which strips any blank field
     entirely rather than storing an empty string. Fixed in two layers (defense in depth):
     1. `AgencyService::toContentArray()` now has a `REQUIRED_CONTENT_KEYS` fallback loop
        guaranteeing those six keys always exist in the reconstructed array (`''` or `[]`), even
        if `content` is missing them for any reason (direct DB edit, partial seed, future code).
     2. `AgencyServiceManager::save()`'s validation tightened from `nullable` to `required` on
        `cta_title`, `manifesto_lead`, `manifesto_accent`, `manifesto_body_lines`, `problem_title`,
        `problem_body`, `solution_body` — confirmed via tinker that attempting to save a new
        service with these blank now throws a `ValidationException` instead of saving; the blade
        view now shows an `@error` message under each of these fields too.
     Verified both fixes hold: the bad test row (created before the fix, left with blank fields)
     now renders `200` thanks to the model-level fallback; a fresh attempt to save another
     under-filled service is now correctly rejected before it ever reaches the DB. Test row
     deleted from the dev DB after confirming. All 10 real services re-curled `200` after every
     change in this sequence (migration, seed, both fixes) — no regression.
   - **Admin login currently broken in this dev environment, unrelated to this feature**: the
     seeded default admin credentials in `DefaultAdminSeeder`'s own constants
     (`supremeideasz@gmail.com` / `22504108303@AdminMaster`) fail `Hash::check()` against the live
     dev DB's admin row — likely changed in an earlier, unsummarized session. Did **not** attempt
     to reset or guess the real password; verified this entire feature instead via
     `php artisan tinker` (`Auth::loginUsingId()` + direct method calls on the Livewire component)
     — a safe, credential-free path. **Next session**: sort out real admin credentials (ask the
     owner, or deliberately reset+document a known dev password) so Playwright can actually drive
     the rendered admin Blade form in a browser — only `tinker`-level verification has happened
     so far, never a real rendered view.
   - Migration/model/seeder/shim/Livewire CRUD/routes/admin-nav-entry all committed in this pass.

0f. **Shared footer rebuilt with the real 3D imagery + real CookieYes consent banner (owner
   request, 2026-12-13) — done.** Owner: *"those footer 3d images that made our footer looks
   superb... use playwrite snap that 3d selection, cut the image out were necessary and replug
   the images in our new footer... match on both desktop, mobile, and tablets."* Playwright
   couldn't reach the 43-page PDF's source files for the footer (it has none — see the 0e
   correction above), but **can** reach `https://www.supremeideas.agency/` directly (confirmed
   HTTP 200). Used that to extract the real footer DOM, copy, and asset URLs, downloaded and
   visually confirmed 5 real images/video, converted/resized to WebP (committed under
   `public/images/agency/footer/`), and rebuilt `agency/partials/footer.blade.php`:
   - **"Welcome to the Future with Supreme Ideas Agency!"** statement section — real verbatim copy
     (now `footer.welcome_title`/`footer.welcome_body` in `AgencyContent`), the real 3D blue
     tunnel/portal illustration (`welcome-tunnel.webp`, from the live site's `.elementor-element-
     cff439f`) bleeding behind the heading via a negative-margin overlap, and the real
     door/businessman-walking-into-a-tech-world illustration (`welcome-door.webp`, from
     `.elementor-element-123e00a` — NOT the rainbow ring, despite its misleading original filename
     "footer-exploration") beneath the body copy.
   - **"Start A Project" CTA** — the real image (`start-a-project.webp`, "Click To Start A Project"
     baked into the pixels) wrapped in a real `<a href="{{ route('agency.talk-to-us') }}">`; the
     live DOM has no link on this image at all (`startAProjectHref: null`), so this fixes a gap in
     the original rather than just copying it.
   - **Rainbow-ring 3D loop as the nav-columns footer's background** — the real `spifooter.mp4`
     (1.3MB, confirmed small enough to commit directly per the project's video-size judgment call;
     originally a GIF, per its own filename `-ezgif.com-gif-maker`) with a real poster frame
     (`rainbow-ring-poster.webp`, from `spi-foo.jpg`), low-opacity + gradient-overlaid so the nav
     link text stays readable — matches the real site's own `autoplay loop muted` background-video
     treatment on that element (confirmed via DOM: `elementor-background-video-container`).
   - Each new section pulled up as a `rounded-t-[30px] -mt-8` sheet over the one before it (existing
     project convention for a dark/light seam), alternating dark→light→dark to match the real
     site's own section backgrounds in this exact run (confirmed via scroll-position screenshots,
     not the misleading full-page stitched capture from the prior session).
   - **Real CookieYes consent banner wired in** (answers the separate "cookies by cookieyes if
     their infrastructure can be integrated" ask from the same message) — found the owner's actual
     live client-data script tag via `page.evaluate()` scanning `script[src]` for `/cookieyes|cky/i`
     on the live site: `https://cdn-cookieyes.com/client_data/f237bef88a326ea2e5491fc6e3da8342/
     script.js`. Pushed into `@stack('head')` from `components/layouts/agency.blade.php` (loads
     before any other script, as CookieYes requires for consent-gating) — same `@push('head')` /
     `x-layouts.app` pattern already used by `layouts/customer.blade.php` and others.
   - **Deliberately skipped**: the real footer's "Sector Spotlight" blog-teaser block (2 real
     thumbnail+title cards) — no blog/insights content model exists in this fork yet; building one
     is a bigger decision than "replug 3 images," not raised by the owner's message, and left for a
     future, explicitly-scoped pass rather than guessed at here.
   - Not yet done: full desktop/tablet/mobile Playwright responsive verification of the rebuilt
     footer against the real site's own breakpoint screenshots (`live-footer-desktop/tablet/
     mobile.png` in this session's scratchpad) — do this next, before considering 0f fully closed.

0e. **Homepage rebuilt to match the real reference exactly (owner request, repeated twice,
   2026-12-13) — done.** Owner: *"I gave you homepage I want you to make sure the homepage is
   exactly as is."* Read the FULL 43-page owner-supplied homepage HTML/CSS/JS export this time
   (a prior pass had only partially read it before the color-correction work shipped) and found
   the previous `home.blade.php` was structurally incomplete, not just a palette mismatch — fixed:
   - **Hero** rebuilt as the real literal two-part H1 split (`Build Your` gradient + `Brand` solid,
     two separate `AgencyContent` fields, not one freeform headline), a flanking-gradient-bar
     sub-tag line, a second gradient-highlighted headline, and the real body copy. The two CTA
     buttons (`Growth Overview` / `Apply Now`) now cross-fade in one slot via a new
     `.agency-cta-swap-1/-2` keyframe pair in `agency-brand.css` (4s cycle, matching the real
     site's own `cta-swap-1/2` animation) — respects `prefers-reduced-motion` and the widget's own
     `data-a11y-pause` toggle (falls back to both buttons stacked, static, always clickable).
     Confirmed both hero images (`hero-72-hours.webp`, `interstitial-brand-system.webp`) were
     already the correct real assets from the prior session — no refetch needed.
   - **New "cinematic" section** (previously missing entirely): the real 4-line heading, a static
     play-button-over-thumbnail that opens the real explainer video
     (`Supreme-Ideas-Agency-Explainer-Video.mp4`, 55MB) in a modal, lazily mounted only on click via
     `<template x-if="open">` so the file never loads unless requested. **Deliberate asset-discipline
     exception**: this video (and the solution-section background video below, 12MB) are referenced
     directly from the owner's own production CDN rather than committed to the repo — the
     "commit real assets, no hotlinks" rule in CLAUDE.md was written for images (tens of KB); a
     55MB/12MB video in git history is a different risk class. The explainer video only loads on
     explicit click (no page-load dependency); the background video has a committed real poster
     frame (`solution-video-poster.webp`, extracted via `ffmpeg` from the real video so there's
     never a blank area if the hotlink ever fails). Reused the already-fetched-but-never-wired-in
     `marquee-video-thumb.webp` as the video thumbnail — confirmed by opening it that it's the
     exact real "You're Not the Problem... Your System Is" YouTube-thumbnail image described in the
     reference. Brand marquee ticker already had the right real text; added the real ◆ diamond
     separator.
   - **New "solution" section** (previously missing — its heading/copy had been folded into the
     services section intro by mistake): "Websites Are Just the Surface" with its real two-paragraph
     copy, now paired with the real looping muted background video instead of a static image.
   - **Services section rebuilt as the real "Interactive Growth Ecosystem"**, not a static
     click-to-show tab panel: 7 real nav categories (confirmed exact names/order — the previous
     grouping had "Managed Website Hosting" under the wrong category: it's "Ongoing Growth Support",
     not "Optimization & Scaling", which is a single-item category), 16 real slides with real
     verbatim descriptions (previously paraphrased/shortened), auto-advancing every 11 seconds via
     `requestAnimationFrame`, a horizontal progress bar + "Next in: Ns" countdown, a vertical
     progress bar beside the slide content (new `.agency-progress-gradient-v` CSS class), pausing
     via `IntersectionObserver` when scrolled off-screen, and click-to-jump on both category and
     sub-item (sub-items hidden under 1024px, matching the real site's own mobile behavior exactly).
     Deep-linking from the site-wide sticky sub-nav (`#svc-*` hashes) still works — restored the
     `location.hash` check in `init()` and the per-button `id` attribute that the rewrite had
     dropped. All 16 real per-service images were already correctly fetched in a prior session
     (same filenames, same order) — confirmed by content, no refetch needed.
   - **Growth Blueprint carousel**: added real short body copy per card (previously title+CTA only),
     wired up the `agency-bg-navysky/-blackyellow/-purpleyellow/-skypink` gradient-wash classes
     (defined in a prior session, never actually used until now) as glow-badge icon chips per card,
     and — the biggest gap — added the **4 real "premium modal" long-form copy blocks** (`why-fail`,
     `integrated-growth`, `revenue-conversion`, `real-transformation`) in a new partial
     `agency/partials/home-growth-modals.blade.php`, verbatim from the reference (every heading,
     paragraph, bullet list, the before/after comparison grid, the contextual "Growth Overview"
     injection box, the closing CTA box) — previously these cards just linked out with no modal
     content at all. The 5th card ("Growth Accelerator") still has no modal by design, matching the
     reference — it links straight to the real Growth Accelerator page.
   - **Initially removed, then correctly reinstated elsewhere**: a "Founder/mission" block and a
     separate "Start A Project" closing banner — first believed fabricated (absent from the 43-page
     PDF capture), then confirmed real via direct Playwright inspection of the live site: both
     sections, plus the real nav-columns footer and a blog-teaser "Sector Spotlight" block, all live
     inside Elementor's single global `<footer>` template (`elementor-101`), injected site-wide (same
     content on `/` and `/about-us/`), not inside the homepage's own content area the PDF captured.
     Re-added correctly in the **shared `footer.blade.php`** instead of back into this file — see the
     footer rebuild entry below.
   - Verified via Playwright: desktop + mobile, light + dark, zero console errors; exercised the
     ecosystem nav (category + sub-item clicks), the cinematic video modal (confirmed it actually
     streams the real 55MB explainer video), the solution-section background video, and a premium
     modal (confirmed real verbatim copy renders correctly with headings/bold emphasis/bullets).
     One bug caught and fixed in this pass: the hero's cross-fading CTA button rendered as a circle
     instead of a pill (the wrapper's `items-stretch` matched the sibling image's full height,
     1:1 with `rounded-full`) — fixed to `items-center` + a fixed `h-14` wrapper.
   - Still queued, not started: making the "What We Do" services admin-editable (add/remove/reorder
     — currently still the static `app/Support/AgencyServices.php` + the inline `$services` array
     in `home.blade.php`), making the widget's Hotlinks categories admin-editable too, and
     investigating real CookieYes integration (no actual CookieYes script tag/site ID found
     anywhere in this codebase yet — the widget's Cookie Preferences button already no-ops safely
     via a `window.ckyDisplayConsent` existence check, so this is a missing integration, not a bug).

0d. **Global Widget built + Apple HIG design discipline codified (owner request, 2026-12-13) — done.**
   Owner's instruction from 0c (*"Make sure our global widget is editable for the resources
   section when we are adding more resource like our brand books etc"*) is now fully shipped:
   - **`App\Models\AgencyResource`** (migration `2027_03_06_100000_create_agency_resources_table`,
     fields: title, description, image, `link_type` enum(url/file) + `link_url`/`file_path`,
     sort_order, published) — same CRUD shape as `Portfolio`. Admin screen
     **`App\Livewire\Admin\ResourceLibraryManager`** at `/{adminPath}/resource-library` (nav entry
     under More Apps, next to Portfolio/Agency Navigation): add a brand book, guide or swipe file
     with a cover image and either a destination URL or an uploaded PDF, no code change needed.
     Seeded with the one resource confirmed real from the owner's reference (the Growth Blueprint —
     real cover image fetched from supremeideas.agency, real destination URL verified HTTP 200
     before seeding). The reference material's other two "resources" were Unsplash stock photos
     with dead `#` links — deliberately **not** seeded as fabricated content; add real ones via
     admin instead.
   - **The widget itself**: `resources/views/components/agency-widget.blade.php` (structure + the
     ported JS engine) + `resources/css/agency-widget.css` (`#mms-*` classes, kept verbatim from the
     owner's reference CSS), included once in `components/layouts/agency.blade.php` (agency-site
     only, consistent with every other agency-scoped decision in this doc). Ships: the draggable
     FAB hub (snap-to-nearest-edge on release), the Explorer modal (Hotlinks/Resources segmented
     tabs — hotlinks content is `App\Support\AgencyHotlinks`, mapping the reference's 22 granular
     sub-service cards down to this fork's actual 10 real service pages + On-Demand/Growth
     Accelerator/FAQ, grouped into 7 categories, using the same real images already committed for
     the mega-menu rather than fetching new ones — **deliberately not** fabricating hotlink cards to
     pages that don't exist), and the full accessibility engine (content adjustments: font-size
     slider, highlight titles/links, dyslexia font, font weight/letter-spacing/line-height/align-left;
     color profiles: dark-contrast/high-sat/low-sat/monochrome/high-contrast via a CSS filter
     combiner on `<html>`; navigation: reading guide, pause animations, big cursor) — state persists
     to `localStorage`, applies live via `data-a11y-*` attributes on `<html>`. Theme toggle in the
     hub uses the same `documentElement.classList`/`localStorage('theme')` mechanism as the rest of
     the site (not a parallel `body.dark-mode` system like the raw reference used). Verified with
     Playwright: desktop+mobile, light+dark, hub expand/drag, both Explorer tabs, the a11y panel's
     "Highlight Titles"/"Dyslexia Friendly" toggles actually changing the live page — all confirmed
     working; one malformed SVG path in the cookie-preferences icon (copy-paste error, not from the
     reference) caught via browser console errors during the same pass and fixed.
   - **New standing rule**: `CLAUDE.md`'s "APPLE HIG DESIGN DISCIPLINE" section (owner: *"fold in
     Apple's design rules... make sure a lot of our UI/UX have more design rules"*) — concrete,
     checkable rules (one named motion curve, glass-as-accent-not-wallpaper, native-feeling controls
     with a 44×44px minimum tap target, one system font stack, color-is-never-the-only-signal,
     accessibility-day-one for new interactive surfaces), with the Global Widget named as the
     reference implementation to check before inventing a new pattern elsewhere in the agency site.

0c. **Real brand colors corrected + 10 service pages shipped (owner correction, 2026-12-13) —
   done; Global Widget with an admin-editable Resources section is the next build.**
   Owner sent the real homepage's own HTML/CSS (`Home_Page_supreme_ideas_1.pdf`) and a "Global
   Widget" source file (`Global_Widget_For_evrrything_1.pdf`), with explicit correction: *"I sent
   you the main code for the global widget and for the homepage so that you won't do nonsense on
   the homepage... now you will change the brand to match the colors from the home html and
   please I expected you import the supreme ideas logo and favicon from supremeideas.agency."*
   The navy/teal/gold palette the agency pages had been using was **NaaraSim's own brand**
   (inherited wholesale from the parent project's CLAUDE.md), not Supreme Ideas Agency's real
   identity. Fixed:
   - Real palette, read straight from the live homepage's own `:root` CSS: white
     surfaces, near-black text (`#1d1d1f`), and a five-colour gradient system (`#0ea5e9` sky,
     `#facc15` yellow, `#ef4444` red, `#10b981` green, `#3b82f6` blue) used for the signature
     `.text-gradient-hero` rainbow headline treatment and `.btn-glow` (sky→blue) CTA buttons.
     Added as `resources/css/agency-brand.css` (new `--agency-*` CSS vars + `.agency-gradient-text`
     / `.agency-btn-glow` / `.agency-btn-glass` / `.font-agency` utility classes) and a `colors.
     agency.*` block in `tailwind.config.js` — **deliberately NOT a change to
     `--brand-primary`/`--brand-accent`/`--brand-navy`** in `app.css`/`BrandSettings.php`, which
     stay NaaraSim's own whitelabelable defaults used platform-wide (auth, admin, the 40 theme
     presets, NaaraSim's own marketing pages) — those were never the thing the owner was
     correcting. Every file under `resources/views/agency/**` plus
     `components/layouts/agency.blade.php` had its `primary`/`accent`/`navy` Tailwind classes
     replaced with the new `agency-*` tokens; several pre-existing tinted/translucent pill chips
     (`bg-primary/10 text-primary` etc.) were fixed to solid fills in the same pass, since CLAUDE.md's
     PILL RULE is "non-negotiable... apply it every time a pill is added or touched" and these were
     being touched anyway.
   - **Real logo + favicon imported from www.supremeideas.agency** (not regenerated/invented):
     fetched the real header logo (`Supreme-ideas-Logo-2025-Landscape-1-1024x306.webp`, dark-text
     + "The mastermind behind your brand..." tagline) and the real favicon mark (the rainbow
     swoosh-on-navy-circle icon), processed with Pillow (tight-crop, resize, a white-text variant
     generated by recolouring the near-black text pixels for dark surfaces), and committed to
     `public/brand/supreme-ideas-{light,dark}.png`, `public/images/agency/shared/logo-landscape.webp`,
     `public/favicon.ico`, and a new `public/brand/supreme-ideas-favicon.png` (wired as
     `BrandSettings::LOGO_DEFAULTS['favicon']`, replacing the leftover NaaraSim sim-card icon that
     every page in this CRM — not just the agency site — was serving).
   - **The 10 bespoke service detail pages from 0b are now built, brand-corrected and verified**:
     `app/Support/AgencyServices.php` (content-only — literal Tailwind classes deliberately kept
     out of it, since `app/**/*.php` isn't in `tailwind.config.js`'s content globs and a class
     string there would silently never compile), `resources/views/agency/services/show.blade.php`
     (shared template, per-service accent cycling through the real 5-colour system instead of
     Tailwind's generic palette), and 10 routes in `routes/web.php` ahead of the `/resources/{slug}`
     catch-all. `npm run build` + a Playwright light-mode visual pass (home/about/digital-marketing/
     our-work) confirm the real brand now renders correctly. **The one real pricing table seen live
     on `/digital-marketing`** ($2,000/$4,000/$7,500+ tiers) was deliberately **not** reproduced —
     still flagged below pending owner confirmation it's real, current pricing.
   - **Owner's next instruction — now done, see 0d above**: *"Make sure our global widget is
     editable for the resources section when we are adding more resource like our brand books
     etc."* The Global Widget (floating FAB hub, hotlinks carousel, Resources Digital Library grid,
     accessibility modal) is now built in full, with Resources backed by an admin-editable model
     from its first commit.

0b. **Full page-by-page live-site review (owner correction, 2026-12-13) — review done, rebuild not started.**
   Owner pushed back after 0a shipped: "I mean see each page of supremeideas.agency before making
   sure you rebuild in this project" — the 6-main-page review from 0a wasn't enough; every real
   page had to be seen first. Did that: ran `live-discover.js`-style link discovery from the real
   site's home/our-work/talk-to-us/about-us to get the full real URL set (45 pages), then
   incremental-scroll Playwright-captured (not fullPage — see 0a's scroll-reveal lesson) every
   service page and portfolio case study, and extracted real `innerText` (not screenshots — far
   cheaper and more accurate for pure text) for every policy/legal/misc page. Screenshots/text in
   `/tmp/.../scratchpad/agency-site/live-screenshots/` and `.../live-text/` (session-local scratch,
   not committed — re-run discovery if a future session needs these again).

   **What this surfaced — all of it is new scope, none of it built here yet:**
   - **10 real, fully bespoke service detail pages don't exist in our fork at all**:
     `/web-design`, `/authentic-branding`, `/digital-marketing`, `/social-media-management`,
     `/content-creation`, `/video-creation`, `/business-planning`, `/ai-integration`,
     `/managed-website-hosting`, `/growth-overview`. They share one skeleton (hero → client-logo
     strip → "manifesto" statement section with mid-sentence scroll-highlighted text → problem/
     solution two-column → a unique differentiator layout per service — seen: a 2×2 dark feature-
     card grid, a 4-phase numbered process, an "onboarding loop" with stat badges — → a specs/
     pricing section → filtered case-studies → an 8-question FAQ accordion → CTA → the shared
     "Welcome to the Future" footer block) but each one's hero headline, accent color, imagery and
     differentiator section is genuinely bespoke copy, not a swapped template, so this is 10 real
     builds, not one build × 10 data rows. **At least one page (`/digital-marketing`) has an
     actual 3-tier pricing table** (Launchpad/Pilot $2,000 → Accelerator/Scaling $4,000 → Full
     Engine/Domination $7,500+, with a feature-comparison grid) — check whether that's real,
     live pricing the owner wants reproduced, or illustrative copy, before building it verbatim.
   - **14 real policy/governance pages exist, not the 8 named in this file's own "Public Site"
     section**: the original 8 (Terms, Privacy, Cookie, Cancellation/Refund, Disclaimer, Security,
     IP/DMCA, Acceptable Use) plus 6 more under a different "numbered-section" visual template —
     Corrections Policy, Diversity Policy, Staffing/Diversity Report, Ethics Policy, Feedback
     Policy, Publishing Principles. Full real text for all 14 was extracted (`live-text/*.txt`) —
     this is the live site's actual source, which this file's own rule says is an acceptable basis
     ("the live site's actual source, not an invented rewrite") — use it verbatim/adapted when
     these get built, don't re-fabricate. The agency's real voice across all of them is a
     distinctive "chaotic good" / blunt-honest brand voice (e.g. Terms' "Dumb Idea Clause", the
     Refund Policy's "60-Day Hug", Security's "Ancient Green" protocols) — worth preserving, not
     flattening into generic legal boilerplate.
   - **`/general-faq` (linked from the mega-menu/footer) actually 404s on the real site itself** —
     `/frequently-asked-question` is the real FAQ page (a topic-grouped knowledge base: Website
     Design, Content Creation, Authentic Branding, Video Creation, Digital Marketing, Business
     Planning, Social Media, ~7-12 questions each). Don't build a page for `/general-faq`'s
     content — it isn't real content, just a dead link on the source site too. The real site's
     actual 404 page is itself well-designed (branded, with "Explore Our Work"/"Contact Support"
     recovery CTAs) — our fork's 404 handling hasn't been compared against it yet.
   - **`/career`, `/become-a-partner`, `/affiliate-program`, `/ownership-funding`,
     `/client-and-customer-stories` all have substantial real bespoke copy** (not stubs) — e.g.
     Affiliate is a real "profit-sharing ecosystem" page with two named partner tracks, not a
     simple referral-code page. These currently fall through our generic `/resources/{slug}`
     coming-soon route; real content exists to replace that.
   - **Portfolio case-study pages**: spot-checked `/bright-creative`, `/whyte-nation`, `/sparkin`,
     `/the-essential-farm`, `/essential-image` against our existing `portfolio-show.blade.php` —
     the challenge/strategy/outcome/device-frame-mockup/prev-next structure already matches well.
     Gap found: each real case study gets its own accent color and a bespoke isometric-illustration
     motif per section (not a generic icon) — ours is currently one shared visual treatment for
     every project. Nice-to-have, not a structural miss.
   - **The real site has a full accessibility widget** (font size/weight, letter/line spacing,
     dyslexia-friendly mode, color profiles — dark/high-contrast/monochrome/low-saturation,
     reading guide, pause-animations, big cursor) — nothing like this exists in our fork.
   - **Not captured**: the 2 real blog posts (`/membership-mastery-...`, `/surprise-delight-...`)
     — full-page screenshot timed out on both (likely long lazy-loaded pages); re-run with the
     `extract-text.cjs` script (innerText, not screenshot) if blog content is needed next.
   **Not started**: none of the above has been built yet — this entry is the review-complete
   checkpoint the owner asked for. Next action is to prioritize with the owner which of these
   (service pages + pricing table question, 14 policy pages using the real extracted text,
   career/partner/affiliate pages, accessibility widget, per-case-study accent colors) to build
   first, given the "no time" pressure also on record to finish the Phase 6+ blueprints.

0a. **Agency site UI/UX redesign pass (owner request, 2026-12-13) — in progress.** Owner asked
   for a genuine Playwright view of every page (ours, the real live site, and a Webflow
   portfolio-template reference) before touching anything, then to pull real UI/UX patterns
   from what was found. Did exactly that: incremental-scroll Playwright captures of our own
   rebuild, the real `www.supremeideas.agency` (home, about-us, talk-to-us, on-demand,
   mid-year-growth-accelerator, our-work), and the Webflow "Elvora" Portfolio & Agency template
   (`elvora-ttm.webflow.io` — no specific Webflow URL was ever found in the conversation, so
   this was used as a concrete stand-in; **still ask the owner for their actual reference URL
   if they had one in mind** — it wasn't recovered after a context reset).
   **Shipped from that research:**
   - **Our Work grid rebuilt** to match the real site's actual pattern: gradient-wash cards
     (blue→purple→pink→orange progression down the page) holding a white device-frame
     screenshot, pill tags with icons, title + summary all visible by default — not the old
     image-fills-card-with-hover-reveal-overlay design, which the real site doesn't use at all.
   - **Home's 16-card flat service grid rebuilt** as a sticky grouped-category sidebar (7 groups)
     + large detail panel that swaps per selection (Alpine), matching the real site's actual
     layout. Kept every `#svc-*` anchor id (the mega menu deep-links to them) on the sidebar
     buttons, and made the detail-panel column `position:absolute` with a fixed min-height so a
     `#svc-*` deep link lands on the right spot instead of drifting once Alpine mounts — this
     was a real bug during development (native hash-scroll fires before Alpine's x-cloak'd
     panels un-collapse, landing on the wrong spot once JS reveals the matching one).
   - **Found and fixed a genuine, site-wide, pre-existing bug** while investigating why the
     header looked huge in every screenshot: `agency.blade.php`'s mega-menu chevron icon used
     `<x-icon class="h-3.5 w-3.5 rotate-90 ..." :class="'hover:rotate-[270deg]'" />` — both a
     static `class` AND a dynamic `:class` on the same `<x-icon>` component tag. Blade's own
     colon-prefixed dynamic-prop binding (not Alpine's — this is a Blade component tag, so
     Blade's compiler claims the colon first) evaluates `:class` as a raw PHP expression in the
     *view's* scope and **wins over** the static `class=`, so the icon's sizing classes were
     silently dropped and the SVG rendered at its browser-default replaced-element size
     (~265×150px). That bloated the header to ~190px tall on every single agency page, and made
     what should be a tiny dropdown chevron look like a giant ">" arrow between nav items
     site-wide. Fixed by folding the hover state into one plain `class=` string (CSS `:hover`,
     no dynamic binding needed) — header is back to a correct 64px everywhere. **Lesson: never
     mix a static `class` attribute with a dynamic `:class`/`:foo` binding on the same
     `<x-component>` tag — Blade's dynamic-prop colon syntax and Alpine's `:class` shorthand look
     identical but are NOT the same mechanism, and Blade's wins on a component tag.**
   - **Added the real site's secondary sticky sub-nav**: a dot-separated row of in-page
     section jump-links that appears once scrolled past the hero. Wired into Home (service
     categories) and About (Our Story/Principles/Our Process/Culture/Global Reach) via a new
     `:sub-nav` prop on `<x-layouts.agency>` — pass an array of `['label' => ..., 'href' =>
     '#anchor']` from any page to get one; omit it for pages that don't need it.
   - **Growth Blueprint row** converted from a static 5-across grid to a real horizontal
     scroll-snap carousel with round prev/next arrow buttons and a partial next card peeking at
     the edge, matching the real site.
   All four pushed and regression-screenshotted (desktop+mobile, every agency page) with no
   issues found. **Not yet done from this same research pass** — lower priority, pick up next:
   a scroll-progressive text-highlight treatment for "manifesto"-style body paragraphs (seen on
   the real About page), and Growth Accelerator's live "recent activity" social-proof toast
   widget (seen on the real site, nothing wired here). Home's `$services`/`$serviceGroups`/
   `$blueprint` arrays live at the top of `resources/views/agency/home.blade.php` — not yet
   admin-editable (same status as before this pass; `AgencyContent`/`AgencyNavLink` cover copy
   and nav links, not these structured arrays).

0. **Agency public site rebuild (owner request, 2026-12-13) — Batch 1 + Portfolio done, more to go.**
   Owner asked to pull the whole www.supremeideas.agency site (pages, mega menu, images, copy)
   into this app as its public front end, then followed up: "everything should be manageable in
   admin dashboard plus adding more portfolios too... jaw dropping interface... use Playwright to
   see all pages as you are working." Built so far: a dedicated `layouts.agency` shell (NOT the
   eSIM-flavoured `layouts.marketing`), the real 4-column mega menu + footer, six real pages with
   real scraped images (87 images, `public/images/agency/`): Home, About, Talk To Us
   (`/`, `/about`, `/contact` — same route NAMES, new views), Our Work (`/our-work`), On Demand
   (`/on-demand`), Growth Accelerator (`/mid-year-growth-accelerator`). A generic
   `/resources/{slug}` "coming soon" route covers every mega-menu/footer link to a page not yet
   built. **Portfolio/case-studies are now fully admin-manageable** (`App\Models\Portfolio`,
   `App\Livewire\Admin\PortfolioManager` CRUD at `/{adminPath}/portfolio`, real detail pages at
   `/our-work/{slug}` via `PortfolioShowController`) — the owner can add/edit/publish/feature/
   reorder projects with no code change, the "Our Work" grid was rebuilt as an asymmetric
   feature-card layout with hover-reveal overlays, Alpine category filtering and scroll-reveal,
   seeded with the real 8 case studies (Bright Creative, Sparkin, Essential Farm, Essential Image,
   Whyte Nation, Afo Market, St Omenka, Promxy Demure Store) pulled from the live site. Verified
   with a real Playwright pass (desktop+mobile, light+dark, logged-in admin screens, zero console
   errors) — this caught and fixed one real bug: the admin list thumbnail and edit-form previews
   rendered the raw `cover_image`/`gallery` column values instead of going through
   `Portfolio::resolveUrl()`/the `cover_url`/`gallery_urls` accessors, 404ing every seeded (as
   opposed to admin-uploaded) image; curl/HTTP-status smoke tests never would have caught this.
   **Critical fix (2026-12-13): the compiled CSS was stale and every agency page was broken
   for real first-time visitors.** This fork defaults every first-time visitor to dark mode
   (owner decision, 2026-09-21 — no stored preference means dark, not `prefers-color-scheme`).
   Several agency-page sections use arbitrary-value Tailwind classes like `dark:bg-[#0A1420]`
   to flip their background for that mode. `public/build` had not been rebuilt since before
   these specific classes were introduced, so they were silently absent from the shipped CSS —
   `grep -c "0A1420" public/build/assets/*.css` returned 0. The practical effect: in dark mode
   (i.e. for most real visitors), section backgrounds stayed stuck on their light-mode value
   while the text inside correctly switched to its dark-mode (light-on-navy) color, producing
   near-invisible pale-gray-on-white text across large parts of On-Demand, Growth Accelerator,
   and the FAQ/pricing sections elsewhere. **This was not caught by curl smoke tests (HTTP 200
   either way) or by the Playwright screenshots taken earlier this session** — every one of
   those screenshots used a fresh browser context, which should ALSO default to dark mode, but
   was visually misread as "light mode, just a bit low-contrast" rather than recognized as a
   broken dark-mode render; only a targeted computed-style check (`getComputedStyle` on both
   the text and its container, confirming the container background was literally `rgb(255,
   255, 255)` while `dark` was present on `<html>`) made the real cause legible. Fixed by
   `npm install && npm run build` and recommitting `public/build` (its own `.gitignore` comment
   already says exactly this: "Rebuild + recommit after any front-end change"). **Lesson for
   next time: after any Blade/CSS change, check `public/build`'s mtime against the changed
   views, and verify a real page in genuine default (no forced theme, no forced viewport)
   state — not just in whatever state happens to render during a quick spot-check.**
   A second, false alarm from the same investigation: Our Work's case-study grid appeared to
   only render 2 of 8 cards in a flat full-page screenshot — this turned out to be the page's
   own working per-card `IntersectionObserver` reveal (`x-data="{ shown: false }"` in
   `our-work.blade.php`) correctly waiting for a real scroll event that a single `networkidle`
   + timeout screenshot never produced; a script doing genuine incremental `mouse.wheel`
   scrolling confirmed all 8 cards reveal correctly. Not a bug — but a reminder that a
   full-page Playwright screenshot can misrepresent scroll-reveal content either way (too
   revealed via forced resize, or not revealed at all), so a real-scroll pass is the only way
   to trust what a visitor actually sees.

   **The mega menu, footer, and hero copy on all 6 static pages are now admin-editable too**
   (owner request, 2026-12-13, done — see CLAUDE.md's "Site content and navigation are now
   admin-manageable" section for the full design). **Still to build**: the 8 individual service
   detail pages (currently anchor into Home's `#services` grid instead), the 8 legal policy
   pages' real text (never fabricate legal copy), and a key-value settings panel for the
   remaining non-hero section copy on the 6 static pages (the hero is covered; body sections
   below it are still hard-coded Blade — a further increment of the same owner instruction, not
   yet started). The contact form on `/contact` is still presentational only, no backend wired
   yet.
1. **Continue Phase 6 (Cohurt — Funding, Approval & License Issuance Loop)** —
   `docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md`. Builds the funding math,
   admin approval, and license-key issuance directly on `cohurt_groups`/`cohurt_group_members`
   (Phase 5). Phase 5 deliberately left the chat header's funding progress hidden rather than
   faked — Phase 6 is where real numbers arrive; wire the header up once they exist instead of
   guessing at a shape now. Keep verifying each phase's §0 against real code — Phase 5's own
   §0 caught Phase 1's `WhatsAppAutopilot` mischaracterization, so even a phase that corrects
   an earlier one isn't automatically exempt from needing its *own* claims checked.
2. **Still no "create workspace" admin screen** — Phase 3 didn't need one, Phase 4 didn't
   either (it operates on projects that already exist). The only way to create a `Workspace`
   row is directly. Build one whenever a phase actually needs it, or on its own if it starts
   blocking manual testing.
3. **Phase 2 has one real gap, flagged in its own spec as needing the owner's decision (§0):**
   "once this fork becomes the generalized master, does the *original* NaaraSim installation
   keep running its own independent copy of Batches 1–7 for its own white-label subscribers, or
   does it start calling out to this CRM as the one true master for every product, NaaraSim
   included?" Nothing built this session forecloses either answer (the schema is additive and
   product-scoped either way, per the spec), but Phase 9 (multi-product Updater) will need an
   actual answer before it can wire up cross-product API calls. Ask before Phase 9.
4. **The remaining rebrand work is a real content-writing project, not a find-replace.** This
   session fixed every *safe* "NaaraSim" → "Supreme Ideas CRM" occurrence: page titles, PWA
   name, installer defaults, config fallbacks, "Powered by" badges, the Wizard widget's own
   labels, generic auth-page copy. What's left (~100 files) is product-specific *content* —
   merchant-reseller copy ("Run your own co-branded storefront on NaaraSim: resell eSIMs and
   numbers..."), the Developer API page's description, `app/Support/UserGuides.php`'s seeded
   guide/agreement text ("across every NaaraSim product: eSIM data, Full eSIMs, virtual
   numbers..."), the capable-mono theme's terminal-demo feature list (`esim --activate`,
   `number --assign`), and similar. **Do not mechanically swap the brand name in these** — e.g.
   "Resell Supreme Ideas CRM eSIMs" is actively more confusing than leaving "Resell NaaraSim
   eSIMs", because it falsely claims this product IS an eSIM reseller business. This needs
   real copy once Phase 2+ defines what Supreme Ideas CRM's own features actually are, not a
   session of sed. Three Blade comments documenting *when/why* each marketing theme was
   originally built for NaaraSim's content (`theme-landing/{neon-vertex,aurora-shift,
   midnight-signal}.blade.php`) were deliberately left alone too — they're accurate history,
   not a bug.
4. ~~Run migrations + login click-through~~ — **done this session**, see DONE below.

---

## DONE

- **Agency site content + navigation made admin-editable (owner request, 2026-12-13).** Mega
  menu, footer, and the hero section of all 6 static pages are now DB-driven, not hard-coded
  Blade — the next increment after Portfolio of "everything should be manageable in admin
  dashboard." Two new systems: `App\Support\AgencyContent` (key/value copy-override store with
  a single `FIELDS` registry — hero eyebrow/title/subtitle/body/CTA labels per page, plus
  footer tagline/addresses/operator line/copyright suffix; unedited install renders identically
  since every key has a hardcoded default, only overrides live in `agency_content_blocks`) and
  `App\Models\AgencyNavLink` (one generic repeatable-link-list model/table with a `group`
  column and a `GROUPS` metadata map, replacing the hardcoded PHP arrays in the mega-menu
  partials and footer partial). Admin screens: `AgencyContentManager`
  (`/{adminPath}/agency-content`) and `AgencyNavManager` (`/{adminPath}/agency-navigation`,
  group-tabbed CRUD), both under "More Apps" in the admin header like Portfolio. Seeded via
  `AgencyNavLinkSeeder` with the exact pre-existing hardcoded content so behavior is unchanged
  until an admin edits something. **Caught and fixed a real Livewire bug along the way**:
  `wire:model="values.{{ $key }}"` where `$key` itself contains dots (e.g. `home.hero.title`)
  binds Livewire to a *nested* array path, not a flat key — inputs displayed the right text via
  their `placeholder` (which looks almost identical to a real value) while the actual bound
  `value` was empty, so any admin edit would have been silently discarded on save. Fixed by
  building `$this->values` as a genuinely nested array (`Arr::set`/`Arr::get`), not a flat one
  keyed by dotted strings — this exact trap is documented in `AgencyContentManager`'s class
  docblock as a standing warning. Verified with a full Playwright round-trip (edit a hero field
  → save → confirm it's live on the public page → revert; add a nav link → confirm it appears
  in the live footer), zero console errors.
- **Phase 5: Cohurt — Groups & WhatsApp-style Collaboration Layer (2026-12-12).**
  - **This phase's own §0 already corrects an earlier phase's mistake** — Phase 1's blueprint
    named `app/Services/WhatsApp` as the reuse target for Cohurt's chat UI; Phase 5's §0 found
    (and said plainly) that's wrong: `WhatsAppAutopilot`/`WhatsAppCloudClient` are a WhatsApp
    *Business Cloud API* integration for outbound messages to real phone numbers, not an
    in-app group-chat framework. Checked independently and confirmed correct. **One more
    reuse claim needed a correction anyway**: §4 suggests reusing
    `x-nia-glow-wrapper` for the typing indicator — that component's own docblock explicitly
    scopes it to "the Nia chat input... never search, login, forms, filters, admin, or the
    Wizard," so using it for Cohurt would be the same category of mistake this phase's §0
    already caught once. Built a plain `ns-card`-based equivalent instead. Confirmed
    `SupportConversation`/`SupportMessage`'s 1:1 shape and `BROADCAST_CONNECTION=log` (no
    broadcasting driver) directly — both as claimed.
  - **§1 — four new tables**, built verbatim to spec: `cohurt_groups`, `cohurt_group_members`
    (a real model, not a bare pivot — `role`/`invited_by`/`joined_at` need querying),
    `cohurt_invites`, `cohurt_messages` (attachment columns deliberately mirror
    `SupportMessage`'s field names/semantics — reuse the *pattern*, not the table, per §0/§1).
  - **§2 — the invite-then-redirect flow**: `CohurtInviteController` (`/cohurt/join/{token}`,
    not behind auth) handles both branches — a guest's token is parked in session and they're
    sent to `register`; an authenticated user joins immediately. `RegisterResponse` (the
    fork's existing Fortify extension point — it already had an identical pattern for the
    white-label funnel's `wl_funnel_continue` session flag, so this isn't a new mechanic, just
    a new session key using the established one) pulls the parked token post-registration and
    redirects straight into the group's chat, skipping both the normal dashboard destination
    and the Aurora Welcome animation. `CohurtInviteService::accept()` is the one shared
    acceptance path both entry points call, so they can't drift apart.
  - **§3 — `/cohurt/browse`**: `is_open = true` groups only, filterable by `product_id`, a
    member-count "so far" signal — no funding math yet, deliberately (Phase 6's job).
  - **§4 — `CohurtGroupChat`**: `mount()` aborts 403 for a non-member, checked against a real
    `cohurt_group_members` row, not hidden navigation. `wire:poll.2s` for messages (matching
    the fork's no-broadcasting-driver reality). Typing state lives in short-TTL cache entries
    keyed per user per group (`cohurt:typing:{group}:{user}`), not a database table — correct
    for ephemeral state, and verified to let multiple users' typing states coexist without
    overwriting each other. Funding progress in the header is deliberately absent (not a fake
    progress bar) until Phase 6 supplies real numbers. Also built (not explicitly asked for by
    §1–§5, but a message with an attachment and no way to retrieve it would be a dead link):
    `CohurtMessageAttachmentController`, same private-disk-streaming pattern as
    `SupportVoiceController`, scoped to group membership.
  - **§5 — verified live, every bullet, via a real `php artisan serve` round-trip**: a guest
    clicking an invite link is parked and redirected to `/register`; completing registration
    in that same session lands directly on `/cohurt/groups/{id}/chat` with **zero** stop at
    the dashboard — confirmed on the wire, not inferred; the same invite token, reused, now
    redirects to the dedicated `cohurt.invite-invalid` page (not a generic error), and a
    separately-seeded expired token redirects to `cohurt.invite-expired`; `/cohurt/browse`
    rendered exactly one of two seeded groups (the `is_open` one) and omitted the invite-only
    one by name; a non-member's direct URL guess at a group's chat got a 403; two users'
    typing-cache entries were confirmed to coexist simultaneously without either overwriting
    the other, and `whoIsTyping()` was confirmed to exclude the viewing user's own name from
    what they see.
  - **Not built**: the nice-to-have in §2.2 (actually sending an invite link over real
    WhatsApp via `WhatsAppAutopilot`) — explicitly flagged in the spec itself as a later-phase
    addition, not this one.

- **Phase 4: Invoicing, Deposit-Split Payments & Confidential Handoff (2026-12-12).**
  - **§0's payment/payout/attachment-pattern claims were all accurate** (checked directly,
    unlike Phases 2 and 3's §0s) — `App\Services\Payments\PaymentGatewayInterface` really does
    have all nine named gateway adapters plus `DisputeService`/`RefundService`,
    `App\Models\SupportMessage`'s `attachment_path`/`attachment_mime`/`attachment_name`
    pattern is real. **But §0 and §2's pseudocode still had two real mistakes**, caught before
    writing code: (1) §2's `BuilderService` reference is the same `PageBuilderService`
    mismatch Phase 3 already found (the marketing-site CMS builder, unrelated to AI
    generation) — fixed the same way, `App\Services\AI\AnthropicClient::completeJson()`
    directly. (2) §0/§3 name `App\Services\Credits\CreditService` as "the wallet system" — it
    is not; `CreditService` is NaaraCredits, the non-monetary loyalty-points system
    (check-ins, referral rewards). The real money wallet is `App\Services\Wallet\
    WalletService`, and even that isn't actually right here: crediting the *paying client's
    own wallet* for paying an invoice makes no business sense (why would paying an invoice
    give the client more of their own spending power?). Used `App\Services\Platform\
    PlatformEarningsService::accrue()` instead — the real "the agency earned revenue"
    ledger — verified correct live (see §7 below).
  - **§1 — four new tables**, built verbatim to spec: `invoices`, `invoice_installments`
    (where the 50/50 split actually lives, as data), `confidential_handoffs`,
    `confidential_handoff_downloads`. Models with the relations the schema implies, plus
    `Invoice::markSentAndSplit()` (the one and only code path that creates installment rows
    and advances `pending_approval` → `sent`) and `Invoice::allInstallmentsPaid()`.
  - **§2 — `App\Jobs\DraftInvoiceFromProject`**: calls `AnthropicClient` directly (not
    `BuilderService`), creates the invoice at `pending_approval`, logs to `ai_actions_log`
    with `requiresApproval: true`. No code path inside the job can reach `sent` — confirmed by
    reading every reference to `markSentAndSplit()`: `App\Livewire\Admin\InvoiceApproval` is
    the only caller anywhere in the app.
  - **§3 — payment collection**: a *separate* controller/webhook pair
    (`InvoiceInstallmentPaymentController` + `InvoiceInstallmentWebhookController`) from the
    existing wallet top-up flow (`PaymentWebhookController`), deliberately not a modification
    of it — that controller is hard-wired to "credit the paying user's own wallet"
    (`TopUpIntent`/`CreditWalletJob`), live money-critical code with no reason to risk for this
    phase. The new webhook mirrors its verify-before-touch/log/idempotent-on-reference
    discipline exactly, but settles to `PlatformEarningsService` instead (see above). The
    installment's `gateway_reference` is recorded at *initiation*, before redirect, so the
    webhook looks the installment up by that reference and uses its own pre-set `amount` —
    never the webhook payload's self-reported figure, same money-safety discipline as the
    existing top-up flow's `TopUpIntent` pattern.
  - **§4 — confidential handoff**: `App\Livewire\Admin\ConfidentialHandoffUpload` (gated to
    `super_admin`/`admin`/`staff` — this fork's role vocabulary has no literal "ceo" role;
    same mapping `TaskBoard` already uses for "CEO or staff" — with zero AI/automation entry
    point, not just an instruction not to use one) and `ConfidentialHandoffController` for
    serving: expiry check and download-logging live in the *same* method, so there's exactly
    one place to get "access-controlled, download-logged, expires regardless of role" right.
  - **§5/§7 testing — verified live, not just read**: full tinker walkthrough confirmed an
    invoice splits into correct deposit/completion amounts only via `markSentAndSplit()`;
    paying the deposit alone leaves the invoice `partially_paid` and the **project status
    unchanged** (does not advance until the completion installment also clears); paying both
    advances the invoice to `paid` and the project to `paid`; `PlatformEarningsService::
    balance()` correctly accrued the exact amount (1000, matching the two 500 installments) —
    confirming money lands as agency revenue, not anywhere in the client's own wallet. Real
    HTTP round-trip (same `php artisan serve` method as Phases 1 and 3) for the confidential
    handoff: an expired handoff 404s and writes **zero** `confidential_handoff_downloads`
    rows; a live one streams 200 with the correct content and writes **exactly one** row, for
    the live handoff only — the precise behavior §5 asks for, confirmed on the wire, not
    inferred from the code. Grepped the full diff for card-number/CVV-shaped field names —
    none. Both admin screens (`invoices`, `projects/{id}/confidential-handoff`) render clean
    over real HTTP as a seeded `super_admin`.
  - **Not built**: a UI for initiating an installment payment from the client side beyond the
    `InvoiceInstallmentPaymentController::initiate()` endpoint itself (no spec section asked
    for a specific client-facing payment page design, and Phase 3's workspace tracker doesn't
    yet surface invoices — a reasonable next addition, not committed here since nothing in
    §1–§5 specifically calls for it).

- **Phase 3: Core Agency OS (2026-12-12).**
  - **Verified the §0 reuse map against real code before building on it — two of its five
    claims didn't hold up, same pattern as Phase 2's §0.** `app/Services/Wizard` turned out to
    be `WizardIntent`, a tiny free-text-to-fixed-option classifier for buying eSIM/Numbers
    products — not a definable multi-step flow engine. `app/Services/Builder` turned out to be
    `PageBuilderService`, the marketing-site Section Builder's draft/publish/rollback pipeline
    for CMS page sections — completely unrelated to AI content generation. `app/Services/
    Support`'s "the engine behind Nia... reading/typing/reveal phase machine" didn't match
    either: `NaaraCareAgent` is a bounded tool-use loop for support *tickets* specifically, and
    "Nia" turned out to be a CSS glow effect name inside the Wizard *widget*, not a separate
    service. Built self-contained replacements instead of forcing a fit: a new, small
    step-machine Livewire component for brief intake (§2), and a queued job that calls
    `App\Services\AI\AnthropicClient` (the real, generic client already backing both
    `WizardIntent` and `NaaraCareAgent`) directly for timeline generation (§3), rather than
    routing through either wrong service. `App\Services\Staff\StaffService` and
    `App\Services\Analytics\PlatformAnalyticsService` were NOT touched — Staff has no roster
    method (it manages creating/promoting staff, not listing them; the task board queries the
    role system directly instead) and Phase 3's own §1–§6 never actually requires touching
    Analytics (that table's analytics row is forward-looking context for Phase 8, not a Phase 3
    deliverable).
  - **§1 — six new tables**, built verbatim to spec: `workspaces`, `creative_briefs` (created
    before `projects` despite reading like its child, since `projects.creative_brief_id`
    needs it to already exist), `projects` (status enum stops at paid-or-not — Phase 4's job
    to go further), `milestones`, `tasks`. Models: `Workspace`, `Project`, `Milestone`, `Task`,
    `CreativeBrief`, all with the relations the schema implies.
  - **§2 — brief intake**: `App\Livewire\Agency\BriefIntake`, a small 5-question step machine
    (project type, goals, references, budget range, timeline expectations — the vision doc's
    own list), chat-styled (past answers render as sent bubbles, the live question as a
    received one) using the same `ns-card`/`ns-ring` primitives already verified safe in
    Phase 1's work, not a system borrowed from Wizard/Support. Each finished flow writes
    `creative_briefs.structured_answers` as JSON keyed by step name and dispatches the
    timeline job.
  - **§3 — `App\Jobs\GenerateProjectTimeline`**, `ShouldQueue`, calls `AnthropicClient::
    completeJson()` with the brief's structured answers, creates `milestones`, advances
    `projects.status` to `timeline_generated`, and calls `AiActionsLog::record()`. Fails open
    (returns silently) when no Anthropic key is configured — verified live: it does not throw
    when `$ai->enabled()` is false, exactly the fallback posture every other AI feature in this
    fork already uses.
  - **§4 — the two task views**: `App\Livewire\Agency\ProjectTracker` (client Kanban,
    `workspaces/{workspace}/tracker` — scoped to the *workspace*, not a single project, since
    that's what the spec's own route shape implies and a workspace can hold more than one
    project; `wire:poll.10s` rather than broadcasting, since this fork has no wallet/transaction
    live-update mechanism of its own to reuse as §4 suggested — checked, wallet updates are
    plain post-action page reloads, not a push/poll system) and `App\Livewire\Admin\TaskBoard`
    (`{adminGateway}/tasks`, every task regardless of `client_visible`, with an AI-assisted
    assignee suggestion that **only ever writes `tasks.assignee_id` on the CEO's own confirm
    click** — suggestion and confirmation are two separate methods, verified by reading the
    code path, not just by claim).
  - **§5 — `ai_actions_log`**, built verbatim to spec, with `AiActionsLog::record()` as the one
    write path (mirrors `App\Support\Auditor`'s existing discipline for admin actions).
    `required_approval` stays `false` for `generate_timeline` (nothing money-moving yet,
    exactly as §5 specifies) and is set `true` for the assignee suggestion, resolved when the
    CEO confirms.
  - **§6 — verified live, not just read**: logged in as a seeded client and a seeded admin via
    a real `php artisan serve` + HTTP round-trip (same method as Phase 1's verification).
    Confirmed directly on the wire: the client tracker shows a `client_visible = true` task
    and genuinely omits a `client_visible = false` one in the same project (not just "the
    query looks right" — the actual rendered HTML was checked); a client requesting another
    client's workspace gets a 403; the admin task board renders every task regardless of
    visibility; the AI-assignee flow's `suggestAssignee()`/`confirmAssignee()` split was
    confirmed in the Livewire component code (only `confirmAssignee()` touches
    `assignee_id`). Found and fixed one real robustness gap while testing with an
    incompletely-seeded roles table: `User::role([...])` throws `RoleDoesNotExist` for a role
    name with no row at all (not just "no users have it") — the task board now filters to
    roles that actually exist first, matching the fail-open posture `FeatureEntitlements`/
    `FeatureLocks` already use elsewhere in this fork, rather than letting an admin page
    hard-500 over an incomplete seed.
  - **Not built** (not asked for by §1–§6): a "create workspace" UI — the spec assumes
    workspaces exist to be read/written, not a creation flow; tracked in NEXT.

- **Phase 2: Generalize the License Authority (2026-12-12).** Owner re-sent the full
  `Supreme_Ideas_Agency_CRM_builds.zip` mid-session; all 10 phase docs are now committed to
  `docs/blueprint/` immediately (not just read into context — that's exactly how they got lost
  before).
  - **A real mismatch surfaced before writing any code, and mattered:** Phase 2's own §0 opens
    by describing a `LicenseEntitlement`/`license_plans`/`license_plan_tiers`/
    `LicenseFeatureCategories` architecture, citing "`NaaraSim_Updater_Batch6_LicenseAuthority.md`,
    inspected directly." None of those four names exist anywhere in this fork, and a direct
    check of live NaaraSim (520+ commits past this fork's point) confirms they don't exist there
    either — that Batch 6 doc, wherever it lives, describes a target design nobody has built in
    code yet. What's actually wired in this codebase is `WhiteLabelLicensePlan` (flat `tier`
    string, not a `tiers()` relation), `WhiteLabelInstance` (with a *separate*,
    orthogonal `entitlement_level` field — this fork keeps two independent gating axes where
    the spec's sketch assumes one), `WhiteLabelLicenseService` (829 lines), and the real
    feature-category catalog is `App\Support\FeatureLocks::catalog()` (4 keys: gift_cards,
    esim_voice, preloader_customization, brand_hunt — not the "six" §0 claims). Built against
    *that* real architecture, applying the spec's own stated intent ("takes the one that
    already exists... generalizes its vocabulary") and its explicit renaming pattern (§4) —
    not the hypothetical classes §0 names. Full reasoning in
    `docs/blueprint/SupremeIdeasCRM_Phase2_DESIGN-PROPOSAL.md` (superseded as a plan, kept for
    this finding).
  - **§1 — `products` table + `Product` model**, built verbatim to spec. Seeded directly inside
    the creation migration (not left to a separate seeder) with `naarasim` and
    `supreme_ideas_crm` rows, because `php artisan migrate` alone never implies a seed run and
    the very next two migrations need the `naarasim` row to exist the moment they run.
  - **§2 — `product_feature_categories` table**, built verbatim to spec. Seeded from
    `FeatureLocks::catalog()` (the real registry, not the hypothetical `LicenseFeatureCategories`)
    against the `naarasim` product row via `ProductSeeder` — the old class stays as the actual
    admin-facing authority (nothing about Phase 2 moves or risks that), this is the new,
    additional product-scoped mirror of its vocabulary.
  - **§3 — `product_id` added to the real plans table**, `white_label_license_plans` (the
    spec's `license_plans` was never built). Existing rows backfilled to `naarasim`;
    `WhiteLabelLicensePlanSeeder` updated to tag every plan it creates with the `naarasim`
    product id going forward (all four existing plans are unambiguously NaaraSim's own —
    verified they still are after reseeding).
  - **§4 — `white_label_instances` → `licensed_instances`**, a proper `Schema::rename()` +
    `product_id` backfill, not drop/recreate, exactly as the spec requires given this table
    carries real production data on NaaraSim's own platform. `App\Models\LicensedInstance`
    carries the real model definition (moved verbatim from the old class, `product()` relation
    added); `App\Models\WhiteLabelInstance` is now a `@deprecated` one-line alias
    (`extends LicensedInstance` with `protected $table` set explicitly — Eloquent's table-name
    inference uses the *runtime* class, so this has to be explicit or the alias would resolve
    against a table that no longer exists) so the 829-line `WhiteLabelLicenseService`, its
    controller, its 8 notification classes, and every admin view that references
    `WhiteLabelInstance` keep working completely unmodified.
  - **§5 — `App\Support\LicenseEntitlement::categoryUnlocked(string $productKey, string $category)`**,
    built against the real `FeatureEntitlements`/`FeatureLocks` mechanism rather than the
    spec's sketched (non-existent) tier/category join. Adds exactly the product-identity check
    Phase 2 calls for on top of that real chokepoint. `productKeyForThisInstall()` derives a
    `Product.key`-shaped string from `config('updater.product_identifier')` by stripping a
    trailing `-core`/`-whitelabel` and converting hyphens to underscores — documented as an
    assumed convention (every value observed in this codebase fits it), explicitly flagged as
    something Phase 9 (multi-product Updater) needs to formalize properly if a future product's
    identifier doesn't fit.
  - **§6 — confirmed nothing changed**: `FeatureFlags::enabled()`/`ProviderStatus::isActive()`
    signatures untouched; the admin-approval-to-unlock human checkpoint untouched;
    `FeatureLocks`/`FeatureEntitlements` still the live, unmodified enforcement path for
    existing white-label forks.
  - **§7 — verified live**, not just by reading the migrations: `php artisan migrate:fresh`
    (all four new migrations run clean against the full 320+ table schema), both seeders run,
    then checked directly in `tinker` — `LicenseEntitlement::isCanonicalInstallOf()` correctly
    returns true for `supreme_ideas_crm` and false for `naarasim` on this install;
    `categoryUnlocked('supreme_ideas_crm', 'anything')` is true (canonical, never gated);
    `categoryUnlocked('naarasim', 'gift_cards')` is false (this install isn't a licensed
    instance of naarasim); `WhiteLabelInstance::count()`/`getTable()` correctly resolve against
    `licensed_instances`; `WhiteLabelLicenseService` still resolves via the container; all four
    seeded plans carry the correct `product_id`. Re-ran the full `route:list`/`route:cache`/
    `view:cache`/`artisan about` regression suite from prior sessions — zero new breakage.
  - **Not done** (not asked for by §1–§7, and would be guessing past what the spec actually
    says): physically renaming `WhiteLabelLicensePlan`/`WhiteLabelLicenseService` themselves,
    or touching `FeatureLocks`'s own admin UI. The spec's §4 renaming pattern was only applied
    to the one table/model it explicitly named.

- **Live end-to-end verification + the rebrand's safe portion (2026-12-12).** `composer install
  --no-dev` finally completed (GitHub's anonymous API rate limit forced slow `git clone`
  fallbacks for most packages again — same friction as the prior session, not fixable from
  here). With a real `vendor/` in place this time, did the thing the deliverable checklist
  actually asked for instead of stopping at static checks:
  - `php artisan migrate` against a throwaway SQLite DB — 323 tables, zero errors.
  - Seeded a real user, then a genuine HTTP round-trip against `php artisan serve`: GET
    `/login` → extract CSRF token → POST credentials → 302 to `/dashboard` → GET `/dashboard`
    → 200, correct title, zero exceptions in the response body. Confirmed the session cookie
    on the wire is literally `supreme_ideas_crm_session` (the infra-isolation fix from the
    prior session, now proven end-to-end, not just via `tinker`).
  - Also hit `/numbers`, `/numbers/messages`, and the real admin path (`/adminheavens` — see
    below) authenticated as a seeded `super_admin`. All 200, all clean.
  - **This caught a real bug the prior session's static checks (route:list/schedule:list/
    route:cache/view:cache) could never have found:** `/numbers` 500'd with
    `RouteNotFoundException: Route [numbers.dialer] not defined`. Cause:
    `resources/views/partials/numbers-bento.blade.php` renders cards from
    `App\Support\NumbersBento::cards()`, three of which have `link.route` set to
    `numbers.forwarding`/`numbers.dialer`/`numbers.contacts` — all three disconnected last
    session. `resources/views/components/nx/bento-card.blade.php` (its only caller) calls
    `route($card['link']['route'])` with no existence guard. Every grep this project has run
    for disconnected route names only searches for a *literal* `route('name')` string in Blade
    source — this one's route name came from PHP array data, invisible to that kind of sweep.
    Fixed by filtering `$__cards` in `numbers-bento.blade.php` itself (keeps
    `NumbersBento::cards()`'s own admin-customization logic untouched) to drop any card whose
    `link.route` doesn't exist, via the same `Route::has()` pattern used everywhere else in
    this fork. **Lesson for future phases: a route name sourced from admin-configurable data
    (DB settings, a `Support` class's default array) is exactly where a static text search
    misses a disconnect-related break — when touching anything like `NumbersBento`,
    `BottomNav`, `AdminHotMenu` or similar data-driven nav/card builders again, verify with a
    real HTTP request, not just `route:list`.**
  - **Found and fixed a second cross-install hygiene gap** while verifying the real admin
    path: `.env.example`'s `ADMIN_PATH` was `adminheavens` — literally NaaraSim's own secret
    admin URL, carried over verbatim in the fork. Two installs sharing the exact same "secret"
    admin path is a minor but real security smell (guessing/leaking one exposes the other).
    Changed to `sicrmconsole`.
  - Safe rebrand fixes (see NEXT #3 for what was deliberately *not* touched and why): PWA
    short_name, every `config('app.name', 'NaaraSim')`-style fallback default (11 files),
    the installer's default app-name field, all pure `title="... — NaaraSim"` page-title
    suffixes and "Powered by NaaraSim" footer badges across auth/invoice/merchant-join pages,
    the floating Wizard widget's own labels (`NaaraSim Helper` → `Supreme Ideas CRM Helper`,
    etc. — safe because the Wizard itself is a generic kept feature, unlike the eSIM-specific
    content it occasionally points at), the admin branding settings page's sub-brand label,
    `BrandContext`'s "product" sub-brand label, and the generic offline-PWA message.
  - Re-ran the full verification suite after every edit (lint + `route:list`/`route:cache`/
    `view:cache`) — zero regressions from ~35 touched files, on top of the live HTTP checks
    above.

- **Infra-isolation pass — make this fork impossible to confuse with NaaraSim at the
  database/cache/storage level (2026-11-16).** Prompted by the owner flagging that installing
  this on the same server as NaaraSim (or any other fork of it) must never collide. Every value
  that two Laravel installs sharing infrastructure could clash on was either made explicitly
  distinct or — where Laravel/Horizon already derive it safely from `APP_NAME` — had a
  NaaraSim-specific hardcoded override *removed* so the safe derivation applies:
  - `.env.example`: `APP_NAME` → `"Supreme Ideas CRM"` (this alone drives most of the derived
    values below), `DB_DATABASE` → `supreme_ideas_crm` (was `naarasim` — a straight MySQL
    database-name collision if both installs ever point at the same DB server),
    `WASABI_BUCKET` → `supreme-ideas-crm-prod` (was `naarasim-prod` — **critical**: left
    as-is, this would have made Supreme Ideas CRM write real uploads into NaaraSim's actual
    production S3 bucket if the owner ever reused the same Wasabi account), `SUPPORT_EMAIL` and
    `NAARA_UPDATE_PRODUCT` (→ `supreme-ideas-crm-core`, was `naarasim-core` — stops an Updater
    package built for one product from being silently applied to the other).
  - **Removed, not emptied:** the `CACHE_PREFIX=` and `HORIZON_PREFIX=naarasim_horizon:` lines
    in `.env.example`. Verified directly (`env()` with an empty-but-present key returns `""`,
    not the function's default argument) that leaving `CACHE_PREFIX=` blank would have meant
    *zero* cache-key namespacing — worse than the hardcoded NaaraSim value it was disguising.
    Both now fall through to `config/cache.php`/`config/horizon.php`'s own
    `Str::slug(APP_NAME).'_...'` defaults, which is Laravel's/Horizon's documented mechanism for
    exactly this (the Horizon config file's own comment says so verbatim). Confirmed via
    `php artisan tinker`: `cache.prefix` → `supreme_ideas_crm_cache_`, `horizon.prefix` →
    `supreme_ideas_crm_horizon:`, `database.redis.options.prefix` (no override existed, derives
    the same way) → `supreme_ideas_crm_database_`, `session.cookie` → `supreme_ideas_crm_session`,
    `backup.backup.name` → `Supreme Ideas CRM`.
  - `config/cookie_consent.php` hardcoded the *old* literal cookie name (`'naarasim_session'`)
    in the consent-banner's cookie list — a real bug the `APP_NAME` change would otherwise have
    introduced (banner showing a cookie name that no longer matches what's actually set). Fixed
    to compute it the same way `config/session.php` does (`Str::slug(env('APP_NAME')).'_session'`
    via `env()`, not `config()`, since this file is itself mid-load when the array is built) so
    it can never drift again on a future rebrand.
  - Cosmetic-but-outbound-facing fallback defaults also updated for consistency, though none of
    these were cross-install collision risks (each is already overridden by the explicit
    `.env.example` value above): `config/naara.php` support email/WhatsApp-message default,
    `config/updater.php` product-identifier default + comment, `config/brand_links.php`'s
    outbound link-checker User-Agent string.
  - Re-verified the full boot/route/view suite after these config changes (same commands as the
    Phase 1 verification below) — all still pass.
  - **Not done:** `config/app.php`'s generic `'Laravel'` fallback (harmless — `.env.example`
    always sets `APP_NAME` explicitly, so this only matters if `.env` itself is missing
    entirely), and the cosmetic marketing-copy/mail-template rebrand (NEXT #3).

- **Fork NaaraSim → Supreme Ideas CRM, Phase 1: Fork & Disconnect (2026-11-16).**
  - Copied NaaraSim's `main` branch working tree (commit `7d062b7`, 2026-10-20, ~165MB /
    14,871 files) into this repo as a single baseline commit. No git history carried over
    (NaaraSim's own history isn't relevant to this product and the local NaaraSim clone was
    shallow, which made a true git-level fork-of-history impractical anyway) — committed as a
    working-tree snapshot instead.
  - **Disconnected** (commented out, not deleted) every eSIM/Numbers/GiftCards/NCI entry point:
    - `routes/web.php` / `routes/api.php`: the eSIM storefront + QR route, the entire Naara
      Gift storefront + admin pages + webhook, the Numbers product's My Lines/Call
      Forwarding/Dialer/Contacts/Port-In pages + their webhooks (Twilio/Telnyx voice, SMS
      inbound/delivery, Getatext), the eSIM Control Center and NCI Operations Center admin
      sections, and the entire `v1/merchant-widget` API block (sells eSIM/number/gift-card
      products via embed).
    - **Exception, kept live on purpose:** the `numbers` (GetNumber) and `numbers.messages`
      (Messages) routes. Kept features — the onboarding Wizard, Business Suite's dashboard +
      compose button, N2N chat's "text this contact" action — call these route names
      unconditionally; disconnecting them would 500 those *kept* pages instead of just hiding a
      dead Numbers link. Both render fine with zero numbers ever owned.
    - `routes/console.php`: unscheduled `providers:health-check`, `nci:recompute`,
      `nci:prune-outcomes`, `virtual:renew`, `esim:sync`, `esim:sync-usage`,
      `esim:prune-usage-snapshots`, `numbers:catalogue-sync`, `giftcards:sync`,
      `giftcards:reconcile-processing`, `merchant:client-subscriptions`.
    - `app/Support/FeatureFlags.php`: removed the `naara_connect` and `naara_gift` registry
      entries entirely (satisfies the "admin Features screen shows no eSIM/Gift entries"
      deliverable check — flipping `default` alone wouldn't have).
    - `app/Providers/AppServiceProvider.php`: removed the `numbers`/`gifts` Preloader Studio
      page-type registrations.
    - `resources/views/components/layouts/marketing.blade.php` chain: the `/naara-gift`
      marketing landing route.
  - **Fixed every render-path break this caused** (the expensive part the blueprint warned
    about doing exhaustively for *deletion* — bounded here because it's just "does this specific
    `route()` call still resolve," not "does anything reference this class"):
    - `app/Support/BottomNav.php::eligibleMainItems()` and
      `resources/views/components/layouts/admin.blade.php`: both build nav item lists that get
      rendered with an **unguarded** `route($item['route'])` in `app-shell.blade.php` — a single
      missing route here would have 500'd every authenticated page (customer, business, N2N,
      admin — all four layouts share this component). Fixed centrally: both now filter their
      item lists down to routes that still exist before returning them, rather than patching
      each call site. Also dropped the "eSIMs"-labelled primary nav slot (now "Catalogue") and
      the promoted "Numbers" primary slot — the routes stay registered for the kept-feature
      dependencies above, just not marketed in nav.
    - `resources/views/livewire/partials/dashboard/_showcase.blade.php`: this was the
      first-visit dashboard showcase — every single row in it marketed eSIM/Numbers/Naara Gift.
      Emptied rather than patched row-by-row.
    - Guarded with `Route::has()`: `app-shell.blade.php`'s `$inNumbers`-gated alternate header
      (was keying off a route-name wildcard that still matched the kept `numbers.messages`
      route), `_lines.blade.php`, `_analytics.blade.php`, `numbers-bento.blade.php` (rendered
      inside the still-live `numbers` page), `merchant-clients.blade.php` (eSIM QR image on a
      *kept* Merchants feature's client-order view), and four call sites inside
      `messages.blade.php` (the view for the kept `numbers.messages` route — unread-contacts
      empty state, the SMS "call" button in two places, "save contact").
    - Confirmed safe without changes: every other file that still references a disconnected
      route name is itself only reachable *through* a now-disconnected route (e.g.
      `contacts.blade.php`, `dialer.blade.php`, `my-lines.blade.php`, `port-in.blade.php`,
      `gift-cards/*.blade.php` are the view templates *for* the disconnected Livewire
      components — dead code, never rendered) or already self-guards
      (`MegaFooter.php`'s link-building helper already drops any route that doesn't resolve;
      `AdminHotMenu.php` already checks `Route::has()` per item).
  - Installed and ran **Graphify** (`uv tool install graphifyy`; `graphify install --platform
    claude`): `.claudeignore`/`.gitignore` entries for `graphify-out/` came over from the
    NaaraSim fork already correct. Built the graph with `graphify extract . --code-only` (local
    AST only, no LLM/API cost) then `graphify cluster-only . --no-label --no-viz` (skipped LLM
    community naming and the >5000-node HTML viz, both to avoid unnecessary spend) →
    `graphify-out/GRAPH_REPORT.md` + `graph.json`: 29,710 nodes, 82,598 edges, 2,007 communities.
  - Archived (renamed, not deleted) NaaraSim's own `CLAUDE.md`, `PROGRESS.md`, `CHANGELOG.md` to
    `docs/inherited-from-naarasim/NAARASIM-*-ARCHIVE.md` and wrote this repo's own `CLAUDE.md`
    and `PROGRESS.md` from scratch.
  - **Ran `composer install` and verified the framework actually boots** on the real dependency
    tree (not just `php -l` on the touched files). The agent proxy's connection to
    `api.github.com` was unreliable this session (intermittent `ws_closed_mid_exchange`
    resets — see `/root/.ccr/__agentproxy/status`), which made Composer fall back to slow
    `git clone --mirror` for most packages instead of fast dist zips; a first attempt hit a
    10-minute background-task cap mid-install, but it had already warmed the local VCS cache,
    so a second `--no-dev` pass (skips the slow PHPUnit dependency chain, not needed to boot)
    finished in well under 5 minutes. Confirmed clean: `php artisan about` (no boot errors),
    `php artisan route:list` (shows exactly `numbers` and `numbers.messages` — nothing
    eSIM/gift/NCI-named at all), `php artisan schedule:list` (no esim/giftcards/nci/numbers/
    virtual:renew/providers:health-check jobs — `provider:capability-scan`/`provider:api-watch`
    correctly still present, they're Updater/License-Authority jobs, not eSIM/Numbers-specific),
    `php artisan route:cache` (would fail on any invalid/duplicate route definition), and
    `php artisan view:cache` (compiles **every** Blade template in the app, not just the ones
    this session touched — zero errors). Not run: migrations (no DB configured this session) or
    an actual authenticated page load — see NEXT #4.
  - **Not done this session** (see NEXT): full rebrand pass (app name/config/.env.example/mail/
    marketing copy still says NaaraSim), and the DB-backed login click-through above.

---

## Deliverable checklist for Phase 1 (from the blueprint) — status

- [x] No scheduled job attempts to fire against disconnected code — confirmed live with
      `php artisan schedule:list` against the real dependency tree.
- [x] The admin Features toggle screen shows no eSIM/Numbers/GiftCards entries — the two
      offending registry entries were removed from `FeatureFlags::FEATURES` entirely.
- [x] Preloader Studio page-type registrations for Numbers/Gifts removed; the Studio's own
      `BUILT_IN_TYPES` list never included them, so no orphaned-registration risk.
- [x] **The app boots, no page renders a broken/dead link** — confirmed live, with a real HTTP
      round-trip against a migrated DB, not just `route:list`/`view:cache`. One real break was
      found and fixed this way (`numbers-bento.blade.php`'s data-driven card links — see DONE,
      2026-12-12) that no static Blade-source grep could have caught.
- [x] **Login works** — confirmed live: seeded a user, full GET /login → CSRF → POST → 302
      /dashboard → GET /dashboard → 200 round-trip via `php artisan serve`, plus `/numbers`,
      `/numbers/messages` and the real admin path, all authenticated, all clean.

**Phase 1 is now fully green against every box in its own deliverable checklist.**
