@extends('layouts.app')

@section('title', 'Proposals')
@section('header', 'Team Proposals')

@section('content')
@if($proposals->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Team</th><th>Title</th><th>Domain</th><th>Status</th><th>Submitted</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($proposals as $prop)
                <tr>
                    <td>{{ $prop->team->name }}</td>
                    <td><strong>{{ $prop->title }}</strong></td>
                    <td>{{ $prop->domain->name ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{
                            $prop->status === 'approved' ? 'success' :
                            ($prop->status === 'rejected' ? 'danger' :
                            ($prop->status === 'submitted' ? 'info' :
                            ($prop->status === 'revision_required' ? 'warning' : 'secondary')))
                        }}">{{ ucfirst(str_replace('_', ' ', $prop->status)) }}</span>
                    </td>
                    <td>{{ $prop->submitted_at ? \Carbon\Carbon::parse($prop->submitted_at)->format('M d, Y') : '—' }}</td>
                    <td><a href="{{ route('supervisor.proposals.review', $prop) }}" class="btn btn-sm btn-outline-primary">Review</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-body">{{ $proposals->links() }}</div>
</div>
@else
<div class="card">
    <div class="card-body text-muted text-center">No proposals from your assigned teams.</div>
</div>
@endif
@endsection
