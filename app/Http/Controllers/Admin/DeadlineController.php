<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deadline;
use App\Models\Semester;
use Illuminate\Http\Request;

class DeadlineController extends Controller
{
    public function index()
    {
        $activeSemester = Semester::where('is_active', true)->first();
        $deadlines = Deadline::with('semester')
            ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
            ->orderBy('date')
            ->paginate(15);
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();

        return view('admin.deadlines.index', compact('deadlines', 'semesters', 'activeSemester'));
    }

    public function create()
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();
        return view('admin.deadlines.create', compact('semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:proposal_submission,document_upload,presentation,milestone,other',
            'date' => 'required|date',
        ]);

        Deadline::create($request->only('semester_id', 'name', 'type', 'date'));

        return redirect()->route('admin.deadlines.index')->with('success', 'Deadline created successfully.');
    }

    public function edit(Deadline $deadline)
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('start_date')->get();
        return view('admin.deadlines.edit', compact('deadline', 'semesters'));
    }

    public function update(Request $request, Deadline $deadline)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:proposal_submission,document_upload,presentation,milestone,other',
            'date' => 'required|date',
        ]);

        $deadline->update($request->only('semester_id', 'name', 'type', 'date'));

        return redirect()->route('admin.deadlines.index')->with('success', 'Deadline updated successfully.');
    }

    public function destroy(Deadline $deadline)
    {
        $deadline->delete();
        return redirect()->route('admin.deadlines.index')->with('success', 'Deadline deleted successfully.');
    }
}
