{{-- Supreme Ideas CRM Phase 3 §2 — a conversational, chat-styled brief intake.
     Past answers render as "sent" bubbles, the current question as a
     "received" one, matching the vision doc's "collected conversationally"
     requirement without needing Wizard's or Support's internals (neither
     fits — see PROGRESS.md). --}}
<div>
<x-nx.page class="ns-narrow">
    @if (! $submitted)
        <h1 class="ns-h1" style="margin-top:6px">Let's start your brief</h1>
        <p class="ns-sub">A few quick questions — we'll turn this straight into a project timeline.</p>

        <div style="display:flex;flex-direction:column;gap:10px;margin-top:20px">
            @foreach ($answers as $key => $answer)
                @php($q = collect(\App\Livewire\Agency\BriefIntake::STEPS)->firstWhere('key', $key))
                <div class="ns-card ns-ring" style="align-self:flex-end;max-width:85%;background:rgb(var(--nx-cta-b)/0.1)">
                    <small class="ns-small">{{ $q['question'] ?? $key }}</small>
                    <b style="font-size:15px">{{ $answer }}</b>
                </div>
            @endforeach

            <div class="ns-card ns-ring" style="max-width:85%">
                <small class="ns-small">Question {{ $step + 1 }} of {{ count(\App\Livewire\Agency\BriefIntake::STEPS) }}</small>
                <b style="font-size:16px">{{ $this->currentStep()['question'] }}</b>
            </div>
        </div>

        <form wire:submit="next" style="margin-top:16px">
            <textarea wire:model="currentAnswer" placeholder="{{ $this->currentStep()['placeholder'] }}"
                class="ns-input" rows="3" autofocus></textarea>
            @error('currentAnswer')
                <p class="ns-small" style="color:rgb(var(--nx-bad))">{{ $message }}</p>
            @enderror

            <div style="display:flex;gap:10px;margin-top:12px">
                @if ($step > 0)
                    <button type="button" wire:click="back" class="ns-cta ns-cta--pill ns-cta--ghost" wire:loading.attr="disabled">
                        <x-nx.icon name="chevron-left" /> Back
                    </button>
                @endif
                <button type="submit" class="ns-cta ns-cta--pill" style="flex:1" wire:loading.attr="disabled" wire:target="next">
                    <span wire:loading.remove wire:target="next">{{ $step < count(\App\Livewire\Agency\BriefIntake::STEPS) - 1 ? 'Next' : 'Submit brief' }}</span>
                    <span wire:loading wire:target="next">Saving…</span>
                </button>
            </div>
        </form>
    @else
        <div class="ns-card ns-ring" style="text-align:center;padding:40px 20px">
            <span class="ns-tile" style="margin:0 auto 16px"><x-nx.icon name="check" /></span>
            <h1 class="ns-h1">Brief received</h1>
            <p class="ns-sub">We're generating your project timeline now — you'll see it on your project page shortly.</p>
        </div>
    @endif
</x-nx.page>
</div>
