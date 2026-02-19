<?php

namespace App\Jobs;

use App\Models\Attachment;
use App\Services\AttachmentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ScanAttachmentJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Attachment $attachment) {}

    public function handle(AttachmentService $attachmentService): void
    {
        $allowedMimes = [
            'application/pdf',
            'application/zip',
            'image/png',
            'image/jpeg',
        ];

        $allowedExtensions = ['pdf', 'zip', 'png', 'jpg', 'jpeg'];
        $maxBytes = 10 * 1024 * 1024;

        $extension = strtolower(pathinfo($this->attachment->original_name, PATHINFO_EXTENSION));

        if (
            ! in_array($this->attachment->mime, $allowedMimes, strict: true)
            || ! in_array($extension, $allowedExtensions, strict: true)
            || $this->attachment->size > $maxBytes
        ) {
            $attachmentService->reject(
                $this->attachment,
                'File failed validation: invalid type, extension, or size exceeded 10MB.'
            );

            return;
        }

        $attachmentService->markScanned($this->attachment);
    }
}
