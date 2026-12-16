<?php

namespace App\Services\Cohurt;

use App\Models\CohurtUpdateRequest;
use App\Models\LicensedInstance;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\User;
use App\Support\Auditor;
use Illuminate\Support\Facades\DB;

/**
 * Supreme Ideas CRM Phase 6 §5 — the request/escalation surface a Cohurt
 * group's members use to ask for a feature or capability change on their
 * already-issued license. Reuses `SupportConversation`/`SupportMessage` as
 * the underlying ticket engine (same reasoning as Phase 3's reuse of
 * Wizard/Support: this is a support-ticket shape, not a new engine) so the
 * existing staff `SupportQueue` (escalated conversations land there) picks
 * it up with zero new admin surface. Resolution and actual update shipping
 * is Phase 9's job — this only creates the request and its ticket linkage.
 */
class CohurtUpdateRequestService
{
    public function submit(LicensedInstance $instance, User $requestedBy, string $description): CohurtUpdateRequest
    {
        return DB::transaction(function () use ($instance, $requestedBy, $description) {
            $conversation = SupportConversation::create([
                'user_id' => $requestedBy->id,
                'title' => 'Cohurt update request — '.$instance->brand_name,
                'escalated' => true,
                'escalation_reason' => 'cohurt_update_request',
                'escalated_at' => now(),
                'status' => 'open',
            ]);

            SupportMessage::create([
                'conversation_id' => $conversation->id,
                'role' => 'user',
                'body' => $description,
            ]);

            $request = CohurtUpdateRequest::create([
                'licensed_instance_id' => $instance->id,
                'requested_by' => $requestedBy->id,
                'support_conversation_id' => $conversation->id,
                'description' => $description,
                'status' => CohurtUpdateRequest::STATUS_OPEN,
            ]);

            Auditor::log('cohurt.update_requested', LicensedInstance::class, $instance->id, [
                'request_id' => $request->id, 'conversation_id' => $conversation->id,
            ]);

            return $request;
        });
    }
}
