# Supreme Ideas CRM — Master Build Blueprint
## Phase 3 of 10 — Core Agency OS

**Companion to:** Phase 1 (Fork & Strip) and Phase 2 (Generalize the License Authority). This phase builds on top of both — it assumes the stripped, rebranded, product-aware codebase from Phases 1–2 is already in place. It is also the direct implementation of the project-vision document Frank supplied, mapped onto NaaraSim's confirmed-reusable services rather than built from a blank slate.

**Full phase roadmap:**
1. Fork & Strip ✅
2. Generalize the License Authority ✅
3. **Core Agency OS** ← this document
4. Invoicing, Deposit-Split Payments & Confidential Handoff
5. Cohurt — Groups & WhatsApp-style Collaboration Layer
6. Cohurt — Funding, Approval & License Issuance Loop
7. Multi-Product Catalogue & Per-Product API Contract
8. CEO/Admin Analytics, AI Training Panel & Audit Log
9. Update/Patch Distribution to Installed Products (multi-product Updater)
10. Hardening Pass

---

## 0. Read this first — reuse map for this phase

The vision document names features ("Brain AI," "Planner and Timeblocking," "Kanban Board," "Dashboards") as if they need to be built new. Direct inspection of the fork says otherwise for most of them — this phase is mostly **repurposing already-built NaaraSim engines**, not writing a project-management app from zero:

