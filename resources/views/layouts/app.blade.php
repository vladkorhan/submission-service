<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fa;
        }
        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid #e9ecef;
        }
        .navbar-custom .nav-link {
            font-weight: 500;
        }
        .navbar-custom .navbar-brand {
            font-weight: 600;
        }
        .app-container {
            padding-top: 30px;
            padding-bottom: 40px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-custom shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            {{ config('app.name') }}
        </a>

        @auth
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contests.index') }}">Contests</a>
                </li>

                @if(auth()->user()->isParticipant())
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('submissions.index') }}">My Submissions</a>
                </li>
                @endif

                @if(auth()->user()->isJury() || auth()->user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('submissions.index') }}">All Submissions</a>
                </li>
                @endif

                @if(auth()->user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.contests.index') }}">Manage Contests</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.users.index') }}">Manage Users</a>
                </li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-3">
                <div class="text-dark fw-semibold">
                    {{ auth()->user()->name }}
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle ms-1">
                        {{ auth()->user()->role->value }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-dark btn-sm">Logout</button>
                </form>
            </div>
        </div>
        @endauth
    </div>
</nav>

<div class="container app-container">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
