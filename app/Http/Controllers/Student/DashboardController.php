<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Milestone;
use App\Models\Semester;
use App\Models\TeamMember;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $membership = TeamMember::with(['team.supervisor', 'team.proposal', 'team.acceptedMembers.user'])
            ->where('user_id', $user->id)
            ->where('status', 'accepted')
            ->first();

        $team = $membership?->team;
        $proposal = $team?->proposal;

        $activeSemester = Semester::where('is_active', true)->first();

        $upcomingMilestones = collect();
        if ($activeSemester) {
            $upcomingMilestones = Milestone::where('semester_id', $activeSemester->id)
                ->where('due_date', '>=', now())
                ->orderBy('due_date')
                ->take(5)
                ->get();
        }

        $announcements = Announcement::where('is_published', true)
            ->where(fn($q) => $q->where('audience', 'all')->orWhere('audience', 'students'))
            ->latest()
            ->take(5)
            ->get();

        $pendingInvitations = TeamMember::where('user_id', $user->id)
            ->where('status', 'pending')
            ->with('team')
            ->get();

        $unreadMessages = $user->receivedMessages()->where('is_read', false)->count();

        return view('student.dashboard', compact(
            'team', 'proposal', 'upcomingMilestones',
            'announcements', 'pendingInvitations', 'unreadMessages'
        ));
    }
}
