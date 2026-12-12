<?php

namespace App\Livewire\Agency;

use App\Models\Workspace;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Supreme Ideas CRM Phase 3 §4 — the client-facing Kanban tracker
 * (workspaces/{workspace}/tracker). Reads milestones/tasks across every
 * project in this workspace, scoped to client_visible = true only. Polls on
 * an interval rather than broadcasting — this fork has no wallet/transaction
 * live-update mechanism to reuse as the spec's §4 suggested (checked: wallet
 * balance updates are plain page reloads after a Livewire action, not a
 * push/poll pattern of their own), so simple wire:poll is the smallest
 * correct choice here.
 */
#[Layout('components.layouts.customer')]
class ProjectTracker extends Component
{
    public int $workspaceId;

    public function mount(Workspace $workspace): void
    {
        abort_unless($workspace->client_id === Auth::id(), 403);
        $this->workspaceId = $workspace->id;
    }

    public function render()
    {
        $workspace = Workspace::with(['projects.milestones' => fn ($q) => $q->where('client_visible', true)->with([
            'tasks' => fn ($q) => $q->orderBy('priority', 'desc'),
        ])])->findOrFail($this->workspaceId);

        $allTasks = $workspace->projects->flatMap->milestones->flatMap->tasks;

        $columns = [
            'todo' => $allTasks->where('status', 'todo'),
            'in_progress' => $allTasks->where('status', 'in_progress'),
            'complete' => $allTasks->where('status', 'complete'),
        ];

        return view('livewire.agency.project-tracker', [
            'workspace' => $workspace,
            'columns' => $columns,
        ]);
    }
}
