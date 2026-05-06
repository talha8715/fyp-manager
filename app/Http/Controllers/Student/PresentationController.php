<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Presentation;
use App\Models\TeamMember;

class PresentationController extends Controller
{
    public function index()
    {
        $team = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->first()?->team;

        $presentations = $team
            ? Presentation::where('team_id', $team->id)
                ->with(['panels.supervisor', 'semester'])
                ->orderBy('scheduled_at')
                ->get()
            : collect();

        return view('student.presentations.index', compact('presentations', 'team'));
    }
}
