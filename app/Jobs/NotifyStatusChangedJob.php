<?php

namespace App\Jobs;

use App\Mail\SubmissionStatusChanged;
use App\Models\Submission;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyStatusChangedJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Submission $submission,
        public readonly string $previousStatus,
    ) {}

    public function handle(): void
    {
        $participant = $this->submission->user;

        try {
            Mail::to($participant->email)
                ->send(new SubmissionStatusChanged($this->submission, $this->previousStatus));
        } catch (\Throwable $e) {
            Log::warning('Could not send status change email.', [
                'submission_id' => $this->submission->id,
                'error' => $e->getMessage(),
            ]);
        }

        Log::info('Submission status changed.', [
            'submission_id' => $this->submission->id,
            'from' => $this->previousStatus,
            'to' => $this->submission->status->value,
            'user_email' => $participant->email,
        ]);
    }
}
