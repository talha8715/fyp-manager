<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ProjectDomain;
use App\Models\Proposal;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    private function getStudentTeam()
    {
        $membership = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->first();

        return $membership?->team;
    }

    public function index()
    {
        $team = $this->getStudentTeam();
        $proposal = $team?->proposal()->with(['domain', 'feedbacks.supervisor'])->first();

        return view('student.proposals.index', compact('team', 'proposal'));
    }

    public function create()
    {
        $team = $this->getStudentTeam();
        if (!$team) {
            return redirect()->route('student.teams.index')
                ->with('error', 'You must be in a team to submit a proposal.');
        }

        if ($team->proposal) {
            return redirect()->route('student.proposals.index')
                ->with('error', 'Your team already has a proposal.');
        }

        $domains = ProjectDomain::orderBy('name')->get();

        return view('student.proposals.create', compact('team', 'domains'));
    }

    public function store(Request $request)
    {
        $team = $this->getStudentTeam();
        if (!$team || $team->proposal) {
            return redirect()->route('student.proposals.index');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string|min:50',
            'domain_id' => 'required|exists:project_domains,id',
            'tools_technologies' => 'nullable|string|max:500',
        ]);

        Proposal::create([
            'team_id' => $team->id,
            'title' => $request->title,
            'abstract' => $request->abstract,
            'domain_id' => $request->domain_id,
            'tools_technologies' => $request->tools_technologies,
            'status' => 'draft',
        ]);

        return redirect()->route('student.proposals.index')
            ->with('success', 'Proposal created as draft.');
    }

    public function edit()
    {
        $team = $this->getStudentTeam();
        $proposal = $team?->proposal;

        if (!$proposal || !in_array($proposal->status, ['draft', 'revision_required'])) {
            return redirect()->route('student.proposals.index')
                ->with('error', 'Proposal cannot be edited.');
        }

        $domains = ProjectDomain::orderBy('name')->get();

        return view('student.proposals.edit', compact('proposal', 'domains'));
    }

    public function update(Request $request)
    {
        $team = $this->getStudentTeam();
        $proposal = $team?->proposal;

        if (!$proposal || !in_array($proposal->status, ['draft', 'revision_required'])) {
            return redirect()->route('student.proposals.index');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string|min:50',
            'domain_id' => 'required|exists:project_domains,id',
            'tools_technologies' => 'nullable|string|max:500',
        ]);

        $proposal->update($request->only('title', 'abstract', 'domain_id', 'tools_technologies'));

        return redirect()->route('student.proposals.index')
            ->with('success', 'Proposal updated.');
    }

    public function submit()
    {
        $team = $this->getStudentTeam();
        $proposal = $team?->proposal;

        if (!$proposal || !in_array($proposal->status, ['draft', 'revision_required'])) {
            return back()->with('error', 'Cannot submit this proposal.');
        }

        // Ensure team has a supervisor assigned
        if (!$team->supervisor_id) {
            return back()->with('error', 'Your team must have a supervisor assigned before submitting a proposal.');
        }

        $proposal->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()->route('student.proposals.index')
            ->with('success', 'Proposal submitted for review.');
    }
}
