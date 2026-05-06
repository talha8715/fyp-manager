<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'VUFYPMS') }} — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">VUFYPMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    {{-- Public links (always visible) --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.announcements') }}">Announcements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.projects') }}">Projects</a>
                    </li>

                    @auth
                        {{-- Admin Navigation --}}
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Manage</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Users</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.domains.index') }}">Domains</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.semesters.index') }}">Semesters</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.announcements.index') }}">Announcements</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.milestones.index') }}">Milestones</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.deadlines.index') }}">Deadlines</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.presentations.index') }}">Presentations</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.allocations.index') }}">Allocations</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.reports.index') }}">Reports</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.archives.index') }}">Archives</a></li>
                                </ul>
                            </li>

                        {{-- Supervisor Navigation --}}
                        @elseif(auth()->user()->isSupervisor())
                            <li class="nav-item"><a class="nav-link" href="{{ route('supervisor.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('supervisor.proposals.index') }}">Proposals</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('supervisor.progress.index') }}">Progress</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('supervisor.consultations.index') }}">Meetings</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('supervisor.evaluations.index') }}">Evaluations</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('supervisor.messages.index') }}">Messages</a></li>

                        {{-- Student Navigation --}}
                        @elseif(auth()->user()->isStudent())
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.teams.index') }}">My Team</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.proposals.index') }}">Proposals</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.documents.index') }}">Documents</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.milestones.index') }}">Milestones</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.messages.index') }}">Messages</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.presentations.index') }}">Presentations</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('student.evaluations.index') }}">Evaluations</a></li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Page Header --}}
    @hasSection('header')
        <div class="bg-light border-bottom py-3">
            <div class="container">
                <h4 class="mb-0">@yield('header')</h4>
            </div>
        </div>
    @endif

    {{-- Page Content --}}
    <main class="container py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-dark text-light py-3 mt-auto">
        <div class="container text-center">
            <small>&copy; {{ date('Y') }} VUFYPMS — Virtual University FYP Management System</small>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
