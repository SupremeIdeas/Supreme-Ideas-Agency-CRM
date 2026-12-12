<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Supreme Ideas CRM Phase 3 §1/§4. Hidden from the client tracker when client_visible is false. */
class Milestone extends Model
{
    protected $fillable = ['project_id', 'title', 'estimated_date', 'sort_order', 'client_visible'];

    protected function casts(): array
    {
        return [
            'estimated_date' => 'date',
            'client_visible' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
