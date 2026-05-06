<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    private function getStudentTeam()
    {
        return TeamMember::where('user_id', auth()->id())
            ->where('status', 'accepted')
            ->first()?->team;
    }

    public function index()
    {
        $team = $this->getStudentTeam();
        $documents = $team ? Document::where('team_id', $team->id)
            ->with('uploader')
            ->latest()
            ->get() : collect();

        return view('student.documents.index', compact('team', 'documents'));
    }

    public function create()
    {
        $team = $this->getStudentTeam();
        if (!$team) {
            return redirect()->route('student.teams.index')
                ->with('error', 'Join a team first.');
        }

        return view('student.documents.upload', compact('team'));
    }

    public function store(Request $request)
    {
        $team = $this->getStudentTeam();
        if (!$team) {
            return redirect()->route('student.teams.index');
        }

        $request->validate([
            'type' => 'required|in:proposal_doc,srs,design,progress_report,final_report,other',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $latestVersion = Document::where('team_id', $team->id)
            ->where('type', $request->type)
            ->max('version') ?? 0;

        $file = $request->file('file');
        $path = $file->store("documents/{$team->id}", 'local');

        Document::create([
            'team_id' => $team->id,
            'proposal_id' => $team->proposal?->id,
            'type' => $request->type,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'uploaded_by' => auth()->id(),
            'version' => $latestVersion + 1,
        ]);

        return redirect()->route('student.documents.index')
            ->with('success', 'Document uploaded successfully.');
    }

    public function download(Document $document)
    {
        $team = $this->getStudentTeam();
        if (!$team || $document->team_id !== $team->id) {
            abort(403);
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
