{{-- Supreme Ideas CRM Phase 5 §4 / Phase 6 §1-2 — Cohurt group chat + funding.
     Polls every 2s for new messages + typing state, matching the fork's
     existing real-time approach (no broadcasting driver configured). --}}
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

    <div class="ns-card ns-ring" style="margin-bottom:16px">
        <div class="ns-card__row" style="justify-content:space-between;align-items:baseline">
            <span class="ns-small">Funding progress</span>
            <span class="ns-small">${{ number_format($group->totalContributedUsd(), 2) }} of ${{ number_format($group->funding_target_usd, 2) }}</span>
        </div>
        <div style="margin-top:8px;height:10px;border-radius:999px;background:rgb(var(--nx-text)/0.08);overflow:hidden">
            <div style="height:100%;width:{{ $group->fundingProgressPercent() }}%;background:rgb(var(--nx-teal));border-radius:999px;transition:width .4s ease"></div>
        </div>

        @if ($group->status === \App\Models\CohurtGroup::STATUS_FORMING)
            <form wire:submit="contribute" style="margin-top:12px;display:flex;gap:8px;align-items:flex-start">
                <div style="flex:1">
                    <input type="number" step="0.01" min="1" wire:model="contributionAmount" placeholder="Amount (USD)" class="ns-input">
                    @error('contributionAmount') <p class="ns-small" style="color:rgb(var(--nx-bad))">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="ns-cta ns-cta--pill" style="flex:none" wire:loading.attr="disabled" wire:target="contribute">Contribute</button>
            </form>
        @elseif ($group->status === \App\Models\CohurtGroup::STATUS_FUNDED)
            <p class="ns-small" style="margin-top:10px;color:rgb(var(--nx-good))">Fully funded.</p>
            @if ($group->owner_id === auth()->id())
                <button type="button" wire:click="requestCustomization" class="ns-cta ns-cta--pill" style="margin-top:8px" wire:loading.attr="disabled" wire:target="requestCustomization">Request Customization</button>
            @endif
        @elseif ($group->status === \App\Models\CohurtGroup::STATUS_PENDING_APPROVAL)
            <p class="ns-small" style="margin-top:10px">Customization request submitted — awaiting Supreme Ideas review.</p>
        @elseif ($group->status === \App\Models\CohurtGroup::STATUS_APPROVED)
            <p class="ns-small" style="margin-top:10px;color:rgb(var(--nx-good))">Approved — cohurt ID <strong>{{ $group->cohurt_public_id }}</strong>.</p>

            @if ($approvedRequest?->licensedInstance)
                @php($instance = $approvedRequest->licensedInstance)
                <div class="ns-card" style="margin-top:12px;background:rgb(var(--nx-surface-2))">
                    <p class="ns-small" style="font-weight:600;margin-bottom:6px">Your license</p>
                    <div x-data="{ copied: false, copy() { navigator.clipboard.writeText('{{ $instance->license_key }}').then(() => { this.copied = true; setTimeout(() => this.copied = false, 1600); }).catch(() => {}); } }"
                        style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <code class="ns-small" style="padding:4px 8px;border-radius:6px;background:rgb(var(--nx-text)/0.08);letter-spacing:.5px">{{ $instance->license_key }}</code>
                        <button type="button" x-on:click="copy" class="ns-cta ns-cta--pill" style="padding:4px 10px;font-size:12px">
                            <span x-show="!copied">Copy</span><span x-show="copied" x-cloak>Copied</span>
                        </button>
                    </div>
                    <p class="ns-small" style="margin-top:6px;color:rgb(var(--nx-text-2))">Tier: {{ ucfirst($instance->tier) }} · Status: {{ ucfirst($instance->status) }}</p>

                    @if ($group->product->getting_started_pdf_path)
                        <a href="{{ $group->product->getting_started_pdf_path }}" target="_blank" rel="noopener" class="ns-cta ns-cta--pill" style="margin-top:10px;display:inline-block">
                            Download Getting Started guide
                        </a>
                    @endif

                    <p class="ns-small" style="font-weight:600;margin-top:14px">Need a change?</p>
                    <form wire:submit="submitUpdateRequest" style="margin-top:6px;display:flex;gap:8px;align-items:flex-start">
                        <div style="flex:1">
                            <textarea wire:model="updateRequestText" rows="2" placeholder="Describe the feature or change you need" class="ns-input" style="width:100%"></textarea>
                            @error('updateRequestText') <p class="ns-small" style="color:rgb(var(--nx-bad))">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="ns-cta ns-cta--pill" style="flex:none" wire:loading.attr="disabled" wire:target="submitUpdateRequest">Send</button>
                    </form>

                    @if ($updateRequests->isNotEmpty())
                        <div style="margin-top:10px;display:flex;flex-direction:column;gap:6px">
                            @foreach ($updateRequests as $ur)
                                <div class="ns-small" style="display:flex;justify-content:space-between;gap:8px">
                                    <span>{{ \Illuminate\Support\Str::limit($ur->description, 60) }}</span>
                                    <span style="color:rgb(var(--nx-text-2))">{{ ucfirst($ur->status) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        @endif

        @if ($fundingNotice) <p class="ns-small" style="margin-top:8px;color:rgb(var(--nx-good))">{{ $fundingNotice }}</p> @endif
        @if ($fundingError) <p class="ns-small" style="margin-top:8px;color:rgb(var(--nx-bad))">{{ $fundingError }}</p> @endif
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
