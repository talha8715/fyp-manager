<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'VUFYPMS') }} — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --sidebar-bg: #1e293b;
            --sidebar-text: #94a3b8;
            --sidebar-active: #f8fafc;
            --body-bg: #f1f5f9;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background-color: var(--body-bg); min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            z-index: 1040;
            transition: transform 0.3s ease;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand h5 { color: #fff; margin: 0; font-weight: 700; letter-spacing: -0.5px; }
        .sidebar-brand small { color: var(--sidebar-text); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .sidebar-nav .nav-section {
            padding: 0.5rem 1.25rem 0.25rem;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(148,163,184,0.6);
            font-weight: 600;
        }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 1.25rem;
            color: var(--sidebar-text);
            font-size: 0.875rem;
            font-weight: 400;
            border-radius: 0;
            transition: all 0.15s;
            text-decoration: none;
        }
        .sidebar-nav .nav-link:hover {
            color: var(--sidebar-active);
            background: rgba(255,255,255,0.05);
        }
        .sidebar-nav .nav-link.active {
            color: var(--sidebar-active);
            background: rgba(79,70,229,0.2);
            border-right: 3px solid var(--primary-color);
            font-weight: 500;
        }
        .sidebar-nav .nav-link i { font-size: 1.1rem; width: 1.25rem; text-align: center; }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Main content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top navbar */
        .top-navbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .top-navbar .page-title { font-size: 1.1rem; font-weight: 600; color: #1e293b; margin: 0; }
        .top-navbar .user-menu { display: flex; align-items: center; gap: 1rem; }
        .top-navbar .user-menu .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--primary-color);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem; font-weight: 600;
        }

        /* Page content area */
        .page-content { padding: 1.5rem; flex: 1; }

        /* Cards */
        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s;
        }
        .card:hover { box-shadow: 0 4px 6px rgba(0,0,0,0.07), 0 2px 4px rgba(0,0,0,0.05); }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 1rem 1.25rem;
        }

        /* Stat cards */
        .stat-card {
            border-radius: 0.75rem;
            padding: 1.25rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .stat-card .stat-icon { font-size: 2rem; opacity: 0.8; }
        .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; }
        .stat-card .stat-label { font-size: 0.8rem; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Tables */
        .table { font-size: 0.875rem; }
        .table th { font-weight: 600; color: #475569; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; border-bottom-width: 1px; }
        .table td { vertical-align: middle; color: #334155; }

        /* Badges */
        .badge { font-weight: 500; font-size: 0.75rem; padding: 0.35em 0.65em; }

        /* Buttons */
        .btn { font-size: 0.875rem; font-weight: 500; border-radius: 0.5rem; }
        .btn-primary { background: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }

        /* Alerts */
        .alert { border-radius: 0.75rem; border: none; font-size: 0.875rem; }

        /* Mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }
        .sidebar-toggle { display: none; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: inline-flex; }
        }

        /* Footer */
        .main-footer {
            background: #fff;
            border-top: 1px solid #e2e8f0;
            padding: 1rem 1.5rem;
            text-align: center;
            font-size: 0.8rem;
            color: #64748b;
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h5><i class="bi bi-mortarboard-fill me-2"></i>VUFYPMS</h5>
            <small>FYP Management System</small>
        </div>

        <nav class="sidebar-nav">
            {{-- Public --}}
            <div class="nav-section">Public</div>
            <a href="{{ route('public.announcements') }}" class="nav-link {{ request()->routeIs('public.announcements') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i> Announcements
            </a>
            <a href="{{ route('public.projects') }}" class="nav-link {{ request()->routeIs('public.projects') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> Projects
            </a>

            @auth
                @if(auth()->user()->isAdmin())
                    <div class="nav-section mt-3">Administration</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Users
                    </a>
                    <a href="{{ route('admin.domains.index') }}" class="nav-link {{ request()->routeIs('admin.domains.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i> Domains
                    </a>
                    <a href="{{ route('admin.semesters.index') }}" class="nav-link {{ request()->routeIs('admin.semesters.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar3"></i> Semesters
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                        <i class="bi bi-megaphone"></i> Announcements
                    </a>
                    <a href="{{ route('admin.milestones.index') }}" class="nav-link {{ request()->routeIs('admin.milestones.*') ? 'active' : '' }}">
                        <i class="bi bi-flag"></i> Milestones
                    </a>
                    <a href="{{ route('admin.deadlines.index') }}" class="nav-link {{ request()->routeIs('admin.deadlines.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> Deadlines
                    </a>
                    <a href="{{ route('admin.presentations.index') }}" class="nav-link {{ request()->routeIs('admin.presentations.*') ? 'active' : '' }}">
                        <i class="bi bi-easel"></i> Presentations
                    </a>

                    <div class="nav-section mt-3">Management</div>
                    <a href="{{ route('admin.allocations.index') }}" class="nav-link {{ request()->routeIs('admin.allocations.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right"></i> Allocations
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line"></i> Reports
                    </a>
                    <a href="{{ route('admin.archives.index') }}" class="nav-link {{ request()->routeIs('admin.archives.*') ? 'active' : '' }}">
                        <i class="bi bi-archive"></i> Archives
                    </a>

                @elseif(auth()->user()->isSupervisor())
                    <div class="nav-section mt-3">Supervisor</div>
                    <a href="{{ route('supervisor.dashboard') }}" class="nav-link {{ request()->routeIs('supervisor.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                    <a href="{{ route('supervisor.proposals.index') }}" class="nav-link {{ request()->routeIs('supervisor.proposals.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i> Proposals
                    </a>
                    <a href="{{ route('supervisor.progress.index') }}" class="nav-link {{ request()->routeIs('supervisor.progress.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up"></i> Progress
                    </a>
                    <a href="{{ route('supervisor.consultations.index') }}" class="nav-link {{ request()->routeIs('supervisor.consultations.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i> Meetings
                    </a>
                    <a href="{{ route('supervisor.presentations.index') }}" class="nav-link {{ request()->routeIs('supervisor.presentations.*') ? 'active' : '' }}">
                        <i class="bi bi-easel"></i> Presentations
                    </a>
                    <a href="{{ route('supervisor.evaluations.index') }}" class="nav-link {{ request()->routeIs('supervisor.evaluations.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check"></i> Evaluations
                    </a>
                    <a href="{{ route('supervisor.messages.index') }}" class="nav-link {{ request()->routeIs('supervisor.messages.*') ? 'active' : '' }}">
                        <i class="bi bi-chat-dots"></i> Messages
                    </a>

                @elseif(auth()->user()->isStudent())
                    <div class="nav-section mt-3">Student</div>
                    <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                    <a href="{{ route('student.teams.index') }}" class="nav-link {{ request()->routeIs('student.teams.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> My Team
                    </a>
                    <a href="{{ route('student.proposals.index') }}" class="nav-link {{ request()->routeIs('student.proposals.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i> Proposals
                    </a>
                    <a href="{{ route('student.documents.index') }}" class="nav-link {{ request()->routeIs('student.documents.*') ? 'active' : '' }}">
                        <i class="bi bi-folder"></i> Documents
                    </a>
                    <a href="{{ route('student.milestones.index') }}" class="nav-link {{ request()->routeIs('student.milestones.*') ? 'active' : '' }}">
                        <i class="bi bi-flag"></i> Milestones
                    </a>
                    <a href="{{ route('student.consultations.index') }}" class="nav-link {{ request()->routeIs('student.consultations.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-week"></i> Consultations
                    </a>
                    <a href="{{ route('student.messages.index') }}" class="nav-link {{ request()->routeIs('student.messages.*') ? 'active' : '' }}">
                        <i class="bi bi-chat-dots"></i> Messages
                    </a>
                    <a href="{{ route('student.presentations.index') }}" class="nav-link {{ request()->routeIs('student.presentations.*') ? 'active' : '' }}">
                        <i class="bi bi-easel"></i> Presentations
                    </a>
                    <a href="{{ route('student.evaluations.index') }}" class="nav-link {{ request()->routeIs('student.evaluations.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check"></i> Evaluations
                    </a>
                @endif
            @endauth
        </nav>

        @auth
        <div class="sidebar-footer">
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start" style="color: var(--sidebar-text);">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
        @endauth
    </aside>

    {{-- Main Content --}}
    <div class="main-content">
        {{-- Top Navbar --}}
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="user-menu">
                @auth
                <span class="d-none d-md-inline text-muted" style="font-size:0.85rem">{{ Auth::user()->role->name }}</span>
                <div class="dropdown">
                    <button class="btn btn-link p-0 text-decoration-none" data-bs-toggle="dropdown">
                        <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="px-3 py-2">
                            <strong class="d-block">{{ Auth::user()->name }}</strong>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register</a>
                @endauth
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Page Content --}}
            @yield('content')
        </div>

        {{-- Footer --}}
        <footer class="main-footer">
            &copy; {{ date('Y') }} VUFYPMS — Virtual University FYP Management System
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>
</html>
