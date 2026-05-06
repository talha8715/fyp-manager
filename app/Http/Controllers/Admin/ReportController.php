<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Team;
use App\Models\User;
use App\Models\ProjectDomain;
use App\Models\Semester;

class ReportController extends Controller
{
    public function index()
    {
        $activeSemester = Semester::where('is_active', true)->first();

        // Counts scoped to active semester
        $totalStudents = User::whereHas('role', fn($q) => $q->where('name', 'student'))->where('is_active', true)->count();
        $totalSupervisors = User::whereHas('role', fn($q) => $q->where('name', 'supervisor'))->where('is_active', true)->count();
        $totalTeams = $activeSemester ? Team::where('semester_id', $activeSemester->id)->count() : Team::count();
        $totalProposals = $activeSemester
            ? Proposal::whereHas('team', fn($q) => $q->where('semester_id', $activeSemester->id))->count()
            : Proposal::count();

        // Proposal status breakdown (scoped to active semester)
        $proposalQuery = Proposal::query();
        if ($activeSemester) {
            $proposalQuery->whereHas('team', fn($q) => $q->where('semester_id', $activeSemester->id));
        }
        $proposalStatuses = $proposalQuery->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Teams per domain
        $domainStats = ProjectDomain::withCount('proposals')->orderByDesc('proposals_count')->get();

        // Supervisor load
        $supervisorLoad = User::whereHas('role', fn($q) => $q->where('name', 'supervisor'))
            ->withCount('supervisedTeams')
            ->orderByDesc('supervised_teams_count')
            ->get();

        return view('admin.reports.index', compact(
            'totalStudents', 'totalSupervisors', 'totalTeams', 'totalProposals',
            'proposalStatuses', 'domainStats', 'supervisorLoad', 'activeSemester'
        ));
    }
}
