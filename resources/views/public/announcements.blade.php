@extends('layouts.app')

@section('title', 'Announcements')
@section('header', 'Announcements')

@section('content')
@forelse($announcements as $a)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $a->title }}</h5>
            <p class="text-muted small">{{ $a->created_at->format('M d, Y') }}</p>
            <p class="card-text">{{ $a->body }}</p>
        </div>
    </div>
@empty
    <div class="alert alert-info">No announcements at this time.</div>
@endforelse

{{ $announcements->links() }}
@endsection
