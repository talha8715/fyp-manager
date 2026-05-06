@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
{{-- Semester Banner --}}
@if($activeSemester)
<div class="alert alert-info d-flex align-items-center mb-4" style="background: linear-gradient(135deg, #dbeafe, #ede9fe); border: none; color: #1e40af;">
    <i class="bi bi-calendar-event fs-4 me-3"></i>
    <div>
        <strong>Active Semester:</strong> {{ $activeSemester->name }}
        <span class="text-muted ms-2">({{ $activeSemester->start_date->format('M d, Y') }} – {{ $activeSemester->end_date->format('M d, Y') }})</span>
    </div>
</div>
@else
<div class="alert alert-warning d-flex align-items-center mb-4">
    <i class="bi bi-exclamation-triangle fs-4 me-3"></i>
    <div>No active semester configured. <a href="{{ route('admin.semesters.create') }}" class="fw-semibold">Create one now</a></div>
</div>
@endif

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-value">{{ $totalUsers }}</div>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                Manage Users <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #059669, #10b981);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Active Teams</div>
                    <div class="stat-value">{{ $totalTeams }}</div>
                </div>
                <i class="bi bi-people-fill stat-icon"></i>
            </div>
            <a href="{{ route('admin.allocations.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                View Allocations <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #d97706, #f59e0b);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Proposals</div>
                    <div class="stat-value">{{ $totalProposals }}</div>
                    @if($pendingProposals > 0)
                    <span class="badge bg-danger mt-1">{{ $pendingProposals }} pending</span>
                    @endif
                </div>
                <i class="bi bi-file-earmark-text stat-icon"></i>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                View Reports <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #0891b2, #06b6d4);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Domains</div>
                    <div class="stat-value">{{ $totalDomains }}</div>
                </div>
                <i class="bi bi-diagram-3 stat-icon"></i>
            </div>
            <a href="{{ route('admin.domains.index') }}" class="text-white text-decoration-none small mt-2 d-inline-block">
                Manage Domains <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="card">
    <div class="card-header d-flex align-items-center">
        <i class="bi bi-lightning-fill text-warning me-2"></i> Quick Actions
    </div>
    <div class="card-body">
        <div class="row g-2">
            <div class="col-auto"><a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-person-plus me-1"></i>Add User</a></div>
            <div class="col-auto"><a href="{{ route('admin.announcements.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-megaphone me-1"></i>New Announcement</a></div>
            <div class="col-auto"><a href="{{ route('admin.milestones.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-flag me-1"></i>Add Milestone</a></div>
            <div class="col-auto"><a href="{{ route('admin.presentations.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-easel me-1"></i>Schedule Presentation</a></div>
        </div>
    </div>
</div>
@endsection
