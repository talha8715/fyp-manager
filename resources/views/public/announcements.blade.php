@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Announcements</h5>
        <p class="text-muted small mb-0">Stay updated with the latest news</p>
    </div>
</div>

@forelse($announcements as $a)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;">
                    <i class="bi bi-megaphone"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="mb-1 fw-semibold">{{ $a->title }}</h6>
                        <small class="text-muted text-nowrap ms-3">{{ $a->created_at->format('M d, Y') }}</small>
                    </div>
                    <p class="card-text text-muted mb-0">{{ $a->body }}</p>
                    @if($a->audience !== 'all')
                    <span class="badge bg-secondary bg-opacity-10 text-secondary mt-2">{{ ucfirst($a->audience) }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-megaphone fs-1 text-muted d-block mb-3"></i>
            <h6 class="text-muted">No announcements at this time</h6>
            <p class="small text-muted mb-0">Check back later for updates.</p>
        </div>
    </div>
@endforelse

<div class="mt-3">{{ $announcements->links() }}</div>
@endsection
