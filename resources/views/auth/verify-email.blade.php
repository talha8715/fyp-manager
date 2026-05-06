@extends('layouts.guest')

@section('content')
    <h5 class="card-title text-center mb-3">Verify Email</h5>
    <p class="text-muted small">Please verify your email address by clicking on the link we sent you.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">A new verification link has been sent.</div>
    @endif

    <div class="d-flex justify-content-between mt-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm">Resend Email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-decoration-none">Log Out</button>
        </form>
    </div>
@endsection
