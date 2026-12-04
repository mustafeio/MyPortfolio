<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Display all projects
    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    // Show the create project form
    public function create()
    {
        return view('admin.projects.create');
    }

    // Save a new project
   
public function store(Request $request)
{
    // 1. Validate submitted information
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'technologies' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'github_url' => 'nullable|url|max:255',
        'demo_url' => 'nullable|url|max:255',
        'status' => 'required|in:in_progress,completed',
    ]);

    // 2. Upload image if one was provided
    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('projects', 'public');
    }

    // 3. Save featured status
    $validated['is_featured'] = $request->boolean('is_featured');

    // 4. Save project to database
    Project::create($validated);

    // 5. Return to projects page
    return redirect()
        ->route('admin.projects.index')
        ->with('success', 'Project created successfully!');
}


    // Display one project
    public function show(Project $project)
    {
        //
    }



    // Show edit form
   public function edit(Project $project)
    {
    return view('admin.projects.edit', compact('project'));
    }



    // Update project
   public function update(Request $request, Project $project)
   {
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'technologies' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'github_url' => 'nullable|url|max:255',
        'demo_url' => 'nullable|url|max:255',
        'status' => 'required|in:in_progress,completed',
    ]);

    if ($request->hasFile('image')) {

        // Delete old image if it exists
        if ($project->image) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($project->image);
        }

        // Save new image
        $validated['image'] = $request->file('image')
            ->store('projects', 'public');
    }

    $validated['is_featured'] = $request->boolean('is_featured');

    $project->update($validated);

    return redirect()
        ->route('admin.projects.index')
        ->with('success', 'Project updated successfully!');
}

    // Delete project
public function destroy(Project $project)
{
    // Delete the uploaded project image
    if ($project->image) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($project->image);
    }

    // Delete the project from database
    $project->delete();

    return redirect()
        ->route('admin.projects.index')
        ->with('success', 'Project deleted successfully!');
}

}
