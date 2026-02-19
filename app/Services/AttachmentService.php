<?php

namespace App\Services;

use App\Enums\AttachmentStatus;
use App\Jobs\ScanAttachmentJob;
use App\Models\Attachment;
use App\Models\Submission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentService
{
    public function upload(Submission $submission, UploadedFile $file, int $userId): Attachment
    {
        $extension = $file->getClientOriginalExtension();
        $storageKey = 'attachments/'.Str::uuid().'.'.$extension;

        Storage::disk('s3')->putFileAs(
            dirname($storageKey),
            $file,
            basename($storageKey)
        );

        $attachment = $submission->attachments()->create([
            'user_id' => $userId,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'storage_key' => $storageKey,
            'status' => AttachmentStatus::Pending,
        ]);

        ScanAttachmentJob::dispatch($attachment);

        return $attachment;
    }

    public function markScanned(Attachment $attachment): void
    {
        $attachment->update([
            'status' => AttachmentStatus::Scanned,
            'rejection_reason' => null,
        ]);
    }

    public function reject(Attachment $attachment, string $reason): void
    {
        $attachment->update([
            'status' => AttachmentStatus::Rejected,
            'rejection_reason' => $reason,
        ]);
    }

    public function temporaryDownloadUrl(Attachment $attachment): string
    {
        return Storage::disk('s3')->temporaryUrl(
            $attachment->storage_key,
            now()->addMinutes(5),
            [
                'ResponseContentDisposition' => 'attachment; filename="'.$attachment->original_name.'"',
            ]
        );
    }
}
