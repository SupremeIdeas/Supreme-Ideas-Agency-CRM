<?php

namespace App\Services\Cohurt;

use App\Models\CohurtGroup;
use App\Models\CohurtGroupContribution;
use App\Models\User;
use App\Services\Wallet\WalletService;
use App\Support\Auditor;
use Illuminate\Support\Facades\DB;

/**
 * Supreme Ideas CRM Phase 6 §1-2 (docs/blueprint/SupremeIdeasCRM_Phase6_CohurtFundingLicensing.md).
 * The funding-pool mechanic: many wallet-holding members contribute smaller
 * amounts toward one shared target. No member ever pays another member —
 * every contribution debits the contributor's own wallet into a `held`
 * ledger row; nobody is credited until CohurtApprovalService releases or
 * refunds it. A solo (single-member) group runs through this exact same
 * path — never a separate code path for "just one person."
 */
class CohurtFundingService
{
    public function __construct(private readonly WalletService $wallet = new WalletService) {}

    /** @throws \App\Exceptions\InsufficientBalanceException */
    public function contribute(CohurtGroup $group, User $user, float $amount): CohurtGroupContribution
    {
        $amount = round($amount, 2);
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Contribution amount must be positive.');
        }

        return DB::transaction(function () use ($group, $user, $amount) {
            $ref = 'cohurt_contribution:'.$group->id.':'.$user->id.':'.now()->timestamp;

            $txn = $this->wallet->debit($user, $amount, 'USD', [
                'reference' => $ref,
                'description' => 'Cohurt contribution — '.$group->name,
            ]);

            $contribution = $group->contributions()->create([
                'user_id' => $user->id,
                'amount_usd' => $amount,
                'wallet_debit_transaction_id' => $txn->id,
                'status' => CohurtGroupContribution::STATUS_HELD,
            ]);

            Auditor::log('cohurt.contributed', CohurtGroup::class, $group->id, [
                'user_id' => $user->id, 'amount_usd' => $amount,
            ]);

            // §2 — the moment a contribution crosses the target, flip forming -> funded.
            if ($group->status === CohurtGroup::STATUS_FORMING && $group->fresh()->isFullyFunded()) {
                $group->forceFill(['status' => CohurtGroup::STATUS_FUNDED])->save();
                Auditor::log('cohurt.funded', CohurtGroup::class, $group->id, [
                    'total_contributed_usd' => $group->totalContributedUsd(),
                ]);
            }

            return $contribution;
        });
    }

    /** Release every `held` contribution on a group (admin-approved customization). Idempotent per row. */
    public function releaseAll(CohurtGroup $group): void
    {
        $group->contributions()->where('status', CohurtGroupContribution::STATUS_HELD)
            ->update(['status' => CohurtGroupContribution::STATUS_RELEASED]);
    }

    /**
     * Refund every `held` contribution back to its own contributor's wallet —
     * never a lump sum to the group owner, since the owner never held the
     * money. One wallet credit per row, idempotent per row.
     */
    public function refundAll(CohurtGroup $group): void
    {
        $held = $group->contributions()->where('status', CohurtGroupContribution::STATUS_HELD)->get();

        foreach ($held as $contribution) {
            DB::transaction(function () use ($contribution) {
                $txn = $this->wallet->refund($contribution->user, (float) $contribution->amount_usd, 'USD', [
                    'reference' => 'cohurt_refund:'.$contribution->id,
                    'description' => 'Cohurt contribution refunded — '.$contribution->group->name,
                ]);

                $contribution->forceFill([
                    'status' => CohurtGroupContribution::STATUS_REFUNDED,
                    'wallet_refund_transaction_id' => $txn->id,
                ])->save();
            });
        }

        Auditor::log('cohurt.refunded', CohurtGroup::class, $group->id, [
            'contributions_refunded' => $held->count(),
        ]);
    }
}
