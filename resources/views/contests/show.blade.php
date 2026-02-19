@extends('layouts.app')

@section('title', $contest->title)

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h2>{{ $contest->title }}</h2>
        <p class="text-muted mb-1">Deadline: <strong>{{ $contest->deadline_at->format('d.m.Y H:i') }}</strong></p>
        @if($contest->is_active)
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-secondary">Inactive</span>
        @endif
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isParticipant() && $contest->is_active)
            <a href="{{ route('submissions.create', ['contest_id' => $contest->id]) }}" class="btn btn-success">Submit Work</a>
        @endif
        <a href="{{ route('contests.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <p>{{ $contest->description }}</p>
    </div>
</div>
@endsection
