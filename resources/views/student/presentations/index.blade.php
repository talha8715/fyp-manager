@extends('layouts.app')

@section('title', 'Presentations')
@section('header', 'Scheduled Presentations')

@section('content')
@if(!$team)
    <div class="card">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">Join a team to view presentations.</h5>
        </div>
    </div>
@elseif($presentations->isEmpty())
    <div class="card">
        <div class="card-body text-muted text-center">No presentations scheduled for your team.</div>
    </div>
@else
    <div class="row g-4">
        @foreach($presentations as $pres)
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $pres->type)) }}</span>
                    <small class="text-muted">{{ $pres->semester->name ?? '' }}</small>
                </div>
                <div class="card-body">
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
@endsection
