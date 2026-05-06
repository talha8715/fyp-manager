@extends('layouts.app')

@section('title', 'Milestones')
@section('header', 'Manage Milestones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Milestones {{ $activeSemester ? '— ' . $activeSemester->name : '' }}</h5>
    <a href="{{ route('admin.milestones.create') }}" class="btn btn-primary">Add Milestone</a>
</div>

@if($milestones->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Phase</th><th>Due Date</th><th>Semester</th><th>Description</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($milestones as $milestone)
                <tr>
                    <td><strong>{{ $milestone->name }}</strong></td>
                    <td><span class="badge bg-info">{{ ucfirst($milestone->phase) }}</span></td>
                    <td>{{ $milestone->due_date->format('M d, Y') }}</td>
                    <td>{{ $milestone->semester->name }}</td>
                    <td>{{ Str::limit($milestone->description, 50) }}</td>
                    <td>
                        <a href="{{ route('admin.milestones.edit', $milestone) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.milestones.destroy', $milestone) }}" class="d-inline"
                              onsubmit="return confirm('Delete this milestone?')">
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
<div class="mt-3">{{ $milestones->links() }}</div>
@else
<div class="alert alert-info">No milestones found. <a href="{{ route('admin.milestones.create') }}">Create one</a></div>
@endif
@endsection
