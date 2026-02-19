@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Welcome, {{ auth()->user()->name }}!</h2>
        <p class="text-muted">You are logged in as <span class="badge bg-secondary">{{ auth()->user()->role->value }}</span></p>
    </div>
</div>

<div class="row mt-3">
    @if(auth()->user()->isParticipant())
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Browse Contests</h5>
                <p class="card-text">View active contests and submit your work.</p>
                <a href="{{ route('contests.index') }}" class="btn btn-primary">View Contests</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">My Submissions</h5>
                <p class="card-text">Track the status of your submitted work.</p>
                <a href="{{ route('submissions.index') }}" class="btn btn-primary">View Submissions</a>
            </div>
        </div>
    </div>
    @endif

    @if(auth()->user()->isJury())
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Review Submissions</h5>
                <p class="card-text">Review and evaluate all submitted work.</p>
                <a href="{{ route('submissions.index') }}" class="btn btn-primary">View All Submissions</a>
            </div>
        </div>
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Manage Contests</h5>
                <p class="card-text">Create and manage competition contests.</p>
                <a href="{{ route('admin.contests.index') }}" class="btn btn-primary">Manage Contests</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Manage Users</h5>
                <p class="card-text">Manage user accounts and assign roles.</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Manage Users</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">All Submissions</h5>
                <p class="card-text">View all submissions across all contests.</p>
                <a href="{{ route('submissions.index') }}" class="btn btn-primary">View Submissions</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
