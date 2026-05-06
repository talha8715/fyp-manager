@extends('layouts.app')

@section('title', 'Edit Domain')
@section('header', 'Edit Domain: ' . $domain->name)

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.domains.update', $domain) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Domain Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name', $domain->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $domain->description) }}</textarea>
            </div>
            <a href="{{ route('admin.domains.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
