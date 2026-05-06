@extends('layouts.app')

@section('title', 'Conversation')
@section('header', 'Conversation with ' . $otherUser->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body" style="max-height: 400px; overflow-y: auto;" id="message-thread">
                @forelse($messages as $msg)
                <div class="mb-3 {{ $msg->sender_id === auth()->id() ? 'text-end' : '' }}">
                    <div class="d-inline-block p-2 rounded {{ $msg->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-light' }}" style="max-width: 75%;">
                        @if($msg->subject)
                        <small class="d-block {{ $msg->sender_id === auth()->id() ? 'text-white-50' : 'text-primary' }}"><strong>{{ $msg->subject }}</strong></small>
                        @endif
                        <span>{{ $msg->body }}</span>
                        <br><small class="{{ $msg->sender_id === auth()->id() ? 'text-white-50' : 'text-muted' }}">{{ $msg->created_at->format('M d, H:i') }}</small>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center">No messages yet. Start the conversation!</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('student.messages.store') }}">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="body" placeholder="Type a message..." required>
                        <button type="submit" class="btn btn-primary">Send</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('student.messages.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Messages</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Scroll to bottom
    var container = $('#message-thread');
    container.scrollTop(container[0].scrollHeight);

    // Auto-refresh messages every 10 seconds
    setInterval(function() {
        $.get('{{ route("student.messages.fetch", $otherUser->id) }}', function(messages) {
            var html = '';
            messages.forEach(function(msg) {
                var isMe = msg.sender_id == {{ auth()->id() }};
                var date = new Date(msg.created_at);
                var formatted = date.toLocaleDateString('en-US', {month:'short', day:'numeric'}) + ', ' +
                                date.toLocaleTimeString('en-US', {hour:'2-digit', minute:'2-digit', hour12:false});
                html += '<div class="mb-3 ' + (isMe ? 'text-end' : '') + '">';
                html += '<div class="d-inline-block p-2 rounded ' + (isMe ? 'bg-primary text-white' : 'bg-light') + '" style="max-width:75%;">';
                if (msg.subject) {
                    html += '<small class="d-block ' + (isMe ? 'text-white-50' : 'text-primary') + '"><strong>' + msg.subject + '</strong></small>';
                }
                html += '<span>' + $('<span>').text(msg.body).html() + '</span>';
                html += '<br><small class="' + (isMe ? 'text-white-50' : 'text-muted') + '">' + formatted + '</small>';
                html += '</div></div>';
            });
            if (html) {
                container.html(html);
                container.scrollTop(container[0].scrollHeight);
            }
        });
    }, 10000);
});
</script>
@endpush
