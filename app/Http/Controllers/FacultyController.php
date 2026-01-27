<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function approve(Resource $resource)
    {
        $resource->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Resource approved.');
    }

    public function reject(Resource $resource)
    {
        $resource->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Resource rejected.');
    }

    public function block(Request $request, User $user)
    {
        $user->update([
            'is_blocked' => true,
            'blocked_by_id' => auth()->id(),
            'blocked_reason' => $request->input('reason', 'Violation of guidelines'),
            'blocked_at' => now(),
        ]);

        // Reject all pending resources
        $user->resources()->where('status', 'draft')->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'User has been blocked.');
    }

    public function rejected()
    {
        $resources = Resource::with(['student', 'reviewer'])
            ->where('status', 'rejected')
            ->latest()
            ->paginate(12);

        return view('resources.rejected', compact('resources'));
    }
}
