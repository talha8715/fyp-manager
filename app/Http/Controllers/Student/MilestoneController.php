<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\Semester;
use App\Models\TeamMember;
use App\Models\TeamMilestone;

class MilestoneController extends Controller
{
    public function index()
    {
        $team = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->first()?->team;

        $activeSemester = Semester::where('is_active', true)->first();

        $milestones = collect();
        if ($activeSemester) {
            $milestones = Milestone::where('semester_id', $activeSemester->id)
                ->orderBy('due_date')
                ->get()
                ->map(function ($milestone) use ($team) {
                    $milestone->teamStatus = $team
                        ? TeamMilestone::where('team_id', $team->id)
                            ->where('milestone_id', $milestone->id)
                            ->first()
                        : null;
                    return $milestone;
                });
        }

        return view('student.milestones.index', compact('milestones', 'team'));
    }
}
