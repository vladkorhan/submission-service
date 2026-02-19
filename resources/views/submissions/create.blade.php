@extends('layouts.app')

@section('title', 'New Submission')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Create Submission</h2>
                    <div class="text-muted">Choose a contest and describe your work.</div>
                </div>
                <a href="{{ route('submissions.index') }}" class="btn btn-outline-secondary">← Back</a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('submissions.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="contest_id" class="form-label">Contest</label>
                            <select id="contest_id" name="contest_id" class="form-select form-select-lg @error('contest_id') is-invalid @enderror" required>
                                <option value="">Select a contest...</option>
                                @foreach($contests as $contest)
                                    <option value="{{ $contest->id }}" {{ old('contest_id', request('contest_id')) == $contest->id ? 'selected' : '' }}>
                                        {{ $contest->title }} (deadline: {{ $contest->deadline_at->format('d.m.Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('contest_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control form-control-lg @error('title') is-invalid @enderror"
                                value="{{ old('title') }}"
                                placeholder="e.g. My design concept"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="6"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Shortly describe what you are submitting..."
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                            <a href="{{ route('submissions.index') }}" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-lg">Create Submission</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
