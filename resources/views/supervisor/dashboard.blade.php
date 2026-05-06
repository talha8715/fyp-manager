@extends('layouts.app')

@section('title', 'Supervisor Dashboard')
@section('header', 'Supervisor Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h6 class="card-title">My Teams</h6>
                <p class="card-text display-6">{{ $totalTeams }}</p>
                <a href="{{ route('supervisor.progress.index') }}" class="text-white">View &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h6 class="card-title">Pending Reviews</h6>
                <p class="card-text display-6">{{ $pendingProposals }}</p>
                <a href="{{ route('supervisor.proposals.index') }}" class="text-white">Review &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-success">
            <div class="card-body">
                <h6 class="card-title">Approved Proposals</h6>
                <p class="card-text display-6">{{ $approvedProposals }}</p>
            </div>
        </div>
    </div>
</div>

@if($teams->count())
<div class="card">
    <div class="card-header">My Assigned Teams</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Team</th><th>Members</th><th>Proposal</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($teams as $team)
                <tr>
                    <td><strong>{{ $team->name }}</strong></td>
                    <td>{{ $team->acceptedMembers->pluck('user.name')->join(', ') }}</td>
                    <td>{{ $team->proposal->title ?? 'No proposal' }}</td>
                    <td>
                        @if($team->proposal)
                        <span class="badge bg-{{ $team->proposal->status === 'approved' ? 'success' : ($team->proposal->status === 'submitted' ? 'info' : 'secondary') }}">
                            {{ ucfirst(str_replace('_', ' ', $team->proposal->status)) }}
                        </span>
                        @else
                        <span class="badge bg-secondary">—</span>
                        @endif
                    </td>
                    <td><a href="{{ route('supervisor.progress.show', $team) }}" class="btn btn-sm btn-outline-primary">Details</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@if($announcements->count())
<div class="card mt-4">
    <div class="card-header">Recent Announcements</div>
    <div class="list-group list-group-flush">
        @foreach($announcements as $announcement)
        <div class="list-group-item">
            <div class="d-flex justify-content-between">
                <h6 class="mb-1">{{ $announcement->title }}</h6>
                <small class="text-muted">{{ $announcement->created_at->diffForHumans() }}</small>
            </div>
            <p class="mb-0 text-muted">{{ Str::limit($announcement->body, 150) }}</p>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
