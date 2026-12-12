<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Supreme Ideas CRM Phase 4 §1/§3. */
class InvoiceInstallment extends Model
{
    public const TYPE_DEPOSIT = 'deposit';

    public const TYPE_COMPLETION = 'completion';

    public const TYPE_FULL = 'full';

    public const STATUS_UNPAID = 'unpaid';

    public const STATUS_PAID = 'paid';

    protected $fillable = ['invoice_id', 'type', 'amount', 'status', 'paid_at', 'gateway', 'gateway_reference'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
