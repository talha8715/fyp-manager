<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'VUFYPMS') }} — FYP Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .hero-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(79,70,229,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(124,58,237,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .navbar-custom {
            background: transparent !important;
            padding: 1.25rem 0;
        }
        .navbar-custom .navbar-brand { color: #fff; font-weight: 700; font-size: 1.25rem; }
        .hero-content {
            padding: 6rem 0 4rem;
            position: relative;
            z-index: 1;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.1;
            letter-spacing: -1px;
        }
        .hero-content .gradient-text {
            background: linear-gradient(135deg, #818cf8, #a78bfa, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-content .lead {
            color: #94a3b8;
            font-size: 1.15rem;
            line-height: 1.7;
            max-width: 540px;
        }
        .feature-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 1rem;
            padding: 2rem;
            transition: all 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(79,70,229,0.3);
            transform: translateY(-4px);
        }
        .feature-card .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }
        .feature-card h5 { color: #f1f5f9; font-weight: 600; font-size: 1.05rem; }
        .feature-card p { color: #94a3b8; font-size: 0.9rem; margin: 0; line-height: 1.6; }
        .stats-section {
            padding: 4rem 0;
            background: rgba(255,255,255,0.02);
            border-top: 1px solid rgba(255,255,255,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .stat-item { text-align: center; }
        .stat-item .stat-number { font-size: 2.5rem; font-weight: 700; color: #818cf8; }
        .stat-item .stat-desc { color: #94a3b8; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
        .footer-section { padding: 2rem 0; border-top: 1px solid rgba(255,255,255,0.05); }
        .btn-glow {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 0.5rem;
            color: #fff;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(79,70,229,0.3);
        }
        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79,70,229,0.4);
            color: #fff;
        }
        .btn-outline-glow {
            border: 1px solid rgba(255,255,255,0.2);
            padding: 0.75rem 2rem;
            font-weight: 500;
            border-radius: 0.5rem;
            color: #e2e8f0;
            transition: all 0.3s;
        }
        .btn-outline-glow:hover {
            border-color: rgba(79,70,229,0.5);
            background: rgba(79,70,229,0.1);
            color: #fff;
        }
        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.25rem; }
            .hero-content { padding: 3rem 0 2rem; }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        {{-- Navbar --}}
        <nav class="navbar navbar-custom">
            <div class="container">
                <a class="navbar-brand" href="/"><i class="bi bi-mortarboard-fill me-2"></i>VUFYPMS</a>
                <div>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-glow btn-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-glow btn-sm me-2">Sign In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-glow btn-sm">Get Started</a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>

        {{-- Hero Content --}}
        <div class="container">
            <div class="hero-content">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <h1 class="mb-4">
                            Virtual University<br>
                            <span class="gradient-text">FYP Management</span><br>
                            System
                        </h1>
                        <p class="lead mb-4">
                            A comprehensive platform for managing Final Year Projects — from team formation
                            and proposal submission to milestone tracking, evaluations, and presentations.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('public.projects') }}" class="btn btn-glow">
                                <i class="bi bi-folder2-open me-2"></i>Browse Projects
                            </a>
                            <a href="{{ route('public.announcements') }}" class="btn btn-outline-glow">
                                <i class="bi bi-megaphone me-2"></i>Announcements
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Feature Cards --}}
            <div class="row g-4 pb-5">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: rgba(79,70,229,0.15); color: #818cf8;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5>Students</h5>
                        <p>Form teams, submit proposals, upload documents, track milestones, and communicate with supervisors seamlessly.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: rgba(16,185,129,0.15); color: #34d399;">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <h5>Supervisors</h5>
                        <p>Review proposals, track team progress, manage consultation slots, and evaluate student work with ease.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: rgba(245,158,11,0.15); color: #fbbf24;">
                            <i class="bi bi-gear-fill"></i>
                        </div>
                        <h5>Administrators</h5>
                        <p>Manage users, semesters, domains, allocations, generate reports, and oversee the entire FYP lifecycle.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer-section">
            <div class="container text-center">
                <small style="color: #64748b;">&copy; {{ date('Y') }} VUFYPMS — Virtual University of Pakistan. All rights reserved.</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
