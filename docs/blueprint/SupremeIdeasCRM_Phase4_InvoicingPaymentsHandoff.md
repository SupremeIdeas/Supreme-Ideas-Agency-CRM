# Supreme Ideas CRM — Master Build Blueprint
## Phase 4 of 10 — Invoicing, Deposit-Split Payments & Confidential Handoff

**Companion to:** Phase 1 (Fork & Strip), Phase 2 (License Authority), Phase 3 (Core Agency OS). This phase attaches money and file-release mechanics onto the `projects`/`workspaces` schema Phase 3 established, and onto the `ai_actions_log.required_approval` flag Phase 3 deliberately left unused until now.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. Core Agency OS ✅
4. **Invoicing, Deposit-Split Payments & Confidential Handoff** ← this document
5. Cohurt — Groups & WhatsApp-style Collaboration Layer
6. Cohurt — Funding, Approval & License Issuance Loop
7. Multi-Product Catalogue & Per-Product API Contract
8. CEO/Admin Analytics, AI Training Panel & Audit Log
9. Update/Patch Distribution to Installed Products (multi-product Updater)
10. Hardening Pass

---

## 0. Read this first — the fork already out-classes the vision doc's payment spec

The pasted vision document names "Laravel Cashier or a custom gateway wrapper" as the payment layer. Direct inspection of the fork shows this is already solved, and solved better:

- `app/Services/Payments/` already implements a `PaymentGatewayInterface` with concrete adapters for **Stripe, Paystack, Flutterwave, PayPal, Payssion, Binance Pay, CoinPayments, Cryptomus, NowPayments** — plus a dedicated `DisputeService` and `RefundService`. This is a multi-gateway abstraction Cashier doesn't give you (Cashier is Stripe/Paddle-only). **Do not add Cashier.** Use the existing interface.
- `app/Services/Payouts/` already implements payout-side gateways (Stripe Connect, Paystack, Flutterwave, PayPal, Cryptomus) with bank-account resolution and thresholds — directly reusable for any future "pay a contributor back" scenario, though this phase doesn't need it yet.
- `app/Services/Credits/CreditService.php` and the wallet system are already the internal ledger — invoices settle *against the wallet*, not against a bespoke invoice-payment table disconnected from everything else in the app.
- `spatie/laravel-permission` is already a composer dependency — role-gating the CEO-only confidential handoff action (§4) uses this directly, no new package.
- `app/Models/SupportMessage.php` already has an `attachment_path` / `attachment_mime` / `attachment_name` pattern for file messages inside a chat thread. Confidential handoff (§4) extends this exact pattern rather than inventing a new file-message shape.
- **Not present:** Spatie Media Library. The vision doc names it, but the existing attachment-path pattern above already does what's needed for this phase without adding a new package and a new storage convention alongside the old one. Recommendation: skip Media Library, extend the existing pattern. Flagged as a deviation from the vision doc, not silently substituted.

---

## 1. New schema

```php
Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();
    $table->decimal('total_amount', 10, 2);
    $table->string('currency', 3)->default('USD');
    $table->enum('split_type', ['full', 'fifty_fifty'])->default('fifty_fifty');
    $table->enum('status', ['draft', 'pending_approval', 'sent', 'partially_paid', 'paid', 'void'])->default('draft');
    $table->foreignId('generated_by')->nullable()->constrained('users'); // null when AI-drafted, set once CEO approves
    $table->timestamps();
});

Schema::create('invoice_installments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
    $table->enum('type', ['deposit', 'completion', 'full']);
    $table->decimal('amount', 10, 2);
    $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
    $table->timestamp('paid_at')->nullable();
    $table->string('gateway')->nullable();     // which PaymentGatewayInterface adapter settled it
    $table->string('gateway_reference')->nullable();
    $table->timestamps();
});

Schema::create('confidential_handoffs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();
    $table->foreignId('released_by')->constrained('users'); // always a CEO/staff user, never nullable
    $table->string('file_path');
    $table->string('file_name');
    $table->string('file_mime');
    $table->boolean('watermarked')->default(false);
    $table->timestamp('expires_at')->nullable();
    $table->timestamps();
});

Schema::create('confidential_handoff_downloads', function (Blueprint $table) {
    $table->id();
    $table->foreignId('confidential_handoff_id')->constrained()->cascadeOnDelete();
    $table->foreignId('downloaded_by')->constrained('users');
    $table->timestamp('downloaded_at');
    $table->string('ip_address')->nullable();
});
```

