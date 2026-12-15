<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServicePlan extends Model
{
    public const BILLING_ONE_TIME = 'one_time';

    public const BILLING_SUBSCRIPTION = 'subscription';

    protected $fillable = [
        'agency_service_id', 'name', 'slug', 'description', 'price', 'currency',
        'billing_type', 'interval', 'deposit_percent', 'features', 'badge',
        'sort_order', 'active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'active' => 'boolean',
    ];

    public function agencyService(): BelongsTo
    {
        return $this->belongsTo(AgencyService::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(ServicePurchase::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function isSubscription(): bool
    {
        return $this->billing_type === self::BILLING_SUBSCRIPTION;
    }

    /** Deposit amount if this plan splits, else the full price. */
    public function depositAmount(): float
    {
        if (! $this->deposit_percent) {
            return (float) $this->price;
        }

        return round((float) $this->price * $this->deposit_percent / 100, 2);
    }

    public function completionAmount(): float
    {
        if (! $this->deposit_percent) {
            return 0.0;
        }

        return round((float) $this->price - $this->depositAmount(), 2);
    }
}
