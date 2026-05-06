@extends('layouts.app')

@section('title', 'Thread with ' . $otherUser->name)
@section('header', 'Conversation with ' . $otherUser->name)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><strong>{{ $otherUser->name }}</strong> ({{ $otherUser->email }})</span>
        <a href="{{ route('supervisor.messages.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
    </div>
    <div class="card-body" style="max-height:400px; overflow-y:auto;" id="message-container">
        @forelse($messages as $msg)
        <div class="mb-3 {{ $msg->sender_id === auth()->id() ? 'text-end' : '' }}">
            <div class="d-inline-block p-2 rounded {{ $msg->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-light' }}"
                 style="max-width:70%;">
                @if($msg->subject) <strong class="d-block small">{{ $msg->subject }}</strong> @endif
                <p class="mb-0">{{ $msg->body }}</p>
                <small class="{{ $msg->sender_id === auth()->id() ? 'text-white-50' : 'text-muted' }}">
                    {{ $msg->created_at->format('M d, h:i A') }}
                </small>
            </div>
        </div>
        @empty
        <p class="text-muted text-center">No messages in this conversation yet.</p>
        @endforelse
    </div>
    <div class="card-footer">
        <form method="POST" action="{{ route('supervisor.messages.store') }}">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
            <div class="input-group">
                <input type="text" class="form-control" name="body" placeholder="Type a message..." required>
                <button class="btn btn-primary" type="submit">Send</button>
            </div>
        </form>
    </div>
</div>
@endsection
