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
    --ink:#2C1A0E;
    --muted:#7A6352;
    --border:rgba(244,114,11,.15);
    --shadow-sm:0 4px 20px rgba(26,18,9,.08);
    --shadow-md:0 12px 40px rgba(26,18,9,.14);
    --radius:18px;
}

body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--charcoal);}
h1,h2,h3,h4,h5{font-family:'Playfair Display',serif;}

.watch-banner{
    background:linear-gradient(135deg,var(--charcoal) 0%,var(--ink) 100%);
    padding:3.5rem 0 3rem;
    position:relative;
    overflow:hidden;
}
.watch-banner::before{
    content:'';
    position:absolute;
    width:460px;height:460px;border-radius:50%;
    background:radial-gradient(circle,rgba(244,114,11,.22) 0%,transparent 70%);
    top:-150px;right:-100px;pointer-events:none;
}
.watch-eyebrow{
    display:inline-flex;align-items:center;gap:.45rem;
    background:rgba(244,114,11,.18);color:#fff;
    font-size:.74rem;font-weight:700;
    padding:.35rem .9rem;border-radius:50px;
    border:1px solid rgba(244,114,11,.35);
    letter-spacing:.07em;text-transform:uppercase;
    margin-bottom:1rem;
}
.watch-title{font-size:clamp(2rem,4.5vw,3rem);color:#fff;line-height:1.15;margin-bottom:.75rem;}
.watch-title em{font-style:italic;color:var(--saffron);}
.watch-subtitle{color:rgba(255,255,255,.65);font-size:.98rem;max-width:540px;line-height:1.7;}

.filter-bar{
    background:#fff;
    border-radius:16px;
    box-shadow:var(--shadow-sm);
    padding:1.25rem;
    margin-top:-1.5rem;
    position:relative;
    z-index:5;
    border:1px solid var(--border);
}

.video-card{
    background:#fff;
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:var(--shadow-sm);
    border:1px solid rgba(26,18,9,.06);
    transition:transform .25s ease, box-shadow .25s ease;
    height:100%;
    display:flex;
    flex-direction:column;
}
.video-card:hover{
    transform:translateY(-6px);
    box-shadow:var(--shadow-md);
}
.video-thumb-wrap{
    position:relative;
    aspect-ratio:16/10;
    background:#1a1209;
    overflow:hidden;
    cursor:pointer;
}
.video-thumb-wrap img{
    width:100%;height:100%;object-fit:cover;
    transition:transform .35s ease;
}
.video-card:hover .video-thumb-wrap img{transform:scale(1.05);}
.video-play-overlay{
    position:absolute;inset:0;
    background:rgba(26,18,9,.32);
    display:flex;align-items:center;justify-content:center;
    transition:background .25s ease;
}
.video-card:hover .video-play-overlay{background:rgba(26,18,9,.45);}
.play-circle-btn{
    width:62px;height:62px;border-radius:50%;
    background:var(--saffron);color:#fff;
    display:flex;align-items:center;justify-content:center;
    font-size:1.7rem;
    box-shadow:0 10px 30px rgba(244,114,11,.45);
    transition:transform .2s ease;
    padding-left:3px;
}
.video-card:hover .play-circle-btn{transform:scale(1.08);}
.video-duration-badge{
    position:absolute;bottom:12px;right:12px;
    background:rgba(26,18,9,.85);color:#fff;
    font-size:.75rem;font-weight:600;
    padding:.25rem .65rem;border-radius:50px;
}
.video-cat-badge{
    position:absolute;top:12px;left:12px;
    background:rgba(255,255,255,.94);color:var(--charcoal);
    font-size:.72rem;font-weight:700;
    padding:.25rem .7rem;border-radius:50px;
}
.video-card-body{
    padding:1.2rem;
    display:flex;
    flex-direction:column;
    flex:1;
}
.video-card-title{
    font-size:1.12rem;
    margin-bottom:.5rem;
    line-height:1.35;
}
.video-card-title a{color:var(--charcoal);text-decoration:none;}
.video-card-title a:hover{color:var(--saffron);}
.video-card-desc{
    color:var(--muted);
    font-size:.88rem;
    line-height:1.55;
    margin-bottom:1rem;
    flex:1;
}
.video-card-footer{
    display:flex;justify-content:space-between;align-items:center;
    border-top:1px solid rgba(26,18,9,.08);
    padding-top:.8rem;
    font-size:.82rem;
    color:var(--muted);
}
.btn-saffron{
    background:var(--saffron);color:#fff;border:none;font-weight:600;border-radius:10px;padding:.55rem 1.2rem;
}
.btn-saffron:hover{background:var(--ember);color:#fff;}
</style>

<section class="watch-banner">
    <div class="container position-relative" style="z-index:2;">
        <div class="watch-eyebrow">
            <i class="bi bi-play-circle-fill"></i> Watch &amp; Cook
        </div>
        <h1 class="watch-title">Step-by-Step <em>Cooking Videos</em></h1>
        <p class="watch-subtitle">
            Learn directly from our talented chefs and kitchen team. Watch recipes come to life and cook along at your own pace.
        </p>
    </div>
</section>

<div class="container pb-5">
    <div class="filter-bar mb-5">
        <form method="GET" action="{{ route('watch.cook') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Search Videos</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search cooking videos...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Sort By</label>
                <select name="sort" class="form-select">
                    <option value="latest" {{ request('sort') !== 'popular' ? 'selected' : '' }}>Latest</option>
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Viewed</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-saffron w-100">Filter</button>
                @if(request()->hasAny(['q', 'category', 'sort']))
                    <a href="{{ route('watch.cook') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse($videos as $video)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="video-card">
                    <div class="video-thumb-wrap"
                         data-bs-toggle="modal"
                         data-bs-target="#watchVideoModal"
                         data-title="{{ $video->title }}"
                         data-type="{{ $video->isUpload() ? 'upload' : ($video->embed_url ? 'embed' : 'direct') }}"
                         data-src="{{ $video->embed_url ?? $video->video_source_url }}"
                         data-detail="{{ route('watch.cook.show', $video->slug) }}">
                        @if($video->thumbnail_url)
                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,#2C1A0E,#1A1209);">
                                <i class="bi bi-film text-white-50" style="font-size:3rem;"></i>
                            </div>
                        @endif

                        @if($video->category)
                            <span class="video-cat-badge">{{ $video->category->name }}</span>
                        @endif

                        @if($video->duration)
                            <span class="video-duration-badge"><i class="bi bi-clock me-1"></i>{{ $video->duration }}</span>
                        @endif

                        <div class="video-play-overlay">
                            <span class="play-circle-btn"><i class="bi bi-play-fill"></i></span>
                        </div>
                    </div>

                    <div class="video-card-body">
                        <h3 class="video-card-title">
                            <a href="{{ route('watch.cook.show', $video->slug) }}">{{ $video->title }}</a>
                        </h3>
                        <p class="video-card-desc">
                            {{ \Illuminate\Support\Str::limit($video->description, 85) ?: 'Watch this step-by-step cooking tutorial and make it at home.' }}
                        </p>
                        <div class="video-card-footer">
                            <span><i class="bi bi-person-circle me-1"></i>{{ $video->user->name ?? 'Chef' }}</span>
                            <span><i class="bi bi-eye me-1"></i>{{ $video->views }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 shadow-sm border">
                    <i class="bi bi-camera-video text-muted" style="font-size:3.5rem;"></i>
                    <h4 class="mt-3">No cooking videos found</h4>
                    <p class="text-muted mb-3">Try adjusting your filters or check back soon for new chef videos.</p>
                    <a href="{{ route('home') }}" class="btn btn-saffron">Back to Home</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $videos->links() }}
    </div>
</div>

<!-- Shared Video Player Modal -->
<div class="modal fade" id="watchVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-secondary">
                <h5 class="modal-title mb-0" id="watchVideoModalTitle">Watch &amp; Cook</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9 bg-black" id="watchVideoModalBody"></div>
            </div>
            <div class="modal-footer border-secondary justify-content-between">
                <a href="#" id="watchVideoDetailLink" class="btn btn-saffron btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Open Full Video Page
                </a>
                <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('watchVideoModal');
    const modalTitle = document.getElementById('watchVideoModalTitle');
    const modalBody = document.getElementById('watchVideoModalBody');
    const detailLink = document.getElementById('watchVideoDetailLink');

    modal.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const title = trigger.getAttribute('data-title');
        const type = trigger.getAttribute('data-type');
        const src = trigger.getAttribute('data-src');
        const detail = trigger.getAttribute('data-detail');

        modalTitle.textContent = title;
        detailLink.setAttribute('href', detail);

        if (type === 'embed') {
            modalBody.innerHTML = '<iframe src="' + src + '&autoplay=1" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
        } else {
            modalBody.innerHTML = '<video controls autoplay class="w-100 h-100"><source src="' + src + '">Your browser does not support video playback.</video>';
        }
    });

    modal.addEventListener('hidden.bs.modal', function () {
        modalBody.innerHTML = '';
    });
});
</script>

@endsection
