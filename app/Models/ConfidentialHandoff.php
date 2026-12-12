<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Supreme Ideas CRM Phase 4 §1/§4. */
class ConfidentialHandoff extends Model
{
    protected $fillable = ['project_id', 'released_by', 'file_path', 'file_name', 'file_mime', 'watermarked', 'expires_at'];

    protected function casts(): array
    {
        return [
            'watermarked' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(ConfidentialHandoffDownload::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}
