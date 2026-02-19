<?php

namespace App\Services;

use App\Enums\SubmissionStatus;
use App\Jobs\NotifyStatusChangedJob;
use App\Models\Submission;
use App\Models\SubmissionComment;
use App\Models\User;

class SubmissionService
{
    public function create(User $user, int $contestId, array $data): Submission
    {
        return Submission::create([
            'contest_id' => $contestId,
            'user_id' => $user->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => SubmissionStatus::Draft,
        ]);
    }

    public function update(Submission $submission, array $data): Submission
    {
        $submission->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? $submission->description,
        ]);

        return $submission->refresh();
    }

    public function submit(Submission $submission): Submission
    {
        if (! $submission->scannedAttachments()->exists()) {
            throw new \DomainException('Cannot submit: at least one scanned attachment is required.');
        }

        $previousStatus = $submission->status->value;

        $submission->update(['status' => SubmissionStatus::Submitted]);

        NotifyStatusChangedJob::dispatch($submission->refresh(), $previousStatus);

        return $submission;
    }

    public function changeStatus(Submission $submission, SubmissionStatus $newStatus): Submission
    {
        $allowedTransitions = $submission->status->allowedJuryTransitions();

        if (! in_array($newStatus, $allowedTransitions, strict: true)) {
            throw new \DomainException(
                "Invalid status transition from {$submission->status->value} to {$newStatus->value}."
            );
        }

        $previousStatus = $submission->status->value;

        $submission->update(['status' => $newStatus]);

        NotifyStatusChangedJob::dispatch($submission->refresh(), $previousStatus);

        return $submission;
    }

    public function addComment(Submission $submission, User $user, string $body): SubmissionComment
    {
        return $submission->comments()->create([
            'user_id' => $user->id,
            'body' => $body,
        ]);
    }
}
