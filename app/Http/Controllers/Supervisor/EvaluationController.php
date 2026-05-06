<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Team;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::where('evaluator_id', auth()->id())
            ->with(['team', 'presentation'])
            ->latest()
            ->paginate(15);

        $teams = Team::where('supervisor_id', auth()->id())->get();

        return view('supervisor.evaluations.index', compact('evaluations', 'teams'));
    }

    public function create()
    {
        $teams = Team::where('supervisor_id', auth()->id())
            ->with('proposal')
            ->get();

        return view('supervisor.evaluations.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'type' => 'required|in:proposal_defense,progress_review,final_defense',
            'marks' => 'required|numeric|min:0',
            'total_marks' => 'required|numeric|min:1|gte:marks',
            'comments' => 'nullable|string',
        ]);

        $team = Team::findOrFail($request->team_id);
        if ($team->supervisor_id !== auth()->id()) {
            abort(403);
        }

        // Prevent duplicate evaluations of the same type for the same team
        $exists = Evaluation::where('team_id', $request->team_id)
            ->where('evaluator_id', auth()->id())
            ->where('type', $request->type)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already submitted a ' . str_replace('_', ' ', $request->type) . ' evaluation for this team.');
        }

        Evaluation::create([
            'team_id' => $request->team_id,
            'evaluator_id' => auth()->id(),
            'type' => $request->type,
            'marks' => $request->marks,
            'total_marks' => $request->total_marks,
            'comments' => $request->comments,
        ]);

        return redirect()->route('supervisor.evaluations.index')
            ->with('success', 'Evaluation recorded.');
    }
}
