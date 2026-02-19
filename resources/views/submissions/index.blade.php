@extends('layouts.app')

@section('title', 'Submissions')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">
                @if(auth()->user()->isParticipant())
                    My Submissions
                @else
                    All Submissions
                @endif
            </h2>
            <div class="text-muted">
                @if(auth()->user()->isParticipant())
                    Track and manage your contest entries.
                @else
                    Overview of all participant submissions.
                @endif
            </div>
        </div>

        @if(auth()->user()->isParticipant())
            <a href="{{ route('submissions.create') }}" class="btn btn-primary">
                + New Submission
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Title</th>
                            <th>Contest</th>
                            @if(!auth()->user()->isParticipant())
                                <th>Participant</th>
                            @endif
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $submission)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $submission->title }}</td>
                                <td>{{ $submission->contest->title }}</td>
                                @if(!auth()->user()->isParticipant())
                                    <td>{{ $submission->user->name }}</td>
                                @endif
                                <td>
                                    <span class="badge rounded-pill bg-{{ $submission->status->badgeClass() }}">
                                        {{ $submission->status->label() }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $submission->created_at->format('d.m.Y') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    No submissions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 pt-3 pb-4">
            <div class="d-flex justify-content-center">
                {{ $submissions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
