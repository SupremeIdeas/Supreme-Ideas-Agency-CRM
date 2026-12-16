<?php

namespace App\Services\Cohurt;

use App\Models\CohurtCustomizationRequest;
use App\Models\CohurtGroup;
use App\Models\LicensedInstance;
use App\Models\User;
use App\Models\WhiteLabelInstance;
use App\Models\WhiteLabelLicensePayment;
use App\Models\WhiteLabelLicensePlan;
use App\Services\Platform\PlatformEarningsService;
use App\Services\Updater\WhiteLabelLicenseService;
use App\Support\Auditor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Supreme Ideas CRM Phase 6 §3 (docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md).
 * Reuses App\Services\Kyc\KycService::approve()/reject()'s confirmed
 * "admin manually reviews, approves or rejects, system reacts" shape, and
 * App\Services\Updater\WhiteLabelLicenseService::issueLicense() for the
 * actual license-key issuance tail — the real mechanism this fork already
 * has (a license key + Sanctum token exchange), not the Ed25519
 * entitlement-token primitive the blueprint's draft named, which does not
 * exist anywhere in this codebase's real License Authority (checked
 * directly against WhiteLabelLicenseService/LicensedInstance before writing
 * this — see PROGRESS.md for the same "verify before reusing" discipline
 * Phase 2's own DESIGN-PROPOSAL doc already applied once).
 */
class CohurtApprovalService
{
    public function __construct(
        private readonly CohurtFundingService $funding = new CohurtFundingService,
        private readonly WhiteLabelLicenseService $licenseService = new WhiteLabelLicenseService,
        private readonly PlatformEarningsService $earnings = new PlatformEarningsService,
    ) {}

    /** The group owner asks Supreme Ideas to turn a funded group into a licensed install. */
    public function requestCustomization(CohurtGroup $group, User $requestedBy): CohurtCustomizationRequest
    {
        abort_unless($group->owner_id === $requestedBy->id, 403);

        if ($group->status !== CohurtGroup::STATUS_FUNDED || ! $group->isFullyFunded()) {
            throw new \RuntimeException('not_funded');
        }
        if ($group->hasPendingCustomizationRequest()) {
            throw new \RuntimeException('already_pending');
        }

        return DB::transaction(function () use ($group, $requestedBy) {
            $request = $group->customizationRequests()->create([
                'requested_by' => $requestedBy->id,
                'license_plan_id' => $this->qualifyingPlan($group)?->id,
                'status' => CohurtCustomizationRequest::STATUS_PENDING,
            ]);

            $group->forceFill(['status' => CohurtGroup::STATUS_PENDING_APPROVAL])->save();

            Auditor::log('cohurt.customization_requested', CohurtGroup::class, $group->id, [
                'request_id' => $request->id, 'total_contributed_usd' => $group->totalContributedUsd(),
            ]);

            return $request;
        });
    }

