<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CookingVideo extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'video_type',
        'video_path',
        'thumbnail',
        'duration',
        'status',
        'views',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isUpload(): bool
    {
        return $this->video_type === 'upload';
    }

    public function getYoutubeIdAttribute(): ?string
    {
        if ($this->isUpload() || empty($this->video_path)) {
            return null;
        }

        $url = $this->video_path;

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getVimeoIdAttribute(): ?string
    {
        if ($this->isUpload() || empty($this->video_path)) {
            return null;
        }

        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $this->video_path, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        if ($this->youtube_id) {
            return 'https://www.youtube.com/embed/' . $this->youtube_id . '?rel=0';
        }

        if ($this->vimeo_id) {
            return 'https://player.vimeo.com/video/' . $this->vimeo_id;
        }

        return null;
    }

    public function getVideoSourceUrlAttribute(): string
    {
        if ($this->isUpload()) {
            return asset('cooking_videos/' . $this->video_path);
        }

        return $this->video_path;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->thumbnail) {
            return asset('cooking_videos/thumbnails/' . $this->thumbnail);
        }

        if ($this->youtube_id) {
            return 'https://img.youtube.com/vi/' . $this->youtube_id . '/hqdefault.jpg';
        }

        return null;
    }
}
