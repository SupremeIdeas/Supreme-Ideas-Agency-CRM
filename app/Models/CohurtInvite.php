<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Supreme Ideas CRM Phase 5 §1/§2. */
class CohurtInvite extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_EXPIRED = 'expired';

    protected $fillable = ['cohurt_group_id', 'invited_by', 'token', 'email', 'status', 'expires_at'];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(CohurtGroup::class, 'cohurt_group_id');
    }

    public function invitedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    /** True once past expires_at, regardless of what `status` currently says. */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /** Usable right now: still pending and not yet past its expiry. */
    public function isUsable(): bool
    {
        return $this->status === self::STATUS_PENDING && ! $this->isExpired();
    }

    public static function generateToken(): string
    {
        return Str::random(40);
    }
}
