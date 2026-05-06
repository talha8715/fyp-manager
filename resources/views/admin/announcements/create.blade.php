@extends('layouts.app')

@section('title', 'Create Announcement')
@section('header', 'Create Announcement')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.announcements.store') }}">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror"
                       id="title" name="title" value="{{ old('title') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="body" class="form-label">Content</label>
                <textarea class="form-control @error('body') is-invalid @enderror"
                          id="body" name="body" rows="5" required>{{ old('body') }}</textarea>
                @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="audience" class="form-label">Target Audience</label>
                    <select class="form-select" id="audience" name="audience">
                        <option value="all" {{ old('audience') == 'all' ? 'selected' : '' }}>All</option>
                        <option value="students" {{ old('audience') == 'students' ? 'selected' : '' }}>Students</option>
                        <option value="supervisors" {{ old('audience') == 'supervisors' ? 'selected' : '' }}>Supervisors</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="is_published" name="is_published" value="1"
                               {{ old('is_published') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_published">Publish immediately</label>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>
</div>
@endsection
