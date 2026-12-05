<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobApplicationSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public JobApplication $application)
    {
        $this->application->loadMissing('career');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Job Application: ' . ($this->application->career->title ?? 'Career'),
            replyTo: [new Address($this->application->email, $this->application->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.job_application_submission', text: 'emails.job_application_submission_text');
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        $path = public_path($this->application->cv_path);

        return $this->application->cv_path && is_file($path) ? [Attachment::fromPath($path)] : [];
    }
}
