@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <h2>Add Course</h2>

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Course Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required>{{ old('description') }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Duration (weeks)</label>
            <input type="number" name="duration" class="form-control" value="{{ old('duration') }}" required>
            @error('duration')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Fee</label>
            <input type="number" step="0.01" name="fee" class="form-control" value="{{ old('fee') }}" required>
            @error('fee')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Difficulty</label>
            <select name="difficulty" class="form-select" required>
                <option value="">Select difficulty</option>
                <option value="Easy">Easy</option>
                <option value="Medium">Medium</option>
                <option value="Hard">Hard</option>
            </select>
            @error('difficulty')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" value="1" class="form-check-input">
            <label class="form-check-label">Active</label>
        </div>

        <button type="submit" class="btn btn-primary">Add Course</button>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection