# Supreme Ideas CRM — Master Build Blueprint
## Phase 6 of 10 — Cohurt: Funding, Approval & License Issuance Loop

**Companion to:** Phase 2 (generalized License Authority), Phase 5 (Cohurt groups/chat), and the NaaraSim Updater Batch 6–7 documents this phase deliberately reuses the tail-end of. This is where a funded Cohurt group actually becomes a licensed product installation.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. Core Agency OS ✅
4. Invoicing, Deposit-Split Payments & Confidential Handoff ✅
5. Cohurt — Groups & WhatsApp-style Collaboration Layer ✅
6. **Cohurt — Funding, Approval & License Issuance Loop** ← this document
7. Multi-Product Catalogue & Per-Product API Contract
8. CEO/Admin Analytics, AI Training Panel & Audit Log
9. Update/Patch Distribution to Installed Products (multi-product Updater)
10. Hardening Pass

---

## 0. Read this first — what's genuinely new vs. what closes a loop already designed

Batch 7 (`NaaraSim_Updater_Batch7_PaymentUnlockLoop.md`) already solved **the second half** of this exact problem — receipt review → admin approval → tier advancement → signed license-key issuance — for a single-product, single-receipt scenario. Its own opening section states the reuse plainly: *"`App\Services\KYC\KycService::approve()`/`reject()` is the exact 'admin manually reviews, approves or rejects, system reacts' pattern this batch needs."* That confirmed reuse carries forward into this phase unchanged.

**What's genuinely new here, and why it's not just Batch 7 again:** Batch 7 assumes one brand uploading one receipt for one lump payment. Cohurt is structurally different — **many wallet-holding members contributing smaller amounts toward one shared target**, with an explicit rule that no member ever pays another member directly. This phase is the funding-pool mechanic Batch 7 never needed, wired into the exact same approval → signed-key issuance tail that Batch 7 already built and proved.

---

## 1. Schema — the funding pool

```php
Schema::create('cohurt_group_contributions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained();
    $table->decimal('amount_usd', 10, 2);
    $table->foreignId('wallet_debit_transaction_id')->nullable()->constrained('transactions'); // ties back to the existing wallet ledger
    $table->enum('status', ['held', 'released', 'refunded'])->default('held');
    $table->timestamps();
});
```

**How a contribution actually moves money — the "no member pays another member" rule, enforced structurally, not just by policy:**

```php
class CohurtFundingService
{
    public function contribute(CohurtGroup $group, User $user, float $amount): CohurtGroupContribution
    {
        // Debits the member's own wallet via the existing CreditService/WalletService
        // locking pattern — funds move to a Supreme-Ideas-owned escrow ledger,
        // never to the group owner's or any other member's personal wallet.
        $txn = app(WalletService::class)->debit($user, $amount, reason: "cohurt_contribution:{$group->id}");

        return $group->contributions()->create([
            'user_id' => $user->id,
            'amount_usd' => $amount,
            'wallet_debit_transaction_id' => $txn->id,
            'status' => 'held',
        ]);
    }
}
```

Funds sit in `held` status — debited from the contributor, credited to nobody yet — until the admin-approval step in §3 flips them to `released` (Supreme Ideas' side, funding the customization work) or, if a group fails to complete or is rejected, `refunded` (credited straight back to each contributing member's wallet via the same `WalletService`, one reversal per `held` row — never a lump refund to the group owner, since the owner never held the money in the first place).

## 2. Reaching the funding target

- `CohurtGroup::totalContributed()` sums `cohurt_group_contributions` where `status != 'refunded'`.
- The moment a contribution pushes the total to `>= funding_target_usd`, the group's `status` (Phase 5's enum) flips `forming` → `funded`, and the group owner sees a "Request Customization" action appear — this is the literal trigger for the step Frank described: *"any completed circle cohurt, supreme ideas agency admin will approve the customization."*
- Overfunding (a contribution that pushes the total past the target) is allowed and simply recorded — excess isn't rejected or capped, it's the group's business how they choose to divide leftover funds among themselves outside the platform; Supreme Ideas only tracks what came in.

## 3. The request and approval — reusing `KycService`'s confirmed pattern

```php
Schema::create('cohurt_customization_requests', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
    $table->foreignId('requested_by')->constrained('users'); // the group owner
    $table->foreignId('license_plan_tier_id')->nullable()->constrained(); // which tier their total funding qualifies for
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->text('admin_notes')->nullable();
    $table->foreignId('reviewed_by')->nullable()->constrained('users');
    $table->timestamp('reviewed_at')->nullable();
    $table->timestamps();
});
```

`CohurtApprovalService::approve()`, modeled directly on `KycService::approve()` per Batch 7's own confirmed pattern:

