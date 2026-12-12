<?php

namespace App\Jobs;

use App\Models\AiActionsLog;
use App\Models\Project;
use App\Services\AI\AnthropicClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Supreme Ideas CRM Phase 4 §2 (docs/blueprint/SupremeIdeasCRM_Phase4_InvoicingPaymentsHandoff.md).
 * The vision doc's guardrail applied literally: "The AI must have
 * human-approval checkpoints for anything financial." The invoice sits at
 * pending_approval — invisible to the client — until a CEO action
 * (Invoice::markSentAndSplit(), called only from InvoiceApprovalController)
 * flips it to sent and generates the installment rows. No code path lets an
 * AI-drafted invoice reach `sent` from inside this job.
 *
 * Calls App\Services\AI\AnthropicClient directly, not the spec's §2
 * pseudocode BuilderService — that class is the marketing-site Section
 * Builder (verified in Phase 3; see PROGRESS.md), unrelated to AI content
 * generation, same correction Phase 3's own timeline job already made.
 */
class DraftInvoiceFromProject implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $projectId)
    {
    }

    public function handle(AnthropicClient $ai): void
    {
        $project = Project::with('creativeBrief')->find($this->projectId);
        if ($project === null || $project->creativeBrief === null || ! $ai->enabled()) {
            return;
        }

        $system = <<<SYS
            You are a pricing assistant for a creative agency. Given a client's
            structured creative brief (which includes their own stated budget
            range), produce a single fair total invoice amount as JSON and
            nothing else: {"total": 0, "currency": "USD", "reasoning": ""}.
            The total must be a realistic figure within or near the client's
            stated budget range — never wildly outside it.
            SYS;

        $draft = $ai->completeJson($system, [
            ['role' => 'user', 'content' => json_encode($project->creativeBrief->structured_answers)],
        ]);

        $invoice = $project->invoices()->create([
            'total_amount' => round((float) ($draft['total'] ?? 0), 2),
            'currency' => (string) ($draft['currency'] ?? 'USD'),
            'split_type' => 'fifty_fifty',
            'status' => 'pending_approval', // never auto-sends
        ]);

        AiActionsLog::record('draft_invoice', $invoice, $draft, requiresApproval: true);
    }
}
