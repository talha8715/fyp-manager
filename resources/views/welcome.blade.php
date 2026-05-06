<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'VUFYPMS') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">VUFYPMS</a>
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="text-center py-5">
            <h1 class="display-4 fw-bold">Virtual University</h1>
            <h2 class="display-6 text-primary mb-3">FYP Management System</h2>
            <p class="lead text-muted mb-4">
                A comprehensive platform for managing Final Year Projects — from team formation
                and proposal submission to milestone tracking, evaluations, and presentations.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('public.announcements') }}" class="btn btn-primary btn-lg">Announcements</a>
                <a href="{{ route('public.projects') }}" class="btn btn-outline-primary btn-lg">Browse Projects</a>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h4 class="text-primary">Students</h4>
                        <p class="text-muted">Form teams, submit proposals, upload documents, track milestones, and communicate with supervisors.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h4 class="text-success">Supervisors</h4>
                        <p class="text-muted">Review proposals, track team progress, manage consultation slots, and evaluate student work.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h4 class="text-warning">Administrators</h4>
                        <p class="text-muted">Manage users, semesters, domains, allocations, generate reports, and oversee the entire FYP lifecycle.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-light py-3 mt-5">
        <div class="container text-center">
            <small>&copy; {{ date('Y') }} VUFYPMS &mdash; Virtual University FYP Management System</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
