@extends('layouts.app')

@section('title', 'Project Domains')
@section('header', 'Project Domains')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.domains.create') }}" class="btn btn-primary btn-sm">+ New Domain</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Proposals</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($domains as $domain)
                <tr>
                    <td>{{ $domain->id }}</td>
                    <td>{{ $domain->name }}</td>
                    <td>{{ Str::limit($domain->description, 60) }}</td>
                    <td><span class="badge bg-info">{{ $domain->proposals_count }}</span></td>
                    <td>
                        <a href="{{ route('admin.domains.edit', $domain) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.domains.destroy', $domain) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this domain?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">No domains found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $domains->links() }}</div>
@endsection
