@extends('layouts.app')

@section('title', 'Evaluations')
@section('header', 'Evaluations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">My Evaluations</h5>
    <a href="{{ route('supervisor.evaluations.create') }}" class="btn btn-primary">Add Evaluation</a>
</div>

@if($evaluations->count())
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Team</th><th>Type</th><th>Marks</th><th>Total</th><th>%</th><th>Comments</th><th>Date</th></tr>
            </thead>
            <tbody>
                @foreach($evaluations as $eval)
                <tr>
                    <td>{{ $eval->team->name }}</td>
                    <td><span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $eval->type)) }}</span></td>
                    <td>{{ $eval->marks }}</td>
                    <td>{{ $eval->total_marks }}</td>
                    <td>{{ $eval->total_marks > 0 ? round(($eval->marks / $eval->total_marks) * 100, 1) . '%' : '—' }}</td>
                    <td>{{ $eval->comments ? Str::limit($eval->comments, 50) : '—' }}</td>
                    <td>{{ $eval->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-body">{{ $evaluations->links() }}</div>
</div>
@else
<div class="card">
    <div class="card-body text-muted text-center">No evaluations recorded yet.</div>
</div>
@endif
@endsection
