<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        if (Auth::id() !== $project->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'required|date',
        ]);

        $task = $project->tasks()->create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Task added successfully.',
                'task' => $task
            ]);
        }

        return back()->with('success', 'Task added successfully.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        if (Auth::id() !== $task->project->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Task status updated.']);
        }

        return back()->with('success', 'Task status updated.');
    }

    public function destroy(Task $task)
    {
        if (Auth::id() !== $task->project->user_id) {
            abort(403);
        }
        $task->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Task deleted.']);
        }

        return back()->with('success', 'Task deleted.');
    }
}
