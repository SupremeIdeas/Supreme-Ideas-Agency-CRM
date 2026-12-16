<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Supreme Ideas CRM Phase 6 §5 — a feature/capability request raised against
 * an already-issued licensed instance. Resolution and actual update shipping
 * is Phase 9's job (the multi-product Updater); this model only carries the
 * request and its linkage to a real support ticket (`SupportConversation`),
 * so Phase 9 has something concrete to attach delivery to.
 */
class CohurtUpdateRequest extends Model
{
    public const STATUS_OPEN = 'open';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'licensed_instance_id', 'requested_by', 'support_conversation_id', 'description', 'status',
    ];

    public function licensedInstance(): BelongsTo
    {
        return $this->belongsTo(LicensedInstance::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(SupportConversation::class, 'support_conversation_id');
    }
}
