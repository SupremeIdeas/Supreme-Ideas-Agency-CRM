{{-- Supreme Ideas CRM Phase 4 §4 — confidential file handoff, CEO/staff only. --}}
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-[rgb(var(--nx-text))]">Confidential handoff — {{ $project->title }}</h1>
        <p class="text-sm text-[rgb(var(--nx-text-2))]">Release a file to the client. Every download is logged; an expiry date makes it unreachable after it passes, for anyone.</p>
    </div>

    <form wire:submit="upload" class="rounded-2xl border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] p-5">
        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-2))]">File</label>
        <input type="file" wire:model="file" class="block w-full text-sm text-[rgb(var(--nx-text))]">
        @error('file') <p class="mt-1 text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</p> @enderror

        <label class="mt-4 flex items-center gap-2 text-sm text-[rgb(var(--nx-text))]">
            <input type="checkbox" wire:model="watermarked">
            Watermarked
        </label>

        <label class="mb-1 mt-4 block text-xs font-semibold uppercase tracking-wide text-[rgb(var(--nx-text-2))]">Expires at (optional)</label>
        <input type="datetime-local" wire:model="expiresAt" class="w-full rounded-lg border border-[rgb(var(--nx-line))] bg-[rgb(var(--nx-surface))] px-3 py-2 text-sm text-[rgb(var(--nx-text))]">
        @error('expiresAt') <p class="mt-1 text-xs text-[rgb(var(--nx-bad))]">{{ $message }}</p> @enderror

        <button type="submit" wire:loading.attr="disabled" wire:target="upload" class="mt-5 rounded-full bg-[rgb(var(--nx-cta-b))] px-5 py-2.5 text-sm font-semibold text-white">
            <span wire:loading.remove wire:target="upload">Release file</span>
            <span wire:loading wire:target="upload">Uploading…</span>
        </button>
    </form>

    <div class="mt-6">
        <h2 class="mb-2 text-sm font-semibold text-[rgb(var(--nx-text))]">Released files</h2>
        @forelse ($project->confidentialHandoffs as $handoff)
            <div class="mb-2 flex items-center justify-between rounded-xl border border-[rgb(var(--nx-line))] px-4 py-3 text-sm">
                <div>
                    <b class="text-[rgb(var(--nx-text))]">{{ $handoff->file_name }}</b>
                    <p class="text-xs text-[rgb(var(--nx-text-2))]">
                        Released by {{ $handoff->releasedBy->name }}
                        @if ($handoff->expires_at) · expires {{ $handoff->expires_at->format('d M Y, H:i') }} @endif
                        @if ($handoff->isExpired()) <span class="text-[rgb(var(--nx-bad))]">(expired)</span> @endif
                    </p>
                </div>
                <a href="{{ route('confidential-handoffs.download', $handoff) }}" class="text-xs font-semibold text-[rgb(var(--nx-teal-ink))]">Download</a>
            </div>
        @empty
            <p class="text-sm text-[rgb(var(--nx-text-2))]">Nothing released yet.</p>
        @endforelse
    </div>
</div>
