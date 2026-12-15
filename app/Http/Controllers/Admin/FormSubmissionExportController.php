<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Forms\Form;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams every submission for one form as CSV (task #87). Streamed, not
 * built in memory, so a form with thousands of submissions doesn't blow up
 * the request — same reasoning as FormSubmissionDownloadController's use of
 * Storage::response(). Sits behind the same admin.gateway/admin middleware
 * group as the rest of routes/web.php's admin block — never public.
 */
class FormSubmissionExportController extends Controller
{
    public function __invoke(Form $form): StreamedResponse
    {
        $labels = [];
        $fileFields = [];

        foreach ($form->fields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if (!$name) {
                continue;
            }

            $labels[$name] = $field['settings']['label'] ?? $name;

            if ('input_file' === ($field['element'] ?? null)) {
                $fileFields[$name] = true;
            }
        }

        $filename = $form->slug.'-submissions-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($form, $labels, $fileFields) {
            $out = fopen('php://output', 'w');
            fputcsv($out, array_merge(['Submitted At', 'IP Address'], array_values($labels)));

            $form->submissions()->orderBy('id')->chunk(200, function ($chunk) use ($out, $labels, $fileFields) {
                foreach ($chunk as $submission) {
                    $row = [
                        $submission->created_at?->format('Y-m-d H:i:s'),
                        $submission->ip_address,
                    ];

                    foreach (array_keys($labels) as $name) {
                        $value = $submission->response[$name] ?? '';

                        if (isset($fileFields[$name])) {
                            $row[] = $value
                                ? route('admin.forms.submission-download', ['submission' => $submission->id, 'field' => $name])
                                : '';
                        } elseif (is_array($value)) {
                            $row[] = implode('; ', $value);
                        } else {
                            $row[] = (string) $value;
                        }
                    }

                    fputcsv($out, $row);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
