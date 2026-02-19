@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Manage Users</h2>
            <div class="text-muted small">View users and update their roles.</div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered</th>
                            <th class="text-end pe-4">Change Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                </td>
                                <td>
                                    <div class="text-muted">{{ $user->email }}</div>
                                </td>
                                <td>
                                    @php($role = $user->role->value)
                                    <span class="badge rounded-pill 
                                        @if($role === 'admin') bg-danger
                                        @elseif($role === 'jury') bg-warning text-dark
                                        @else bg-secondary
                                        @endif
                                    ">
                                        {{ $role }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $user->created_at->format('d.m.Y') }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-select form-select-sm" style="width: 160px;">
                                                <option value="participant" {{ $user->role->value === 'participant' ? 'selected' : '' }}>Participant</option>
                                                <option value="jury" {{ $user->role->value === 'jury' ? 'selected' : '' }}>Jury</option>
                                                <option value="admin" {{ $user->role->value === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                        </form>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">You</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 pt-3 pb-4">
            <div class="d-flex justify-content-center">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
