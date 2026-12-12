<?php

namespace App\Services\Cohurt;

use App\Models\CohurtGroupMember;
use App\Models\CohurtInvite;
use App\Models\User;

/**
 * Supreme Ideas CRM Phase 5 §2 (docs/blueprint/SupremeIdeasCRM_Phase5_CohurtGroups.md).
 * Shared by CohurtInviteController's authenticated-direct-join path and
 * RegisterResponse's post-registration pending-invite check, so the two
 * entry points described in §2.3/§2.4 never drift out of sync.
 */
class CohurtInviteService
{
    /**
     * Accept a cohurt invite for $user — idempotent on membership (joining
     * twice does nothing harmful), and never reuses an already-accepted
     * invite's token for a SECOND join (§5's explicit test).
     *
     * @return CohurtInvite|null the invite, if it was valid and now accepted — null if invalid/expired/already used.
     */
    public function accept(User $user, string $token): ?CohurtInvite
    {
        $invite = CohurtInvite::where('token', $token)->first();
        if ($invite === null) {
            return null;
        }

        if ($invite->isExpired() && $invite->status === CohurtInvite::STATUS_PENDING) {
            $invite->update(['status' => CohurtInvite::STATUS_EXPIRED]);
        }

        if (! $invite->isUsable()) {
            return null;
        }

        CohurtGroupMember::firstOrCreate(
            ['cohurt_group_id' => $invite->cohurt_group_id, 'user_id' => $user->id],
            ['role' => CohurtGroupMember::ROLE_MEMBER, 'invited_by' => $invite->invited_by, 'joined_at' => now()],
        );

        $invite->update(['status' => CohurtInvite::STATUS_ACCEPTED]);

        return $invite;
    }
}
