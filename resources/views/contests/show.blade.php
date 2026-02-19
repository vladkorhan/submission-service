@extends('layouts.app')

@section('title', $contest->title)

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">{{ $contest->title }}</h2>
            <div class="text-muted">
                Deadline:
                <span class="fw-semibold">{{ $contest->deadline_at->format('d.m.Y H:i') }}</span>
            </div>
            <div class="mt-2">
                @if($contest->is_active)
                    <span class="badge rounded-pill bg-success">Active</span>
                @else
                    <span class="badge rounded-pill bg-secondary">Inactive</span>
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if(auth()->user()->isParticipant() && $contest->is_active)
                <a href="{{ route('submissions.create', ['contest_id' => $contest->id]) }}" class="btn btn-primary">
                    Submit Work
                </a>
            @endif
            <a href="{{ route('contests.index') }}" class="btn btn-outline-secondary">
                ← Back
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h5 class="mb-3">Contest Description</h5>
            <p class="mb-0 text-muted" style="white-space: pre-line;">
                {{ $contest->description }}
            </p>
        </div>
    </div>
</div>
@endsection
