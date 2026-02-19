@extends('layouts.app')

@section('title', 'New Submission')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Create Submission</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('submissions.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="contest_id" class="form-label">Contest</label>
                        <select id="contest_id" name="contest_id" class="form-select @error('contest_id') is-invalid @enderror" required>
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
                        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Create Submission</button>
                        <a href="{{ route('submissions.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
