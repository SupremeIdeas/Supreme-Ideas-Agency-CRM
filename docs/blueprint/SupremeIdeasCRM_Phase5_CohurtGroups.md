# Supreme Ideas CRM — Master Build Blueprint
## Phase 5 of 10 — Cohurt: Groups & WhatsApp-style Collaboration Layer

**Companion to:** Phases 1–4. This phase begins the Cohurt feature Frank described in detail — group creation, invites, open-group discovery, in-group collaboration. Funding, admin approval, and license issuance (the second half of Cohurt) are Phase 6, deliberately separated so the social/collaboration layer and the money/licensing layer aren't built as one tangled unit.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. Core Agency OS ✅
4. Invoicing, Deposit-Split Payments & Confidential Handoff ✅
5. **Cohurt — Groups & WhatsApp-style Collaboration Layer** ← this document
6. Cohurt — Funding, Approval & License Issuance Loop
7. Multi-Product Catalogue & Per-Product API Contract
8. CEO/Admin Analytics, AI Training Panel & Audit Log
9. Update/Patch Distribution to Installed Products (multi-product Updater)
10. Hardening Pass

---

## 0. Read this first — a correction to an earlier assumption

Phase 1's document listed `app/Services/WhatsApp` as "the reuse target for Cohurt's group chat interface." **Direct inspection of that service for this phase found that's wrong, and it's being corrected here rather than carried forward silently.** `WhatsAppAutopilot.php` and `WhatsAppCloudClient.php` are a WhatsApp **Business Cloud API** integration — for sending real outbound WhatsApp messages to customers' actual phone numbers — not an in-app group-chat UI framework. It's a genuinely different thing from what "WhatsApp-inspired interface" means in Frank's Cohurt description (the *look and interaction pattern* of WhatsApp groups, built in-app).

What inspection also found:
- `app/Models/MessageThread.php` is explicitly tagged in its own docblock as part of the **Numbers overhaul** (`virtual_number_id`, `counterpart_number` fields) — this table does not survive Phase 1's strip and must not be relied on here.
- `SupportConversation`/`SupportMessage` (kept, generic) are a **1:1** shape — one client user + one assigned staff member — not multi-participant. Reusable as a *pattern reference* (their attachment-field convention, their message-bubble Blade partials) but not as the underlying data model, since Cohurt groups need many-to-many membership.
- No active broadcasting driver (Pusher/Reverb) was found configured in the fork — real-time UI in the existing support chat runs on Livewire polling, not websockets. This phase follows the same proven approach rather than introducing a new real-time transport the rest of the app doesn't use yet.

**Net effect:** the group data model and chat schema in this phase are genuinely new — correctly scoped as new rather than mislabeled as reuse. What *is* reused: the attachment-field convention, the message-bubble UI partials, and the reading/typing Livewire+Alpine phase-machine pattern from support-chat, applied to a new multi-participant model underneath.

---

## 1. Schema

```php
Schema::create('cohurt_groups', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->foreignId('product_id')->constrained(); // which SaaS platform they're crowdfunding for (Phase 2's products table)
    $table->foreignId('owner_id')->constrained('users');
    $table->decimal('funding_target_usd', 10, 2);
    $table->boolean('is_open')->default(false); // discoverable to users without an invite
    $table->enum('status', ['forming', 'funded', 'pending_approval', 'approved'])->default('forming');
    $table->timestamps();
});

Schema::create('cohurt_group_members', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained();
    $table->enum('role', ['owner', 'member'])->default('member');
    $table->foreignId('invited_by')->nullable()->constrained('users');
    $table->timestamp('joined_at');
    $table->unique(['cohurt_group_id', 'user_id']);
});

Schema::create('cohurt_invites', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
    $table->foreignId('invited_by')->constrained('users');
    $table->string('token')->unique();
    $table->string('email')->nullable(); // invite target, if known ahead of registration
    $table->enum('status', ['pending', 'accepted', 'expired'])->default('pending');
    $table->timestamp('expires_at');
    $table->timestamps();
});

Schema::create('cohurt_messages', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cohurt_group_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained();
    $table->text('body')->nullable();
    $table->string('attachment_path')->nullable();
    $table->string('attachment_mime')->nullable();
    $table->string('attachment_name')->nullable();
    $table->timestamps();
});
```

