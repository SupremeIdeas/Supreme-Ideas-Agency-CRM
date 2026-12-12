<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Supreme Ideas CRM Phase 4 §1/§2. `status` never moves to SENT from inside
 * the AI-drafting job — only InvoiceApprovalController does that, which is
 * the whole point of the pending_approval gate. See markSentAndSplit().
 */
class Invoice extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING_APPROVAL = 'pending_approval';

    public const STATUS_SENT = 'sent';

    public const STATUS_PARTIALLY_PAID = 'partially_paid';

    public const STATUS_PAID = 'paid';

    public const STATUS_VOID = 'void';

    public const SPLIT_FULL = 'full';

    public const SPLIT_FIFTY_FIFTY = 'fifty_fifty';

    protected $fillable = ['project_id', 'total_amount', 'currency', 'split_type', 'status', 'generated_by'];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(InvoiceInstallment::class);
    }

    /**
     * The CEO/staff approval action (§2): pending_approval -> sent, and
     * creates the installment rows from split_type. The only place this
     * invoice's status is allowed to become `sent` — never called from the
     * AI drafting job.
     */
    public function markSentAndSplit(User $approver): void
    {
        if ($this->status !== self::STATUS_PENDING_APPROVAL) {
            return;
        }

        if ($this->split_type === self::SPLIT_FIFTY_FIFTY) {
            $half = round((float) $this->total_amount / 2, 2);
            $this->installments()->create(['type' => 'deposit', 'amount' => $half]);
            $this->installments()->create(['type' => 'completion', 'amount' => round((float) $this->total_amount - $half, 2)]);
        } else {
            $this->installments()->create(['type' => 'full', 'amount' => $this->total_amount]);
        }

        $this->update(['status' => self::STATUS_SENT, 'generated_by' => $approver->id]);
    }

    public function allInstallmentsPaid(): bool
    {
        return $this->installments()->where('status', '!=', 'paid')->doesntExist()
            && $this->installments()->exists();
    }
}
