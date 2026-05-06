@extends('layouts.app')

@section('title', 'Semesters')
@section('header', 'Manage Semesters')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.semesters.create') }}" class="btn btn-primary btn-sm">+ New Semester</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Teams</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($semesters as $semester)
                <tr>
                    <td>{{ $semester->name }}</td>
                    <td>{{ $semester->start_date->format('M d, Y') }}</td>
                    <td>{{ $semester->end_date->format('M d, Y') }}</td>
                    <td><span class="badge bg-info">{{ $semester->teams_count }}</span></td>
                    <td>
                        @if($semester->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.semesters.edit', $semester) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.semesters.destroy', $semester) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this semester?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No semesters found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $semesters->links() }}</div>
@endsection
