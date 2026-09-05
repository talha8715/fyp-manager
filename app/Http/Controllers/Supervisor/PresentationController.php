<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Presentation;
use Illuminate\Http\Request;

class PresentationController extends Controller
{
    public function index()
    {
        $supervisorId = auth()->id();

        $presentations = Presentation::where(function ($q) use ($supervisorId) {
                $q->whereHas('team', fn($t) => $t->where('supervisor_id', $supervisorId))
                    ->orWhereHas('panels', fn($p) => $p->where('supervisor_id', $supervisorId));
            })
            ->with(['team', 'panels.supervisor', 'semester'])
            ->orderBy('scheduled_at')
            ->get();

        $upcoming = $presentations->filter(fn($p) => $p->scheduled_at >= now())->values();
        $past = $presentations->filter(fn($p) => $p->scheduled_at < now())->sortByDesc('scheduled_at')->values();

        return view('supervisor.presentations.index', compact('upcoming', 'past'));
    }
}
