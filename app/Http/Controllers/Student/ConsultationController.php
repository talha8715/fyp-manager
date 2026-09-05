<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ConsultationSlot;
use App\Models\TeamMember;

class ConsultationController extends Controller
{
    public function index()
    {
        $team = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->first()?->team;

        $slots = collect();
        if ($team && $team->supervisor_id) {
            $slots = ConsultationSlot::where('supervisor_id', $team->supervisor_id)
                ->where('is_available', true)
                ->orderByRaw("FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')")
                ->orderBy('start_time')
                ->get();
        }

        return view('student.consultations.index', compact('team', 'slots'));
    }
}
