@extends('layouts.app')

@section('title', 'Review Proposal')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <span>Proposal Details</span>
                <span class="badge bg-{{
                    $proposal->status === 'approved' ? 'success' :
                    ($proposal->status === 'rejected' ? 'danger' :
                    ($proposal->status === 'submitted' ? 'info' :
                    ($proposal->status === 'revision_required' ? 'warning' : 'secondary')))
                }}">{{ ucfirst(str_replace('_', ' ', $proposal->status)) }}</span>
            </div>
            <div class="card-body">
                <p><strong>Team:</strong> {{ $proposal->team->name }}</p>
                <p><strong>Members:</strong> {{ $proposal->team->acceptedMembers->pluck('user.name')->join(', ') }}</p>
                <p><strong>Domain:</strong> {{ $proposal->domain->name ?? 'N/A' }}</p>
                <p><strong>Tools & Technologies:</strong> {{ $proposal->tools_technologies ?? 'N/A' }}</p>
                <hr>
                <h6>Abstract</h6>
                <p>{{ $proposal->abstract }}</p>
            </div>
        </div>

        {{-- Feedback History --}}
        @if($proposal->feedbacks->count())
        <div class="card mb-4">
            <div class="card-header">Previous Feedback</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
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

        {{-- Documents --}}
        @if($proposal->documents->count())
        <div class="card">
            <div class="card-header">Related Documents</div>
            <ul class="list-group list-group-flush">
                @foreach($proposal->documents as $doc)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $doc->original_name }} (v{{ $doc->version }})</span>
                    <span>
                        <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $doc->type)) }}</span>
                        <a href="{{ route('supervisor.progress.downloadDocument', $doc) }}" class="btn btn-sm btn-outline-success ms-2">Download</a>
                    </span>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    {{-- Review Form --}}
    <div class="col-md-4">
        @if(in_array($proposal->status, ['submitted', 'under_review']))
        <div class="card">
            <div class="card-header">Submit Review</div>
            <div class="card-body">
                <form method="POST" action="{{ route('supervisor.proposals.submitReview', $proposal) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="action" class="form-label">Decision</label>
                        <select class="form-select @error('action') is-invalid @enderror" id="action" name="action" required>
                            <option value="">-- Select --</option>
                            <option value="approve">Approve</option>
                            <option value="revise">Request Revision</option>
                            <option value="reject">Reject</option>
                        </select>
                        @error('action')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="comments" class="form-label">Comments</label>
                        <textarea class="form-control @error('comments') is-invalid @enderror"
                                  id="comments" name="comments" rows="5" required></textarea>
                        @error('comments')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit Review</button>
                </form>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-muted text-center">This proposal has already been reviewed.</div>
        </div>
        @endif
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('supervisor.proposals.index') }}" class="btn btn-secondary">&larr; Back to Proposals</a>
</div>
@endsection
