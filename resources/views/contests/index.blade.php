@extends('layouts.app')

@section('title', 'Contests')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Contests</h2>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.contests.create') }}" class="btn btn-success">+ New Contest</a>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contests as $contest)
            <tr>
                <td>{{ $contest->title }}</td>
                <td>{{ $contest->deadline_at->format('d.m.Y H:i') }}</td>
                <td>
                    @if($contest->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('contests.show', $contest) }}" class="btn btn-sm btn-outline-primary">View</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.contests.edit', $contest) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="POST" action="{{ route('admin.contests.destroy', $contest) }}" class="d-inline" onsubmit="return confirm('Delete this contest?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">No contests found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $contests->links() }}
@endsection
