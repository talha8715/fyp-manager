@extends('layouts.app')

@section('title', 'Consultation Slots')
@section('header', 'Consultation Slots')

@section('content')
<div class="row g-4">
    {{-- Add Slot --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Add Slot</div>
            <div class="card-body">
                <form method="POST" action="{{ route('supervisor.consultations.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Day</label>
                        <select class="form-select @error('day_of_week') is-invalid @enderror" name="day_of_week" required>
                            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                            <option value="{{ $day }}">{{ $day }}</option>
                            @endforeach
                        </select>
                        @error('day_of_week')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Start Time</label>
                        <input type="time" class="form-control @error('start_time') is-invalid @enderror" name="start_time" required>
                        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Time</label>
                        <input type="time" class="form-control @error('end_time') is-invalid @enderror" name="end_time" required>
                        @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add Slot</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Slots List --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">My Slots</div>
            @if($slots->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Day</th><th>Time</th><th>Available</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach($slots as $slot)
                        <tr>
                            <td>{{ $slot->day_of_week }}</td>
                            <td>{{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}</td>
                            <td>
                                <form action="{{ route('supervisor.consultations.toggle', $slot) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-{{ $slot->is_available ? 'success' : 'secondary' }}">
                                        {{ $slot->is_available ? 'Yes' : 'No' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('supervisor.consultations.destroy', $slot) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this slot?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body text-muted text-center">No consultation slots defined.</div>
            @endif
        </div>
    </div>
</div>
@endsection
