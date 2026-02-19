@extends('layouts.app')

@section('title', 'Edit Contest')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Edit Contest</h2>
                    <div class="text-muted">Update details for <span class="fw-semibold">{{ $contest->title }}</span>.</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.contests.index') }}" class="btn btn-outline-secondary">← Back</a>
                    <a href="{{ route('contests.show', $contest) }}" class="btn btn-outline-primary">View</a>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.contests.update', $contest) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control form-control-lg @error('title') is-invalid @enderror"
                                value="{{ old('title', $contest->title) }}"
                                placeholder="Contest title"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="6"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Describe the contest rules, requirements, and evaluation criteria..."
                                required
                            >{{ old('description', $contest->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-7">
                                <label for="deadline_at" class="form-label">Deadline</label>
                                <input
                                    type="datetime-local"
                                    id="deadline_at"
                                    name="deadline_at"
                                    class="form-control @error('deadline_at') is-invalid @enderror"
                                    value="{{ old('deadline_at', $contest->deadline_at->format('Y-m-d\TH:i')) }}"
                                    required
                                >
                                @error('deadline_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-5 d-flex align-items-end">
                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        class="form-check-input"
                                        {{ old('is_active', $contest->is_active) ? 'checked' : '' }}
                                    >
                                    <label for="is_active" class="form-check-label">Active</label>
                                    <div class="text-muted small">Visible to users</div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                            <a href="{{ route('admin.contests.index') }}" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-lg">Update Contest</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
