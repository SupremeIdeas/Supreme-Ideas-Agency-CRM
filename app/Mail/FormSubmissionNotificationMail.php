<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * A form's own admin-configured "New submission" notification (FluentForms
 * import compat — see App\Support\Forms\FormNotificationMailer, task #85).
 * Subject/body are already shortcode-substituted plain HTML by the time
 * this is built; this class is just the queued delivery wrapper. Queued,
 * not sent inline: a notification failure must never block or slow down
 * the submitter's own confirmation screen.
 */
class FormSubmissionNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public string $subjectLine, public string $bodyHtml, public ?string $replyToAddress = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
            replyTo: $this->replyToAddress ? [$this->replyToAddress] : [],
        );
    }

    public function content(): Content
    {
        return new Content(htmlString: $this->bodyHtml);
    }
}
