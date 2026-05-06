<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\ProposalFeedback;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function index()
    {
        $proposals = Proposal::whereHas('team', fn($q) => $q->where('supervisor_id', auth()->id()))
            ->with(['team.acceptedMembers.user', 'domain'])
            ->latest()
            ->paginate(15);

        return view('supervisor.proposals.index', compact('proposals'));
    }

    public function review(Proposal $proposal)
    {
        if ($proposal->team->supervisor_id !== auth()->id()) {
            abort(403);
        }

        $proposal->load(['team.acceptedMembers.user', 'domain', 'feedbacks.supervisor', 'documents']);

        return view('supervisor.proposals.review', compact('proposal'));
    }

    public function submitReview(Request $request, Proposal $proposal)
    {
        if ($proposal->team->supervisor_id !== auth()->id()) {
            abort(403);
        }

        // Only allow reviewing submitted proposals
        if ($proposal->status !== 'submitted') {
            return back()->with('error', 'This proposal cannot be reviewed in its current status.');
        }

        $request->validate([
            'action' => 'required|in:approve,reject,revise',
            'comments' => 'required|string',
        ]);

        ProposalFeedback::create([
            'proposal_id' => $proposal->id,
            'supervisor_id' => auth()->id(),
            'comments' => $request->comments,
            'action' => $request->action,
        ]);

        $statusMap = [
            'approve' => 'approved',
            'reject' => 'rejected',
            'revise' => 'revision_required',
        ];

        $proposal->update([
            'status' => $statusMap[$request->action],
        ]);

        return redirect()->route('supervisor.proposals.index')
            ->with('success', 'Review submitted. Proposal status: ' . $statusMap[$request->action]);
    }
}
