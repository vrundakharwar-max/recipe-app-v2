<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CookingVideo;
use Illuminate\Http\Request;

class CookingVideoController extends Controller
{
    public function index(Request $request)
    {
        $query = CookingVideo::with(['user', 'category'])
            ->where('status', 'approved');

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->sort === 'popular') {
            $query->orderBy('views', 'desc');
        } else {
            $query->latest();
        }

        $videos = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('user.watch-and-cook', compact('videos', 'categories'));
    }

    public function show($slug)
    {
        $video = CookingVideo::with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $video->increment('views');

        $relatedVideos = CookingVideo::with(['user', 'category'])
            ->where('status', 'approved')
            ->where('id', '!=', $video->id)
            ->when($video->category_id, function ($q) use ($video) {
                $q->where('category_id', $video->category_id);
            })
            ->latest()
            ->take(4)
            ->get();

        return view('user.watch-video-detail', compact('video', 'relatedVideos'));
    }
}
