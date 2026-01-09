<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Resource;
use App\Models\User;

class DashboardController extends Controller
{
    public function student()
    {
        $resources = Auth::user()->resources()->latest()->get();
        return view('dashboards.student', compact('resources'));
    }

    public function faculty()
    {
        $pendingResources = Resource::where('status', 'draft')->with('student')->latest()->get();
        $approvedResources = Resource::where('status', 'approved')->latest()->take(5)->get();
        return view('dashboards.faculty', compact('pendingResources', 'approvedResources'));
    }
}
