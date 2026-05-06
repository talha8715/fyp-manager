@extends('layouts.app')

@section('title', 'Edit Milestone')
@section('header', 'Edit Milestone')

@section('content')
<div class="card mx-auto" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.milestones.update', $milestone) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label for="semester_id" class="form-label">Semester</label>
                <select class="form-select @error('semester_id') is-invalid @enderror" id="semester_id" name="semester_id" required>
                    @foreach($semesters as $sem)
                    <option value="{{ $sem->id }}" {{ old('semester_id', $milestone->semester_id) == $sem->id ? 'selected' : '' }}>
                        {{ $sem->name }} {{ $sem->is_active ? '(Active)' : '' }}
                    </option>
                    @endforeach
                </select>
                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $milestone->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $milestone->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="due_date" class="form-label">Due Date</label>
                <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', $milestone->due_date->format('Y-m-d')) }}" required>
                @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="phase" class="form-label">Phase</label>
                <select class="form-select @error('phase') is-invalid @enderror" id="phase" name="phase" required>
                    @foreach(['proposal', 'development', 'testing', 'deployment', 'final'] as $phase)
                    <option value="{{ $phase }}" {{ old('phase', $milestone->phase) === $phase ? 'selected' : '' }}>{{ ucfirst($phase) }}</option>
                    @endforeach
                </select>
                @error('phase') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Milestone</button>
            <a href="{{ route('admin.milestones.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
