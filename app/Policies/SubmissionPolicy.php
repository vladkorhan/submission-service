<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Submission $submission): bool
    {
        return $user->isJury()
            || $user->isAdmin()
            || $submission->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isParticipant();
    }

    public function update(User $user, Submission $submission): bool
    {
        return $user->isParticipant()
            && $submission->user_id === $user->id
            && $submission->status->isEditableByParticipant();
    }

    public function submit(User $user, Submission $submission): bool
    {
        return $user->isParticipant()
            && $submission->user_id === $user->id
            && $submission->status->isEditableByParticipant();
    }

    public function changeStatus(User $user, Submission $submission): bool
    {
        return $user->isJury() || $user->isAdmin();
    }

    public function addComment(User $user, Submission $submission): bool
    {
        return $user->isJury()
            || $user->isAdmin()
            || $submission->user_id === $user->id;
    }

    public function uploadAttachment(User $user, Submission $submission): bool
    {
        return $user->isParticipant()
            && $submission->user_id === $user->id
            && $submission->status->isEditableByParticipant();
    }
}
