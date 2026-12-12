<?php

namespace App\Livewire\Agency;

use App\Jobs\GenerateProjectTimeline;
use App\Models\CreativeBrief;
use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Supreme Ideas CRM Phase 3 §2 (docs/blueprint/SupremeIdeasCRM_Phase3_CoreAgencyOS.md).
 * A conversational, buttons-and-steps brief intake. The reuse map in this
 * phase's spec names App\Services\Wizard for this — direct inspection found
 * Wizard is a free-text-to-fixed-option classifier for buying eSIM/Numbers
 * products (WizardIntent), not a definable multi-step flow engine, so this is
 * a small, self-contained step machine instead (see PROGRESS.md for the full
 * finding). Each completed step writes into structured_answers keyed by step
 * name, exactly as the spec requires, so Phase 3's timeline generator gets
 * clean structured input rather than needing its own NLP parsing pass.
 */
#[Layout('components.layouts.customer')]
class BriefIntake extends Component
{
    /** @var list<array{key: string, question: string, placeholder: string}> */
    public const STEPS = [
        ['key' => 'project_type', 'question' => "What are we building together?", 'placeholder' => 'e.g. a new brand identity, a marketing campaign, a website redesign...'],
        ['key' => 'goals', 'question' => 'What does success look like for this project?', 'placeholder' => 'e.g. launch before our trade show on March 1st, double our enquiry rate...'],
        ['key' => 'references', 'question' => 'Any references, inspiration, or existing brand assets we should know about?', 'placeholder' => 'Links, brand names you admire, or "none yet" is fine too.'],
        ['key' => 'budget_range', 'question' => "What's your budget range for this project?", 'placeholder' => 'e.g. ₦500,000 - ₦1,000,000'],
        ['key' => 'timeline_expectations', 'question' => 'When do you need this delivered by?', 'placeholder' => 'e.g. within 6 weeks, no fixed deadline, before a specific event...'],
    ];

    public int $workspaceId;

    public int $step = 0;

    /** @var array<string, string> */
    public array $answers = [];

    public string $currentAnswer = '';

    public bool $submitted = false;

    public function mount(Workspace $workspace): void
    {
        abort_unless($workspace->client_id === Auth::id(), 403);
        $this->workspaceId = $workspace->id;
    }

    public function currentStep(): array
    {
        return self::STEPS[$this->step];
    }

    public function next(): void
    {
        $this->validate(['currentAnswer' => 'required|string|max:2000']);

        $this->answers[$this->currentStep()['key']] = trim($this->currentAnswer);
        $this->currentAnswer = '';

        if ($this->step < count(self::STEPS) - 1) {
            $this->step++;

            return;
        }

        $this->finish();
    }

    public function back(): void
    {
        if ($this->step > 0) {
            // Restore whatever was typed for the step we're returning to, so
            // going back and forth never silently loses an earlier answer.
            $this->step--;
            $this->currentAnswer = $this->answers[$this->currentStep()['key']] ?? '';
        }
    }

    private function finish(): void
    {
        $brief = CreativeBrief::create([
            'workspace_id' => $this->workspaceId,
            'structured_answers' => $this->answers,
        ]);

        $project = Project::create([
            'workspace_id' => $this->workspaceId,
            'title' => $this->answers['project_type'] ?? 'New project',
            'status' => Project::STATUS_BRIEF_INTAKE,
            'creative_brief_id' => $brief->id,
        ]);

        GenerateProjectTimeline::dispatch($brief->id, $project->id);

        $this->submitted = true;
    }
}
