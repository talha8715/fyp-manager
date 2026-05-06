@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header', 'Admin Dashboard')

@section('content')
@if($activeSemester)
<div class="alert alert-info">Active Semester: <strong>{{ $activeSemester->name }}</strong> ({{ $activeSemester->start_date->format('M d, Y') }} – {{ $activeSemester->end_date->format('M d, Y') }})</div>
@else
<div class="alert alert-warning">No active semester configured. <a href="{{ route('admin.semesters.create') }}">Create one</a></div>
@endif

<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">Users</h5>
                <p class="card-text display-6">{{ $totalUsers }}</p>
                <a href="{{ route('admin.users.index') }}" class="text-white">Manage &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">Teams</h5>
                <p class="card-text display-6">{{ $totalTeams }}</p>
                <a href="{{ route('admin.allocations.index') }}" class="text-white">Manage &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h5 class="card-title">Proposals</h5>
                <p class="card-text display-6">{{ $totalProposals }}</p>
                @if($pendingProposals > 0)
                <span class="badge bg-danger">{{ $pendingProposals }} pending</span>
                @endif
                <a href="{{ route('admin.reports.index') }}" class="text-white d-block mt-1">Reports &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info">
            <div class="card-body">
                <h5 class="card-title">Domains</h5>
                <p class="card-text display-6">{{ $totalDomains }}</p>
                <a href="{{ route('admin.domains.index') }}" class="text-white">Manage &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
