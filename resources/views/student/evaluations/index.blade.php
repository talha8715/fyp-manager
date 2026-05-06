@extends('layouts.app')

@section('title', 'Evaluations')
@section('header', 'My Evaluations')

@section('content')
@if(!$team)
    <div class="card">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">Join a team to view evaluations.</h5>
        </div>
    </div>
@elseif($evaluations->isEmpty())
    <div class="card">
        <div class="card-body text-muted text-center">No evaluations recorded yet.</div>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Type</th><th>Evaluator</th><th>Marks</th><th>Total</th><th>Percentage</th><th>Comments</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @foreach($evaluations as $eval)
                    <tr>
                        <td><span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $eval->type)) }}</span></td>
                        <td>{{ $eval->evaluator->name }}</td>
                        <td>{{ $eval->marks }}</td>
                        <td>{{ $eval->total_marks }}</td>
                        <td>{{ $eval->total_marks > 0 ? round(($eval->marks / $eval->total_marks) * 100, 1) . '%' : '—' }}</td>
                        <td>{{ $eval->comments ?? '—' }}</td>
                        <td>{{ $eval->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
