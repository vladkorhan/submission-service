@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Users</h2>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered</th>
                <th>Change Role</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="badge bg-secondary">{{ $user->role->value }}</span></td>
                <td>{{ $user->created_at->format('d.m.Y') }}</td>
                <td>
                    @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="d-flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="role" class="form-select form-select-sm" style="width: auto;">
                                <option value="participant" {{ $user->role->value === 'participant' ? 'selected' : '' }}>Participant</option>
                                <option value="jury" {{ $user->role->value === 'jury' ? 'selected' : '' }}>Jury</option>
                                <option value="admin" {{ $user->role->value === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                        </form>
                    @else
                        <span class="text-muted">You</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">No users found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $users->links() }}
@endsection
