<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $pendingProjects = Project::where('status', 'pending')->with('user')->get();
        $totalStudents = User::where('role', 'student')->count();
        $totalProjects = Project::count();

        return view('dashboards.teacher', compact('pendingProjects', 'totalStudents', 'totalProjects'));
    }
}