1. Guards against double-approval (same locking discipline `WalletService` already uses).
2. Flips every `held` contribution on the group to `released`.
3. Creates the `licensed_instances` row (Phase 2's generalized table — **not** a NaaraSim-specific `white_label_instance`), setting `product_id` from `cohurt_groups.product_id`, `license_plan_id` from the matching plan for that product, and `cumulative_paid_usd` = the group's total contribution.
4. Recomputes `current_tier_sort_order` exactly as Batch 7 §2 already does — highest tier whose `cumulative_price_usd <= cumulative_paid_usd` — so a group that overfunds past a tier boundary correctly unlocks it, with zero new logic beyond what Batch 7 proved.
5. Generates a unique **cohurt ID + token** (a simple unguessable identifier pair stored on `cohurt_groups`, e.g. `cohurt_public_id`/`cohurt_secret_token`) — this is the literal "unique cohurt ID, token" Frank named, distinct from the license key itself, used as the human-facing reference for this specific funding circle.
6. Issues the signed license key + API key using **Batch 7 §4's exact Ed25519 entitlement-token primitive**, scoped to the new `licensed_instances` row.
7. Writes an immutable `license_payment_transactions`-style row (Batch 7 §3's table, already generalized in Phase 2 to carry `product_id`) — one row per approval, never edited.
8. `Auditor::log('cohurt.customization_approved', ...)`.

Rejection mirrors Batch 7's rejection path: status → `rejected`, reason in `admin_notes`, and — because Cohurt holds real member money in escrow — **triggers the refund path from §1** automatically, crediting every `held` contribution back to its contributor's wallet. This is a deliberate difference from Batch 7 (which just let the brand resubmit a receipt): Cohurt can't leave member funds sitting in limbo on a rejection, so rejection and refund are the same transaction here, not two separate steps an admin has to remember.

## 4. What the group and Supreme Ideas admin each see afterward

- **Cohurt group dashboard:** the license key, API key, and cohurt ID/token (from §3.5–3.6), plus a downloadable PDF — pulled from a new `products.getting_started_pdf_path` field (Phase 2's `products` table gains this column) — matching Frank's requirement that every purchasing team or individual gets the same transparent next-steps document.
- **Supreme Ideas admin dashboard:** the same license/API key pair, alongside the full contribution ledger for that group (who paid what, when) and the `license_payment_transactions` row — one coherent oversight view per licensed instance, following Batch 4/7's existing "everything about this brand in one place" design instinct.
- **Solo individual purchases** (no group) follow the identical §1–§3 pipeline with a `cohurt_groups` row of exactly one member — deliberately not a separate code path, so solo and team purchases share every guarantee (escrow, refund-on-rejection, signed key issuance) without Claude Code maintaining two systems that could drift apart.

## 5. Feature-update requests — the escalation loop Frank described

- A new `cohurt_update_requests` table (`licensed_instance_id`, `requested_by`, `description`, `status: open/shipped/closed`) — raised from the group's dashboard, reusing `app/Services/Support`'s existing ticket-conversation engine underneath (same reasoning as Phase 3's reuse of Wizard/Support: this is a support ticket shape, not a new engine) rather than inventing a second ticketing system.
- Resolution and actual update shipping is Phase 9's job (the multi-product Updater) — this phase only builds the request/escalation surface and the ticket linkage to a specific `licensed_instances` row, so Phase 9 has something concrete to attach its update-package delivery to.

## 6. Testing this phase

- Simulate 3 members contributing amounts that sum to exactly the funding target; confirm `cohurt_groups.status` flips to `funded` on the contribution that crosses the line, not before.
- Approve a funded group's customization request; confirm every `held` contribution flips to `released`, confirm the new `licensed_instances` row has the correct `product_id`/`cumulative_paid_usd`/`current_tier_sort_order`, and confirm the signed license key verifies correctly using Batch 1's existing signature-check code path.
- Reject a funded group's request; confirm every `held` contribution is refunded to its original contributor's wallet, and confirm no `licensed_instances` row is created.
- Confirm a solo (single-member) purchase produces byte-for-byte the same `licensed_instances`/license-key shape as a multi-member group approval — no divergent solo-only fields.
- Attempt to approve the same `cohurt_customization_requests` row twice in quick succession (simulating two open admin tabs); confirm the locking guard prevents a double-issued license key.

---

*The approval → signed-key issuance mechanics in §3 are Batch 6/7's already-built and already-tested design, generalized (per Phase 2) to a multi-product `licensed_instances` table and wired to a genuinely new funding-pool mechanic in §1–§2 that single-receipt Batch 7 never needed. Phase 7 builds the admin-side product catalogue and the per-product API contract that a freshly licensed instance actually calls home to.*
