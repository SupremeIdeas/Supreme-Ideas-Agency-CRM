{{-- Supreme Ideas CRM Phase 5 §4 — Cohurt group chat. Polls every 2s for new
     messages + typing state, matching the fork's existing real-time approach
     (no broadcasting driver configured). Funding progress is deliberately
     left out of the header until Phase 6 supplies real numbers. --}}
<div wire:poll.2s>
<x-nx.page class="ns-narrow">
    <div class="ns-card__row" style="justify-content:space-between;align-items:center;margin-bottom:14px">
        <div>
            <h1 class="ns-h1">{{ $group->name }}</h1>
            <p class="ns-small">{{ $group->product->name }} · {{ $group->members->count() }} member{{ $group->members->count() === 1 ? '' : 's' }}</p>
        </div>
        <div style="display:flex;margin-left:auto">
            @foreach ($group->members->take(5) as $member)
                <span class="ns-tile" style="width:32px;height:32px;font-size:13px;margin-left:-8px;border:2px solid rgb(var(--nx-surface))" title="{{ $member->user->name }}">{{ mb_strtoupper(mb_substr($member->user->name, 0, 1)) }}</span>
            @endforeach
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;max-height:60vh;overflow-y:auto;padding:4px">
        @forelse ($messages as $message)
            <div wire:key="msg-{{ $message->id }}" class="ns-card ns-ring" style="max-width:85%;{{ $message->user_id === auth()->id() ? 'align-self:flex-end;background:rgb(var(--nx-cta-b)/0.1)' : '' }}">
                <small class="ns-small">{{ $message->user->name }} · {{ $message->created_at->format('H:i') }}</small>
                @if ($message->body)
                    <p style="margin:2px 0 0;font-size:15px">{{ $message->body }}</p>
                @endif
                @if ($message->hasAttachment())
                    <a href="{{ route('cohurt.message.attachment', $message) }}" target="_blank" class="ns-small" style="display:inline-flex;align-items:center;gap:4px;margin-top:4px;color:rgb(var(--nx-teal-ink))"><x-nx.icon name="file-text" /> {{ $message->attachment_name }}</a>
                @endif
            </div>
        @empty
            <p class="ns-sub" style="text-align:center;padding:20px">No messages yet — say hello.</p>
        @endforelse

        @if ($typingNames !== [])
            <p class="ns-small" style="padding:4px 0">{{ implode(', ', $typingNames) }} {{ count($typingNames) === 1 ? 'is' : 'are' }} typing…</p>
        @endif
    </div>

    <form wire:submit="send" style="margin-top:14px;display:flex;gap:10px">
        <input type="text" wire:model="body" wire:keydown="typing" placeholder="Message the group…" class="ns-input" style="flex:1">
        <label class="ns-btn" style="cursor:pointer;flex:none">
            <x-nx.icon name="file-text" />
            <input type="file" wire:model="attachment" class="hidden">
        </label>
        <button type="submit" class="ns-cta ns-cta--pill" style="flex:none" wire:loading.attr="disabled" wire:target="send">
            <x-nx.icon name="send" />
        </button>
    </form>
    @error('attachment') <p class="ns-small" style="color:rgb(var(--nx-bad))">{{ $message }}</p> @enderror
</x-nx.page>
</div>
