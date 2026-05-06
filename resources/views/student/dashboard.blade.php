@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('header', 'Student Dashboard')

@section('content')
{{-- Quick Stats --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h6 class="card-title">My Team</h6>
                <p class="card-text display-6">{{ $team ? $team->name : '—' }}</p>
                <a href="{{ route('student.teams.index') }}" class="text-white">{{ $team ? 'View' : 'Create / Join' }} &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-{{ $proposal ? ($proposal->status === 'approved' ? 'success' : 'warning') : 'secondary' }}">
            <div class="card-body">
                <h6 class="card-title">Proposal</h6>
                <p class="card-text display-6">{{ $proposal ? ucfirst(str_replace('_', ' ', $proposal->status)) : 'None' }}</p>
                <a href="{{ route('student.proposals.index') }}" class="text-white">View &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info">
            <div class="card-body">
                <h6 class="card-title">Unread Messages</h6>
                <p class="card-text display-6">{{ $unreadMessages }}</p>
                <a href="{{ route('student.messages.index') }}" class="text-white">View &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-dark">
            <div class="card-body">
                <h6 class="card-title">Pending Invitations</h6>
                <p class="card-text display-6">{{ $pendingInvitations->count() }}</p>
                <a href="{{ route('student.teams.index') }}" class="text-white">View &rarr;</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Pending Invitations --}}
    @if($pendingInvitations->count())
    <div class="col-md-6">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">Team Invitations</div>
            <ul class="list-group list-group-flush">
                @foreach($pendingInvitations as $inv)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $inv->team->name }}</span>
                    <span>
                        <form action="{{ route('student.teams.accept', $inv) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Accept</button>
                        </form>
                        <form action="{{ route('student.teams.reject', $inv) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            <button class="btn btn-sm btn-danger">Reject</button>
                        </form>
                    </span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Team Members --}}
    @if($team)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Team Members — {{ $team->name }}</div>
            <ul class="list-group list-group-flush">
                @foreach($team->acceptedMembers as $m)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $m->user->name }}</span>
                    <span class="badge bg-{{ $m->role === 'leader' ? 'primary' : 'secondary' }}">{{ ucfirst($m->role) }}</span>
                </li>
                @endforeach
                @if($team->supervisor)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $team->supervisor->name }}</span>
                    <span class="badge bg-success">Supervisor</span>
                </li>
                @endif
            </ul>
        </div>
    </div>
    @endif

    {{-- Upcoming Milestones --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Upcoming Milestones</div>
            @if($upcomingMilestones->count())
            <ul class="list-group list-group-flush">
                @foreach($upcomingMilestones as $ms)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $ms->name }}</span>
                    <span class="text-muted">{{ \Carbon\Carbon::parse($ms->due_date)->format('M d, Y') }}</span>
                </li>
                @endforeach
            </ul>
            @else
            <div class="card-body text-muted">No upcoming milestones.</div>
            @endif
        </div>
    </div>

    {{-- Announcements --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Recent Announcements</div>
            @if($announcements->count())
            <ul class="list-group list-group-flush">
                @foreach($announcements as $a)
                <li class="list-group-item">
                    <strong>{{ $a->title }}</strong>
                    <br><small class="text-muted">{{ $a->created_at->diffForHumans() }}</small>
                </li>
                @endforeach
            </ul>
            @else
            <div class="card-body text-muted">No announcements.</div>
            @endif
        </div>
    </div>
</div>
@endsection
