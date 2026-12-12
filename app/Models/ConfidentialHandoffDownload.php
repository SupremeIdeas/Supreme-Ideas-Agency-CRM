<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Supreme Ideas CRM Phase 4 §1/§4. Written AFTER a successful serve only — never on a 404/expired attempt. */
class ConfidentialHandoffDownload extends Model
{
    public $timestamps = false;

    protected $fillable = ['confidential_handoff_id', 'downloaded_by', 'downloaded_at', 'ip_address'];

    protected function casts(): array
    {
        return [
            'downloaded_at' => 'datetime',
        ];
    }

    public function handoff(): BelongsTo
    {
        return $this->belongsTo(ConfidentialHandoff::class, 'confidential_handoff_id');
    }

    public function downloadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'downloaded_by');
    }
}
