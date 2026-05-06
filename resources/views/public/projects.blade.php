@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Approved Projects</h5>
        <p class="text-muted small mb-0">Browse all approved FYP projects</p>
    </div>
</div>

{{-- Search --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form class="d-flex gap-2" method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Search by title, domain, or team..." value="{{ request('search') }}">
            </div>
            <button class="btn btn-primary px-4"><i class="bi bi-search me-1"></i>Search</button>
            @if(request('search'))
            <a href="{{ route('public.projects') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            @endif
        </form>
    </div>
</div>

{{-- Projects Grid --}}
<div class="row g-3">
@forelse($projects as $project)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-semibold mb-0">{{ $project->title }}</h6>
                </div>
                <div class="mb-2">
                    <span class="badge bg-info bg-opacity-10 text-info">{{ $project->domain->name ?? 'N/A' }}</span>
                    @if($project->tools_technologies)
                    <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ Str::limit($project->tools_technologies, 30) }}</span>
                    @endif
                </div>
                <p class="text-muted small mb-3">{{ Str::limit($project->abstract, 150) }}</p>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-people text-muted"></i>
                    <small class="text-muted">{{ $project->team->name ?? 'N/A' }}</small>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-folder2-open fs-1 text-muted d-block mb-3"></i>
                <h6 class="text-muted">No projects found</h6>
                <p class="small text-muted mb-0">Try adjusting your search criteria.</p>
            </div>
        </div>
    </div>
@endforelse
</div>

<div class="mt-4">{{ $projects->withQueryString()->links() }}</div>
@endsection
