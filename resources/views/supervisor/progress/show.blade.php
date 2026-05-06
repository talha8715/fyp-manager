@extends('layouts.app')

@section('title', 'Team Details')
@section('header', 'Team Progress — ' . $team->name)

@section('content')
<div class="row g-4">
    {{-- Team Info --}}
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Team Info</div>
            <ul class="list-group list-group-flush">
                @foreach($team->acceptedMembers as $m)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $m->user->name }}</span>
                    <span class="badge bg-{{ $m->role === 'leader' ? 'primary' : 'secondary' }}">{{ ucfirst($m->role) }}</span>
                </li>
                @endforeach
            </ul>
        </div>

        @if($team->proposal)
        <div class="card mb-3">
            <div class="card-header">Proposal</div>
            <div class="card-body">
                <h6>{{ $team->proposal->title }}</h6>
                <p><strong>Domain:</strong> {{ $team->proposal->domain->name ?? 'N/A' }}</p>
                <span class="badge bg-{{ $team->proposal->status === 'approved' ? 'success' : 'secondary' }}">
                    {{ ucfirst(str_replace('_', ' ', $team->proposal->status)) }}
                </span>
            </div>
        </div>
        @endif
    </div>

    {{-- Milestones --}}
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">Milestones</div>
            @if($team->milestones->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Milestone</th><th>Status</th><th>Completed</th><th>Remarks</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($team->milestones as $tm)
                        <tr>
                            <td>{{ $tm->milestone->name }}</td>
                            <td>
                                <span class="badge bg-{{
                                    $tm->status === 'completed' ? 'success' :
                                    ($tm->status === 'in_progress' ? 'primary' :
                                    ($tm->status === 'overdue' ? 'danger' : 'secondary'))
                                }}">{{ ucfirst(str_replace('_', ' ', $tm->status)) }}</span>
                            </td>
                            <td>{{ $tm->completed_at ? \Carbon\Carbon::parse($tm->completed_at)->format('M d, Y') : '—' }}</td>
                            <td>{{ $tm->remarks ?? '—' }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#milestoneModal{{ $tm->id }}">Update</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body text-muted">No milestones tracked.</div>
            @endif
        </div>

        {{-- Documents --}}
        <div class="card">
            <div class="card-header">Documents</div>
            @if($team->documents->count())
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr><th>Type</th><th>File</th><th>Version</th><th>Uploaded By</th><th>Date</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($team->documents as $doc)
                        <tr>
                            <td><span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $doc->type)) }}</span></td>
                            <td>{{ $doc->original_name }}</td>
                            <td>v{{ $doc->version }}</td>
                            <td>{{ $doc->uploader->name }}</td>
                            <td>{{ $doc->created_at->format('M d, Y') }}</td>
                            <td><a href="{{ route('supervisor.progress.downloadDocument', $doc) }}" class="btn btn-sm btn-outline-success">Download</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body text-muted">No documents uploaded.</div>
            @endif
        </div>
    </div>
</div>

{{-- Milestone Update Modals --}}
@foreach($team->milestones as $tm)
<div class="modal fade" id="milestoneModal{{ $tm->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('supervisor.progress.updateMilestone', $tm) }}">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Update: {{ $tm->milestone->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="pending" {{ $tm->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $tm->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $tm->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="overdue" {{ $tm->status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" rows="3">{{ $tm->remarks }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="mt-3">
    <a href="{{ route('supervisor.progress.index') }}" class="btn btn-secondary">&larr; Back</a>
</div>
@endsection
