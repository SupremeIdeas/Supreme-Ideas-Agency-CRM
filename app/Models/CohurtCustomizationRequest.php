<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Supreme Ideas CRM Phase 6 §3 (docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md). */
class CohurtCustomizationRequest extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'cohurt_group_id', 'requested_by', 'license_plan_id', 'licensed_instance_id',
        'status', 'admin_notes', 'reviewed_by', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(CohurtGroup::class, 'cohurt_group_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function licensePlan(): BelongsTo
    {
        return $this->belongsTo(WhiteLabelLicensePlan::class, 'license_plan_id');
    }

    public function licensedInstance(): BelongsTo
    {
        return $this->belongsTo(LicensedInstance::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
