@extends('layouts.app')

@section('title', 'Projects')
@section('header', 'Approved Projects')

@section('content')
<form class="d-flex gap-2 mb-3" method="GET">
    <input type="text" name="search" class="form-control" placeholder="Search projects..." value="{{ request('search') }}">
    <button class="btn btn-primary">Search</button>
</form>

@forelse($projects as $project)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $project->title }}</h5>
            <span class="badge bg-info mb-2">{{ $project->domain->name ?? 'N/A' }}</span>
            <p class="card-text">{{ Str::limit($project->abstract, 200) }}</p>
            <small class="text-muted">Team: {{ $project->team->name ?? 'N/A' }}</small>
        </div>
    </div>
@empty
    <div class="alert alert-info">No projects found.</div>
@endforelse

{{ $projects->withQueryString()->links() }}
@endsection
