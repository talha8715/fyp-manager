# VUFYPMS — Architecture Document

**Virtual University Final Year Project Management System**  
Laravel 12 · PHP 8.2+ · MySQL 8.0 · Bootstrap 5

---

## Table of Contents

1. [Overview](#1-overview)
2. [Architectural Pattern](#2-architectural-pattern)
3. [Directory Structure](#3-directory-structure)
4. [Request Lifecycle](#4-request-lifecycle)
5. [Authentication & Authorization](#5-authentication--authorization)
6. [Routing](#6-routing)
7. [Controllers](#7-controllers)
8. [Models & Relationships](#8-models--relationships)
9. [Database Schema](#9-database-schema)
10. [Frontend Layer](#10-frontend-layer)
11. [Middleware Stack](#11-middleware-stack)
12. [Data Flow (by user role)](#12-data-flow-by-user-role)
13. [Key Design Decisions](#13-key-design-decisions)

---

## 1. Overview

VUFYPMS is a monolithic web application following Laravel's MVC conventions. All business logic lives server-side; the browser receives fully-rendered HTML pages. There is no separate API, SPA, or build step — Bootstrap and Inter are loaded from CDN at runtime.

```
Browser ──HTTP──► Laravel Router ──► Middleware ──► Controller ──► Model ──► MySQL
                                                         │
                                                    Blade View
                                                         │
                                                HTTP Response ──► Browser
```

---

## 2. Architectural Pattern

**Model–View–Controller (MVC)** as provided by the Laravel framework.

| Layer | Responsibility |
|---|---|
| **Model** (Eloquent ORM) | Database interaction, relationships, business-rule helpers |
| **View** (Blade templates) | HTML rendering, role-specific UI, layouts |
| **Controller** | HTTP request handling, validation, calling models, returning views or redirects |

Additional Laravel layers in use:

| Component | Purpose |
|---|---|
| **Middleware** | Authentication, role-based access, account status check |
| **Service Providers** | Boot-time configuration (Bootstrap 5 pagination) |
| **Form Requests** | Centralised validation rules (where used) |
| **Seeders** | Reproducible sample data for development and testing |

---

## 3. Directory Structure

```
fyp-manager/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # 11 admin controllers
│   │   │   ├── Auth/           # 9 Breeze auth controllers
│   │   │   ├── Student/        # 8 student controllers
│   │   │   ├── Supervisor/     # 6 supervisor controllers
│   │   │   ├── ProfileController.php
│   │   │   └── PublicController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/           # Form request classes
│   ├── Models/                 # 18 Eloquent models
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   └── View/Components/        # (currently unused)
├── bootstrap/
│   ├── app.php                 # Application bootstrap, middleware registration
│   └── providers.php
├── config/                     # Laravel config files
├── database/
│   ├── factories/
│   ├── migrations/             # 18 application tables + 3 Laravel system tables
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php
│       ├── AdminSeeder.php
│       ├── ProjectDomainSeeder.php
│       ├── SemesterSeeder.php
│       └── SampleDataSeeder.php
├── public/                     # Web root — only entry point exposed to web server
│   └── index.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php   # Authenticated layout (sidebar + topbar)
│       │   └── guest.blade.php # Public/auth layout (centered card)
│       ├── admin/              # Admin Blade views
│       ├── student/            # Student Blade views
│       ├── supervisor/         # Supervisor Blade views
│       ├── profile/            # Shared profile views
│       ├── public/             # Unauthenticated public views
│       └── auth/               # Breeze auth views (login, register, etc.)
├── routes/
│   ├── web.php                 # All application routes
│   └── auth.php                # Breeze auth routes
└── storage/
    └── app/                    # Uploaded files
```

---

## 4. Request Lifecycle

```
1. Web server (Apache/Nginx) receives HTTP request
2. Routes to public/index.php
3. Laravel bootstraps the application (bootstrap/app.php)
4. HTTP Kernel runs global middleware pipeline
5. Router matches URI to a route in routes/web.php or routes/auth.php
6. Route-level middleware runs (auth, role:*)
7. Controller method is invoked
8. Controller reads/writes data via Eloquent models
9. Controller returns a Blade view (or redirect/JSON)
10. Response is sent to browser
```

---

## 5. Authentication & Authorization

### Authentication — Laravel Breeze

Session-based authentication using Laravel's built-in guards. Breeze provides:

- `RegisteredUserController` — creates User with assigned role
- `AuthenticatedSessionController` — login / logout
- `PasswordResetLinkController` + `NewPasswordController` — email-based reset
- `VerifyEmailController` — email verification
- `PasswordController` — authenticated password update

### Authorization — Custom RoleMiddleware

```
app/Http/Middleware/RoleMiddleware.php
```

Applied as `role:admin`, `role:supervisor`, or `role:student` on route groups.

**Logic:**

1. Reject unauthenticated requests → `403`
2. Eager-load `role` relation to avoid N+1 queries
3. Force logout if `user->is_active === false`
4. Check `user->role->name` against the allowed roles list → `403` on mismatch

### Role Helpers on `User` model

```php
$user->isAdmin()       // role->name === 'admin'
$user->isSupervisor()  // role->name === 'supervisor'
$user->isStudent()     // role->name === 'student'
$user->hasRole($role)  // generic check
```

---

## 6. Routing

All routes are defined in `routes/web.php` (application) and `routes/auth.php` (Breeze). There is no API route file.

### Route Groups

| Prefix | Middleware | Name prefix |
|---|---|---|
| `/` | — | — |
| `/dashboard` | `auth` | — |
| `/profile` | `auth` | `profile.` |
| `/admin` | `auth`, `role:admin` | `admin.` |
| `/student` | `auth`, `role:student` | `student.` |
| `/supervisor` | `auth`, `role:supervisor` | `supervisor.` |

### Route Summary (90+ routes)

| Module | Methods | Count |
|---|---|---|
| Auth (Breeze) | GET/POST | 16 |
| Profile | GET/PATCH/DELETE | 3 |
| Admin resources (users, domains, semesters, announcements, milestones, deadlines, presentations) | CRUD (except show) | 35 |
| Admin extra (allocations, reports, archives) | GET/POST | 4 |
| Student (teams, proposals, documents, milestones, messages, presentations, evaluations) | GET/POST/PUT/DELETE | 24 |
| Supervisor (proposals, progress, messages, consultations, evaluations) | GET/POST/PUT/DELETE | 19 |
| Public | GET | 3 |

---

## 7. Controllers

### Admin namespace (`App\Http\Controllers\Admin`)

| Controller | Responsibility |
|---|---|
| `DashboardController` | Stats summary: users, teams, proposals, domains, active semester |
| `UserController` | CRUD for all user accounts + role assignment |
| `SemesterController` | CRUD for academic semesters |
| `ProjectDomainController` | CRUD for project domains |
| `AnnouncementController` | CRUD for announcements + publish toggle |
| `MilestoneController` | CRUD for semester milestones |
| `DeadlineController` | CRUD for submission deadlines |
| `PresentationController` | CRUD for presentations + panel assignment |
| `AllocationController` | Assign supervisors to teams |
| `ReportController` | Aggregate stats view |
| `ArchiveController` | Historical/archived data view |

### Student namespace (`App\Http\Controllers\Student`)

| Controller | Responsibility |
|---|---|
| `DashboardController` | Team, proposal, messages, milestones summary |
| `TeamController` | Create team, invite/accept/reject members, leave/remove |
| `ProposalController` | Create, edit, submit, view feedback |
| `DocumentController` | Upload, list, download documents |
| `MilestoneController` | View team milestone progress |
| `MessageController` | Thread view, send message, AJAX fetch |
| `PresentationController` | View scheduled presentations |
| `EvaluationController` | View evaluation scores |

### Supervisor namespace (`App\Http\Controllers\Supervisor`)

| Controller | Responsibility |
|---|---|
| `DashboardController` | Teams, pending reviews, announcements summary |
| `ProposalController` | Review proposals — approve / reject / revise |
| `ProgressController` | Per-team milestone tracking + document download |
| `MessageController` | Thread view, send message, AJAX fetch |
| `ConsultationController` | Manage availability slots |
| `EvaluationController` | Create and view evaluations |

---

## 8. Models & Relationships

### All 18 application models

```
User  ──belongs_to──►  Role
User  ──has_many──►    Team (as supervisor)
User  ──has_many──►    TeamMember
User  ──has_many──►    Message (sender / receiver)
User  ──has_many──►    Announcement (created_by)
User  ──has_many──►    Evaluation (evaluator)
User  ──has_many──►    ConsultationSlot
User  ──has_many──►    Document (uploaded_by)
User  ──has_many──►    ProposalFeedback (supervisor)
User  ──has_many──►    PresentationPanel (supervisor)

Team  ──belongs_to──►  Semester
Team  ──belongs_to──►  User (supervisor)
Team  ──has_many──►    TeamMember
Team  ──has_one──►     Proposal
Team  ──has_many──►    Document
Team  ──has_many──►    TeamMilestone
Team  ──has_many──►    Presentation
Team  ──has_many──►    Evaluation
Team  ──has_many──►    Message

Proposal  ──belongs_to──►  Team
Proposal  ──belongs_to──►  ProjectDomain
Proposal  ──has_many──►    ProposalFeedback
Proposal  ──has_many──►    Document

Semester  ──has_many──►  Team
Semester  ──has_many──►  Milestone
Semester  ──has_many──►  Deadline
Semester  ──has_many──►  Presentation

Milestone  ──has_many──►  TeamMilestone
Presentation  ──has_many──►  PresentationPanel
Presentation  ──has_many──►  Evaluation
```

### Enum states

| Table | Column | Values |
|---|---|---|
| `teams` | `status` | `active`, `completed`, `disbanded` |
| `team_members` | `role` | `leader`, `member` |
| `team_members` | `status` | `pending`, `accepted`, `rejected` |
| `proposals` | `status` | `draft`, `submitted`, `under_review`, `approved`, `rejected`, `revision_required` |
| `proposal_feedbacks` | `action` | `approve`, `reject`, `revise` |
| `documents` | `type` | `proposal_doc`, `srs`, `design`, `progress_report`, `final_report`, `other` |
| `milestones` | `phase` | `proposal`, `development`, `testing`, `final` |
| `team_milestones` | `status` | `pending`, `in_progress`, `completed`, `overdue` |
| `announcements` | `audience` | `all`, `students`, `supervisors` |
| `presentations` | `type` | `proposal_defense`, `progress`, `final_defense` |
| `presentation_panels` | `role` | `chair`, `member` |
| `evaluations` | `type` | `proposal_defense`, `progress_review`, `final_defense` |

---

## 9. Database Schema

18 application tables plus 6 Laravel system tables (`users` base, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`).

### Foreign Key Cascade Behaviour

| Relationship | On Delete |
|---|---|
| `users.role_id → roles.id` | RESTRICT |
| `teams.semester_id → semesters.id` | CASCADE |
| `teams.supervisor_id → users.id` | SET NULL |
| `team_members.team_id → teams.id` | CASCADE |
| `proposals.team_id → teams.id` | CASCADE |
| `proposals.domain_id → project_domains.id` | RESTRICT |
| `documents.proposal_id → proposals.id` | SET NULL |
| `documents.uploaded_by → users.id` | CASCADE |
| `messages.team_id → teams.id` | SET NULL |
| `evaluations.presentation_id → presentations.id` | SET NULL |
| All other FK references | CASCADE |

### Unique Constraints

- `users.email`
- `roles.name`
- `project_domains.name`
- `team_members(team_id, user_id)`
- `team_milestones(team_id, milestone_id)`
- `presentation_panels(presentation_id, supervisor_id)`

---

## 10. Frontend Layer

The frontend is entirely server-rendered. No JavaScript build step or npm package is required.

| Asset | Source | Purpose |
|---|---|---|
| Bootstrap 5.3.3 CSS/JS | CDN (`cdn.jsdelivr.net`) | Responsive grid, components |
| Bootstrap Icons 1.11.3 | CDN | Sidebar and action icons |
| Inter (font) | Google Fonts CDN | Typography |
| Custom CSS | Inline `<style>` in `layouts/app.blade.php` | Sidebar theming, CSS custom properties |

### Layout files

| File | Used by |
|---|---|
| `resources/views/layouts/app.blade.php` | All authenticated routes |
| `resources/views/layouts/guest.blade.php` | Auth routes (login, register, etc.) |

Blade views extend one of these two layouts via `@extends('layouts.app')` / `@extends('layouts.guest')` and inject content through `@section('content')` / `@yield('content')`.

### Sidebar navigation

The sidebar in `app.blade.php` renders role-specific menu items using `@if(auth()->user()->isAdmin())` / `isSupervisor()` / `isStudent()` guards. Active state is determined by `request()->routeIs('admin.*')` etc.

---

## 11. Middleware Stack

### Global middleware (registered in `bootstrap/app.php`)

Standard Laravel web middleware: `EncryptCookies`, `AddQueuedCookiesToResponse`, `StartSession`, `ShareErrorsFromSession`, `VerifyCsrfToken`, `SubstituteBindings`.

### Route middleware

| Alias | Class | Applied to |
|---|---|---|
| `auth` | `Illuminate\Auth\Middleware\Authenticate` | All authenticated routes |
| `role` | `App\Http\Middleware\RoleMiddleware` | Admin / Student / Supervisor groups |
| `guest` | `RedirectIfAuthenticated` | Auth (login/register) routes |
| `verified` | `EnsureEmailIsVerified` | Email verification routes |
| `signed` | `ValidateSignature` | Verification email link |
| `throttle` | `ThrottleRequests` | Verification send + email endpoints |

---

## 12. Data Flow (by user role)

### Admin — User Management

```
Admin form POST /admin/users
  └─► UserController@store
        ├─► Validate request (name, email, role_id, password)
        ├─► User::create([...])
        └─► Redirect → admin.users.index with success flash
```

### Student — Proposal Submission

```
Student POST /student/proposals/submit
  └─► ProposalController@submit
        ├─► Fetch team's proposal (must be in 'draft' state)
        ├─► Proposal::update(['status' => 'submitted', 'submitted_at' => now()])
        └─► Redirect → student.proposals.index
```

### Supervisor — Proposal Review

```
Supervisor POST /supervisor/proposals/{proposal}/review
  └─► ProposalController@submitReview
        ├─► Validate comments + action (approve|reject|revise)
        ├─► ProposalFeedback::create([...])
        ├─► Proposal::update(['status' => mapped_status])
        └─► Redirect → supervisor.proposals.index
```

### Proposal Status State Machine

```
draft
  └──[submit]──► submitted
                   └──[review start]──► under_review
                                          ├──[approve]──► approved
                                          ├──[reject]───► rejected
                                          └──[revise]───► revision_required
                                                             └──[resubmit]──► submitted
```

---

## 13. Key Design Decisions

| Decision | Rationale |
|---|---|
| **No JavaScript build step** | Reduces setup friction; Bootstrap CDN is sufficient for the feature set |
| **Custom `RoleMiddleware` over Laravel Gates/Policies** | Simple three-role model where route-group protection is enough |
| **Explicit `$table` on `ProposalFeedback`** | Laravel treats "feedback" as uncountable, resolving to `proposal_feedback`; explicit override fixes this |
| **`Bootstrap::useBootstrapFive()` in `AppServiceProvider`** | Ensures pagination links render with Bootstrap 5 classes |
| **Seeders as reproducible fixtures** | `migrate:fresh --seed` gives a clean, predictable state for development and testing every time |
| **No real-time messaging (WebSocket)** | Out of scope; messages are polled via a lightweight AJAX `fetchMessages` endpoint |
| **Single `users` table for all roles** | Avoids polymorphic complexity; role-specific fields (`student_id`, `employee_id`) are nullable |
