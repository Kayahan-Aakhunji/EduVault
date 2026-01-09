<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = Resource::with('student', 'files')
            ->where('status', 'approved')
            ->latest()
            ->paginate(12);

        return view('resources.index', compact('resources'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('resources.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subject' => 'required|string|max:100',
            'files.*' => 'required|file|max:20480|mimes:jpeg,jpg,png,pdf,ppt,pptx', // 20MB max
        ]);

        if (Auth::user()->is_blocked) {
            return back()->with('error', 'You are blocked from uploading resources.');
        }

        $resource = Auth::user()->resources()->create([
            'title' => $request->title,
            'description' => $request->description,
            'subject' => $request->subject,
            'status' => 'draft',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('resources', 'public');
                $mime = $file->getMimeType();

                $type = 'pdf'; // default
                if (str_contains($mime, 'image'))
                    $type = 'image';
                elseif (str_contains($mime, 'presentation') || str_contains($mime, 'powerpoint'))
                    $type = 'ppt';
                elseif (str_contains($mime, 'pdf'))
                    $type = 'pdf';

                $resource->files()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $mime,
                    'file_type' => $type,
                ]);
            }
        }

        return redirect()->route('student.dashboard')->with('success', 'Resource uploaded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Resource $resource)
    {
        return view('resources.show', compact('resource'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Resource $resource)
    {
        if (Auth::user()->is_blocked) {
            return redirect()->route('student.dashboard')->with('error', 'You are blocked from editing resources.');
        }

        if ($resource->student_id !== Auth::id()) {
            abort(403);
        }

        return view('resources.edit', compact('resource'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resource $resource)
    {
        if (Auth::user()->is_blocked) {
            return redirect()->route('student.dashboard')->with('error', 'You are blocked from updating resources.');
        }

        if ($resource->student_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subject' => 'required|string|max:100',
            'files.*' => 'nullable|file|max:20480|mimes:jpeg,jpg,png,pdf,ppt,pptx', // 20MB max
        ]);

        $resource->update([
            'title' => $request->title,
            'description' => $request->description,
            'subject' => $request->subject,
            'status' => 'draft', // Reset status to pending approval
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        if ($request->hasFile('files')) {
            // Delete existing files
            foreach ($resource->files as $file) {
                Storage::disk('public')->delete($file->file_path);
            }
            $resource->files()->delete();

            // Upload new files
            foreach ($request->file('files') as $file) {
                $path = $file->store('resources', 'public');
                $mime = $file->getMimeType();

                $type = 'pdf'; // default
                if (str_contains($mime, 'image'))
                    $type = 'image';
                elseif (str_contains($mime, 'presentation') || str_contains($mime, 'powerpoint'))
                    $type = 'ppt';
                elseif (str_contains($mime, 'pdf'))
                    $type = 'pdf';

                $resource->files()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $mime,
                    'file_type' => $type,
                ]);
            }
        }

        return redirect()->route('student.resources.show', $resource)->with('success', 'Resource updated successfully and is pending approval.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resource $resource)
    {
        if (Auth::user()->is_blocked) {
            return redirect()->route('student.dashboard')->with('error', 'You are blocked from deleting resources.');
        }

        if ($resource->student_id !== Auth::id()) {
            abort(403);
        }

        // Delete files from storage
        foreach ($resource->files as $file) {
            Storage::disk('public')->delete($file->file_path);
        }

        // Delete resource (files will be deleted via cascade if set up, but doing manual cleanup above is safer if strict mode involves DB constraints without cascade)
        // Assuming files are deleted via DB cascade or manually. 
        // Manually deleting files table records is good practice if cascade isn't guaranteed in migration.
        $resource->files()->delete();
        $resource->delete();

        return redirect()->route('student.dashboard')->with('success', 'Resource deleted successfully.');
    }
}
