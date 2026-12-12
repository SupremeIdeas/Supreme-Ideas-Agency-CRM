{{-- Supreme Ideas CRM Phase 3 §4 — client-facing Kanban tracker, scoped to
     client_visible milestones/tasks only across every project in this
     workspace. wire:poll keeps it live without introducing a second
     real-time mechanism alongside whatever Phase 4+ ends up needing. --}}
<div wire:poll.10s>
<x-nx.page>
    <h1 class="ns-h1" style="margin-top:6px">{{ $workspace->name }}</h1>
    <p class="ns-sub">Live progress across your project{{ $workspace->projects->count() === 1 ? '' : 's' }}.</p>

    <div class="ns-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-top:20px;gap:14px">
        @foreach ([
            'todo' => 'To Do',
            'in_progress' => 'In Progress',
            'complete' => 'Complete',
        ] as $key => $label)
            <div>
                <h2 style="font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.04em;color:rgb(var(--nx-text-2))">{{ $label }} <span class="ns-small">({{ $columns[$key]->count() }})</span></h2>
                <div style="display:flex;flex-direction:column;gap:10px;margin-top:10px">
                    @forelse ($columns[$key] as $task)
                        <div wire:key="task-{{ $task->id }}" class="ns-card ns-ring">
                            <b style="font-size:14px">{{ $task->title }}</b>
                            @if ($task->due_date)
                                <small class="ns-small">Due {{ $task->due_date->format('d M Y') }}</small>
                            @endif
                        </div>
                    @empty
                        <p class="ns-small" style="padding:8px 0">Nothing here yet.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>

    @if ($workspace->projects->isEmpty())
        <div class="ns-card ns-ring" style="margin-top:20px;text-align:center;padding:30px">
            <p class="ns-sub">No projects yet — once your brief is submitted, your timeline will appear here.</p>
        </div>
    @endif
</x-nx.page>
</div>
