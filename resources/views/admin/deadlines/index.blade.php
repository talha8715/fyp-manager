@extends('layouts.app')

@section('title', 'Deadlines')
@section('header', 'Manage Deadlines')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Deadlines {{ $activeSemester ? '— ' . $activeSemester->name : '' }}</h5>
    <a href="{{ route('admin.deadlines.create') }}" class="btn btn-primary">Add Deadline</a>
</div>

@if($deadlines->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Type</th><th>Date</th><th>Semester</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($deadlines as $deadline)
                <tr class="{{ $deadline->date->isPast() ? 'table-secondary' : '' }}">
                    <td><strong>{{ $deadline->name }}</strong></td>
                    <td><span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $deadline->type)) }}</span></td>
                    <td>{{ $deadline->date->format('M d, Y') }}
                        @if($deadline->date->isPast()) <span class="text-danger small">(Past)</span> @endif
                        @if($deadline->date->isToday()) <span class="text-warning small">(Today)</span> @endif
                    </td>
                    <td>{{ $deadline->semester->name }}</td>
                    <td>
                        <a href="{{ route('admin.deadlines.edit', $deadline) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.deadlines.destroy', $deadline) }}" class="d-inline"
                              onsubmit="return confirm('Delete this deadline?')">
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
<div class="mt-3">{{ $deadlines->links() }}</div>
@else
<div class="alert alert-info">No deadlines found. <a href="{{ route('admin.deadlines.create') }}">Create one</a></div>
@endif
@endsection
