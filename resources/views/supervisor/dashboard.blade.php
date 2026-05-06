@extends('layouts.app')

@section('title', 'Supervisor Dashboard')

@section('content')
{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">My Teams</div>
                    <div class="stat-value">{{ $totalTeams }}</div>
                </div>
                <i class="bi bi-people-fill stat-icon"></i>
            </div>
            <a href="{{ route('supervisor.progress.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                View Progress <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #d97706, #f59e0b);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Pending Reviews</div>
                    <div class="stat-value">{{ $pendingProposals }}</div>
                </div>
                <i class="bi bi-hourglass-split stat-icon"></i>
            </div>
            <a href="{{ route('supervisor.proposals.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                Review Now <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #059669, #10b981);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Approved Proposals</div>
                    <div class="stat-value">{{ $approvedProposals }}</div>
                </div>
                <i class="bi bi-check-circle stat-icon"></i>
            </div>
        </div>
    </div>
</div>

{{-- Teams Table --}}
@if($teams->count())
<div class="card mb-4">
    <div class="card-header d-flex align-items-center">
        <i class="bi bi-people text-primary me-2"></i> My Assigned Teams
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Team</th><th>Members</th><th>Proposal</th><th>Status</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
                @foreach($teams as $team)
                <tr>
                    <td>
                        <strong>{{ $team->name }}</strong>
                        <br><small class="text-muted">{{ $team->semester->name ?? '' }}</small>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($team->acceptedMembers->take(3) as $member)
                            <span class="badge bg-light text-dark border">{{ $member->user->name }}</span>
                            @endforeach
                            @if($team->acceptedMembers->count() > 3)
                            <span class="badge bg-light text-muted border">+{{ $team->acceptedMembers->count() - 3 }}</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $team->proposal->title ?? '—' }}</td>
                    <td>
                        @if($team->proposal)
                        <span class="badge bg-{{ $team->proposal->status === 'approved' ? 'success' : ($team->proposal->status === 'under_review' ? 'warning' : 'info') }} bg-opacity-10 text-{{ $team->proposal->status === 'approved' ? 'success' : ($team->proposal->status === 'under_review' ? 'warning' : 'info') }}">
                            {{ ucfirst(str_replace('_', ' ', $team->proposal->status)) }}
                        </span>
                        @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary">No proposal</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('supervisor.progress.show', $team) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Details
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Announcements --}}
@if($announcements->count())
<div class="card">
    <div class="card-header d-flex align-items-center">
        <i class="bi bi-megaphone text-danger me-2"></i> Recent Announcements
    </div>
    <div class="list-group list-group-flush">
        @foreach($announcements as $announcement)
        <div class="list-group-item py-3">
            <div class="d-flex justify-content-between align-items-start">
                <h6 class="mb-1">{{ $announcement->title }}</h6>
                <small class="text-muted text-nowrap ms-2">{{ $announcement->created_at->diffForHumans() }}</small>
            </div>
            <p class="mb-0 text-muted small">{{ Str::limit($announcement->body, 150) }}</p>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
