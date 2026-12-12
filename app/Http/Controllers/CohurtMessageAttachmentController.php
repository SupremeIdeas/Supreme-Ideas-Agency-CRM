<?php

namespace App\Http\Controllers;

use App\Models\CohurtMessage;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Supreme Ideas CRM Phase 5 §4. Streams a cohurt message's attachment from
 * the private disk — reachable only by a current member of that message's
 * group, same pattern as SupportVoiceController for support attachments.
 */
class CohurtMessageAttachmentController extends Controller
{
    public function __invoke(CohurtMessage $message): StreamedResponse
    {
        $user = request()->user();
        abort_if($user === null, 403);
        abort_unless($message->group->isMember($user), 403);
        abort_if(! $message->attachment_path, 404);

        $disk = Storage::disk(MediaStorage::privateDisk());
        abort_unless($disk->exists($message->attachment_path), 404);

        return $disk->response($message->attachment_path, $message->attachment_name, ['Content-Type' => $message->attachment_mime]);
    }
}
