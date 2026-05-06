<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $membership = TeamMember::with(['team.supervisor', 'team.semester', 'team.acceptedMembers.user', 'team.members.user', 'team.proposal'])
            ->where('user_id', $user->id)
            ->where('status', 'accepted')
            ->first();

        $team = $membership?->team;
        $isLeader = $membership?->role === 'leader';

        $pendingInvitations = TeamMember::with('team')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        return view('student.teams.index', compact('team', 'isLeader', 'pendingInvitations'));
    }

    public function create()
    {
        $hasTeam = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->exists();

        if ($hasTeam) {
            return redirect()->route('student.teams.index')
                ->with('error', 'You are already part of a team.');
        }

        return view('student.teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $activeSemester = Semester::where('is_active', true)->firstOrFail();

        $hasTeam = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->exists();

        if ($hasTeam) {
            return back()->with('error', 'You are already part of a team.');
        }

        $team = Team::create([
            'name' => $request->name,
            'semester_id' => $activeSemester->id,
            'status' => 'active',
        ]);

        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => auth()->id(),
            'role' => 'leader',
            'status' => 'accepted',
        ]);

        return redirect()->route('student.teams.index')
            ->with('success', 'Team created successfully. You are the team leader.');
    }

    public function searchStudents(Request $request)
    {
        $search = $request->get('q', '');
        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $students = User::whereHas('role', fn($q) => $q->where('name', 'student'))
            ->where('id', '!=', auth()->id())
            ->where('is_active', true)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            })
            ->whereDoesntHave('teamMemberships', function ($q) {
                $q->where('status', 'accepted');
            })
            ->take(10)
            ->get(['id', 'name', 'email', 'student_id']);

        return response()->json($students);
    }

    public function invite(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Verify the invited user is an active student
        $invitee = User::where('id', $request->user_id)
            ->where('is_active', true)
            ->whereHas('role', fn($q) => $q->where('name', 'student'))
            ->first();

        if (!$invitee) {
            return response()->json(['error' => 'User is not a valid active student.'], 422);
        }

        $membership = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->where('role', 'leader')
            ->firstOrFail();

        // Enforce team size limit (max 4 members)
        $currentCount = TeamMember::where('team_id', $membership->team_id)
            ->whereIn('status', ['accepted', 'pending'])
            ->count();

        if ($currentCount >= 4) {
            return response()->json(['error' => 'Team is full. Maximum 4 members allowed.'], 422);
        }

        $alreadyMember = TeamMember::where('team_id', $membership->team_id)
            ->where('user_id', $request->user_id)
            ->exists();

        if ($alreadyMember) {
            return response()->json(['error' => 'User is already invited or a member.'], 422);
        }

        $alreadyInTeam = TeamMember::where('user_id', $request->user_id)
            ->where('status', 'accepted')
            ->exists();

        if ($alreadyInTeam) {
            return response()->json(['error' => 'User is already in another team.'], 422);
        }

        TeamMember::create([
            'team_id' => $membership->team_id,
            'user_id' => $request->user_id,
            'role' => 'member',
            'status' => 'pending',
        ]);

        return response()->json(['success' => 'Invitation sent.']);
    }

    public function acceptInvitation(TeamMember $teamMember)
    {
        if ($teamMember->user_id !== auth()->id() || $teamMember->status !== 'pending') {
            abort(403);
        }

        $alreadyInTeam = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->exists();

        if ($alreadyInTeam) {
            return back()->with('error', 'You are already in a team.');
        }

        $teamMember->update(['status' => 'accepted']);

        return back()->with('success', 'You have joined the team.');
    }

    public function rejectInvitation(TeamMember $teamMember)
    {
        if ($teamMember->user_id !== auth()->id() || $teamMember->status !== 'pending') {
            abort(403);
        }

        $teamMember->update(['status' => 'rejected']);

        return back()->with('success', 'Invitation rejected.');
    }

    public function removeMember(TeamMember $teamMember)
    {
        $leader = TeamMember::where('user_id', auth()->id())
            ->where('team_id', $teamMember->team_id)
            ->where('role', 'leader')
            ->where('status', 'accepted')
            ->firstOrFail();

        if ($teamMember->role === 'leader') {
            return back()->with('error', 'Cannot remove the team leader.');
        }

        $teamMember->delete();

        return back()->with('success', 'Member removed.');
    }

    public function leaveTeam()
    {
        $membership = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->firstOrFail();

        if ($membership->role === 'leader') {
            return back()->with('error', 'Team leaders cannot leave. Transfer leadership or dissolve the team first.');
        }

        $membership->delete();

        return redirect()->route('student.teams.index')->with('success', 'You have left the team.');
    }
}
