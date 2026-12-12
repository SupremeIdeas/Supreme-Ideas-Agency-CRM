<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Supreme Ideas CRM Phase 3 §1. One client's home for every project they run with the agency. */
class Workspace extends Model
{
    protected $fillable = ['name', 'client_id'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function creativeBriefs(): HasMany
    {
        return $this->hasMany(CreativeBrief::class);
    }
}