`invoice_installments` is where the "50% now / 50% on completion" rule actually lives — a `fifty_fifty` invoice gets two rows (`deposit`, `completion`), a `full` invoice gets one (`full`). This is a per-plan-or-per-project configurable rule exactly as the vision doc specifies, expressed as data rather than branching payment logic scattered across the codebase.

## 2. AI drafts the invoice, CEO approves before it sends — the first real use of `required_approval`

```php
class DraftInvoiceFromProject implements ShouldQueue
{
    public function handle(Project $project): void
    {
        $draft = app(BuilderService::class)->generate([
            'input' => $project->creativeBrief->structured_answers,
            'output_shape' => 'invoice_line_items',
        ]);

        $invoice = $project->invoices()->create([
            'total_amount' => $draft['total'],
            'split_type' => 'fifty_fifty',
            'status' => 'pending_approval', // never auto-sends
        ]);

        AiActionsLog::record('draft_invoice', $invoice, $draft, requiresApproval: true);
    }
}
```

This is the vision doc's guardrail applied literally: *"The AI must have human-approval checkpoints for anything financial (issuing invoices, changing prices)."* The invoice sits at `pending_approval` — invisible to the client — until a CEO action in the admin panel flips it to `sent` and generates the two `invoice_installments` rows. No code path exists that lets an AI-drafted invoice reach `sent` without that click; this is enforced by `status` never being settable to `sent` from inside the queued job, only from the CEO-facing approval controller action.

## 3. Payment collection — routed through the existing gateway interface, settled to the wallet

- The client pays an `invoice_installment` through whichever `PaymentGatewayInterface` adapter the CEO has configured (same `ProviderKeys`/`FeatureFlags` gating pattern already used for every other gateway in the fork).
- On webhook confirmation, `invoice_installments.status` → `paid`, `gateway` + `gateway_reference` recorded, and the amount is credited through `CreditService` exactly like every other wallet credit in the app — invoicing does not maintain a separate balance concept from the wallet the rest of the platform already uses.
- Card data itself never touches the database, per the vision doc's own stated guardrail — this is already true by construction, since every existing gateway adapter in `app/Services/Payments/` is a hosted-checkout/tokenized integration, not raw card capture.

## 4. Confidential file handoff — human-only, exactly as specified

- New Livewire component `ConfidentialHandoff`, gated with `spatie/laravel-permission`'s existing role system to `ceo`/`staff` roles only — there is no code path for the AI agent to call this action. Not "the AI is instructed not to" — the controller method has no automation entry point at all.
- Upload reuses `SupportMessage`'s existing `attachment_path`/`attachment_mime`/`attachment_name` fields conceptually, but writes to the new `confidential_handoffs` table instead, because these files need `watermarked`/`expires_at`/download-logging that a generic support attachment never needed.
- Every download writes a `confidential_handoff_downloads` row (who, when, from what IP) before streaming the file — this is the "access-controlled, download-logged" requirement, enforced at the point of file serving, not just at upload.
- `expires_at`, once past, makes the file 404 regardless of role — checked in the same controller method that logs the download, so there's exactly one code path to get this right rather than two places that could drift out of sync.

## 5. Testing this phase

- Confirm an AI-drafted invoice can never reach `status = sent` without a `PATCH` from an authenticated CEO/staff session — attempt it directly against the job/model layer in a test and confirm it's blocked, not just hidden in the UI.
- Pay a `deposit` installment via a sandboxed gateway, confirm the wallet credit lands through `CreditService` and confirm `paid_at`/`gateway_reference` populate correctly; confirm the `completion` installment remains `unpaid` and the project does not advance status until it's also paid.
- Attempt a confidential handoff download via direct URL as a client role after `expires_at` has passed — must 404, and must NOT write a `confidential_handoff_downloads` row on the failed attempt (only successful serves get logged).
- Confirm no `PaymentGatewayInterface` adapter call anywhere in this phase's new code passes raw card fields — grep the diff for anything resembling a card number/CVV field name as a final check.

---

*The decision to skip Spatie Media Library and Laravel Cashier — both named in the pasted vision doc — is a deliberate deviation based on what direct inspection found already built and, in the payments case, more capable than what was asked for. Phase 5 begins the Cohurt layer, which reuses this phase's wallet-settlement pattern for group funding contributions.*
