<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectDomain;
use Illuminate\Http\Request;

class ProjectDomainController extends Controller
{
    public function index()
    {
        $domains = ProjectDomain::withCount('proposals')->latest()->paginate(15);
        return view('admin.domains.index', compact('domains'));
    }

    public function create()
    {
        return view('admin.domains.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:project_domains',
            'description' => 'nullable|string',
        ]);

        ProjectDomain::create($request->only('name', 'description'));

        return redirect()->route('admin.domains.index')->with('success', 'Domain created successfully.');
    }

    public function edit(ProjectDomain $domain)
    {
        return view('admin.domains.edit', compact('domain'));
    }

    public function update(Request $request, ProjectDomain $domain)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:project_domains,name,' . $domain->id,
            'description' => 'nullable|string',
        ]);

        $domain->update($request->only('name', 'description'));

        return redirect()->route('admin.domains.index')->with('success', 'Domain updated successfully.');
    }

    public function destroy(ProjectDomain $domain)
    {
        if ($domain->proposals()->exists()) {
            return back()->with('error', 'Cannot delete domain with existing proposals.');
        }

        $domain->delete();
        return redirect()->route('admin.domains.index')->with('success', 'Domain deleted successfully.');
    }
}
