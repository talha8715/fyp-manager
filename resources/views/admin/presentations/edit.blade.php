@extends('layouts.app')

@section('title', 'Edit Presentation')
@section('header', 'Edit Presentation')

@section('content')
<div class="card mx-auto" style="max-width:700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.presentations.update', $presentation) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label for="semester_id" class="form-label">Semester</label>
                <select class="form-select @error('semester_id') is-invalid @enderror" id="semester_id" name="semester_id" required>
                    @foreach($semesters as $sem)
                    <option value="{{ $sem->id }}" {{ old('semester_id', $presentation->semester_id) == $sem->id ? 'selected' : '' }}>
                        {{ $sem->name }} {{ $sem->is_active ? '(Active)' : '' }}
                    </option>
                    @endforeach
                </select>
                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="team_id" class="form-label">Team</label>
                <select class="form-select @error('team_id') is-invalid @enderror" id="team_id" name="team_id" required>
                    @foreach($teams as $team)
                    <option value="{{ $team->id }}" {{ old('team_id', $presentation->team_id) == $team->id ? 'selected' : '' }}>
                        {{ $team->name }} {{ $team->proposal ? '— ' . $team->proposal->title : '' }}
                    </option>
                    @endforeach
                </select>
                @error('team_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                    @foreach(['proposal_defense', 'progress_review', 'final_defense'] as $type)
                    <option value="{{ $type }}" {{ old('type', $presentation->type) === $type ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="scheduled_at" class="form-label">Date & Time</label>
                <input type="datetime-local" class="form-control @error('scheduled_at') is-invalid @enderror"
                       id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at', $presentation->scheduled_at->format('Y-m-d\TH:i')) }}" required>
                @error('scheduled_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="venue_or_link" class="form-label">Venue / Link</label>
                <input type="text" class="form-control @error('venue_or_link') is-invalid @enderror"
                       id="venue_or_link" name="venue_or_link" value="{{ old('venue_or_link', $presentation->venue_or_link) }}">
                @error('venue_or_link') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Panel Members</label>
                @php $currentPanelIds = old('panel_members', $presentation->panels->pluck('supervisor_id')->toArray()); @endphp
                @foreach($supervisors as $sup)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="panel_members[]" value="{{ $sup->id }}"
                           id="panel_{{ $sup->id }}" {{ in_array($sup->id, $currentPanelIds) ? 'checked' : '' }}>
                    <label class="form-check-label" for="panel_{{ $sup->id }}">{{ $sup->name }} ({{ $sup->email }})</label>
                </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary">Update Presentation</button>
            <a href="{{ route('admin.presentations.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
