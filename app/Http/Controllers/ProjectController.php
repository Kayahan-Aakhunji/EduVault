<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role === 'teacher') {
            $projects = Project::with('user')->get();
            return view('projects.index', compact('projects'));
        }

        $projects = Auth::user()->projects;
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'submission_date' => 'required|date',
        ]);

        $request->user()->projects()->create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Project created successfully.',
                'redirect' => route('projects.index'),
            ]);
        }

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $this->authorizeView($project);
        $project->load(['tasks', 'feedback', 'user', 'uploads']);
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $this->authorizeView($project);
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorizeView($project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'submission_date' => 'required|date',
        ]);

        $project->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Project updated successfully.',
                'redirect' => route('projects.index'),
            ]);
        }

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Request $request)
    {
        $this->authorizeView($project);
        $project->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Project deleted successfully.',
                'redirect' => route('projects.index'),
            ]);
        }

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }

    public function approve(Project $project)
    {
        $this->authorizeTeacher();
        $project->update(['status' => 'approved']);

        \Illuminate\Support\Facades\Mail::to($project->user->email)->send(new \App\Mail\ProjectStatusUpdated($project, 'Approved'));

        return back()->with('success', 'Project approved.');
    }

    public function reject(Project $project)
    {
        $this->authorizeTeacher();
        $project->update(['status' => 'rejected']);

        \Illuminate\Support\Facades\Mail::to($project->user->email)->send(new \App\Mail\ProjectStatusUpdated($project, 'Rejected'));

        return back()->with('success', 'Project rejected.');
    }

    private function authorizeView(Project $project)
    {
        $user = Auth::user();
        if ($user->role !== 'teacher' && $user->id !== $project->user_id) {
            abort(403);
        }
    }

    private function authorizeTeacher()
    {
        if (Auth::user()->role !== 'teacher') {
            abort(403);
        }
    }
}
