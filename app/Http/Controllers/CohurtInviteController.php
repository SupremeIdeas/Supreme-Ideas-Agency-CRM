<?php

namespace App\Http\Controllers;

use App\Models\CohurtInvite;
use App\Services\Cohurt\CohurtInviteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Supreme Ideas CRM Phase 5 §2 (docs/blueprint/SupremeIdeasCRM_Phase5_CohurtGroups.md).
 * /cohurt/join/{token} — an already-registered user accepts immediately and
 * lands in the group chat (§2.4); a guest's token is parked in the session
 * and picked up by RegisterResponse once they finish registering (§2.3).
 */
class CohurtInviteController extends Controller
{
    public function __invoke(string $token, CohurtInviteService $invites): RedirectResponse
    {
        $invite = CohurtInvite::where('token', $token)->first();

        if ($invite === null || ($invite->status !== CohurtInvite::STATUS_PENDING && $invite->status !== CohurtInvite::STATUS_EXPIRED)) {
            // Covers not-found, already-accepted (never shown as reusable),
            // and a never-pending token — all one clear, non-generic state.
            return redirect()->route('cohurt.invite-invalid');
        }

        if ($invite->isExpired()) {
            return redirect()->route('cohurt.invite-expired');
        }

        if (! Auth::check()) {
            session(['pending_cohurt_invite_token' => $token]);

            return redirect()->route('register');
        }

        $accepted = $invites->accept(Auth::user(), $token);
        if ($accepted === null) {
            return redirect()->route('cohurt.invite-invalid');
        }

        return redirect()->route('cohurt.chat', $accepted->cohurt_group_id);
    }
}
