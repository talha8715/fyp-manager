@extends('layouts.app')

@section('title', 'Schedule Presentation')
@section('header', 'Schedule Presentation')

@section('content')
<div class="card mx-auto" style="max-width:700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.presentations.store') }}">
            @csrf
            <div class="mb-3">
                <label for="semester_id" class="form-label">Semester</label>
                <select class="form-select @error('semester_id') is-invalid @enderror" id="semester_id" name="semester_id" required>
                    <option value="">Select Semester</option>
                    @foreach($semesters as $sem)
                    <option value="{{ $sem->id }}" {{ old('semester_id', $activeSemester?->id) == $sem->id ? 'selected' : '' }}>
                        {{ $sem->name }} {{ $sem->is_active ? '(Active)' : '' }}
                    </option>
                    @endforeach
                </select>
                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="team_id" class="form-label">Team</label>
                <select class="form-select @error('team_id') is-invalid @enderror" id="team_id" name="team_id" required>
                    <option value="">Select Team</option>
                    @foreach($teams as $team)
                    <option value="{{ $team->id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
                        {{ $team->name }} {{ $team->proposal ? '— ' . $team->proposal->title : '' }}
                    </option>
                    @endforeach
                </select>
                @error('team_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                    <option value="">Select Type</option>
                    @foreach(['proposal_defense', 'progress_review', 'final_defense'] as $type)
                    <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="scheduled_at" class="form-label">Date & Time</label>
                <input type="datetime-local" class="form-control @error('scheduled_at') is-invalid @enderror"
                       id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at') }}" required>
                @error('scheduled_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="venue_or_link" class="form-label">Venue / Link</label>
                <input type="text" class="form-control @error('venue_or_link') is-invalid @enderror"
                       id="venue_or_link" name="venue_or_link" value="{{ old('venue_or_link') }}" placeholder="Room 301 or https://meet.google.com/...">
                @error('venue_or_link') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Panel Members</label>
                @foreach($supervisors as $sup)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="panel_members[]" value="{{ $sup->id }}"
                           id="panel_{{ $sup->id }}" {{ in_array($sup->id, old('panel_members', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="panel_{{ $sup->id }}">{{ $sup->name }} ({{ $sup->email }})</label>
                </div>
                @endforeach
                @error('panel_members') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Schedule Presentation</button>
            <a href="{{ route('admin.presentations.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
