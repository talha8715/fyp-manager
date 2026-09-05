<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Milestone;
use App\Models\Semester;
use App\Models\Team;
use App\Models\TeamMilestone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgressController extends Controller
{
    public function index()
    {
        $teams = Team::where('supervisor_id', auth()->id())
            ->with(['proposal', 'acceptedMembers.user', 'milestones.milestone'])
            ->latest()
            ->paginate(15);

        foreach ($teams as $team) {
            $this->ensureTeamMilestones($team);
            $team->load('milestones.milestone');
        }

        return view('supervisor.progress.index', compact('teams'));
    }

    public function show(Team $team)
    {
        if ($team->supervisor_id !== auth()->id()) {
            abort(403);
        }

        $this->ensureTeamMilestones($team);

        $team->load([
            'acceptedMembers.user',
            'proposal.domain',
            'documents.uploader',
            'milestones.milestone',
        ]);

        return view('supervisor.progress.show', compact('team'));
    }

    private function ensureTeamMilestones(Team $team): void
    {
        $activeSemester = Semester::where('is_active', true)->first();
        if (!$activeSemester) {
            return;
        }

        $milestoneIds = Milestone::where('semester_id', $activeSemester->id)->pluck('id');

        foreach ($milestoneIds as $milestoneId) {
            TeamMilestone::firstOrCreate([
                'team_id' => $team->id,
                'milestone_id' => $milestoneId,
            ], ['status' => 'pending']);
        }
    }

    public function updateMilestone(Request $request, TeamMilestone $teamMilestone)
    {
        if ($teamMilestone->team->supervisor_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,overdue',
            'remarks' => 'nullable|string',
        ]);

        $data = [
            'status' => $request->status,
            'remarks' => $request->remarks,
        ];

        if ($request->status === 'completed') {
            $data['completed_at'] = now();
        } else {
            $data['completed_at'] = null;
        }

        $teamMilestone->update($data);

        return back()->with('success', 'Milestone status updated.');
    }

    public function downloadDocument(Document $document)
    {
        // Verify the document belongs to a team supervised by this user
        if ($document->team->supervisor_id !== auth()->id()) {
            abort(403);
        }

        if (!Storage::disk('local')->exists($document->file_path)) {
            return back()->with('error', 'File not found.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
