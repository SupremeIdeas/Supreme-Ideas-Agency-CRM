<?php

namespace App\Support\Forms;

use App\Mail\FormSubmissionNotificationMail;
use App\Models\Forms\Form;
use App\Models\Forms\FormSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends a form's own admin-configured "New submission" notification email
 * (task #85). A real FluentForms export's `notifications` meta was always
 * preserved losslessly on import (App\Services\Forms\FluentFormsImporter)
 * but nothing ever read it back — the admin-configured email was silently
 * never sent. All 3 real imported forms that carry one have it
 * `enabled: false` as imported, so wiring this changes nothing until an
 * admin turns one on. Mirrors FluentForms' own shortcode set closely
 * enough for a real imported export's subject/message to work unmodified:
 * {inputs.NAME}, {all_data}, {embed_post.permalink}, {wp.admin_email}.
 *
 * Never lets a mail failure touch the submitter's own flow: FormRenderer::
 * submit() always finishes and shows its confirmation regardless of what
 * happens here.
 */
class FormNotificationMailer
{
    public static function maybeSend(Form $form, array $data, FormSubmission $submission): void
    {
        $notif = $form->getMeta('notifications');

        if (empty($notif['enabled'])) {
            return;
        }

        if (!ConditionalLogicEvaluator::evaluate($notif['conditionals'] ?? null, $data)) {
            return;
        }

        $to = self::resolveRecipient($notif);

        if (!$to) {
            return;
        }

        try {
            $labels = self::fieldLabels($form);
            $subject = self::clean(self::substitute($notif['subject'] ?? 'New Form Submission', $form, $data, $labels));
            $body = self::substitute($notif['message'] ?? '{all_data}', $form, $data, $labels);
            $replyTo = self::validEmail((string) ($notif['replyTo'] ?? ''));

            Mail::to($to)->send(new FormSubmissionNotificationMail($subject, $body, $replyTo));
        } catch (Throwable $e) {
            Log::warning('Form submission notification email failed', [
                'form_id' => $form->id,
                'submission_id' => $submission->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private static function resolveRecipient(array $notif): ?string
    {
        $sendTo = $notif['sendTo'] ?? [];

        // "field" lets the submitter's own answer be the recipient (e.g. confirming
        // to the email address they just typed in) — only the current submission's
        // data can supply it, so the caller must pass it through if ever enabled;
        // kept out of scope here since no real imported form uses it (all 3 use
        // the static admin-email type).
        $email = trim((string) ($sendTo['email'] ?? ''));

        if ('' === $email || str_contains($email, '{wp.admin_email}')) {
            return User::whereHas('roles', fn ($q) => $q->where('name', 'super_admin'))->value('email');
        }

        return self::validEmail($email);
    }

    /** @return array<string,string> field name -> human label */
    private static function fieldLabels(Form $form): array
    {
        $labels = [];

        foreach ($form->fields() as $field) {
            $name = $field['attributes']['name'] ?? $field['uniqElKey'] ?? null;

            if ($name) {
                $labels[$name] = $field['settings']['label'] ?? $name;
            }
        }

        return $labels;
    }

    private static function substitute(string $text, Form $form, array $data, array $labels): string
    {
        $text = preg_replace_callback('/\{inputs\.([a-zA-Z0-9_]+)\}/', function ($m) use ($data) {
            $value = $data[$m[1]] ?? '';

            return self::clean(is_array($value) ? implode(', ', $value) : (string) $value);
        }, $text);

        if (str_contains($text, '{all_data}')) {
            $rows = [];

            foreach ($labels as $name => $label) {
                $value = $data[$name] ?? '';
                $value = is_array($value) ? implode(', ', $value) : (string) $value;
                $rows[] = '<p><strong>'.e($label).':</strong> '.e(self::clean($value)).'</p>';
            }

            $text = str_replace('{all_data}', implode('', $rows), $text);
        }

        return str_replace('{embed_post.permalink}', route('agency.forms.show', $form->slug), $text);
    }

    /** Strip CR/LF so no submitted field value can smuggle extra mail headers into a subject/address. */
    private static function clean(string $value): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $value));
    }

    private static function validEmail(string $email): ?string
    {
        $email = self::clean($email);

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
    }
}
