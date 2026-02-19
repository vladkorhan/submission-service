<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $submission = $this->route('submission');

        return $this->user()->isParticipant()
            && $submission->user_id === $this->user()->id
            && $submission->status->isEditableByParticipant()
            && $submission->attachments()->count() < 3;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:10240', 'mimes:pdf,zip,png,jpg,jpeg'],
        ];
    }
}
