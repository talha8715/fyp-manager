@extends('layouts.app')
@section('title', 'Archives')
@section('header', 'Project Archives')
@section('content')

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.archives.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Semester</label>
                <select name="semester_id" class="form-select">
                    <option value="">-- All Past Semesters --</option>
                    @foreach($semesters as $sem)
                    <option value="{{ $sem->id }}" {{ ($selectedSemester && $selectedSemester->id == $sem->id) ? 'selected' : '' }}>
                        {{ $sem->name }} {{ $sem->is_active ? '(Active)' : '' }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Team or project name..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

@if($selectedSemester)
<div class="alert alert-secondary">
    Showing projects from: <strong>{{ $selectedSemester->name }}</strong>
    ({{ \Carbon\Carbon::parse($selectedSemester->start_date)->format('M d, Y') }} — {{ \Carbon\Carbon::parse($selectedSemester->end_date)->format('M d, Y') }})
</div>
@endif

@if($teams instanceof \Illuminate\Pagination\AbstractPaginator && $teams->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Team</th><th>Project Title</th><th>Domain</th><th>Supervisor</th><th>Members</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($teams as $team)
                <tr>
                    <td><strong>{{ $team->name }}</strong></td>
                    <td>{{ $team->proposal->title ?? '—' }}</td>
                    <td>{{ $team->proposal->domain->name ?? '—' }}</td>
                    <td>{{ $team->supervisor->name ?? '—' }}</td>
                    <td>
                        @foreach($team->acceptedMembers as $m)
                            <span class="badge bg-secondary me-1">{{ $m->user->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @if($team->proposal)
                        <span class="badge bg-{{ $team->proposal->status === 'approved' ? 'success' : 'secondary' }}">
                            {{ ucfirst(str_replace('_', ' ', $team->proposal->status)) }}
                        </span>
                        @else
                        <span class="badge bg-secondary">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-body">{{ $teams->links() }}</div>
</div>
@else
<div class="card">
    <div class="card-body text-muted text-center">
        {{ $selectedSemester ? 'No projects found.' : 'Select a semester to view archived projects.' }}
    </div>
</div>
@endif
@endsection
