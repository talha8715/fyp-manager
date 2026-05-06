@extends('layouts.guest')

@section('content')
    <h5 class="text-center fw-bold mb-1">Create Account</h5>
    <p class="text-center text-muted small mb-4">Register as a student</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                <input type="text" class="form-control border-start-0 @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name') }}" placeholder="Your full name" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}" placeholder="you@vu.edu.pk" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                <input type="password" class="form-control border-start-0 @error('password') is-invalid @enderror"
                       id="password" name="password" placeholder="Min 8 characters" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                <input type="password" class="form-control border-start-0" id="password_confirmation"
                       name="password_confirmation" placeholder="Repeat password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-person-plus me-1"></i> Create Account
        </button>
    </form>

    <hr class="my-4">
    <p class="text-center small mb-0">
        Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Sign in</a>
    </p>
@endsection
