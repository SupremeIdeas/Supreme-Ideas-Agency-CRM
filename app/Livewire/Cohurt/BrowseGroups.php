<?php

namespace App\Livewire\Cohurt;

use App\Models\CohurtGroup;
use App\Models\CohurtGroupMember;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Supreme Ideas CRM Phase 5 §3 (docs/blueprint/SupremeIdeasCRM_Phase5_CohurtGroups.md).
 * /cohurt/browse — is_open groups only, filterable by product. "Spots
 * remaining" here is a member-count signal only; real funding math is
 * Phase 6's job, deliberately not built early as a fake progress bar.
 */
#[Layout('components.layouts.customer')]
class BrowseGroups extends Component
{
    public ?int $productId = null;

    public function join(int $groupId): void
    {
        $group = CohurtGroup::find($groupId);
        if ($group === null || ! $group->is_open) {
            return;
        }

        CohurtGroupMember::firstOrCreate(
            ['cohurt_group_id' => $group->id, 'user_id' => Auth::id()],
            ['role' => CohurtGroupMember::ROLE_MEMBER, 'invited_by' => null, 'joined_at' => now()],
        );

        $this->redirectRoute('cohurt.chat', ['group' => $group->id]);
    }

    public function render()
    {
        $groups = CohurtGroup::with(['product', 'members'])
            ->where('is_open', true)
            ->when($this->productId, fn ($q) => $q->where('product_id', $this->productId))
            ->latest()
            ->get();

        return view('livewire.cohurt.browse-groups', [
            'groups' => $groups,
            'products' => Product::where('is_active', true)->get(),
        ]);
    }
}
