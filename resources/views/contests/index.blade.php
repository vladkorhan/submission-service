@extends('layouts.app')

@section('title', 'Contests')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Contests</h2>
            <div class="text-muted">Browse and manage available contests.</div>
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.contests.create') }}" class="btn btn-primary">
                + New Contest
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
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contests as $contest)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $contest->title }}</div>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $contest->deadline_at->format('d.m.Y H:i') }}</span>
                                </td>
                                <td>
                                    @if($contest->is_active)
                                        <span class="badge rounded-pill bg-success">Active</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2 justify-content-end">
                                        <a href="{{ route('contests.show', $contest) }}" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('admin.contests.edit', $contest) }}" class="btn btn-sm btn-outline-secondary">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.contests.destroy', $contest) }}" class="d-inline" onsubmit="return confirm('Delete this contest?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    No contests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 pt-3 pb-4">
            <div class="d-flex justify-content-center">
                {{ $contests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
