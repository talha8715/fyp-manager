@extends('layouts.app')

@section('title', 'Announcements')
@section('header', 'Manage Announcements')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm">+ New Announcement</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Audience</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $a)
                <tr>
                    <td>{{ $a->title }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($a->audience) }}</span></td>
                    <td>
                        @if($a->is_published)
                            <span class="badge bg-success">Published</span>
                        @else
                            <span class="badge bg-warning">Draft</span>
                        @endif
                    </td>
                    <td>{{ $a->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.announcements.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.announcements.destroy', $a) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this announcement?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">No announcements.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $announcements->links() }}</div>
@endsection
