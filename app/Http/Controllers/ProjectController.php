<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:225',
            'description' => 'required',
            'amount' => 'required|string|max:100',
            'location' => 'required|string|max:225',
            'manager' => 'required|string|max:225',
            'cover_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('cover_picture');

        if ($request->hasFile('cover_picture')) {
            $file = $request->file('cover_picture');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/projects'), $filename);
            $data['cover_picture'] = $filename;
        }

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:225',
            'description' => 'required',
            'amount' => 'required|string|max:100',
            'location' => 'required|string|max:225',
            'manager' => 'required|string|max:225',
            'cover_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('cover_picture');

        if ($request->hasFile('cover_picture')) {
            if ($project->cover_picture && file_exists(public_path('uploads/projects/' . $project->cover_picture))) {
                unlink(public_path('uploads/projects/' . $project->cover_picture));
            }

            $file = $request->file('cover_picture');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/projects'), $filename);
            $data['cover_picture'] = $filename;
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        if ($project->cover_picture && file_exists(public_path('uploads/projects/' . $project->cover_picture))) {
            unlink(public_path('uploads/projects/' . $project->cover_picture));
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }
}
