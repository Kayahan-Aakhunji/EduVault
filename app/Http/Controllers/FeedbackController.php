<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request, Project $project)
    {
        if (Auth::user()->role !== 'teacher') {
            abort(403);
        }

        $validated = $request->validate([
            'comment' => 'required|string',
        ]);

        $feedback = $project->feedback()->create([
            'teacher_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Feedback added.',
                'feedback' => $feedback->load('teacher')
            ]);
        }

        return back()->with('success', 'Feedback added.');
    }
}
