<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Proposal;
use App\Models\Team;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalTeams = Team::where('supervisor_id', $user->id)->count();
        $pendingProposals = Proposal::whereHas('team', fn($q) => $q->where('supervisor_id', $user->id))
            ->where('status', 'submitted')
            ->count();
        $approvedProposals = Proposal::whereHas('team', fn($q) => $q->where('supervisor_id', $user->id))
            ->where('status', 'approved')
            ->count();
        $teams = Team::where('supervisor_id', $user->id)
            ->with(['proposal', 'acceptedMembers.user'])
            ->latest()
            ->take(10)
            ->get();

        $announcements = Announcement::where('is_published', true)
            ->where(fn($q) => $q->where('audience', 'all')->orWhere('audience', 'supervisors'))
            ->latest()
            ->take(5)
            ->get();

        return view('supervisor.dashboard', compact('totalTeams', 'pendingProposals', 'approvedProposals', 'teams', 'announcements'));
    }
}
