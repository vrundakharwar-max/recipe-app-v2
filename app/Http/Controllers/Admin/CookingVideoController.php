<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CookingVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CookingVideoController extends Controller
{
    public function index()
    {
        $videos = CookingVideo::with(['user', 'category'])
            ->latest()
            ->paginate(10);

        $categories = Category::all();

        return view('admin.videos.index', compact('videos', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.videos.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:50',
            'video_type' => 'required|in:url,upload',
            'thumbnail' => 'nullable|image|max:5120',
            'status' => 'nullable|in:approved,pending,rejected',
        ];

        if ($request->video_type === 'upload') {
            $rules['video_file'] = 'required|file|mimes:mp4,webm,mov,ogg|max:204800';
        } else {
            $rules['video_url'] = 'required|url|max:1000';
        }

        $request->validate($rules);

        $videoPath = $request->video_url;

        if ($request->video_type === 'upload' && $request->hasFile('video_file')) {
            $uploadDir = public_path('cooking_videos');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $videoName = time() . '_' . Str::random(8) . '.' . $request->file('video_file')->getClientOriginalExtension();
            $request->file('video_file')->move($uploadDir, $videoName);
            $videoPath = $videoName;
        }

        $thumbnailName = null;
        if ($request->hasFile('thumbnail')) {
            $thumbDir = public_path('cooking_videos/thumbnails');
            if (!file_exists($thumbDir)) {
                mkdir($thumbDir, 0755, true);
            }

            $thumbnailName = time() . '_' . Str::random(8) . '.' . $request->file('thumbnail')->getClientOriginalExtension();
            $request->file('thumbnail')->move($thumbDir, $thumbnailName);
        }

        CookingVideo::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'description' => $request->description,
            'video_type' => $request->video_type,
            'video_path' => $videoPath,
            'thumbnail' => $thumbnailName,
            'duration' => $request->duration,
            'status' => $request->status ?? 'approved',
        ]);

        return redirect()->route('admin.videos.index')
            ->with('success', 'Cooking video added successfully!');
    }

    public function update(Request $request, $id)
    {
        $video = CookingVideo::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:50',
            'video_type' => 'required|in:url,upload',
            'thumbnail' => 'nullable|image|max:5120',
            'status' => 'nullable|in:approved,pending,rejected',
        ];

        if ($request->video_type === 'upload') {
            $rules['video_file'] = $video->isUpload()
                ? 'nullable|file|mimes:mp4,webm,mov,ogg|max:204800'
                : 'required|file|mimes:mp4,webm,mov,ogg|max:204800';
        } else {
            $rules['video_url'] = 'required|url|max:1000';
        }

        $request->validate($rules);

        $video->title = $request->title;
        $video->category_id = $request->category_id;
        $video->description = $request->description;
        $video->duration = $request->duration;
        if ($request->filled('status')) {
            $video->status = $request->status;
        }

        if ($request->video_type === 'upload') {
            if ($request->hasFile('video_file')) {
                if ($video->isUpload() && $video->video_path) {
                    $oldPath = public_path('cooking_videos/' . $video->video_path);
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $uploadDir = public_path('cooking_videos');
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $videoName = time() . '_' . Str::random(8) . '.' . $request->file('video_file')->getClientOriginalExtension();
                $request->file('video_file')->move($uploadDir, $videoName);
                $video->video_path = $videoName;
            }
            $video->video_type = 'upload';
        } else {
            if ($video->isUpload() && $video->video_path) {
                $oldPath = public_path('cooking_videos/' . $video->video_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $video->video_type = 'url';
            $video->video_path = $request->video_url;
        }

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail) {
                $oldThumb = public_path('cooking_videos/thumbnails/' . $video->thumbnail);
                if (file_exists($oldThumb)) {
                    unlink($oldThumb);
                }
            }

            $thumbDir = public_path('cooking_videos/thumbnails');
            if (!file_exists($thumbDir)) {
                mkdir($thumbDir, 0755, true);
            }

            $thumbnailName = time() . '_' . Str::random(8) . '.' . $request->file('thumbnail')->getClientOriginalExtension();
            $request->file('thumbnail')->move($thumbDir, $thumbnailName);
            $video->thumbnail = $thumbnailName;
        }

        $video->save();

        return redirect()->route('admin.videos.index')
            ->with('success', 'Cooking video updated successfully!');
    }

    public function approve($id)
    {
        $video = CookingVideo::findOrFail($id);
        $video->status = 'approved';
        $video->save();

        return back()->with('success', 'Cooking video approved successfully!');
    }

    public function reject($id)
    {
        $video = CookingVideo::findOrFail($id);
        $video->status = 'rejected';
        $video->save();

        return back()->with('success', 'Cooking video rejected successfully!');
    }

    public function delete($id)
    {
        $video = CookingVideo::findOrFail($id);

        if ($video->isUpload() && $video->video_path) {
            $path = public_path('cooking_videos/' . $video->video_path);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        if ($video->thumbnail) {
            $thumbPath = public_path('cooking_videos/thumbnails/' . $video->thumbnail);
            if (file_exists($thumbPath)) {
                unlink($thumbPath);
            }
        }

        $video->delete();

        return back()->with('success', 'Cooking video deleted successfully!');
    }
}
