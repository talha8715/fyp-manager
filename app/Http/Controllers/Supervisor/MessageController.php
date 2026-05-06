<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get unique conversation partners with latest message
        $conversations = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->map(function ($msg) use ($user) {
                $msg->other_user_id = $msg->sender_id === $user->id ? $msg->receiver_id : $msg->sender_id;
                return $msg;
            })
            ->unique('other_user_id')
            ->values();

        // Get students from supervised teams for the compose dropdown
        $teams = Team::where('supervisor_id', $user->id)->with('acceptedMembers.user')->get();
        $students = $teams->flatMap(fn($t) => $t->acceptedMembers->pluck('user'))->unique('id');

        return view('supervisor.messages.index', compact('conversations', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
        ]);

        // Verify receiver is a student in one of the supervisor's teams
        $isMyStudent = Team::where('supervisor_id', auth()->id())
            ->whereHas('acceptedMembers', fn($q) => $q->where('user_id', $request->receiver_id))
            ->exists();

        if (!$isMyStudent) {
            return back()->with('error', 'You can only message students in your supervised teams.');
        }

        $team = Team::where('supervisor_id', auth()->id())
            ->whereHas('acceptedMembers', fn($q) => $q->where('user_id', $request->receiver_id))
            ->first();

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'team_id' => $team?->id,
            'subject' => $request->subject,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Message sent.');
    }

    public function thread($userId)
    {
        $me = auth()->id();

        $messages = Message::where(function ($q) use ($me, $userId) {
            $q->where('sender_id', $me)->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($me, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $me);
        })
        ->with(['sender', 'receiver'])
        ->orderBy('created_at')
        ->get();

        // Mark unread as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', $me)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $otherUser = User::findOrFail($userId);

        return view('supervisor.messages.thread', compact('messages', 'otherUser'));
    }

    public function fetchMessages($userId)
    {
        $me = auth()->id();

        $messages = Message::where(function ($q) use ($me, $userId) {
            $q->where('sender_id', $me)->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($me, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $me);
        })
        ->with(['sender', 'receiver'])
        ->orderBy('created_at')
        ->get();

        Message::where('sender_id', $userId)
            ->where('receiver_id', $me)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }
}
