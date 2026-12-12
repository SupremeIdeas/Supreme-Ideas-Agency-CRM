<?php

namespace App\Http\Controllers;

use App\Models\ConfidentialHandoff;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Supreme Ideas CRM Phase 4 §4 (docs/blueprint/SupremeIdeasCRM_Phase4_InvoicingPaymentsHandoff.md).
 * Access-controlled, download-logged file serving — enforced here, at the
 * one point files actually leave the server, not duplicated in a second
 * place that could drift out of sync. expires_at, once past, 404s
 * regardless of role, and a failed/expired attempt writes NO download row —
 * only a successful serve is logged.
 */
class ConfidentialHandoffController extends Controller
{
    public function __invoke(ConfidentialHandoff $handoff): StreamedResponse
    {
        $user = request()->user();
        abort_if($user === null, 403);

        $isOwnerClient = $handoff->project->workspace->client_id === $user->id;
        $isAgent = $user->hasAnyRole(['super_admin', 'admin', 'staff']);
        abort_unless($isOwnerClient || $isAgent, 403);

        // Expired is a plain 404, regardless of role — the file must not be
        // hinted at as existing-but-blocked once its window has passed.
        abort_if($handoff->isExpired(), 404);

        $disk = Storage::disk(MediaStorage::privateDisk());
        abort_unless($disk->exists($handoff->file_path), 404);

        $handoff->downloads()->create([
            'downloaded_by' => $user->id,
            'downloaded_at' => now(),
            'ip_address' => request()->ip(),
        ]);

        return $disk->response($handoff->file_path, $handoff->file_name, ['Content-Type' => $handoff->file_mime]);
    }
}
