@extends('layouts.app')

@section('title', 'Proposal')
@section('header', 'Project Proposal')

@section('content')
@if(!$team)
    <div class="card">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">You need to join a team before submitting a proposal.</h5>
            <a href="{{ route('student.teams.index') }}" class="btn btn-primary mt-3">Go to Teams</a>
        </div>
    </div>
@elseif(!$proposal)
    <div class="card">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">Your team has not submitted a proposal yet.</h5>
            <a href="{{ route('student.proposals.create') }}" class="btn btn-primary mt-3">Create Proposal</a>
        </div>
    </div>
@else
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><strong>{{ $proposal->title }}</strong></span>
            <span class="badge bg-{{
                $proposal->status === 'approved' ? 'success' :
                ($proposal->status === 'rejected' ? 'danger' :
                ($proposal->status === 'submitted' ? 'info' :
                ($proposal->status === 'revision_required' ? 'warning' :
                ($proposal->status === 'under_review' ? 'primary' : 'secondary'))))
            }}">{{ ucfirst(str_replace('_', ' ', $proposal->status)) }}</span>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>Domain:</strong> {{ $proposal->domain->name ?? 'N/A' }}</div>
                <div class="col-md-4"><strong>Tools/Technologies:</strong> {{ $proposal->tools_technologies ?? 'N/A' }}</div>
                <div class="col-md-4"><strong>Submitted:</strong> {{ $proposal->submitted_at ? \Carbon\Carbon::parse($proposal->submitted_at)->format('M d, Y') : 'Not submitted' }}</div>
            </div>
            <div class="mb-3">
                <strong>Abstract:</strong>
                <p class="mt-1">{{ $proposal->abstract }}</p>
            </div>

            @if(in_array($proposal->status, ['draft', 'revision_required']))
            <div class="d-flex gap-2">
                <a href="{{ route('student.proposals.edit') }}" class="btn btn-warning">Edit Proposal</a>
                <form action="{{ route('student.proposals.submit') }}" method="POST" onsubmit="return confirm('Submit proposal for review?')">
                    @csrf
                    <button type="submit" class="btn btn-success">Submit for Review</button>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- Feedback History --}}
    @if($proposal->feedbacks->count())
    <div class="card">
        <div class="card-header">Supervisor Feedback</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Date</th><th>Supervisor</th><th>Action</th><th>Comments</th></tr>
                </thead>
                <tbody>
                    @foreach($proposal->feedbacks as $fb)
                    <tr>
                        <td>{{ $fb->created_at->format('M d, Y H:i') }}</td>
                        <td>{{ $fb->supervisor->name }}</td>
                        <td><span class="badge bg-{{ $fb->action === 'approve' ? 'success' : ($fb->action === 'reject' ? 'danger' : 'warning') }}">{{ ucfirst($fb->action) }}</span></td>
                        <td>{{ $fb->comments }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
@endif
@endsection
