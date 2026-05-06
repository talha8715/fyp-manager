@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h5 class="mb-1 fw-bold">Profile Settings</h5>
            <p class="text-muted small mb-0">Manage your account information and security</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-person me-2"></i>Profile Information
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-shield-lock me-2"></i>Update Password
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card border-danger border-opacity-25">
                <div class="card-header text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Danger Zone
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width:72px;height:72px;font-size:1.5rem;font-weight:700;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <h6 class="fw-semibold mb-1">{{ auth()->user()->name }}</h6>
                    <p class="text-muted small mb-2">{{ auth()->user()->email }}</p>
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ ucfirst(auth()->user()->role->name) }}</span>
                    @if(auth()->user()->student_id)
                    <p class="text-muted small mt-2 mb-0"><i class="bi bi-hash"></i> {{ auth()->user()->student_id }}</p>
                    @elseif(auth()->user()->employee_id)
                    <p class="text-muted small mt-2 mb-0"><i class="bi bi-hash"></i> {{ auth()->user()->employee_id }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
