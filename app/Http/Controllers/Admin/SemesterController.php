<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\Deadline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SemesterController extends Controller
{
    public function index()
    {
        $semesters = Semester::withCount('teams')->latest()->paginate(15);
        return view('admin.semesters.index', compact('semesters'));
    }

    public function create()
    {
        return view('admin.semesters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($request) {
            if ($request->boolean('is_active')) {
                Semester::where('is_active', true)->update(['is_active' => false]);
            }

            Semester::create([
                'name' => $request->name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_active' => $request->boolean('is_active'),
            ]);
        });

        return redirect()->route('admin.semesters.index')->with('success', 'Semester created successfully.');
    }

    public function edit(Semester $semester)
    {
        $deadlines = $semester->deadlines()->orderBy('date')->get();
        return view('admin.semesters.edit', compact('semester', 'deadlines'));
    }

    public function update(Request $request, Semester $semester)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($request, $semester) {
            if ($request->boolean('is_active')) {
                Semester::where('is_active', true)->where('id', '!=', $semester->id)
                    ->update(['is_active' => false]);
            }

            $semester->update([
                'name' => $request->name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_active' => $request->boolean('is_active'),
            ]);
        });

        return redirect()->route('admin.semesters.index')->with('success', 'Semester updated successfully.');
    }

    public function destroy(Semester $semester)
    {
        if ($semester->teams()->exists()) {
            return back()->with('error', 'Cannot delete semester with existing teams.');
        }

        if ($semester->milestones()->exists()) {
            return back()->with('error', 'Cannot delete semester with existing milestones.');
        }

        if ($semester->deadlines()->exists()) {
            return back()->with('error', 'Cannot delete semester with existing deadlines.');
        }

        $semester->delete();
        return redirect()->route('admin.semesters.index')->with('success', 'Semester deleted successfully.');
    }
}
