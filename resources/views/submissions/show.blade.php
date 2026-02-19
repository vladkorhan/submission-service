@extends('layouts.app')

@section('title', $submission->title)

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h2>{{ $submission->title }}</h2>
        <p class="text-muted mb-1">
            Contest: <strong>{{ $submission->contest->title }}</strong> &nbsp;|&nbsp;
            Participant: <strong>{{ $submission->user->name }}</strong>
        </p>
        <span class="badge bg-{{ $submission->status->badgeClass() }} fs-6">{{ $submission->status->label() }}</span>
    </div>
    <div class="d-flex gap-2">
        @can('update', $submission)
            <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-outline-secondary">Edit</a>
        @endcan
        <a href="{{ route('submissions.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

@if($submission->description)
<div class="card mb-4">
    <div class="card-body">
        <p class="mb-0">{{ $submission->description }}</p>
    </div>
</div>
@endif

{{-- Submit button --}}
@can('submit', $submission)
    @if($submission->attachments->where('status', \App\Enums\AttachmentStatus::Scanned)->count() > 0)
        <form method="POST" action="{{ route('submissions.submit', $submission) }}" class="mb-4">
            @csrf
            <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Submit this work for review?')">
                Submit for Review
            </button>
        </form>
    @else
        <div class="alert alert-warning mb-4">
            You need at least one successfully scanned attachment before you can submit.
        </div>
    @endif
@endcan

{{-- Status change form (jury/admin) --}}
@can('changeStatus', $submission)
    @if($submission->status === \App\Enums\SubmissionStatus::Submitted)
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark">Change Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('submissions.status', $submission) }}" class="row g-2">
                    @csrf
                    <div class="col-auto">
                        <select name="status" class="form-select">
                            <option value="needs_fix">Needs Fix</option>
                            <option value="accepted">Accept</option>
                            <option value="rejected">Reject</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-warning">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endcan

{{-- Attachments --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Attachments</strong>
        <span class="badge bg-secondary">{{ $submission->attachments->count() }}/3</span>
    </div>
    <div class="card-body">
        @if($submission->attachments->isEmpty())
            <p class="text-muted mb-0">No files uploaded yet.</p>
        @else
            <ul class="list-group list-group-flush">
                @foreach($submission->attachments as $attachment)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $attachment->original_name }}</strong>
                        <small class="text-muted ms-2">{{ number_format($attachment->size / 1024, 1) }} KB</small>
                        <span class="badge bg-{{ $attachment->status->badgeClass() }} ms-2">{{ $attachment->status->value }}</span>
                        @if($attachment->rejection_reason)
                            <small class="text-danger ms-2">{{ $attachment->rejection_reason }}</small>
                        @endif
                    </div>
                    <a href="{{ route('submissions.attachments.download', [$submission, $attachment]) }}" class="btn btn-sm btn-outline-primary">Download</a>
                </li>
                @endforeach
            </ul>
        @endif

        {{-- File upload form --}}
        @can('uploadAttachment', $submission)
            @if($submission->attachments->count() < 3)
                <div class="mt-3">
                    <form method="POST" action="{{ route('submissions.attachments.store', $submission) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col">
                                <label class="form-label">Upload File <small class="text-muted">(PDF, ZIP, PNG, JPG — max 10MB)</small></label>
                                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.zip,.png,.jpg,.jpeg">
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Upload</button>
                            </div>
                        </div>
                    </form>
                </div>
            @else
                <p class="text-muted mt-2 mb-0">Maximum 3 files reached.</p>
            @endif
        @endcan
    </div>
</div>

{{-- Comments --}}
<div class="card">
    <div class="card-header"><strong>Comments</strong></div>
    <div class="card-body">
        @if($submission->comments->isEmpty())
            <p class="text-muted">No comments yet.</p>
        @else
            @foreach($submission->comments as $comment)
            <div class="mb-3 pb-3 border-bottom">
                <div class="d-flex justify-content-between">
                    <strong>{{ $comment->user->name }}</strong>
                    <small class="text-muted">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
                </div>
                <p class="mb-0 mt-1">{{ $comment->body }}</p>
            </div>
            @endforeach
        @endif

        @can('addComment', $submission)
        <form method="POST" action="{{ route('submissions.comments.store', $submission) }}">
            @csrf
            <div class="mb-2">
                <textarea name="body" rows="3" class="form-control @error('body') is-invalid @enderror" placeholder="Add a comment..." required>{{ old('body') }}</textarea>
                @error('body')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-secondary">Post Comment</button>
        </form>
        @endcan
    </div>
</div>
@endsection
