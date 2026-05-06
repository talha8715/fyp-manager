@extends('layouts.guest')

@section('content')
    <h5 class="card-title text-center mb-3">Forgot Password</h5>
    <p class="text-muted small mb-3">Enter your email and we'll send you a password reset link.</p>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
    </form>
@endsection
