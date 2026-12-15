<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Forms\FormSubmission;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams a form submission's privately-stored file (App\Support\MediaStorage
 * ::storePrivate() token) back to an admin. This whole route sits behind the
 * admin.gateway/admin middleware group in routes/web.php — never public.
 */
class FormSubmissionDownloadController extends Controller
{
    public function __invoke(FormSubmission $submission, string $field): StreamedResponse
    {
        $token = $submission->response[$field] ?? null;

        abort_unless(is_string($token) && str_contains($token, '::'), 404);

        [$disk, $path] = explode('::', $token, 2);

        abort_unless(Storage::disk($disk)->exists($path), 404);

        return Storage::disk($disk)->response($path, basename($path));
    }
}
