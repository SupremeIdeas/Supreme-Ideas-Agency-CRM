<?php

namespace App\Jobs;

use App\Models\AiActionsLog;
use App\Models\CreativeBrief;
use App\Models\Project;
use App\Services\AI\AnthropicClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Supreme Ideas CRM Phase 3 §3 (docs/blueprint/SupremeIdeasCRM_Phase3_CoreAgencyOS.md).
 * Runs on the queue per the vision doc's explicit requirement ("long-running
 * Claude tasks never block requests") — dispatched the moment a CreativeBrief
 * gets its structured_answers. Calls App\Services\AI\AnthropicClient directly
 * (the real, generic AI client already backing WizardIntent/NaaraCareAgent) —
 * the spec's §0 reuse map named App\Services\Builder\PageBuilderService for
 * this, but that class is the marketing-site Section Builder's publish/draft
 * pipeline, unrelated to AI content generation (verified by reading it; see
 * PROGRESS.md). FeatureFlags/ProviderStatus already gate on
 * services.anthropic.api_key being present, same key the ai_support feature
 * uses — no new provider-key screen needed.
 */
class GenerateProjectTimeline implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $creativeBriefId, public int $projectId)
    {
    }

    public function handle(AnthropicClient $ai): void
    {
        $brief = CreativeBrief::find($this->creativeBriefId);
        $project = Project::find($this->projectId);
        if ($brief === null || $project === null || ! $ai->enabled()) {
            return;
        }

        $system = <<<SYS
            You are a project-planning assistant for a creative agency. Given a
            client's structured creative brief, produce a realistic project
            timeline as a JSON object of exactly this shape and nothing else:
            {"milestones": [{"title": "", "estimated_date": "YYYY-MM-DD"}, ...]}
            Dates are realistic relative to today ({$this->today()}). 4 to 8
            milestones, ordered chronologically, titles specific to the brief's
            own content — never generic placeholders like "Milestone 1".
            SYS;

        $response = $ai->completeJson($system, [
            ['role' => 'user', 'content' => json_encode($brief->structured_answers)],
        ]);

        foreach ((array) ($response['milestones'] ?? []) as $order => $milestone) {
            $project->milestones()->create([
                'title' => (string) ($milestone['title'] ?? 'Untitled milestone'),
                'estimated_date' => $milestone['estimated_date'] ?? null,
                'sort_order' => $order,
            ]);
        }

        $project->update(['status' => Project::STATUS_TIMELINE_GENERATED]);

        AiActionsLog::record('generate_timeline', $project, $response);
    }

    private function today(): string
    {
        return now()->toDateString();
    }
}
