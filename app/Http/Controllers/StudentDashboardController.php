<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Announcement;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $user->projects()->get();
        $announcements = Announcement::latest()->take(5)->get();

        $pendingTasksCount = $user->projects->flatMap->tasks->where('status', 'pending')->count();
        $completedTasksCount = $user->projects->flatMap->tasks->where('status', 'completed')->count();

        return view('dashboards.student', compact('projects', 'announcements', 'pendingTasksCount', 'completedTasksCount'));
    }
}