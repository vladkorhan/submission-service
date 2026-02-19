@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Welcome back, {{ auth()->user()->name }}!</h2>
            <div class="text-muted">
                You are logged in as
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">{{ auth()->user()->role->value }}</span>
            </div>
        </div>
        <a href="{{ route('contests.index') }}" class="btn btn-outline-primary">Browse contests</a>
    </div>

    <div class="row g-3">
        @if(auth()->user()->isParticipant())
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-2">Browse Contests</h5>
                        <p class="card-text text-muted">View active contests and submit your work.</p>
                        <a href="{{ route('contests.index') }}" class="btn btn-primary">View Contests</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-2">My Submissions</h5>
                        <p class="card-text text-muted">Track the status of your submitted work.</p>
                        <a href="{{ route('submissions.index') }}" class="btn btn-primary">View Submissions</a>
                    </div>
                </div>
            </div>
        @endif

        @if(auth()->user()->isJury())
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-2">Review Submissions</h5>
                        <p class="card-text text-muted">Review and evaluate all submitted work.</p>
                        <a href="{{ route('submissions.index') }}" class="btn btn-primary">View All Submissions</a>
                    </div>
                </div>
            </div>
        @endif

        @if(auth()->user()->isAdmin())
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-2">Manage Contests</h5>
                        <p class="card-text text-muted">Create and manage competitions.</p>
                        <a href="{{ route('admin.contests.index') }}" class="btn btn-primary">Manage Contests</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-2">Manage Users</h5>
                        <p class="card-text text-muted">Manage user accounts and assign roles.</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Manage Users</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-2">All Submissions</h5>
                        <p class="card-text text-muted">View all submissions across all contests.</p>
                        <a href="{{ route('submissions.index') }}" class="btn btn-primary">View Submissions</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
