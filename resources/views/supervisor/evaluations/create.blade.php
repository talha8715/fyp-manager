@extends('layouts.app')

@section('title', 'Add Evaluation')
@section('header', 'Add Evaluation')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('supervisor.evaluations.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="team_id" class="form-label">Team</label>
                        <select class="form-select @error('team_id') is-invalid @enderror" id="team_id" name="team_id" required>
                            <option value="">-- Select Team --</option>
                            @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
                                {{ $team->name }} {{ $team->proposal ? '— ' . $team->proposal->title : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('team_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Evaluation Type</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">-- Select --</option>
                            <option value="proposal_defense" {{ old('type') === 'proposal_defense' ? 'selected' : '' }}>Proposal Defense</option>
                            <option value="progress_review" {{ old('type') === 'progress_review' ? 'selected' : '' }}>Progress Review</option>
                            <option value="final_defense" {{ old('type') === 'final_defense' ? 'selected' : '' }}>Final Defense</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="marks" class="form-label">Marks Obtained</label>
                            <input type="number" step="0.01" class="form-control @error('marks') is-invalid @enderror"
                                   id="marks" name="marks" value="{{ old('marks') }}" required>
                            @error('marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col">
                            <label for="total_marks" class="form-label">Total Marks</label>
                            <input type="number" step="0.01" class="form-control @error('total_marks') is-invalid @enderror"
                                   id="total_marks" name="total_marks" value="{{ old('total_marks') }}" required>
                            @error('total_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="comments" class="form-label">Comments</label>
                        <textarea class="form-control" id="comments" name="comments" rows="3">{{ old('comments') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('supervisor.evaluations.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Evaluation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