`cohurt_messages`' three attachment columns intentionally mirror `SupportMessage`'s existing field names and semantics — same upload validation rules, same Blade partial for rendering an attachment bubble, just pointed at a new table. This is the "reuse the pattern, not the table" approach called out in §0.

## 2. The invite-then-redirect flow, exactly as described

1. An existing member generates an invite (`cohurt_invites` row, unique `token`, optional known `email`).
2. The invite link (`/cohurt/join/{token}`) is shareable however the member wants to send it (copy link, or — this is where `WhatsAppAutopilot` legitimately *could* be reused later, to actually send the invite link over real WhatsApp — flagged as a nice-to-have for a later phase, not built here).
3. A brand-new user clicking the link registers normally, but the registration controller checks for a pending `cohurt_invites` token in the session/query string **before** redirecting to the default post-registration destination, and if present: creates the `cohurt_group_members` row, marks the invite `accepted`, and redirects straight into that group's chat instead of the normal dashboard. This is the one deliberate deviation from the standard registration redirect, and it's the entire mechanic behind "newly invited users will be redirected to the group they were originally invited to."
4. An already-registered user clicking the link skips registration and goes straight to step 3's group-join logic.

## 3. Open groups — discovery for users without an invite

- `cohurt_groups.is_open = true` groups appear in a public `/cohurt/browse` listing, filterable by `product_id` (so someone wanting a specific SaaS platform sees only groups forming around that product), with a visible "spots remaining" indicator computed from `funding_target_usd` vs. current member count or contribution total (contribution amounts themselves are Phase 6 — this phase only needs a member-count-based "looking for more people" signal, not real money math yet).
- Joining an open group as a new/existing user creates the same `cohurt_group_members` row as the invite path, just without a `cohurt_invites` row preceding it — `invited_by` stays null for open-group joins, which is itself useful data (distinguishes organically-grown groups from invite-chain groups later, for Phase 8's analytics).

## 4. Group chat UI

- One Livewire component `CohurtGroupChat`, scoped to a `cohurt_group_id`, reachable only by current `cohurt_group_members` — checked via a Livewire `mount()` authorization guard, not just hidden navigation.
- Message list + composer follows the exact same reading/typing Alpine phase-store pattern already used in `support-chat.blade.php` (`x-nia-glow-wrapper`, phase transitions) but driven by real multi-user presence instead of a single AI agent — "someone is typing" becomes a per-user typing state rather than a single `$store.nia.phase`.
- Polling-based refresh (`wire:poll.2s` on the message list), matching the fork's existing real-time approach rather than introducing Reverb/Pusher in this phase. If a future phase adds broadcasting for other reasons, this component becomes a natural first upgrade candidate — noted, not built now.
- Group header shows member avatars, the group's target `product`, and — once Phase 6 exists — funding progress; this phase renders that header with funding progress deliberately stubbed/hidden until Phase 6 supplies real numbers, rather than showing a fake progress bar early.

## 5. Testing this phase

- Generate an invite, register as a brand-new user through that link, confirm landing directly in the group's chat with no intermediate dashboard stop.
- Confirm a `cohurt_invites` token cannot be reused after `status = accepted`, and confirm an expired token shows a clear "this invite has expired" state rather than a generic error.
- Confirm `/cohurt/browse` only ever lists `is_open = true` groups, filtered correctly by `product_id`.
- Confirm a user who is not a `cohurt_group_members` row for a given group cannot open that group's chat component by guessing/visiting its URL directly.
- Confirm the typing-indicator phase machine correctly shows multiple simultaneous typers without one user's typing state overwriting another's.

---

*The WhatsApp-service correction in §0 is a direct result of re-inspecting the fork specifically for this phase rather than trusting Phase 1's earlier characterization — flagged plainly per the standing instruction to avoid propagating mistakes forward. Phase 6 builds the funding math, admin approval, and license-key issuance on top of the `cohurt_groups`/`cohurt_group_members` tables this phase establishes.*