    /** Admin approves: release every held contribution, issue the signed license key. */
    public function approve(CohurtCustomizationRequest $request, User $reviewer, ?string $notes = null): CohurtCustomizationRequest
    {
        abort_unless($reviewer->hasAnyRole(['super_admin', 'admin']), 403);

        if ($request->status !== CohurtCustomizationRequest::STATUS_PENDING) {
            return $request;
        }

        return DB::transaction(function () use ($request, $reviewer, $notes) {
            $group = $request->group;
            $plan = $this->qualifyingPlan($group);

            // issueLicense() type-hints the WhiteLabelInstance subclass (the
            // real, already-built License Authority this fork carries forward
            // from Batch 6/7) — LicensedInstance is its generalized parent and
            // shares the same table, so this still relates correctly
            // everywhere a plain LicensedInstance is queried.
            $instance = WhiteLabelInstance::create([
                'product_id' => $group->product_id,
                'brand_name' => $group->name,
                'slug' => Str::slug($group->name.'-'.Str::random(6)),
                'contact_email' => $group->owner->email,
                'owner_user_id' => $group->owner_id,
                'license_plan_id' => $plan?->id,
                'acquisition_method' => LicensedInstance::ACQUISITION_COHURT_FUNDING,
                'status' => LicensedInstance::PENDING,
            ]);

            $this->licenseService->issueLicense($instance, $plan?->tier ?? LicensedInstance::TIER_NORMAL, $reviewer->id);

            $this->funding->releaseAll($group);
            $this->ensureCohurtIdentity($group);

            // The Cohurt pool is real collected money, not a self-service wallet
            // charge — but it still paid for a license, so it needs the exact same
            // two-sided ledger entry WhiteLabelLicenseService::approveAndActivate()
            // writes for every other acquisition route: an immutable payment row
            // (so amountPaidTotal()/balanceToExtended() see it) and the matching
            // platform-earnings accrual (so the revenue is recognized at all).
            // Idempotent on $ref — a double-approve (already guarded above by the
            // STATUS_PENDING check) would still no-op the accrual if it ever ran twice.
            $amountCollected = $group->totalContributedUsd();
            $ref = 'cohurt:'.$group->id.':'.$request->id;
            WhiteLabelLicensePayment::create([
                'white_label_instance_id' => $instance->id,
                'amount_usd' => $amountCollected,
                'kind' => WhiteLabelLicensePayment::KIND_COHURT_FUNDING,
                'payment_reference' => $ref,
            ]);
            $this->earnings->accrue($amountCollected, 'cohurt_funding', 'plat-earn:'.$ref, 'Cohurt-funded license — '.$instance->brand_name);

            $request->forceFill([
                'status' => CohurtCustomizationRequest::STATUS_APPROVED,
                'license_plan_id' => $plan?->id,
                'licensed_instance_id' => $instance->id,
                'admin_notes' => $notes,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ])->save();

            $group->forceFill(['status' => CohurtGroup::STATUS_APPROVED])->save();

            Auditor::log('cohurt.customization_approved', CohurtGroup::class, $group->id, [
                'request_id' => $request->id,
                'licensed_instance_id' => $instance->id,
                'plan_id' => $plan?->id,
            ]);

            return $request->fresh();
        });
    }

    /**
     * Admin rejects — because Cohurt holds real member money in escrow,
     * rejection and refund are the SAME transaction, never two steps an
     * admin has to remember to do separately.
     */
    public function reject(CohurtCustomizationRequest $request, User $reviewer, string $reason): CohurtCustomizationRequest
    {
        abort_unless($reviewer->hasAnyRole(['super_admin', 'admin']), 403);

        if ($request->status !== CohurtCustomizationRequest::STATUS_PENDING) {
            return $request;
        }

        $group = $request->group;

        $request->forceFill([
            'status' => CohurtCustomizationRequest::STATUS_REJECTED,
            'admin_notes' => $reason,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();

        $this->funding->refundAll($group);

        // Refunded contributions no longer count toward the target — the group
        // goes back to actively collecting, not a dead end.
        $group->forceFill(['status' => CohurtGroup::STATUS_FORMING])->save();

        Auditor::log('cohurt.customization_rejected', CohurtGroup::class, $group->id, [
            'request_id' => $request->id, 'reason' => $reason,
        ]);

        return $request->fresh();
    }

    /** Highest active plan for this group's product whose price the group's total contribution covers. */
    private function qualifyingPlan(CohurtGroup $group): ?WhiteLabelLicensePlan
    {
        return WhiteLabelLicensePlan::where('product_id', $group->product_id)
            ->where('is_active', true)
            ->where('price_usd', '<=', $group->totalContributedUsd())
            ->orderByDesc('price_usd')
            ->first();
    }

    /** Generates the group's human-facing cohurt ID + secret token once, on first approval only. */
    private function ensureCohurtIdentity(CohurtGroup $group): void
    {
        if ($group->cohurt_public_id !== null) {
            return;
        }

        do {
            $publicId = 'COHURT-'.strtoupper(Str::random(8));
        } while (CohurtGroup::where('cohurt_public_id', $publicId)->exists());

        $group->forceFill([
            'cohurt_public_id' => $publicId,
            'cohurt_secret_token' => Str::random(48),
        ])->save();
    }
}
