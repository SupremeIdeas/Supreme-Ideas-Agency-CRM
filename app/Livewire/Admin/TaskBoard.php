<?php

namespace App\Livewire\Admin;

use App\Models\AiActionsLog;
use App\Models\Task;
use App\Models\User;
use App\Services\AI\AnthropicClient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;

/**
 * Supreme Ideas CRM Phase 3 §4 (docs/blueprint/SupremeIdeasCRM_Phase3_CoreAgencyOS.md).
 * The CEO's internal task board — every task across every project, regardless
 * of client_visible, with assignee/priority/due-date columns and an
 * AI-assisted assignment suggestion. The spec's §0 reuse map named
 * App\Services\Staff for the roster lookup; StaffService itself has no
 * roster-listing method (it manages creating/promoting/scoping staff
 * accounts, not listing them), so the roster here is the same staff/admin
 * role query the rest of the admin panel already uses — no new concept.
 */
#[Layout('components.layouts.admin')]
class TaskBoard extends Component
{
    public ?int $suggestingFor = null;

    public ?string $suggestedAssigneeName = null;

    public function suggestAssignee(int $taskId, AnthropicClient $ai): void
    {
        $task = Task::with('project')->find($taskId);
        if (! $task || ! $ai->enabled()) {
            return;
        }

        $this->suggestingFor = $taskId;
        $roster = $this->roster()->pluck('name')->values()->all();
        if ($roster === []) {
            return;
        }

        try {
            $response = $ai->completeJson(
                "You suggest which team member should take a task. Reply with ONLY {\"name\": \"\"} using exactly one of these names: ".implode(', ', $roster).'. If unsure, pick the most plausible one — never invent a name outside the list.',
                [['role' => 'user', 'content' => "Task: {$task->title}\nProject: {$task->project->title}\nPriority: {$task->priority}"]],
                100,
            );
        } catch (\Throwable) {
            return;
        }

        $suggested = (string) ($response['name'] ?? '');
        if (! in_array($suggested, $roster, true)) {
            return;
        }

        $this->suggestedAssigneeName = $suggested;
        AiActionsLog::record('suggest_assignee', $task, $response, requiresApproval: true);
    }

    /** The CEO's confirm click — the ONLY thing that ever writes tasks.assignee_id. */
    public function confirmAssignee(int $taskId, int $userId): void
    {
        $task = Task::find($taskId);
        if (! $task) {
            return;
        }

        $task->update(['assignee_id' => $userId]);

        AiActionsLog::whereHasMorph('subject', [Task::class], fn ($q) => $q->where('subject_id', $taskId))
            ->where('action_type', 'suggest_assignee')
            ->whereNull('approved_by')
            ->latest()
            ->first()
            ?->update(['approved_by' => Auth::id(), 'approved_at' => now()]);

        $this->suggestingFor = null;
        $this->suggestedAssigneeName = null;
    }

    public function updateStatus(int $taskId, string $status): void
    {
        if (! in_array($status, Task::STATUSES, true)) {
            return;
        }

        Task::whereKey($taskId)->update(['status' => $status]);
    }

    public function render()
    {
        $tasks = Task::with(['project', 'assignee'])
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END")
            ->orderBy('due_date')
            ->get();

        return view('livewire.admin.task-board', [
            'tasks' => $tasks,
            'staff' => $this->roster(),
        ]);
    }

    /**
     * Staff/admin users eligible for assignment. Filters to roles that
     * actually exist first — Spatie's role() scope throws RoleDoesNotExist
     * for a name with no row at all, and this page shouldn't hard-500 over
     * a role that was renamed or hasn't been seeded yet (same fail-open
     * posture as FeatureEntitlements/FeatureLocks elsewhere in this fork).
     */
    private function roster(): Collection
    {
        $roles = Role::whereIn('name', ['staff', 'admin', 'super_admin'])->pluck('name')->all();
        if ($roles === []) {
            return new Collection;
        }

        return User::role($roles)->get();
    }
}
