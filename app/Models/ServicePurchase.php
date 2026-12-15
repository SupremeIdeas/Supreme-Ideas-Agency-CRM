<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePurchase extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const KIND_FULL = 'full';

    public const KIND_DEPOSIT = 'deposit';

    public const KIND_COMPLETION = 'completion';

    protected $fillable = [
        'user_id', 'service_plan_id', 'amount', 'currency', 'kind',
        'parent_purchase_id', 'gateway', 'gateway_reference', 'status',
        'paid_at', 'workspace_id', 'project_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function servicePlan(): BelongsTo
    {
        return $this->belongsTo(ServicePlan::class);
    }

    public function parentPurchase(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_purchase_id');
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
