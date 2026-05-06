@extends('layouts.app')

@section('title', 'Presentations')
@section('header', 'Manage Presentations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Presentations {{ $activeSemester ? '— ' . $activeSemester->name : '' }}</h5>
    <a href="{{ route('admin.presentations.create') }}" class="btn btn-primary">Schedule Presentation</a>
</div>

@if($presentations->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Team</th><th>Type</th><th>Date & Time</th><th>Venue / Link</th><th>Panel</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($presentations as $pres)
                <tr>
                    <td><strong>{{ $pres->team->name }}</strong></td>
                    <td><span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $pres->type)) }}</span></td>
                    <td>{{ $pres->scheduled_at->format('M d, Y h:i A') }}</td>
                    <td>{{ $pres->venue_or_link ?? '—' }}</td>
                    <td>
                        @foreach($pres->panels as $panel)
                        <span class="badge bg-secondary">{{ $panel->supervisor->name }}</span>
                        @endforeach
                        @if($pres->panels->isEmpty()) <span class="text-muted">None</span> @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.presentations.edit', $pres) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.presentations.destroy', $pres) }}" class="d-inline"
                              onsubmit="return confirm('Delete this presentation?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $presentations->links() }}</div>
@else
<div class="alert alert-info">No presentations scheduled. <a href="{{ route('admin.presentations.create') }}">Schedule one</a></div>
@endif
@endsection
