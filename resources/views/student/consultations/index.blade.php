@extends('layouts.app')

@section('title', 'Consultation Slots')

@section('content')
@if(!$team)
    <div class="card">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">Join a team to view consultation slots.</h5>
        </div>
    </div>
@elseif(!$team->supervisor_id)
    <div class="card">
        <div class="card-body text-muted text-center">Your team doesn't have a supervisor assigned yet.</div>
    </div>
@elseif($slots->isEmpty())
    <div class="card">
        <div class="card-body text-muted text-center">Your supervisor hasn't made any consultation slots available yet.</div>
    </div>
@else
    <div class="card">
        <div class="card-header">{{ $team->supervisor->name }}'s Available Slots</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Day</th><th>Time</th></tr>
                </thead>
                <tbody>
                    @foreach($slots as $slot)
                    <tr>
                        <td>{{ $slot->day_of_week }}</td>
                        <td>{{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
