@extends('layouts.app')

@section('title', 'My Team')
@section('header', 'Team Management')

@section('content')
@if(!$team)
    <div class="card mb-4">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">You are not part of any team yet.</h5>
            <a href="{{ route('student.teams.create') }}" class="btn btn-primary mt-3">Create a Team</a>
        </div>
    </div>

    @if($pendingInvitations->count())
    <div class="card border-warning">
        <div class="card-header bg-warning text-dark">Pending Invitations</div>
        <ul class="list-group list-group-flush">
            @foreach($pendingInvitations as $inv)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><strong>{{ $inv->team->name }}</strong></span>
                <span>
                    <form action="{{ route('student.teams.accept', $inv) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-success">Accept</button>
                    </form>
                    <form action="{{ route('student.teams.reject', $inv) }}" method="POST" class="d-inline ms-1">
                        @csrf
                        <button class="btn btn-sm btn-danger">Reject</button>
                    </form>
                </span>
            </li>
            @endforeach
        </ul>
    </div>
    @endif
@else
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><strong>{{ $team->name }}</strong></span>
            <span class="badge bg-{{ $team->status === 'active' ? 'success' : ($team->status === 'pending' ? 'warning' : 'secondary') }}">
                {{ ucfirst($team->status) }}
            </span>
        </div>
        <div class="card-body">
            <p><strong>Semester:</strong> {{ $team->semester->name ?? 'N/A' }}</p>
            <p><strong>Supervisor:</strong> {{ $team->supervisor->name ?? 'Not assigned' }}</p>
            @if(!$isLeader)
            <form action="{{ route('student.teams.leave') }}" method="POST" onsubmit="return confirm('Are you sure you want to leave this team?')" class="mt-2">
                @csrf
                <button class="btn btn-outline-danger btn-sm">Leave Team</button>
            </form>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Team Members</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Student ID</th><th>Role</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($team->members as $member)
                    <tr>
                        <td>{{ $member->user->name }}</td>
                        <td>{{ $member->user->email }}</td>
                        <td>{{ $member->user->student_id ?? '—' }}</td>
                        <td><span class="badge bg-{{ $member->role === 'leader' ? 'primary' : 'secondary' }}">{{ ucfirst($member->role) }}</span></td>
                        <td><span class="badge bg-{{ $member->status === 'accepted' ? 'success' : ($member->status === 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($member->status) }}</span></td>
                        <td>
                            @if($isLeader && $member->user_id !== auth()->id() && $member->status !== 'rejected')
                            <form action="{{ route('student.teams.removeMember', $member) }}" method="POST" onsubmit="return confirm('Remove this member?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($isLeader)
    <div class="card">
        <div class="card-header">Invite Students</div>
        <div class="card-body">
            <div class="input-group mb-3">
                <input type="text" id="student-search" class="form-control" placeholder="Search by name, email, or student ID...">
                <button id="search-btn" class="btn btn-outline-primary" type="button">Search</button>
            </div>
            <div id="search-results"></div>
        </div>
    </div>
    @endif
@endif
@endsection

@if(isset($isLeader) && $isLeader)
@push('scripts')
<script>
$(document).ready(function(){
    $('#search-btn').on('click', function(){
        let q = $('#student-search').val();
        if(q.length < 2) return;
        $.get("{{ route('student.teams.searchStudents') }}", {q: q}, function(data){
            let html = '';
            if(data.length === 0){
                html = '<p class="text-muted">No students found.</p>';
            } else {
                html = '<ul class="list-group">';
                data.forEach(function(s){
                    html += '<li class="list-group-item d-flex justify-content-between align-items-center">';
                    html += '<span>' + s.name + ' (' + s.email + ')</span>';
                    html += '<button class="btn btn-sm btn-success invite-btn" data-id="' + s.id + '">Invite</button>';
                    html += '</li>';
                });
                html += '</ul>';
            }
            $('#search-results').html(html);
        });
    });

    $(document).on('click', '.invite-btn', function(){
        let btn = $(this);
        let userId = btn.data('id');
        $.post("{{ route('student.teams.invite') }}", {
            _token: '{{ csrf_token() }}',
            user_id: userId
        }, function(res){
            btn.replaceWith('<span class="badge bg-success">Invited</span>');
        }).fail(function(xhr){
            alert(xhr.responseJSON?.message || 'Error sending invite.');
        });
    });
});
</script>
@endpush
@endif
