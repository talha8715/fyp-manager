@extends('layouts.app')

@section('title', 'Presentations')

@section('content')
{{-- Upcoming --}}
@if($upcoming->isEmpty())
    <div class="card mb-4">
        <div class="card-body text-muted text-center">No upcoming presentations scheduled for you.</div>
    </div>
@else
    <div class="row g-4 mb-4">
        @foreach($upcoming as $pres)
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $pres->type)) }}</span>
                    <small class="text-muted">{{ $pres->semester->name ?? '' }}</small>
                </div>
                <div class="card-body">
                    <p><strong>Team:</strong> {{ $pres->team->name ?? 'N/A' }}</p>
                    <p><strong>Date & Time:</strong> {{ \Carbon\Carbon::parse($pres->scheduled_at)->format('M d, Y — h:i A') }}</p>
                    <p><strong>Venue / Link:</strong> {{ $pres->venue_or_link ?? 'TBA' }}</p>
                    @if($pres->panels->count())
                    <p class="mb-1"><strong>Panel:</strong></p>
                    <ul class="list-unstyled ms-3">
                        @foreach($pres->panels as $panel)
                        <li>{{ $panel->supervisor->name }} <span class="badge bg-secondary">{{ ucfirst($panel->role) }}</span></li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

{{-- Past --}}
@if($past->count())
<div class="card">
    <div class="card-header">Past Presentations</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Team</th><th>Type</th><th>Date & Time</th><th>Venue / Link</th><th>Panel</th></tr>
            </thead>
            <tbody>
                @foreach($past as $pres)
                <tr>
                    <td>{{ $pres->team->name ?? 'N/A' }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $pres->type)) }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($pres->scheduled_at)->format('M d, Y — h:i A') }}</td>
                    <td>{{ $pres->venue_or_link ?? 'TBA' }}</td>
                    <td>{{ $pres->panels->pluck('supervisor.name')->join(', ') ?: '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
