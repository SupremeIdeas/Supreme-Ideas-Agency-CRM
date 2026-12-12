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

    protected $fillable = ['name', 'description', 'product_id', 'owner_id', 'funding_target_usd', 'is_open', 'status'];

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

    public function isMember(User $user): bool
    {
        return $this->members()->where('user_id', $user->id)->exists();
    }
}
