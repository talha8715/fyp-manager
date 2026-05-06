<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Proposal;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function announcements()
    {
        $announcements = Announcement::where('is_published', true)
            ->where('audience', 'all')
            ->latest()
            ->paginate(10);

        return view('public.announcements', compact('announcements'));
    }

    public function projects(Request $request)
    {
        $query = Proposal::with(['team', 'domain'])
            ->where('status', 'approved');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('abstract', 'like', "%{$search}%");
            });
        }

        if ($request->filled('domain')) {
            $query->where('domain_id', $request->domain);
        }

        $projects = $query->latest()->paginate(10);

        return view('public.projects', compact('projects'));
    }
}
