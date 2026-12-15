{{-- nx:converted (skin tokens only; see docs/appearance/SKIN-CONTRACT.md) --}}
@php($labels = $this->fieldLabels())
@php($fileFields = $this->fileFieldNames())
<div class="mx-auto max-w-5xl">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.forms') }}" class="mb-1 inline-flex items-center gap-1 text-xs font-medium text-[rgb(var(--nx-text-2))] hover:underline">
                <x-icon name="arrow-left" class="h-3 w-3" /> Forms
            </a>
            <h1 class="text-2xl font-bold text-[rgb(var(--nx-text))]">{{ $form->title }} — Submissions</h1>
            <p class="text-xs text-[rgb(var(--nx-text-3))]">{{ $submissions->total() }} total</p>
        </div>

        <a href="{{ route('admin.forms.submissions.export', $form) }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-[rgb(var(--nx-line-strong))] px-3.5 py-2 text-sm font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
            <x-icon name="download" class="h-4 w-4" /> Export CSV
        </a>
    </div>

    @if ($submissions->isEmpty())
        <div class="flex flex-col items-center gap-2 rounded-xl border border-dashed border-[rgb(var(--nx-line))] py-16 text-center">
            <x-icon name="inbox" class="h-8 w-8 text-[rgb(var(--nx-text-3))]" />
            <p class="text-sm font-medium text-[rgb(var(--nx-text))]">No submissions yet</p>
            <p class="text-xs text-[rgb(var(--nx-text-3))]">They'll show up here as soon as someone submits this form.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-[rgb(var(--nx-line))]">
            <table class="w-full text-sm">
                <thead class="bg-[rgb(var(--nx-surface-2))] text-xs font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">
                    <tr>
                        <th class="px-4 py-2.5 text-left">Submitted</th>
                        <th class="px-4 py-2.5 text-left">Preview</th>
                        <th class="px-4 py-2.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[rgb(var(--nx-line))]">
                    @foreach ($submissions as $submission)
                        @php($preview = collect($submission->response ?? [])->filter(fn ($v) => is_string($v) && $v !== '' && !str_contains($v, '::'))->first())
                        <tr wire:key="row-{{ $submission->id }}" class="bg-[rgb(var(--nx-surface))]">
                            <td class="whitespace-nowrap px-4 py-3 text-[rgb(var(--nx-text-2))]">
                                {{ $submission->created_at->format('M j, Y g:ia') }}
                            </td>
                            <td class="max-w-sm truncate px-4 py-3 text-[rgb(var(--nx-text-2))]">
                                {{ $preview ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" wire:click="view({{ $submission->id }})"
                                        class="inline-flex items-center gap-1 rounded-lg border border-[rgb(var(--nx-line-strong))] px-2.5 py-1.5 text-xs font-medium text-[rgb(var(--nx-text))] hover:bg-[rgb(var(--nx-surface-2))]">
                                    <x-icon name="eye" class="h-3.5 w-3.5" /> View
                                </button>
                                <button type="button" wire:click="delete({{ $submission->id }})" wire:confirm="Delete this submission? This can't be undone."
                                        class="ml-1 rounded-lg p-1.5 text-[rgb(var(--nx-bad))] hover:bg-[rgb(var(--nx-surface-2))]">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $submissions->links() }}</div>
    @endif

    @if ($viewing)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/40 p-4 sm:p-8" wire:click.self="closeDetail">
            <div class="w-full max-w-lg rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-5 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-sm font-semibold text-[rgb(var(--nx-text))]">
                        Submitted {{ $viewing->created_at->format('M j, Y g:ia') }}
                    </p>
                    <button type="button" wire:click="closeDetail" class="rounded-lg p-1.5 text-[rgb(var(--nx-text-2))] hover:bg-[rgb(var(--nx-surface-2))]">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                <div class="max-h-[70vh] space-y-3 overflow-y-auto pr-1">
                    @foreach (($viewing->response ?? []) as $name => $value)
                        <div class="rounded-lg border border-[rgb(var(--nx-line))] p-2.5">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-3))]">
                                {{ $labels[$name] ?? $name }}
                            </p>
                            @if (in_array($name, $fileFields, true) && $value)
                                <a href="{{ route('admin.forms.submission-download', ['submission' => $viewing->id, 'field' => $name]) }}"
                                   class="mt-1 inline-flex items-center gap-1 text-sm font-medium text-[rgb(var(--nx-teal-ink))] hover:underline">
                                    <x-icon name="download" class="h-3.5 w-3.5" /> Download file
                                </a>
                            @elseif (is_array($value))
                                <p class="mt-1 text-sm text-[rgb(var(--nx-text))]">{{ $value ? implode(', ', $value) : '—' }}</p>
                            @else
                                <p class="mt-1 whitespace-pre-line text-sm text-[rgb(var(--nx-text))]">{{ $value !== '' && $value !== null ? $value : '—' }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 border-t border-[rgb(var(--nx-line))] pt-3 text-xs text-[rgb(var(--nx-text-3))]">
                    IP: {{ $viewing->ip_address ?? '—' }}
                </div>
            </div>
        </div>
    @endif
</div>
