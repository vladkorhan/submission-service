<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadAttachmentRequest;
use App\Models\Attachment;
use App\Models\Submission;
use App\Services\AttachmentService;
use Illuminate\Http\RedirectResponse;

class AttachmentController extends Controller
{
    public function __construct(private readonly AttachmentService $attachmentService) {}

    public function store(UploadAttachmentRequest $request, Submission $submission): RedirectResponse
    {
        $this->authorize('uploadAttachment', $submission);

        $this->attachmentService->upload(
            $submission,
            $request->file('file'),
            $request->user()->id
        );

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'File uploaded and queued for scanning.');
    }

    public function download(Submission $submission, Attachment $attachment): RedirectResponse
    {
        $this->authorize('view', $submission);

        abort_if($attachment->submission_id !== $submission->id, 404);

        $url = $this->attachmentService->temporaryDownloadUrl($attachment);

        return redirect()->away($url);
    }
}
