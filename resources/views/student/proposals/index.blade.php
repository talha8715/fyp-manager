@extends('layouts.app')

@section('title', 'Proposal')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Project Proposal</h5>
        <p class="text-muted small mb-0">Manage your team's project proposal</p>
    </div>
</div>

@if(!$team)
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-people fs-1 text-muted d-block mb-3"></i>
            <h6 class="text-muted">You need to join a team first</h6>
            <p class="small text-muted mb-3">You must be part of a team before submitting a proposal.</p>
            <a href="{{ route('student.teams.index') }}" class="btn btn-primary">
                <i class="bi bi-people me-1"></i> Go to Teams
            </a>
        </div>
    </div>
@elseif(!$proposal)
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-file-earmark-plus fs-1 text-muted d-block mb-3"></i>
            <h6 class="text-muted">No proposal submitted yet</h6>
            <p class="small text-muted mb-3">Create your project proposal to get started.</p>
            <a href="{{ route('student.proposals.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Create Proposal
            </a>
        </div>
    </div>
@else
    {{-- Proposal Card --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">{{ $proposal->title }}</span>
            <span class="badge bg-{{
                $proposal->status === 'approved' ? 'success' :
                ($proposal->status === 'rejected' ? 'danger' :
                ($proposal->status === 'submitted' ? 'info' :
                ($proposal->status === 'revision_required' ? 'warning' :
                ($proposal->status === 'under_review' ? 'primary' : 'secondary'))))
            }} bg-opacity-10 text-{{
                $proposal->status === 'approved' ? 'success' :
                ($proposal->status === 'rejected' ? 'danger' :
                ($proposal->status === 'submitted' ? 'info' :
                ($proposal->status === 'revision_required' ? 'warning' :
                ($proposal->status === 'under_review' ? 'primary' : 'secondary'))))
            }}">
                <i class="bi bi-{{ $proposal->status === 'approved' ? 'check-circle' : ($proposal->status === 'rejected' ? 'x-circle' : 'clock') }} me-1"></i>
                {{ ucfirst(str_replace('_', ' ', $proposal->status)) }}
            </span>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1"><i class="bi bi-diagram-3 me-1"></i>Domain</small>
                        <strong>{{ $proposal->domain->name ?? 'N/A' }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1"><i class="bi bi-tools me-1"></i>Tools & Technologies</small>
                        <strong>{{ $proposal->tools_technologies ?? 'N/A' }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1"><i class="bi bi-calendar me-1"></i>Submitted</small>
                        <strong>{{ $proposal->submitted_at ? \Carbon\Carbon::parse($proposal->submitted_at)->format('M d, Y') : 'Not submitted' }}</strong>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-semibold mb-2"><i class="bi bi-file-text me-1"></i> Abstract</h6>
                <p class="text-muted bg-light rounded p-3 mb-0">{{ $proposal->abstract }}</p>
            </div>

            @if(in_array($proposal->status, ['draft', 'revision_required']))
            <div class="d-flex gap-2">
                <a href="{{ route('student.proposals.edit') }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i> Edit Proposal
                </a>
                <form action="{{ route('student.proposals.submit') }}" method="POST" onsubmit="return confirm('Submit proposal for review? You won\'t be able to edit after submission.')">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send me-1"></i> Submit for Review
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- Feedback History --}}
    @if($proposal->feedbacks->count())
    <div class="card">
        <div class="card-header d-flex align-items-center">
            <i class="bi bi-chat-left-text text-info me-2"></i> Supervisor Feedback
        </div>
        <div class="list-group list-group-flush">
            @foreach($proposal->feedbacks as $fb)
            <div class="list-group-item py-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.7rem;font-weight:600;">
                            {{ strtoupper(substr($fb->supervisor->name, 0, 2)) }}
                        </div>
                        <div>
                            <strong class="small">{{ $fb->supervisor->name }}</strong>
                            <small class="text-muted d-block">{{ $fb->created_at->format('M d, Y H:i') }}</small>
                        </div>
                    </div>
                    <span class="badge bg-{{ $fb->action === 'approve' || $fb->action === 'approved' ? 'success' : ($fb->action === 'reject' || $fb->action === 'rejected' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $fb->action === 'approve' || $fb->action === 'approved' ? 'success' : ($fb->action === 'reject' || $fb->action === 'rejected' ? 'danger' : 'warning') }}">
                        {{ ucfirst(str_replace('_', ' ', $fb->action)) }}
                    </span>
                </div>
                <p class="mb-0 text-muted small ps-5">{{ $fb->comments }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
@endif
@endsection
