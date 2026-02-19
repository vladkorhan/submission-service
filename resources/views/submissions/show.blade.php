@extends('layouts.app')

@section('title', $submission->title)

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">{{ $submission->title }}</h2>
            <div class="text-muted">
                Contest: <span class="fw-semibold">{{ $submission->contest->title }}</span>
                <span class="mx-2">•</span>
                Participant: <span class="fw-semibold">{{ $submission->user->name }}</span>
            </div>
            <div class="mt-2">
                <span class="badge rounded-pill bg-{{ $submission->status->badgeClass() }}">
                    {{ $submission->status->label() }}
                </span>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @can('update', $submission)
                <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-outline-secondary">Edit</a>
            @endcan
            <a href="{{ route('submissions.index') }}" class="btn btn-outline-secondary">← Back</a>
        </div>
    </div>

    @if($submission->description)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="text-muted text-uppercase small mb-2">Description</h6>
                <p class="mb-0" style="white-space: pre-line;">{{ $submission->description }}</p>
            </div>
        </div>
    @endif

    @can('submit', $submission)
        @if($submission->attachments->where('status', \App\Enums\AttachmentStatus::Scanned)->count() > 0)
            <div class="mb-4">
                <form method="POST" action="{{ route('submissions.submit', $submission) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg" onclick="return confirm('Submit this work for review?')">
                        Submit for Review
                    </button>
                </form>
            </div>
        @else
            <div class="alert alert-warning mb-4 shadow-sm">
                You need at least one successfully scanned attachment before you can submit.
            </div>
        @endif
    @endcan

    @can('changeStatus', $submission)
        @if($submission->status === \App\Enums\SubmissionStatus::Submitted)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3">
                        <div>
                            <h5 class="mb-0">Change Status</h5>
                            <div class="text-muted small">Jury/Admin action</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('submissions.status', $submission) }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-12 col-md-6 col-lg-5">
                            <label class="form-label">New status</label>
                            <select name="status" class="form-select">
                                <option value="needs_fix">Needs Fix</option>
                                <option value="accepted">Accept</option>
                                <option value="rejected">Reject</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-auto">
                            <button type="submit" class="btn btn-warning">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endcan

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
            <div class="fw-semibold">Attachments</div>
            <span class="badge bg-secondary">{{ $submission->attachments->count() }}/3</span>
        </div>
        <div class="card-body p-0">
            @if($submission->attachments->isEmpty())
                <div class="p-4 text-muted">No files uploaded yet.</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($submission->attachments as $attachment)
                        <li class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                            <div>
                                <div class="fw-semibold">{{ $attachment->original_name }}</div>
                                <div class="small text-muted">
                                    {{ number_format($attachment->size / 1024, 1) }} KB
                                    <span class="mx-2">•</span>
                                    <span class="badge bg-{{ $attachment->status->badgeClass() }}">{{ $attachment->status->value }}</span>
                                    @if($attachment->rejection_reason)
                                        <span class="ms-2 text-danger">{{ $attachment->rejection_reason }}</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('submissions.attachments.download', [$submission, $attachment]) }}" class="btn btn-sm btn-outline-primary">
                                Download
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @can('uploadAttachment', $submission)
                <div class="p-4 border-top">
                    @if($submission->attachments->count() < 3)
                        <form method="POST" action="{{ route('submissions.attachments.store', $submission) }}" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-md">
                                    <label class="form-label">Upload file <span class="text-muted small">(PDF, ZIP, PNG, JPG — max 10MB)</span></label>
                                    <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.zip,.png,.jpg,.jpeg">
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-auto">
                                    <button type="submit" class="btn btn-primary">Upload</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="text-muted">Maximum 3 files reached.</div>
                    @endif
                </div>
            @endcan
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="fw-semibold">Comments</div>
        </div>
        <div class="card-body p-4">
            @if($submission->comments->isEmpty())
                <p class="text-muted mb-0">No comments yet.</p>
            @else
                <div class="vstack gap-3">
                    @foreach($submission->comments as $comment)
                        <div class="p-3 rounded border bg-light">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="fw-semibold">{{ $comment->user->name }}</div>
                                <div class="small text-muted">{{ $comment->created_at->format('d.m.Y H:i') }}</div>
                            </div>
                            <div class="mt-2" style="white-space: pre-line;">{{ $comment->body }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            @can('addComment', $submission)
                <hr class="my-4">
                <form method="POST" action="{{ route('submissions.comments.store', $submission) }}" novalidate>
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Add comment</label>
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
</div>
@endsection
