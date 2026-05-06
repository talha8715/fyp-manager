@extends('layouts.app')

@section('title', 'Team Progress')
@section('header', 'Team Progress Tracking')

@section('content')
@if($teams->count())
<div class="row g-4">
    @foreach($teams as $team)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <strong>{{ $team->name }}</strong>
                <a href="{{ route('supervisor.progress.show', $team) }}" class="btn btn-sm btn-outline-primary">Details</a>
            </div>
            <div class="card-body">
                <p><strong>Proposal:</strong> {{ $team->proposal->title ?? 'None' }}</p>
                <p><strong>Members:</strong> {{ $team->acceptedMembers->pluck('user.name')->join(', ') }}</p>
                @php
                    $total = $team->milestones->count();
                    $completed = $team->milestones->where('status', 'completed')->count();
                @endphp
                @if($total > 0)
                <div class="progress mt-2" style="height: 20px;">
                    <div class="progress-bar bg-success" style="width: {{ round($completed / $total * 100) }}%">
                        {{ $completed }}/{{ $total }} Milestones
                    </div>
                </div>
                @else
                <small class="text-muted">No milestones tracked</small>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-3">{{ $teams->links() }}</div>
@else
<div class="card">
    <div class="card-body text-muted text-center">No teams assigned to you.</div>
</div>
@endif
@endsection
