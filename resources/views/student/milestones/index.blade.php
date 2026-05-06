@extends('layouts.app')

@section('title', 'Milestones')
@section('header', 'Project Milestones')

@section('content')
@if(!$team)
    <div class="card">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">Join a team to track milestones.</h5>
        </div>
    </div>
@elseif($milestones->isEmpty())
    <div class="card">
        <div class="card-body text-muted text-center">No milestones defined for the active semester.</div>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Milestone</th><th>Phase</th><th>Due Date</th><th>Status</th><th>Completed</th><th>Remarks</th></tr>
                </thead>
                <tbody>
                    @foreach($milestones as $ms)
                    @php
                        $ts = $ms->teamStatus;
                        $status = $ts ? $ts->status : 'pending';
                        $badgeClass = match($status) {
                            'completed' => 'success',
                            'in_progress' => 'primary',
                            'overdue' => 'danger',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $ms->name }}</strong><br><small class="text-muted">{{ $ms->description }}</small></td>
                        <td>{{ ucfirst($ms->phase) }}</td>
                        <td>{{ \Carbon\Carbon::parse($ms->due_date)->format('M d, Y') }}</td>
                        <td><span class="badge bg-{{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span></td>
                        <td>{{ $ts && $ts->completed_at ? \Carbon\Carbon::parse($ts->completed_at)->format('M d, Y') : '—' }}</td>
                        <td>{{ $ts->remarks ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
