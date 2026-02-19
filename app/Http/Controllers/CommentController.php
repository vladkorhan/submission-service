<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function __construct(private readonly SubmissionService $submissionService) {}

    public function store(StoreCommentRequest $request, Submission $submission): RedirectResponse
    {
        $this->authorize('addComment', $submission);

        $this->submissionService->addComment(
            $submission,
            $request->user(),
            $request->validated('body')
        );

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Comment added.');
    }
}
