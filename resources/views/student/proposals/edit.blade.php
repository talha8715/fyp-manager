@extends('layouts.app')

@section('title', 'Edit Proposal')
@section('header', 'Edit Project Proposal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Edit Proposal — {{ $proposal->title }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('student.proposals.update') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Project Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $proposal->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="domain_id" class="form-label">Project Domain</label>
                        <select class="form-select @error('domain_id') is-invalid @enderror" id="domain_id" name="domain_id" required>
                            <option value="">-- Select Domain --</option>
                            @foreach($domains as $domain)
                            <option value="{{ $domain->id }}" {{ old('domain_id', $proposal->domain_id) == $domain->id ? 'selected' : '' }}>{{ $domain->name }}</option>
                            @endforeach
                        </select>
                        @error('domain_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="abstract" class="form-label">Abstract</label>
                        <textarea class="form-control @error('abstract') is-invalid @enderror"
                                  id="abstract" name="abstract" rows="6" required>{{ old('abstract', $proposal->abstract) }}</textarea>
                        @error('abstract')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tools_technologies" class="form-label">Tools & Technologies</label>
                        <input type="text" class="form-control @error('tools_technologies') is-invalid @enderror"
                               id="tools_technologies" name="tools_technologies"
                               value="{{ old('tools_technologies', $proposal->tools_technologies) }}">
                        @error('tools_technologies')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('student.proposals.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Proposal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
