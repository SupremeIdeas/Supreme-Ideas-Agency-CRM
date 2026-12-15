<?php

namespace App\Livewire\Admin;

use App\Models\AgencyService;
use App\Models\ServicePlan;
use App\Support\Auditor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Admin → Agency Service Plans (owner request, 2026-12-15: "add plans by
 * service and any subscription plans"). Pricing cards for each AgencyService
 * page, including auto-charge subscription plans (e.g. On-Demand). Mirrors
 * AgencyServiceManager's own form/validation/list shape so both screens feel
 * like one system.
 */
#[Layout('components.layouts.admin')]
class ServicePlanManager extends Component
{
    public ?int $agencyServiceId = null;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public $price = '';

    public string $currency = 'USD';

    public string $billing_type = ServicePlan::BILLING_ONE_TIME;

    public ?string $interval = 'monthly';

    public $deposit_percent = '';

    public string $features_lines = '';

    public string $badge = '';

    public $sort_order = 0;

    public bool $active = true;

    public ?string $saved = null;

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin']), 403);
    }

    public function mount(): void
    {
        $this->agencyServiceId = AgencyService::orderBy('sort_order')->value('id');
        $this->sort_order = (ServicePlan::max('sort_order') ?? 0) + 10;
    }

    public function updatedAgencyServiceId(): void
    {
        $this->resetForm();
    }

    public function save(): void
    {
        $this->requireAdmin();

        $this->validate([
            'agencyServiceId' => 'required|exists:agency_services,id',
            'name' => 'required|string|max:160',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'billing_type' => 'required|in:one_time,subscription',
            'interval' => 'nullable|in:monthly,quarterly,yearly',
            'deposit_percent' => 'nullable|integer|min:1|max:99',
            'badge' => 'nullable|string|max:40',
            'sort_order' => 'required|integer|min:0',
        ]);

        if ($this->billing_type === ServicePlan::BILLING_SUBSCRIPTION && ! $this->interval) {
            $this->addError('interval', 'A subscription plan needs a billing interval.');

            return;
        }

        $features = array_values(array_filter(array_map('trim', explode("\n", $this->features_lines))));

        $data = [
            'agency_service_id' => $this->agencyServiceId,
            'name' => $this->name,
            'description' => $this->description ?: null,
            'price' => (float) $this->price,
            'currency' => strtoupper($this->currency),
            'billing_type' => $this->billing_type,
            'interval' => $this->billing_type === ServicePlan::BILLING_SUBSCRIPTION ? $this->interval : null,
            'deposit_percent' => $this->billing_type === ServicePlan::BILLING_ONE_TIME && $this->deposit_percent !== '' ? (int) $this->deposit_percent : null,
            'features' => $features,
            'badge' => $this->badge ?: null,
            'sort_order' => (int) $this->sort_order,
            'active' => $this->active,
        ];

        if ($this->editingId) {
            $plan = ServicePlan::findOrFail($this->editingId);
            $plan->update($data);
            Auditor::log('service_plan.updated', ServicePlan::class, $plan->id, ['name' => $plan->name]);
            $this->saved = "\"{$plan->name}\" updated.";
        } else {
            $data['slug'] = $this->uniqueSlug($this->agencyServiceId, $this->name);
            $plan = ServicePlan::create($data);
            Auditor::log('service_plan.created', ServicePlan::class, $plan->id, ['name' => $plan->name]);
            $this->saved = "\"{$plan->name}\" created.";
        }

        $this->resetForm();
        $this->dispatch('nx-toast', type: 'success', message: $this->saved);
    }

    private function uniqueSlug(int $agencyServiceId, string $name): string
    {
        $base = Str::slug($name) ?: 'plan';
        $slug = $base;
        $i = 2;
        while (ServicePlan::where('agency_service_id', $agencyServiceId)->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function edit(int $id): void
    {
        $p = ServicePlan::findOrFail($id);

        $this->editingId = $p->id;
        $this->agencyServiceId = $p->agency_service_id;
        $this->name = $p->name;
        $this->description = (string) $p->description;
        $this->price = (string) $p->price;
        $this->currency = $p->currency;
        $this->billing_type = $p->billing_type;
        $this->interval = $p->interval ?? 'monthly';
        $this->deposit_percent = $p->deposit_percent !== null ? (string) $p->deposit_percent : '';
        $this->features_lines = implode("\n", $p->features ?? []);
        $this->badge = (string) $p->badge;
        $this->sort_order = $p->sort_order;
        $this->active = $p->active;
    }

    public function newPlan(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $keep = $this->agencyServiceId;
        $this->reset([
            'editingId', 'name', 'description', 'price', 'currency', 'billing_type',
            'interval', 'deposit_percent', 'features_lines', 'badge',
        ]);
        $this->agencyServiceId = $keep;
        $this->currency = 'USD';
        $this->billing_type = ServicePlan::BILLING_ONE_TIME;
        $this->interval = 'monthly';
        $this->active = true;
        $this->sort_order = (ServicePlan::where('agency_service_id', $keep)->max('sort_order') ?? 0) + 10;
    }

    public function toggleActive(int $id): void
    {
        $this->requireAdmin();
        $plan = ServicePlan::findOrFail($id);
        $plan->update(['active' => ! $plan->active]);
        Auditor::log('service_plan.toggled', ServicePlan::class, $plan->id, ['active' => $plan->active]);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        $plan = ServicePlan::findOrFail($id);
        Auditor::log('service_plan.deleted', ServicePlan::class, $plan->id, ['name' => $plan->name]);
        $plan->delete();
    }

    public function render()
    {
        return view('livewire.admin.service-plan-manager', [
            'services' => AgencyService::orderBy('sort_order')->orderBy('id')->get(),
            'plans' => $this->agencyServiceId
                ? ServicePlan::where('agency_service_id', $this->agencyServiceId)->orderBy('sort_order')->orderBy('id')->get()
                : collect(),
        ]);
    }
}
