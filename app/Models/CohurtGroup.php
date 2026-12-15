<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Supreme Ideas CRM Phase 5 §1 (docs/blueprint/SupremeIdeasCRM_Phase5_CohurtGroups.md). */
class CohurtGroup extends Model
{
    public const STATUS_FORMING = 'forming';

    public const STATUS_FUNDED = 'funded';

    public const STATUS_PENDING_APPROVAL = 'pending_approval';

    public const STATUS_APPROVED = 'approved';

    protected $fillable = [
        'name', 'description', 'product_id', 'owner_id', 'funding_target_usd', 'is_open', 'status',
        'cohurt_public_id', 'cohurt_secret_token',
    ];

    protected function casts(): array
    {
        return [
            'funding_target_usd' => 'decimal:2',
            'is_open' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(CohurtGroupMember::class);
    }

    public function invites(): HasMany
    {
        return $this->hasMany(CohurtInvite::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(CohurtMessage::class)->orderBy('created_at');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(CohurtGroupContribution::class);
    }

    public function customizationRequests(): HasMany
    {
        return $this->hasMany(CohurtCustomizationRequest::class);
    }

    public function isMember(User $user): bool
    {
        return $this->members()->where('user_id', $user->id)->exists();
    }

    /** Phase 6 §1 — sum of every contribution not yet refunded (held + released). */
    public function totalContributedUsd(): float
    {
        return round((float) $this->contributions()
            ->whereIn('status', [CohurtGroupContribution::STATUS_HELD, CohurtGroupContribution::STATUS_RELEASED])
            ->sum('amount_usd'), 2);
    }

    public function fundingProgressPercent(): int
    {
        $target = (float) $this->funding_target_usd;
        if ($target <= 0) {
            return 0;
        }

        return (int) min(100, round($this->totalContributedUsd() / $target * 100));
    }

    public function isFullyFunded(): bool
    {
        return $this->totalContributedUsd() >= (float) $this->funding_target_usd;
    }

    public function hasPendingCustomizationRequest(): bool
    {
        return $this->customizationRequests()->where('status', CohurtCustomizationRequest::STATUS_PENDING)->exists();
    }
}
