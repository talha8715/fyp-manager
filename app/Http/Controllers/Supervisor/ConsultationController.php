<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\ConsultationSlot;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $slots = ConsultationSlot::where('supervisor_id', auth()->id())
            ->orderByRaw("FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')")
            ->orderBy('start_time')
            ->get();

        return view('supervisor.consultations.index', compact('slots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Check for overlapping slots on the same day
        $overlap = ConsultationSlot::where('supervisor_id', auth()->id())
            ->where('day_of_week', $request->day_of_week)
            ->where(function ($q) use ($request) {
                $q->where('start_time', '<', $request->end_time)
                  ->where('end_time', '>', $request->start_time);
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'This slot overlaps with an existing slot on ' . $request->day_of_week . '.');
        }

        ConsultationSlot::create([
            'supervisor_id' => auth()->id(),
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return back()->with('success', 'Consultation slot added.');
    }

    public function destroy(ConsultationSlot $slot)
    {
        if ($slot->supervisor_id !== auth()->id()) {
            abort(403);
        }

        $slot->delete();

        return back()->with('success', 'Slot removed.');
    }

    public function toggleAvailability(ConsultationSlot $slot)
    {
        if ($slot->supervisor_id !== auth()->id()) {
            abort(403);
        }

        $slot->update(['is_available' => !$slot->is_available]);

        return back()->with('success', 'Availability updated.');
    }
}
