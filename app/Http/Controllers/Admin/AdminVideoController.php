<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminVideoController extends Controller
{
    /**
     * List videos
     */
    public function index()
    {
        $videos = Video::with(['creator', 'updater'])
            ->latest()
            ->paginate(10);

        return view('admin.videos.index', compact('videos'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.videos.create');
    }

    /**
     * Store new video
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'embed_src'   => 'required|string',
            'description' => 'nullable|string',
        ]);

        Video::create([
            'title'       => $request->title,
            'embed_src'   => $request->embed_src,
            'description' => $request->description,
            'published'   => false,
            'created_by'  => Auth::id(),
            'updated_by'  => Auth::id(),
        ]);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video added successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    /**
     * Update video
     */
    public function update(Request $request, Video $video)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'embed_src'   => 'required|string',
            'description' => 'nullable|string',
        ]);

        $video->update([
            'title'       => $request->title,
            'embed_src'   => $request->embed_src,
            'description' => $request->description,
            'updated_by'  => Auth::id(),
        ]);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video updated successfully.');
    }

    /**
     * Enable / Disable video
     */
    public function toggle(Video $video)
    {
        $video->update([
            'published'  => ! $video->published,
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Video status updated.');
    }
}
