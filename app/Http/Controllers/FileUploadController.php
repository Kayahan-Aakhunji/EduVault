<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function store(Request $request, Project $project)
    {
        if (Auth::id() !== $project->user_id) {
            abort(403);
        }

        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpeg,jpg,png,pdf', // 10MB max, restricted types
        ]);

        $file = $request->file('file');
        $path = $file->store('project_files', 'public');

        $mime = $file->getMimeType();
        $type = str_contains($mime, 'image') ? 'image' : 'pdf';

        $project->uploads()->create([
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'type' => $type,
        ]);

        return back()->with('success', 'File uploaded successfully.');
    }
}