| Vision doc feature | Reused NaaraSim engine | What changes |
|---|---|---|
| AI-driven Creative Brief intake (conversational) | `app/Services/Wizard` | Wizard's step-state-machine already drives a guided conversational flow; the steps become brief questions instead of NaaraSim's original onboarding questions |
| Brain AI (Claude Code automation engine) | `app/Services/Support` (the engine behind Nia) | Same reading/typing/reveal phase machine, same queued-job pattern, retargeted at agency tasks instead of customer support tickets |
| AI-generated project timelines | `app/Services/Builder` | Builder's generation pipeline is repointed at "produce milestones + dates from a structured brief" instead of its original output |
| CEO analytics/revenue dashboard | `app/Services/Analytics` | Existing analytics engine, new queries/widgets, not a new engine |
| Client Live Tracking dashboard | Livewire + Alpine (already the whole app's reactive layer) | New components, same reactive primitives already used everywhere else in the fork — no SPA framework introduced, exactly as the vision doc required |
| `ai_actions_log` audit trail | New — nothing in NaaraSim logs autonomous AI actions today at this granularity | Genuinely new table + write-path, detailed in §5 |

Everything in the left column gets a new *use*, not a new *engine*. This matters for velocity and for risk — Claude Code is configuring existing, tested state machines rather than inventing new ones.

---

## 1. New schema — the agency-specific tables NaaraSim never needed

```php
Schema::create('workspaces', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->foreignId('client_id')->constrained('users'); // the client user this workspace belongs to
    $table->timestamps();
});

Schema::create('projects', function (Blueprint $table) {
    $table->id();
    $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->enum('status', ['brief_intake', 'timeline_generated', 'invoiced', 'paid', 'in_progress', 'in_review', 'completed'])->default('brief_intake');
    $table->foreignId('creative_brief_id')->nullable()->constrained();
    $table->timestamps();
});

Schema::create('milestones', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->date('estimated_date')->nullable();
    $table->unsignedInteger('sort_order');
    $table->boolean('client_visible')->default(true); // every milestone shows on the client tracker unless explicitly internal
    $table->timestamps();
});

Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();
    $table->foreignId('milestone_id')->nullable()->constrained();
    $table->string('title');
    $table->foreignId('assignee_id')->nullable()->constrained('users'); // CEO or staff, from app/Services/Staff
    $table->enum('status', ['todo', 'in_progress', 'complete'])->default('todo');
    $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
    $table->date('due_date')->nullable();
    $table->timestamps();
});

Schema::create('creative_briefs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
    $table->json('structured_answers'); // the Wizard's captured Q&A, structured
    $table->text('ai_summary')->nullable(); // Claude's condensed brief for the CEO
    $table->timestamps();
});
```

Note what's deliberately **not** duplicated here: `invoices`, `payments`, `completion_reports`, `feedback` from the vision doc's schema section are Phase 4's job, not this phase's — this phase stops at a paid-or-not-paid `status` enum on `projects` and leaves the money mechanics to the phase built specifically for them, so the deposit-split logic doesn't get half-built twice.

## 2. Creative Brief intake — Wizard, repointed

`app/Services/Wizard` already drives a step-by-step guided flow with persisted state between steps. For this phase:

- Define a new Wizard flow (`agency_brief_v1`) whose steps are the brief questions (project type, goals, references, budget range, timeline expectations) instead of NaaraSim's original step set.
- Each completed flow writes to `creative_briefs.structured_answers` as JSON, keyed by step name — not free text, so Phase 3's timeline generator (§3) has clean structured input rather than needing its own NLP parsing pass.
- The flow is conversational (chat-styled), reusing `app/Services/Support`'s existing chat UI shell (the same reading/typing/reveal phase machine behind Nia) so the brief intake *feels* like talking to the AI, even though it's Wizard's structured state machine underneath, not freeform chat. This matches the vision doc's requirement precisely: "collected conversationally in chat," without needing a separate freeform-NLP intake system that would be far harder to keep reliable.

## 3. Timeline generation — Builder + queued Claude job

```php
class GenerateProjectTimeline implements ShouldQueue
{
    public function handle(CreativeBrief $brief, Project $project): void
    {
        $response = app(BuilderService::class)->generate([
            'input' => $brief->structured_answers,
            'output_shape' => 'milestone_list', // title + estimated_date pairs
        ]);

        foreach ($response['milestones'] as $order => $milestone) {
            $project->milestones()->create([
                'title' => $milestone['title'],
                'estimated_date' => $milestone['estimated_date'],
                'sort_order' => $order,
            ]);
        }

        $project->update(['status' => 'timeline_generated']);
        AiActionsLog::record('generate_timeline', $project, $response);
    }
}
```

Runs as a queued job per the vision doc's explicit requirement ("long-running Claude tasks never block requests") — dispatched the moment `creative_briefs` gets its `structured_answers`, using the exact same Anthropic API key already configured for the `ai_support` feature (no new provider-key screen needed; `FeatureFlags`/`ProviderStatus` already gates on `services.anthropic.api_key` being present).

## 4. The two task views — one dataset, two Livewire components

- **Client-facing Kanban tracker** (`workspaces/{id}/tracker`): reads `milestones` (only `client_visible = true`) and their child `tasks`, grouped into To Do / In Progress / Complete columns, real-time via Livewire polling or broadcasting (whichever the fork's existing wallet/transaction live-update pattern already uses — reuse that mechanism, don't introduce a second one).
- **CEO internal task board** (`admin/tasks`): reads all `tasks` across all projects regardless of `client_visible`, with assignee/priority/due-date columns matching the vision doc's List-view spec, plus an "AI-assisted assignment" action that calls a small Claude prompt suggesting an assignee from `app/Services/Staff`'s existing roster based on task title + past assignment history — suggestion only, CEO clicks to confirm, never auto-assigned silently.

## 5. `ai_actions_log` — new, and this phase's most important addition

```php
Schema::create('ai_actions_log', function (Blueprint $table) {
    $table->id();
    $table->string('action_type'); // 'generate_timeline', 'summarize_brief', 'draft_followup', etc.
    $table->nullableMorphs('subject'); // polymorphic: Project, CreativeBrief, Task, etc.
    $table->json('payload'); // what Claude produced
    $table->boolean('required_approval')->default(false);
    $table->foreignId('approved_by')->nullable()->constrained('users');
    $table->timestamp('approved_at')->nullable();
    $table->timestamps();
});
```

Every autonomous AI write in this phase (`generate_timeline`, brief summarization) calls `AiActionsLog::record()` on completion — this is the audit trail the vision doc's guardrails section requires, and it starts now, in the phase where AI actions first begin, rather than being retrofitted in Phase 10. Nothing built in this phase writes money or releases files, so `required_approval` stays `false` for every row this phase produces — Phase 4 is where that flag starts actually gating anything.

## 6. Testing this phase

- Run a full `agency_brief_v1` Wizard flow end to end, confirm `creative_briefs.structured_answers` is well-formed JSON keyed by step.
- Confirm the timeline-generation job is queued (not synchronous) and confirm `ai_actions_log` gets a row the moment it completes, with the actual Claude output in `payload`.
- Confirm the client Kanban tracker never shows a `milestone` or `task` where `client_visible = false`, and confirm the CEO board shows everything regardless.
- Confirm the AI-assisted assignee suggestion never writes `tasks.assignee_id` directly — only the CEO's confirm click does.

---

*Reuse decisions above (Wizard, Support's chat shell, Builder, Analytics) are based on the confirmed service list from Phase 1's direct inspection of the fork — no new AI orchestration engine is introduced this phase. Phase 4 builds invoicing and the deposit-split payment flow directly on top of the `projects.status` states and `ai_actions_log.required_approval` flag this phase establishes.*
