@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
:root{
    --saffron:#F4720B;
    --ember:#D94F0F;
    --cream:#FDF6EC;
    --charcoal:#1A1209;
    --muted:#7A6352;
}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--charcoal);}
h1,h2,h3,h4{font-family:'Playfair Display',serif;}
.btn-saffron{background:var(--saffron);color:#fff;border:none;font-weight:600;border-radius:50px;padding:.55rem 1.3rem;}
.btn-saffron:hover{background:var(--ember);color:#fff;}
.related-video-card{
    background:#fff;border-radius:14px;overflow:hidden;
    box-shadow:0 4px 16px rgba(26,18,9,.08);
    transition:transform .2s ease;
    text-decoration:none;color:inherit;display:block;
}
.related-video-card:hover{transform:translateY(-3px);color:var(--saffron);}
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <a href="{{ route('watch.cook') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Watch &amp; Cook
        </a>
        @if($video->category)
            <span class="badge rounded-pill px-3 py-2" style="background:rgba(244,114,11,.12);color:var(--saffron);">
                {{ $video->category->name }}
            </span>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bg-white rounded-4 shadow-sm overflow-hidden border">
                <div class="ratio ratio-16x9 bg-black">
                    @if($video->isUpload())
                        <video controls preload="metadata" @if($video->thumbnail_url) poster="{{ $video->thumbnail_url }}" @endif>
                            <source src="{{ $video->video_source_url }}">
                            Your browser does not support the video tag.
                        </video>
                    @elseif($video->embed_url)
                        <iframe src="{{ $video->embed_url }}" allowfullscreen></iframe>
                    @else
                        <video controls preload="metadata" @if($video->thumbnail_url) poster="{{ $video->thumbnail_url }}" @endif>
                            <source src="{{ $video->video_source_url }}">
                            Your browser does not support the video tag.
                        </video>
                    @endif
                </div>

                <div class="p-4">
                    <h1 class="h2 mb-3">{{ $video->title }}</h1>

                    <div class="d-flex flex-wrap gap-4 text-muted small mb-4 pb-3 border-bottom">
                        <span><i class="bi bi-person-circle me-1 text-warning"></i> {{ $video->user->name ?? 'Chef' }}</span>
                        @if($video->duration)
                            <span><i class="bi bi-clock me-1 text-warning"></i> {{ $video->duration }}</span>
                        @endif
                        <span><i class="bi bi-eye me-1 text-warning"></i> {{ $video->views }} views</span>
                        <span><i class="bi bi-calendar3 me-1 text-warning"></i> {{ $video->created_at->format('d M Y') }}</span>
                    </div>

                    @if($video->description)
                        <h4 class="h5 mb-2">About This Video</h4>
                        <p class="text-muted mb-0" style="line-height:1.8;">{!! nl2br(e($video->description)) !!}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <h4 class="mb-3">More Cooking Videos</h4>
            <div class="d-flex flex-column gap-3">
                @forelse($relatedVideos as $related)
                    <a href="{{ route('watch.cook.show', $related->slug) }}" class="related-video-card">
                        <div class="d-flex align-items-center">
                            <div style="width:120px;height:80px;flex-shrink:0;background:#1a1209;position:relative;overflow:hidden;">
                                @if($related->thumbnail_url)
                                    <img src="{{ $related->thumbnail_url }}" class="w-100 h-100" style="object-fit:cover;" alt="{{ $related->title }}">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50">
                                        <i class="bi bi-play-circle fs-3"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="fw-semibold small mb-1">{{ \Illuminate\Support\Str::limit($related->title, 48) }}</div>
                                <div class="text-muted" style="font-size:.76rem;">
                                    {{ $related->user->name ?? 'Chef' }} · {{ $related->views }} views
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="bg-white rounded-4 p-4 text-center border text-muted small">
                        No other videos yet. Check back soon!
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
