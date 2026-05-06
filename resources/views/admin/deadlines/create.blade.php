@extends('layouts.app')

@section('title', 'Create Deadline')
@section('header', 'Create Deadline')

@section('content')
<div class="card mx-auto" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.deadlines.store') }}">
            @csrf
            <div class="mb-3">
                <label for="semester_id" class="form-label">Semester</label>
                <select class="form-select @error('semester_id') is-invalid @enderror" id="semester_id" name="semester_id" required>
                    <option value="">Select Semester</option>
                    @foreach($semesters as $sem)
                    <option value="{{ $sem->id }}" {{ old('semester_id') == $sem->id ? 'selected' : '' }}>
                        {{ $sem->name }} {{ $sem->is_active ? '(Active)' : '' }}
                    </option>
                    @endforeach
                </select>
                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                    <option value="">Select Type</option>
                    @foreach(['proposal_submission', 'document_upload', 'presentation', 'milestone', 'other'] as $type)
                    <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date') }}" required>
                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Create Deadline</button>
            <a href="{{ route('admin.deadlines.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
