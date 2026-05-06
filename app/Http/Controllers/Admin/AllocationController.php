<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use App\Models\Semester;
use Illuminate\Http\Request;

class AllocationController extends Controller
{
    public function index()
    {
        $activeSemester = Semester::where('is_active', true)->first();
        $teams = Team::with(['supervisor', 'semester', 'acceptedMembers.user'])
            ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
            ->latest()->paginate(15);
        $supervisors = User::whereHas('role', fn($q) => $q->where('name', 'supervisor'))->get();

        return view('admin.allocations.index', compact('teams', 'supervisors', 'activeSemester'));
    }

    public function assign(Request $request, Team $team)
    {
        $request->validate([
            'supervisor_id' => 'required|exists:users,id',
        ]);

        // Verify the user actually has the supervisor role
        $supervisor = User::whereHas('role', fn($q) => $q->where('name', 'supervisor'))
            ->where('id', $request->supervisor_id)
            ->first();

        if (!$supervisor) {
            return back()->with('error', 'Selected user is not a supervisor.');
        }

        $team->update(['supervisor_id' => $request->supervisor_id]);

        return back()->with('success', 'Supervisor assigned successfully.');
    }
}
