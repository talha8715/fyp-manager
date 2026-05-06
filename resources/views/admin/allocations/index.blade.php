@extends('layouts.app')
@section('title', 'Allocations')
@section('header', 'Team & Supervisor Allocation')
@section('content')

@if($activeSemester)
<div class="alert alert-info mb-3">Active Semester: <strong>{{ $activeSemester->name }}</strong></div>
@else
<div class="alert alert-warning mb-3">No active semester found.</div>
@endif

@if($teams->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Team</th>
                    <th>Members</th>
                    <th>Proposal</th>
                    <th>Current Supervisor</th>
                    <th>Assign Supervisor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teams as $team)
                <tr>
                    <td><strong>{{ $team->name }}</strong></td>
                    <td>
                        @foreach($team->acceptedMembers as $m)
                            <span class="badge bg-{{ $m->role === 'leader' ? 'primary' : 'secondary' }} me-1">{{ $m->user->name }}</span>
                        @endforeach
                    </td>
                    <td>{{ $team->proposal->title ?? '—' }}</td>
                    <td>
                        @if($team->supervisor)
                            <span class="text-success">{{ $team->supervisor->name }}</span>
                        @else
                            <span class="text-muted">Not assigned</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.allocations.assign', $team) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <select name="supervisor_id" class="form-select form-select-sm" style="max-width:200px" required>
                                <option value="">-- Select --</option>
                                @foreach($supervisors as $sup)
                                <option value="{{ $sup->id }}" {{ $team->supervisor_id == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Assign</button>
                        </form>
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
    <div class="card-body text-muted text-center">No teams found for the active semester.</div>
</div>
@endif
@endsection
