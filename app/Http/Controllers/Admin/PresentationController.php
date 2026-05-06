<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presentation;
use App\Models\PresentationPanel;
use App\Models\Semester;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class PresentationController extends Controller
{
    public function index()
    {
        $activeSemester = Semester::where('is_active', true)->first();
        $presentations = Presentation::with(['team', 'semester', 'panels.supervisor'])
            ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
            ->orderBy('scheduled_at')
            ->paginate(15);

        return view('admin.presentations.index', compact('presentations', 'activeSemester'));
    }

    public function create()
    {
        $activeSemester = Semester::where('is_active', true)->first();
        $teams = Team::when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
            ->with('proposal')
            ->get();
        $supervisors = User::whereHas('role', fn($q) => $q->where('name', 'supervisor'))->where('is_active', true)->get();
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();

        return view('admin.presentations.create', compact('teams', 'supervisors', 'semesters', 'activeSemester'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'semester_id' => 'required|exists:semesters,id',
            'type' => 'required|in:proposal_defense,progress_review,final_defense',
            'scheduled_at' => 'required|date',
            'venue_or_link' => 'nullable|string|max:255',
            'panel_members' => 'nullable|array',
            'panel_members.*' => 'exists:users,id',
        ]);

        $presentation = Presentation::create($request->only('team_id', 'semester_id', 'type', 'scheduled_at', 'venue_or_link'));

        // Add panel members
        if ($request->has('panel_members')) {
            foreach ($request->panel_members as $supervisorId) {
                PresentationPanel::create([
                    'presentation_id' => $presentation->id,
                    'supervisor_id' => $supervisorId,
                    'role' => 'panelist',
                ]);
            }
        }

        return redirect()->route('admin.presentations.index')->with('success', 'Presentation scheduled successfully.');
    }

    public function edit(Presentation $presentation)
    {
        $presentation->load('panels');
        $activeSemester = Semester::where('is_active', true)->first();
        $teams = Team::when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
            ->with('proposal')
            ->get();
        $supervisors = User::whereHas('role', fn($q) => $q->where('name', 'supervisor'))->where('is_active', true)->get();
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();

        return view('admin.presentations.edit', compact('presentation', 'teams', 'supervisors', 'semesters', 'activeSemester'));
    }

    public function update(Request $request, Presentation $presentation)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'semester_id' => 'required|exists:semesters,id',
            'type' => 'required|in:proposal_defense,progress_review,final_defense',
            'scheduled_at' => 'required|date',
            'venue_or_link' => 'nullable|string|max:255',
            'panel_members' => 'nullable|array',
            'panel_members.*' => 'exists:users,id',
        ]);

        $presentation->update($request->only('team_id', 'semester_id', 'type', 'scheduled_at', 'venue_or_link'));

        // Sync panel members
        $presentation->panels()->delete();
        if ($request->has('panel_members')) {
            foreach ($request->panel_members as $supervisorId) {
                PresentationPanel::create([
                    'presentation_id' => $presentation->id,
                    'supervisor_id' => $supervisorId,
                    'role' => 'panelist',
                ]);
            }
        }

        return redirect()->route('admin.presentations.index')->with('success', 'Presentation updated successfully.');
    }

    public function destroy(Presentation $presentation)
    {
        if ($presentation->evaluations()->exists()) {
            return back()->with('error', 'Cannot delete presentation with existing evaluations.');
        }

        $presentation->panels()->delete();
        $presentation->delete();

        return redirect()->route('admin.presentations.index')->with('success', 'Presentation deleted successfully.');
    }
}
