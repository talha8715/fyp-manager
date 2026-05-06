<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\TeamMember;

class EvaluationController extends Controller
{
    public function index()
    {
        $team = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->first()?->team;

        $evaluations = $team
            ? Evaluation::where('team_id', $team->id)
                ->with(['evaluator', 'presentation'])
                ->latest()
                ->get()
            : collect();

        return view('student.evaluations.index', compact('evaluations', 'team'));
    }
}
