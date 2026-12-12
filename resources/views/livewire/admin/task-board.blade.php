{{-- Supreme Ideas CRM Phase 3 §4 — CEO internal task board: every task,
     regardless of client_visible, with an AI-assisted assignment suggestion
     that only ever becomes real on the CEO's own confirm click. --}}
<div class="mx-auto max-w-5xl">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-[rgb(var(--nx-text))]">Tasks</h1>
        <p class="text-sm text-[rgb(var(--nx-text-2))]">Every task across every project.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="border-b border-[rgb(var(--nx-line))] text-left text-xs uppercase tracking-wide text-[rgb(var(--nx-text-2))]">
                    <th class="py-2 pr-3">Task</th>
                    <th class="py-2 pr-3">Project</th>
                    <th class="py-2 pr-3">Assignee</th>
                    <th class="py-2 pr-3">Priority</th>
                    <th class="py-2 pr-3">Due</th>
                    <th class="py-2 pr-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr wire:key="task-{{ $task->id }}" class="border-b border-[rgb(var(--nx-line))]">
                        <td class="py-3 pr-3 font-medium text-[rgb(var(--nx-text))]">{{ $task->title }}</td>
                        <td class="py-3 pr-3 text-[rgb(var(--nx-text-2))]">{{ $task->project->title }}</td>
                        <td class="py-3 pr-3">
                            @if ($task->assignee)
                                <span class="text-[rgb(var(--nx-text))]">{{ $task->assignee->name }}</span>
                            @elseif ($suggestingFor === $task->id && $suggestedAssigneeName)
                                <span class="text-[rgb(var(--nx-text-2))]">Suggested: <b>{{ $suggestedAssigneeName }}</b></span>
                                @php($suggestedUser = $staff->firstWhere('name', $suggestedAssigneeName))
                                @if ($suggestedUser)
                                    <button type="button" wire:click="confirmAssignee({{ $task->id }}, {{ $suggestedUser->id }})" class="ml-2 rounded-full bg-[rgb(var(--nx-cta-b))] px-2.5 py-0.5 text-xs font-semibold text-white">Confirm</button>
                                @endif
                            @else
                                <button type="button" wire:click="suggestAssignee({{ $task->id }})" wire:loading.attr="disabled" wire:target="suggestAssignee({{ $task->id }})" class="text-xs font-semibold text-[rgb(var(--nx-teal-ink))]">
                                    <span wire:loading.remove wire:target="suggestAssignee({{ $task->id }})">Suggest</span>
                                    <span wire:loading wire:target="suggestAssignee({{ $task->id }})">Thinking…</span>
                                </button>
                            @endif
                        </td>
                        <td class="py-3 pr-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold
                                @if ($task->priority === 'urgent') bg-[rgb(var(--nx-bad)/0.15)] text-[rgb(var(--nx-bad))]
                                @elseif ($task->priority === 'high') bg-[rgb(var(--nx-gold)/0.15)] text-[rgb(var(--nx-gold-2))]
                                @else bg-[rgb(var(--nx-surface-3))] text-[rgb(var(--nx-text-2))]
                                @endif">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td class="py-3 pr-3 text-[rgb(var(--nx-text-2))]">{{ $task->due_date?->format('d M Y') ?? '—' }}</td>
                        <td class="py-3 pr-3">
                            <select wire:change="updateStatus({{ $task->id }}, $event.target.value)" class="rounded-lg border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] px-2 py-1 text-xs text-[rgb(var(--nx-text))]">
                                @foreach (['todo' => 'To do', 'in_progress' => 'In progress', 'complete' => 'Complete'] as $value => $label)
                                    <option value="{{ $value }}" @selected($task->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-[rgb(var(--nx-text-2))]">No tasks yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
