<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\Team;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    public function index(Request $request)
    {
        $semesters = Semester::orderByDesc('start_date')->get();
        $selectedSemester = $request->semester_id
            ? Semester::find($request->semester_id)
            : Semester::where('is_active', false)->orderByDesc('start_date')->first();

        $teams = collect();
        if ($selectedSemester) {
            $query = Team::where('semester_id', $selectedSemester->id)
                ->with(['supervisor', 'acceptedMembers.user', 'proposal.domain']);

            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('name', 'like', "%{$s}%")
                      ->orWhereHas('proposal', fn($pq) => $pq->where('title', 'like', "%{$s}%"));
                });
            }

            $teams = $query->latest()->paginate(15)->withQueryString();
        }

        return view('admin.archives.index', compact('semesters', 'selectedSemester', 'teams'));
    }
}
