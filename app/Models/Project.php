<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Supreme Ideas CRM Phase 3 §1. `status` deliberately stops at paid-or-not —
 * invoices/payments/completion reports/feedback are Phase 4's job.
 */
class Project extends Model
{
    public const STATUS_BRIEF_INTAKE = 'brief_intake';

    public const STATUS_TIMELINE_GENERATED = 'timeline_generated';

    public const STATUS_INVOICED = 'invoiced';

    public const STATUS_PAID = 'paid';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_IN_REVIEW = 'in_review';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = ['workspace_id', 'title', 'status', 'creative_brief_id'];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function creativeBrief(): BelongsTo
    {
        return $this->belongsTo(CreativeBrief::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class)->orderBy('sort_order');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function confidentialHandoffs(): HasMany
    {
        return $this->hasMany(ConfidentialHandoff::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
