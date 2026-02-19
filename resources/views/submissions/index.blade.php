@extends('layouts.app')

@section('title', 'Submissions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        @if(auth()->user()->isParticipant())
            My Submissions
        @else
            All Submissions
        @endif
    </h2>
    @if(auth()->user()->isParticipant())
        <a href="{{ route('submissions.create') }}" class="btn btn-success">+ New Submission</a>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Contest</th>
                @if(!auth()->user()->isParticipant())
                <th>Participant</th>
                @endif
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($submissions as $submission)
            <tr>
                <td>{{ $submission->title }}</td>
                <td>{{ $submission->contest->title }}</td>
                @if(!auth()->user()->isParticipant())
                <td>{{ $submission->user->name }}</td>
                @endif
                <td>
                    <span class="badge bg-{{ $submission->status->badgeClass() }}">{{ $submission->status->label() }}</span>
                </td>
                <td>{{ $submission->created_at->format('d.m.Y') }}</td>
                <td>
                    <a href="{{ route('submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No submissions found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $submissions->links() }}
@endsection
