@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">My Team</div>
                    <div class="stat-value" style="font-size: 1.25rem;">{{ $team ? $team->name : '—' }}</div>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
            <a href="{{ route('student.teams.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                {{ $team ? 'View Team' : 'Create / Join' }} <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, {{ $proposal ? ($proposal->status === 'approved' ? '#059669, #10b981' : '#d97706, #f59e0b') : '#6b7280, #9ca3af' }});">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Proposal Status</div>
                    <div class="stat-value" style="font-size: 1.25rem;">{{ $proposal ? ucfirst(str_replace('_', ' ', $proposal->status)) : 'None' }}</div>
                </div>
                <i class="bi bi-file-earmark-text stat-icon"></i>
            </div>
            <a href="{{ route('student.proposals.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                View Proposal <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #0891b2, #06b6d4);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Unread Messages</div>
                    <div class="stat-value">{{ $unreadMessages }}</div>
                </div>
                <i class="bi bi-chat-dots stat-icon"></i>
            </div>
            <a href="{{ route('student.messages.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                Open Messages <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #7c3aed, #a855f7);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Pending Invitations</div>
                    <div class="stat-value">{{ $pendingInvitations->count() }}</div>
                </div>
                <i class="bi bi-envelope-paper stat-icon"></i>
            </div>
            <a href="{{ route('student.teams.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                View Invitations <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Pending Invitations --}}
    @if($pendingInvitations->count())
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-envelope-paper text-warning me-2"></i> Team Invitations
            </div>
            <div class="list-group list-group-flush">
                @foreach($pendingInvitations as $inv)
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div>
                        <strong>{{ $inv->team->name }}</strong>
                        <br><small class="text-muted">Invited as {{ ucfirst($inv->role) }}</small>
                    </div>
                    <div class="d-flex gap-1">
                        <form action="{{ route('student.teams.accept', $inv) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Accept</button>
                        </form>
                        <form action="{{ route('student.teams.reject', $inv) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Team Members --}}
    @if($team)
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-people text-primary me-2"></i> Team Members — {{ $team->name }}
            </div>
            <div class="list-group list-group-flush">
                @foreach($team->acceptedMembers as $m)
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:0.8rem;font-weight:600;">
                            {{ strtoupper(substr($m->user->name, 0, 2)) }}
                        </div>
                        <span>{{ $m->user->name }}</span>
                    </div>
                    <span class="badge bg-{{ $m->role === 'leader' ? 'primary' : 'secondary' }} bg-opacity-10 text-{{ $m->role === 'leader' ? 'primary' : 'secondary' }}">{{ ucfirst($m->role) }}</span>
                </div>
                @endforeach
                @if($team->supervisor)
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:0.8rem;font-weight:600;">
                            {{ strtoupper(substr($team->supervisor->name, 0, 2)) }}
                        </div>
                        <span>{{ $team->supervisor->name }}</span>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success">Supervisor</span>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Upcoming Milestones --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-flag text-info me-2"></i> Upcoming Milestones
            </div>
            @if($upcomingMilestones->count())
            <div class="list-group list-group-flush">
                @foreach($upcomingMilestones as $ms)
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div>
                        <strong>{{ $ms->name }}</strong>
                        @if($ms->description)
                        <br><small class="text-muted">{{ Str::limit($ms->description, 50) }}</small>
                        @endif
                    </div>
                    <span class="badge bg-info bg-opacity-10 text-info">{{ \Carbon\Carbon::parse($ms->due_date)->format('M d') }}</span>
                </div>
                @endforeach
            </div>
            @else
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-check-circle fs-3 d-block mb-2"></i>
                No upcoming milestones
            </div>
            @endif
        </div>
    </div>

    {{-- Announcements --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-megaphone text-danger me-2"></i> Recent Announcements
            </div>
            @if($announcements->count())
            <div class="list-group list-group-flush">
                @foreach($announcements as $a)
                <div class="list-group-item py-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $a->title }}</strong>
                        <small class="text-muted">{{ $a->created_at->diffForHumans() }}</small>
                    </div>
                    <small class="text-muted">{{ Str::limit($a->body, 80) }}</small>
                </div>
                @endforeach
            </div>
            @else
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-megaphone fs-3 d-block mb-2"></i>
                No announcements
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
