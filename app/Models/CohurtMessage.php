<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Supreme Ideas CRM Phase 5 §1/§4. */
class CohurtMessage extends Model
{
    protected $fillable = ['cohurt_group_id', 'user_id', 'body', 'attachment_path', 'attachment_mime', 'attachment_name'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(CohurtGroup::class, 'cohurt_group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasAttachment(): bool
    {
        return $this->attachment_path !== null;
    }
}
