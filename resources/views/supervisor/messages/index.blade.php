@extends('layouts.app')

@section('title', 'Messages')
@section('header', 'Messages')

@section('content')
<div class="row g-4">
    {{-- Compose --}}
    @if($students->count())
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Send Message</div>
            <div class="card-body">
                <form method="POST" action="{{ route('supervisor.messages.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="receiver_id" class="form-label">To (Student)</label>
                        <select class="form-select @error('receiver_id') is-invalid @enderror" id="receiver_id" name="receiver_id" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('receiver_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->email }})
                            </option>
                            @endforeach
                        </select>
                        @error('receiver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}">
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Message</label>
                        <textarea class="form-control @error('body') is-invalid @enderror"
                                  id="body" name="body" rows="4" required>{{ old('body') }}</textarea>
                        @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send</button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- Conversation List --}}
    <div class="col-md-{{ $students->count() ? '7' : '12' }}">
        <div class="card">
            <div class="card-header">Conversations</div>
            @if($conversations->count())
            <div class="list-group list-group-flush">
                @foreach($conversations as $msg)
                @php
                    $other = $msg->sender_id === auth()->id() ? $msg->receiver : $msg->sender;
                @endphp
                <a href="{{ route('supervisor.messages.thread', $other->id) }}"
                   class="list-group-item list-group-item-action {{ !$msg->is_read && $msg->receiver_id === auth()->id() ? 'list-group-item-warning' : '' }}">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $other->name }}</strong>
                        <small class="text-muted">{{ $msg->created_at->diffForHumans() }}</small>
                    </div>
                    @if($msg->subject)
                    <small class="text-primary">{{ $msg->subject }}</small><br>
                    @endif
                    <small class="text-muted">{{ Str::limit($msg->body, 80) }}</small>
                </a>
                @endforeach
            </div>
            @else
            <div class="card-body text-muted text-center">No messages yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection
