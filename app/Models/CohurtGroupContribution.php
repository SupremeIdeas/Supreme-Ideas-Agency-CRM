<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Supreme Ideas CRM Phase 6 §1 (docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md). */
class CohurtGroupContribution extends Model
{
    public const STATUS_HELD = 'held';

    public const STATUS_RELEASED = 'released';

    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'cohurt_group_id', 'user_id', 'amount_usd',
        'wallet_debit_transaction_id', 'wallet_refund_transaction_id', 'status',
    ];

    protected function casts(): array
    {
        return [
            'amount_usd' => 'decimal:2',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(CohurtGroup::class, 'cohurt_group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function debitTransaction(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class, 'wallet_debit_transaction_id');
    }
}
