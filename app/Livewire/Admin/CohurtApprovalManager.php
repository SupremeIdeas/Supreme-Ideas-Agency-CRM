<?php

namespace App\Livewire\Admin;

use App\Models\CohurtCustomizationRequest;
use App\Models\WhiteLabelLicensePayment;
use App\Services\Cohurt\CohurtApprovalService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Admin → Cohurt (Supreme Ideas CRM Phase 6 §3-4). Review a funded Cohurt
 * group's customization request: approve to release every held contribution
 * and issue a real license key, or reject to refund every contributor in
 * the same transaction. Modeled directly on Admin\KycReview's confirmed
 * "pending list + approve/reject buttons" shape.
 */
#[Layout('components.layouts.admin')]
class CohurtApprovalManager extends Component
{
    public ?int $rejectingId = null;

    public string $rejectReason = '';

    /** The single approved/rejected request currently expanded into its full oversight view (Phase 6 §4). */
    public ?int $expandedId = null;

    public function mount(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function approve(int $id, CohurtApprovalService $service): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);

        $request = CohurtCustomizationRequest::with('group')->findOrFail($id);
        $service->approve($request, Auth::user());

        $this->dispatch('nx-toast', type: 'success', message: 'Customization approved — license issued.');
    }

    public function startReject(int $id): void
    {
        $this->rejectingId = $id;
        $this->rejectReason = '';
    }

    public function cancelReject(): void
    {
        $this->rejectingId = null;
    }

    public function confirmReject(CohurtApprovalService $service): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
        $this->validate(['rejectReason' => 'required|string|max:1000']);

        $request = CohurtCustomizationRequest::with('group')->findOrFail($this->rejectingId);
        $service->reject($request, Auth::user(), $this->rejectReason);

        $this->rejectingId = null;
        $this->dispatch('nx-toast', type: 'success', message: 'Request rejected — contributors refunded.');
    }

    /** Toggle the "everything about this licensed group in one place" detail panel (Phase 6 §4). */
    public function toggleExpand(int $id): void
    {
        $this->expandedId = $this->expandedId === $id ? null : $id;
    }

    public function render()
    {
        $pending = CohurtCustomizationRequest::with(['group.product', 'requestedBy:id,name,email', 'licensePlan'])
            ->where('status', CohurtCustomizationRequest::STATUS_PENDING)->latest()->get();

        $recent = CohurtCustomizationRequest::with(['group.product', 'requestedBy:id,name,email', 'licensePlan', 'licensedInstance'])
            ->whereIn('status', [CohurtCustomizationRequest::STATUS_APPROVED, CohurtCustomizationRequest::STATUS_REJECTED])
            ->latest()->limit(25)->get();

        $expanded = null;
        if ($this->expandedId !== null) {
            $expanded = $recent->firstWhere('id', $this->expandedId);
            if ($expanded) {
                $expanded->setRelation('group', $expanded->group->load(['contributions.user']));
                $expanded->payment = $expanded->licensedInstance
                    ? WhiteLabelLicensePayment::where('white_label_instance_id', $expanded->licensedInstance->id)
                        ->where('kind', WhiteLabelLicensePayment::KIND_COHURT_FUNDING)->first()
                    : null;
            }
        }

        return view('livewire.admin.cohurt-approval-manager', compact('pending', 'recent', 'expanded'));
    }
}
