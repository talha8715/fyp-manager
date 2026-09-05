<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Student;
use App\Http\Controllers\Supervisor;
use Illuminate\Support\Facades\Route;

// ── Public Routes ──
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/announcements', [PublicController::class, 'announcements'])->name('public.announcements');
Route::get('/projects', [PublicController::class, 'projects'])->name('public.projects');

// ── Authenticated: Dashboard redirect based on role ──
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) return redirect()->route('admin.dashboard');
    if ($user->isSupervisor()) return redirect()->route('supervisor.dashboard');
    return redirect()->route('student.dashboard');
})->middleware(['auth'])->name('dashboard');

// ── Profile (all authenticated users) ──
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Admin Routes ──
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', Admin\UserController::class)->except('show');
    Route::resource('domains', Admin\ProjectDomainController::class)->except('show');
    Route::resource('semesters', Admin\SemesterController::class)->except('show');
    Route::resource('announcements', Admin\AnnouncementController::class)->except('show');

    Route::resource('milestones', Admin\MilestoneController::class)->except('show');
    Route::resource('deadlines', Admin\DeadlineController::class)->except('show');
    Route::resource('presentations', Admin\PresentationController::class)->except('show');

    Route::get('/allocations', [Admin\AllocationController::class, 'index'])->name('allocations.index');
    Route::post('/allocations/{team}/assign', [Admin\AllocationController::class, 'assign'])->name('allocations.assign');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/archives', [Admin\ArchiveController::class, 'index'])->name('archives.index');
});

// ── Student Routes ──
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');

    // Teams
    Route::get('/teams', [Student\TeamController::class, 'index'])->name('teams.index');
    Route::get('/teams/create', [Student\TeamController::class, 'create'])->name('teams.create');
    Route::post('/teams', [Student\TeamController::class, 'store'])->name('teams.store');
    Route::get('/teams/search-students', [Student\TeamController::class, 'searchStudents'])->name('teams.searchStudents');
    Route::post('/teams/invite', [Student\TeamController::class, 'invite'])->name('teams.invite');
    Route::post('/teams/accept/{teamMember}', [Student\TeamController::class, 'acceptInvitation'])->name('teams.accept');
    Route::post('/teams/reject/{teamMember}', [Student\TeamController::class, 'rejectInvitation'])->name('teams.reject');
    Route::delete('/teams/remove/{teamMember}', [Student\TeamController::class, 'removeMember'])->name('teams.removeMember');
    Route::post('/teams/leave', [Student\TeamController::class, 'leaveTeam'])->name('teams.leave');

    // Proposals
    Route::get('/proposals', [Student\ProposalController::class, 'index'])->name('proposals.index');
    Route::get('/proposals/create', [Student\ProposalController::class, 'create'])->name('proposals.create');
    Route::post('/proposals', [Student\ProposalController::class, 'store'])->name('proposals.store');
    Route::get('/proposals/edit', [Student\ProposalController::class, 'edit'])->name('proposals.edit');
    Route::put('/proposals', [Student\ProposalController::class, 'update'])->name('proposals.update');
    Route::post('/proposals/submit', [Student\ProposalController::class, 'submit'])->name('proposals.submit');

    // Documents
    Route::get('/documents', [Student\DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/upload', [Student\DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [Student\DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [Student\DocumentController::class, 'download'])->name('documents.download');

    // Milestones
    Route::get('/milestones', [Student\MilestoneController::class, 'index'])->name('milestones.index');

    // Consultations (read-only)
    Route::get('/consultations', [Student\ConsultationController::class, 'index'])->name('consultations.index');

    // Messages
    Route::get('/messages', [Student\MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [Student\MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/thread/{user}', [Student\MessageController::class, 'thread'])->name('messages.thread');
    Route::get('/messages/fetch/{user}', [Student\MessageController::class, 'fetchMessages'])->name('messages.fetch');

    // Presentations & Evaluations (read-only)
    Route::get('/presentations', [Student\PresentationController::class, 'index'])->name('presentations.index');
    Route::get('/evaluations', [Student\EvaluationController::class, 'index'])->name('evaluations.index');
});

// ── Supervisor Routes ──
Route::middleware(['auth', 'role:supervisor'])->prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('/dashboard', [Supervisor\DashboardController::class, 'index'])->name('dashboard');

    // Proposals
    Route::get('/proposals', [Supervisor\ProposalController::class, 'index'])->name('proposals.index');
    Route::get('/proposals/{proposal}/review', [Supervisor\ProposalController::class, 'review'])->name('proposals.review');
    Route::post('/proposals/{proposal}/review', [Supervisor\ProposalController::class, 'submitReview'])->name('proposals.submitReview');

    // Progress Tracking
    Route::get('/progress', [Supervisor\ProgressController::class, 'index'])->name('progress.index');
    Route::get('/progress/{team}', [Supervisor\ProgressController::class, 'show'])->name('progress.show');
    Route::put('/progress/milestone/{teamMilestone}', [Supervisor\ProgressController::class, 'updateMilestone'])->name('progress.updateMilestone');
    Route::get('/progress/document/{document}/download', [Supervisor\ProgressController::class, 'downloadDocument'])->name('progress.downloadDocument');

    // Messages
    Route::get('/messages', [Supervisor\MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [Supervisor\MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/thread/{user}', [Supervisor\MessageController::class, 'thread'])->name('messages.thread');
    Route::get('/messages/fetch/{user}', [Supervisor\MessageController::class, 'fetchMessages'])->name('messages.fetch');

    // Consultations
    Route::get('/consultations', [Supervisor\ConsultationController::class, 'index'])->name('consultations.index');
    Route::post('/consultations', [Supervisor\ConsultationController::class, 'store'])->name('consultations.store');
    Route::delete('/consultations/{slot}', [Supervisor\ConsultationController::class, 'destroy'])->name('consultations.destroy');
    Route::post('/consultations/{slot}/toggle', [Supervisor\ConsultationController::class, 'toggleAvailability'])->name('consultations.toggle');

    // Presentations (read-only)
    Route::get('/presentations', [Supervisor\PresentationController::class, 'index'])->name('presentations.index');

    // Evaluations
    Route::get('/evaluations', [Supervisor\EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('/evaluations/create', [Supervisor\EvaluationController::class, 'create'])->name('evaluations.create');
    Route::post('/evaluations', [Supervisor\EvaluationController::class, 'store'])->name('evaluations.store');
});

require __DIR__.'/auth.php';
