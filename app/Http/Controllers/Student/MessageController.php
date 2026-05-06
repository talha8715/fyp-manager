<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\TeamMember;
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

        $team = TeamMember::where('user_id', $user->id)
            ->where('status', 'accepted')
            ->first()?->team;

        $supervisor = $team?->supervisor;

        return view('student.messages.index', compact('conversations', 'supervisor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
        ]);

        $team = TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->first()?->team;

        // Only allow messaging the team's supervisor
        if (!$team || !$team->supervisor_id || $request->receiver_id != $team->supervisor_id) {
            return back()->with('error', 'You can only send messages to your team supervisor.');
        }

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'team_id' => $team->id,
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

        $otherUser = \App\Models\User::findOrFail($userId);

        return view('student.messages.thread', compact('messages', 'otherUser'));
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
