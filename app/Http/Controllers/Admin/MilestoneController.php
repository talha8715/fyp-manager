<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\Semester;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function index()
    {
        $activeSemester = Semester::where('is_active', true)->first();
        $milestones = Milestone::with('semester')
            ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
            ->orderBy('due_date')
            ->paginate(15);
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();

        return view('admin.milestones.index', compact('milestones', 'semesters', 'activeSemester'));
    }

    public function create()
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();
        return view('admin.milestones.create', compact('semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'phase' => 'required|in:proposal,development,testing,deployment,final',
        ]);

        Milestone::create($request->only('semester_id', 'name', 'description', 'due_date', 'phase'));

        return redirect()->route('admin.milestones.index')->with('success', 'Milestone created successfully.');
    }

    public function edit(Milestone $milestone)
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();
        return view('admin.milestones.edit', compact('milestone', 'semesters'));
    }

    public function update(Request $request, Milestone $milestone)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'phase' => 'required|in:proposal,development,testing,deployment,final',
        ]);

        $milestone->update($request->only('semester_id', 'name', 'description', 'due_date', 'phase'));

        return redirect()->route('admin.milestones.index')->with('success', 'Milestone updated successfully.');
    }

    public function destroy(Milestone $milestone)
    {
        if ($milestone->teamMilestones()->exists()) {
            return back()->with('error', 'Cannot delete milestone with team progress records.');
        }

        $milestone->delete();
        return redirect()->route('admin.milestones.index')->with('success', 'Milestone deleted successfully.');
    }
}
