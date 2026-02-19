<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubmissionStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Submission $submission,
        public readonly string $previousStatus,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your submission status has changed',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.submission-status-changed',
        );
    }
}
