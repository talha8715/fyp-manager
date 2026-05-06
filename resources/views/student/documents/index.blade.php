@extends('layouts.app')

@section('title', 'Documents')
@section('header', 'Team Documents')

@section('content')
@if(!$team)
    <div class="card">
        <div class="card-body text-center py-5">
            <h5 class="text-muted">Join a team to manage documents.</h5>
            <a href="{{ route('student.teams.index') }}" class="btn btn-primary mt-3">Go to Teams</a>
        </div>
    </div>
@else
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Documents — {{ $team->name }}</h5>
        <a href="{{ route('student.documents.create') }}" class="btn btn-primary">Upload Document</a>
    </div>

    @if($documents->count())
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Type</th><th>File Name</th><th>Version</th><th>Uploaded By</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @foreach($documents as $doc)
                    <tr>
                        <td><span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $doc->type)) }}</span></td>
                        <td>{{ $doc->original_name }}</td>
                        <td>v{{ $doc->version }}</td>
                        <td>{{ $doc->uploader->name }}</td>
                        <td>{{ $doc->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('student.documents.download', $doc) }}" class="btn btn-sm btn-outline-primary">Download</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body text-muted text-center">No documents uploaded yet.</div>
    </div>
    @endif
@endif
@endsection
