<?php

namespace App\Livewire\Cohurt;

use App\Exceptions\InsufficientBalanceException;
use App\Models\CohurtCustomizationRequest;
use App\Models\CohurtGroup;
use App\Models\CohurtMessage;
use App\Services\Cohurt\CohurtApprovalService;
use App\Services\Cohurt\CohurtFundingService;
use App\Services\Cohurt\CohurtUpdateRequestService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Supreme Ideas CRM Phase 5 §4 (docs/blueprint/SupremeIdeasCRM_Phase5_CohurtGroups.md).
 * Reachable only by a current cohurt_group_members row — checked in
 * mount(), not just hidden navigation (§5's explicit test: guessing the URL
 * must not work). wire:poll.2s matches the fork's existing real-time
 * approach (no broadcasting driver configured — checked, BROADCAST_
 * CONNECTION=log). "Who's typing" uses a short-TTL cache entry per user
 * rather than App\Components\NiaGlowWrapper — that component's own docblock
 * explicitly scopes it to the Nia/support-chat experience only ("never...
 * the Wizard"), so reusing it here would be the same kind of reuse mistake
 * this phase's own §0 already caught once for WhatsAppAutopilot.
 */
#[Layout('components.layouts.customer')]
class CohurtGroupChat extends Component
{
    use WithFileUploads;

    public int $groupId;

    public string $body = '';

    public $attachment;

    public ?float $contributionAmount = null;

    public ?string $fundingError = null;

    public ?string $fundingNotice = null;

    public string $updateRequestText = '';

    public function mount(CohurtGroup $group): void
    {
        abort_unless($group->isMember(Auth::user()), 403);
        $this->groupId = $group->id;
    }

    /** Phase 6 §1 — a member contributes toward the group's funding target. */
    public function contribute(): void
    {
        $this->fundingError = null;
        $this->validate(['contributionAmount' => 'required|numeric|min:1|max:1000000']);

        $group = CohurtGroup::findOrFail($this->groupId);
        abort_unless($group->isMember(Auth::user()), 403);

        try {
            app(CohurtFundingService::class)->contribute($group, Auth::user(), (float) $this->contributionAmount);
            $this->fundingNotice = 'Contribution received.';
            $this->reset('contributionAmount');
        } catch (InsufficientBalanceException) {
            $this->fundingError = 'Your wallet balance is too low for that amount.';
        }
    }

    /** Phase 6 §2 — the group owner asks Supreme Ideas to review the funded circle. */
    public function requestCustomization(): void
    {
        $group = CohurtGroup::findOrFail($this->groupId);

        try {
            app(CohurtApprovalService::class)->requestCustomization($group, Auth::user());
            $this->fundingNotice = 'Customization request sent to Supreme Ideas for review.';
        } catch (\RuntimeException $e) {
            $this->fundingError = match ($e->getMessage()) {
                'not_funded' => 'This group has not yet reached its funding target.',
                'already_pending' => 'A request is already awaiting review.',
                default => 'Could not submit the request.',
            };
        }
    }

    /** Phase 6 §5 — any member of an already-approved group asks for a feature/capability change. */
    public function submitUpdateRequest(): void
    {
        $this->fundingError = null;
        $this->validate(['updateRequestText' => 'required|string|max:2000']);

        $group = CohurtGroup::findOrFail($this->groupId);
        abort_unless($group->isMember(Auth::user()), 403);

        $instance = $group->customizationRequests()
            ->where('status', CohurtCustomizationRequest::STATUS_APPROVED)
            ->latest('reviewed_at')->first()?->licensedInstance;

        if (! $instance) {
            $this->fundingError = 'This group does not have an issued license yet.';

            return;
        }

        app(CohurtUpdateRequestService::class)->submit($instance, Auth::user(), $this->updateRequestText);
        $this->reset('updateRequestText');
        $this->fundingNotice = 'Update request sent — our team will follow up.';
    }

    public function send(): void
    {
        $this->validate([
            'body' => 'nullable|string|max:4000',
            'attachment' => 'nullable|file|max:10240',
        ]);

        if ($this->body === '' && $this->attachment === null) {
            return;
        }

        $data = ['cohurt_group_id' => $this->groupId, 'user_id' => Auth::id(), 'body' => $this->body !== '' ? $this->body : null];

        if ($this->attachment) {
            $data['attachment_path'] = $this->attachment->store('cohurt-attachments', \App\Support\MediaStorage::privateDisk());
            $data['attachment_mime'] = $this->attachment->getMimeType() ?: 'application/octet-stream';
            $data['attachment_name'] = $this->attachment->getClientOriginalName();
        }

        CohurtMessage::create($data);

        $this->reset('body', 'attachment');
        $this->clearTyping();
    }

    /** Called on every input keystroke (debounced client-side) to mark this user as typing. */
    public function typing(): void
    {
        Cache::put($this->typingCacheKey(Auth::id()), Auth::user()->name, now()->addSeconds(5));
    }

    private function clearTyping(): void
    {
        Cache::forget($this->typingCacheKey(Auth::id()));
    }

    private function typingCacheKey(int $userId): string
    {
        return "cohurt:typing:{$this->groupId}:{$userId}";
    }

    /** @return list<string> names of every OTHER member currently (within the last 5s) typing. */
    private function whoIsTyping(CohurtGroup $group): array
    {
        $names = [];
        foreach ($group->members as $member) {
            if ($member->user_id === Auth::id()) {
                continue;
            }
            $name = Cache::get($this->typingCacheKey($member->user_id));
            if ($name !== null) {
                $names[] = $name;
            }
        }

        return $names;
    }

    public function render()
    {
        $group = CohurtGroup::with(['members.user', 'product'])->findOrFail($this->groupId);

        $approvedRequest = $group->status === CohurtGroup::STATUS_APPROVED
            ? $group->customizationRequests()
                ->where('status', \App\Models\CohurtCustomizationRequest::STATUS_APPROVED)
                ->with('licensedInstance')
                ->latest('reviewed_at')
                ->first()
            : null;

        $updateRequests = $approvedRequest?->licensedInstance
            ? $approvedRequest->licensedInstance->updateRequests()->latest()->get()
            : collect();

        return view('livewire.cohurt.group-chat', [
            'group' => $group,
            'messages' => $group->messages()->with('user')->get(),
            'typingNames' => $this->whoIsTyping($group),
            'approvedRequest' => $approvedRequest,
            'updateRequests' => $updateRequests,
        ]);
    }
}
