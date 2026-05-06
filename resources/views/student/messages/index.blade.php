@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Messages</h5>
        <p class="text-muted small mb-0">Communicate with your supervisor</p>
    </div>
</div>

<div class="row g-4">
    {{-- Compose --}}
    @if($supervisor)
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-send text-primary me-2"></i> New Message
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:0.75rem;font-weight:600;">
                        {{ strtoupper(substr($supervisor->name, 0, 2)) }}
                    </div>
                    <div>
                        <strong class="small">{{ $supervisor->name }}</strong>
                        <small class="text-muted d-block">Supervisor</small>
                    </div>
                </div>
                <form method="POST" action="{{ route('student.messages.store') }}">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $supervisor->id }}">
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Brief topic of your message">
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Message</label>
                        <textarea class="form-control @error('body') is-invalid @enderror"
                                  id="body" name="body" rows="4" required placeholder="Write your message here...">{{ old('body') }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send me-1"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- Message List --}}
    <div class="col-lg-{{ $supervisor ? '7' : '12' }}">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-chat-dots text-info me-2"></i> Conversations
            </div>
            @if($conversations->count())
            <div class="list-group list-group-flush">
                @foreach($conversations as $msg)
                @php
                    $other = $msg->sender_id === auth()->id() ? $msg->receiver : $msg->sender;
                @endphp
                <a href="{{ route('student.messages.thread', $other->id) }}"
                   class="list-group-item list-group-item-action py-3 {{ !$msg->is_read && $msg->receiver_id === auth()->id() ? 'border-start border-primary border-3' : '' }}">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;font-size:0.75rem;font-weight:600;">
                            {{ strtoupper(substr($other->name, 0, 2)) }}
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="small">{{ $other->name }}</strong>
                                <small class="text-muted">{{ $msg->created_at->diffForHumans() }}</small>
                            </div>
                            @if($msg->subject)
                            <small class="text-primary fw-medium">{{ $msg->subject }}</small><br>
                            @endif
                            <small class="text-muted">{{ Str::limit($msg->body, 80) }}</small>
                        </div>
                        @if(!$msg->is_read && $msg->receiver_id === auth()->id())
                        <span class="badge bg-primary rounded-pill">New</span>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <div class="card-body text-center py-5">
                <i class="bi bi-chat-dots fs-1 text-muted d-block mb-3"></i>
                <h6 class="text-muted">No messages yet</h6>
                <p class="small text-muted mb-0">Start a conversation with your supervisor.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
