<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('assignedUsers', 'creator')->latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $users = User::all();
        $project = new Project();
        $button = 'Create Project';
        return view('projects.create', compact('users', 'project', 'button'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|string',
            'assigned_to' => 'array',
            'assigned_to.*' => 'exists:users,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('project_files', 'public');
            $validated['file_path'] = $filePath;
        }

        $validated['created_by'] = auth()->id();

        // Remove assigned_to before saving
        $projectData = collect($validated)->except('assigned_to')->toArray();
        $project = Project::create($projectData);

        if (isset($validated['assigned_to'])) {
            $project->assignedUsers()->sync($validated['assigned_to']);
        }

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }


    public function show($id)
    {
        $project = Project::with('assignedUsers', 'creator')->findOrFail($id);
        return view('projects.show', compact('project'));
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $users = User::all();
        $button = 'Update Project';
        return view('projects.edit', compact('project', 'users', 'button'));
        // return view('projects.edit', compact('project', 'users'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|string',
            'assigned_to' => 'array',
            'assigned_to.*' => 'exists:users,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        if ($request->hasFile('file')) {
            if ($project->file_path) {
                Storage::disk('public')->delete($project->file_path);
            }
            $filePath = $request->file('file')->store('project_files', 'public');
            $validated['file_path'] = $filePath;
        }

        $project->update($validated);

        if (isset($validated['assigned_to'])) {
            $project->assignedUsers()->sync($validated['assigned_to']);
        }

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        if ($project->file_path) {
            Storage::disk('public')->delete($project->file_path);
        }

        $project->assignedUsers()->detach();
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
    public function dashboard()
    {
        $userId = auth()->id();

        $projects = Project::with('assignedUsers', 'creator')
            ->whereHas('assignedUsers', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->latest()
            ->get();

        $summary = Project::select('status')
            ->selectRaw('count(*) as total')
            ->groupBy('status')
            ->get();

        return view('home', compact('projects', 'summary')); // Changed from 'dashboard' to 'home'
    }

    public function uploadFiles(Request $request, Project $project)
{
    $request->validate([
        'files' => 'required|array',
        'files.*' => 'file|mimes:pdf,doc,docx,jpg,png|max:2048',
    ]);

    foreach ($request->file('files') as $file) {
        $filePath = $file->store('project_files', 'public');
        $project->files()->create(['file_path' => $filePath]);
    }

    return redirect()->route('projects.show', $project->id)
                     ->with('success', 'Files uploaded successfully.');
}
}
