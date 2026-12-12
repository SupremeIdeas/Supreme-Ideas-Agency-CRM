<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Supreme Ideas CRM Phase 3 §5 (docs/blueprint/SupremeIdeasCRM_Phase3_CoreAgencyOS.md).
 * The audit trail for every autonomous AI write. Every call site should go
 * through record(), never Eloquent create() directly, so the shape stays
 * consistent (same discipline as App\Support\Auditor for admin/staff actions).
 */
class AiActionsLog extends Model
{
    protected $table = 'ai_actions_log';

    protected $fillable = [
        'action_type', 'subject_type', 'subject_id', 'payload',
        'required_approval', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'required_approval' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Model|null  $subject  Project, CreativeBrief, Task, etc.
     * @param  array<string, mixed>  $payload  what Claude produced
     */
    public static function record(string $actionType, ?Model $subject, array $payload, bool $requiresApproval = false): self
    {
        return self::create([
            'action_type' => $actionType,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'payload' => $payload,
            'required_approval' => $requiresApproval,
        ]);
    }
}
