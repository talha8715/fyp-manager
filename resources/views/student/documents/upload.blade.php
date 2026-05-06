@extends('layouts.app')

@section('title', 'Upload Document')
@section('header', 'Upload Document')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Upload for <strong>{{ $team->name }}</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('student.documents.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="type" class="form-label">Document Type</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">-- Select Type --</option>
                            <option value="proposal_doc" {{ old('type') === 'proposal_doc' ? 'selected' : '' }}>Proposal Document</option>
                            <option value="srs" {{ old('type') === 'srs' ? 'selected' : '' }}>SRS</option>
                            <option value="design" {{ old('type') === 'design' ? 'selected' : '' }}>Design Document</option>
                            <option value="progress_report" {{ old('type') === 'progress_report' ? 'selected' : '' }}>Progress Report</option>
                            <option value="final_report" {{ old('type') === 'final_report' ? 'selected' : '' }}>Final Report</option>
                            <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">File <small class="text-muted">(PDF, DOC, DOCX — max 10MB)</small></label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror"
                               id="file" name="file" accept=".pdf,.doc,.docx" required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('student.documents.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
