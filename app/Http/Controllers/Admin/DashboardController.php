<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Team;
use App\Models\Proposal;
use App\Models\ProjectDomain;
use App\Models\Semester;

class DashboardController extends Controller
{
    public function index()
    {
        $activeSemester = Semester::where('is_active', true)->first();

        $totalUsers = User::count();
        $totalTeams = $activeSemester ? Team::where('semester_id', $activeSemester->id)->count() : Team::count();
        $totalProposals = $activeSemester
            ? Proposal::whereHas('team', fn($q) => $q->where('semester_id', $activeSemester->id))->count()
            : Proposal::count();
        $totalDomains = ProjectDomain::count();
        $pendingProposals = $activeSemester
            ? Proposal::whereHas('team', fn($q) => $q->where('semester_id', $activeSemester->id))
                ->where('status', 'submitted')->count()
            : Proposal::where('status', 'submitted')->count();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalTeams', 'totalProposals', 'totalDomains', 'pendingProposals', 'activeSemester'
        ));
    }
}
