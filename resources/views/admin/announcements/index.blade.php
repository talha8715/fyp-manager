@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Announcements</h5>
        <p class="text-muted small mb-0">Create and manage system announcements</p>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> New Announcement
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Audience</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $a)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $a->title }}</div>
                        <small class="text-muted">{{ Str::limit($a->body, 60) }}</small>
                    </td>
                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary">{{ ucfirst($a->audience) }}</span></td>
                    <td>
                        @if($a->is_published)
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle me-1"></i>Published</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning"><i class="bi bi-pencil me-1"></i>Draft</span>
                        @endif
                    </td>
                    <td><small class="text-muted">{{ $a->created_at->format('M d, Y') }}</small></td>
                    <td class="text-end">
                        <a href="{{ route('admin.announcements.edit', $a) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.announcements.destroy', $a) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this announcement?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">
                        <i class="bi bi-megaphone fs-3 text-muted d-block mb-2"></i>
                        <span class="text-muted">No announcements yet.</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $announcements->links() }}</div>
@endsection
