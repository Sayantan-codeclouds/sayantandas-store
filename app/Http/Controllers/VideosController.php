<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class VideosController extends Controller
{
    public function index(Request $request)
{
    $user = auth()->user();
    $isActive = false;
    if ($user && $user->membership_expires_at) {
        $isActive = now()->lt($user->membership_expires_at);
    }

    // page size
    $perPage = 6;

    // if you want to allow filtering by a server-side status/category later you can read $request->query('q')
    $query = \App\Models\Video::where('published', true)->orderByDesc('created_at');

    // server-side search quick option (optional)
    if ($request->filled('q')) {
        $q = $request->query('q');
        $query->where(function($w) use ($q) {
            $w->where('title', 'like', '%' . $q . '%')
              ->orWhere('description', 'like', '%' . $q . '%');
        });
        // Note: in our client we will filter in-browser, but this allows searching through all pages if JS sends q
    }

    $videos = $query->paginate($perPage)->withQueryString();

    // If AJAX request for load-more, return only the cards partial HTML and a flag about last page
  if ($request->ajax()) {
    $html = view('videos._video_cards', compact('videos','isActive'))->render();
    return response()->json([
        'ok' => true,
        'html' => $html,
        'next_page' => $videos->currentPage() < $videos->lastPage() ? $videos->currentPage() + 1 : null,
        'total' => $videos->total(), // optional but helpful
        'first' => $videos->firstItem(),
        'last'  => $videos->lastItem(),
        'current_page' => $videos->currentPage(),
        'per_page' => $videos->perPage(),
    ]);
}

    // normal full page render
    return view('videos.index', compact('videos', 'isActive'));
}

}
