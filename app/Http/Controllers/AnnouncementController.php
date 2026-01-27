<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('teacher')->latest()->get();
        return view('announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'teacher') {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $announcement = Auth::user()->announcements()->create($validated);

        // Queue email to all students
        $students = \App\Models\User::where('role', 'student')->get();
        foreach ($students as $student) {
            \Illuminate\Support\Facades\Mail::to($student->email)->queue(new \App\Mail\NewAnnouncement($announcement));
        }

        return back()->with('success', 'Announcement posted.');
    }
}
