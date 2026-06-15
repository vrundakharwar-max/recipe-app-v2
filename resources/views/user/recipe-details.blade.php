@extends('layouts.app')

@section('content')

{{-- ── Same fonts & AOS as dashboard ── --}}
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
/* ── ROOT (matches dashboard) ────────────────────────── */
:root{
    --saffron:#F4720B;
    --ember:#D94F0F;
    --cream:#FDF6EC;
    --charcoal:#1A1209;
    --ink:#2C1A0E;
    --muted:#7A6352;
    --card-bg:#FFFAF4;
    --border:rgba(244,114,11,.15);
    --shadow-sm:0 4px 20px rgba(26,18,9,.08);
    --shadow-md:0 12px 40px rgba(26,18,9,.14);
    --shadow-lg:0 24px 80px rgba(26,18,9,.20);
    --radius:18px;
}

*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--charcoal);}
h1,h2,h3,h4,h5{font-family:'Playfair Display',serif;}

/* ── HERO ─────────────────────────────────────────────── */
.rd-hero{
    position:relative;
    height:520px;
    border-radius:28px;
    overflow:hidden;
    box-shadow:var(--shadow-lg);
}

.rd-hero-img{
    width:100%;height:100%;
    object-fit:cover;
    transition:transform .6s ease;
}

.rd-hero:hover .rd-hero-img{transform:scale(1.03);}

.rd-hero-overlay{
    position:absolute;inset:0;
    background:linear-gradient(
        to top,
        rgba(26,18,9,.85) 0%,
        rgba(26,18,9,.45) 45%,
        rgba(26,18,9,.10) 100%
    );
}

.rd-hero-content{
    position:absolute;
    bottom:0;left:0;right:0;
    padding:2.5rem 3rem;
}

.rd-hero-badge{
    display:inline-flex;align-items:center;gap:.4rem;
    background:rgba(244,114,11,.85);color:#fff;
    font-size:.72rem;font-weight:700;
    padding:.3rem .85rem;border-radius:50px;
    letter-spacing:.05em;text-transform:uppercase;
    margin-bottom:.9rem;
    backdrop-filter:blur(6px);
}

.rd-hero-title{
    font-size:clamp(1.8rem,4vw,3rem);
    color:#fff;line-height:1.15;
    margin-bottom:.9rem;
    text-shadow:0 2px 20px rgba(0,0,0,.4);
}

.rd-hero-meta{
    display:flex;flex-wrap:wrap;gap:1.2rem;
    color:rgba(255,255,255,.82);font-size:.9rem;font-weight:500;
}

.rd-meta-pill{
    display:flex;align-items:center;gap:.4rem;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.2);
    border-radius:50px;padding:.35rem .9rem;
    backdrop-filter:blur(8px);
    font-size:.83rem;
}

/* ── CONTENT CARDS ───────────────────────────────────── */
.fn-card{
    background:#fff;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    padding:2rem 2.2rem;
    box-shadow:var(--shadow-sm);
}

.fn-card-title{
    font-size:1.3rem;
    color:var(--charcoal);
    margin-bottom:1.2rem;
    padding-bottom:.8rem;
    border-bottom:2px solid rgba(244,114,11,.12);
    display:flex;align-items:center;gap:.55rem;
}

.fn-card-title i{
    color:var(--saffron);
    font-size:1.15rem;
}

/* ── INGREDIENTS ─────────────────────────────────────── */
.ingredient-list{list-style:none;padding:0;margin:0;}

.ingredient-list li{
    display:flex;align-items:flex-start;gap:.8rem;
    padding:.65rem 0;
    border-bottom:1px solid rgba(244,114,11,.07);
    font-size:.95rem;
    color:var(--ink);
    line-height:1.5;
}

.ingredient-list li:last-child{border-bottom:none;}

.ing-dot{
    width:8px;height:8px;border-radius:50%;
    background:var(--saffron);
    flex-shrink:0;margin-top:.45rem;
}

/* ── INSTRUCTIONS ────────────────────────────────────── */
.step-list{list-style:none;padding:0;margin:0;}

.step-item{
    display:flex;gap:1.2rem;
    padding:1rem 0;
    border-bottom:1px solid rgba(244,114,11,.07);
}

.step-item:last-child{border-bottom:none;}

.step-num{
    width:36px;height:36px;border-radius:50%;
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    color:#fff;font-weight:700;font-size:.85rem;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;box-shadow:0 4px 12px rgba(244,114,11,.3);
}

.step-text{
    font-size:.95rem;color:var(--ink);
    line-height:1.75;padding-top:.4rem;
}

/* ── SIDEBAR / INFO CARD ─────────────────────────────── */
.info-sidebar{
    background:#fff;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:var(--shadow-sm);
    position:sticky;top:100px;
}

.info-sidebar-header{
    background:linear-gradient(135deg,var(--charcoal),var(--ink));
    padding:1.5rem 1.8rem;
}

.info-sidebar-header h4{
    color:#fff;font-size:1.1rem;margin:0;
}

.info-sidebar-header p{
    color:rgba(255,255,255,.55);font-size:.8rem;margin:.3rem 0 0;
}

.info-sidebar-body{padding:1.5rem 1.8rem;}

.info-row{
    display:flex;align-items:center;justify-content:space-between;
    padding:.7rem 0;
    border-bottom:1px solid var(--border);
    font-size:.9rem;
}

.info-row:last-child{border-bottom:none;}

.info-label{
    display:flex;align-items:center;gap:.5rem;
    color:var(--muted);font-weight:500;
}

.info-label i{color:var(--saffron);font-size:.95rem;}

.info-value{
    font-weight:600;color:var(--charcoal);
}

.badge-premium-pill{
    background:linear-gradient(135deg,#F4C430,#E8A000);
    color:#fff;font-size:.72rem;font-weight:700;
    padding:.3rem .8rem;border-radius:50px;
    box-shadow:0 4px 12px rgba(232,160,0,.3);
}

.badge-free-pill{
    background:linear-gradient(135deg,#3CB371,#2E8B57);
    color:#fff;font-size:.72rem;font-weight:700;
    padding:.3rem .8rem;border-radius:50px;
}

.info-sidebar-cta{
    padding:0 1.8rem 1.8rem;
    display:flex;flex-direction:column;gap:.7rem;
}

.btn-saffron{
    display:flex;align-items:center;justify-content:center;gap:.5rem;
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    color:#fff;border:none;border-radius:50px;
    padding:.8rem 1.5rem;font-weight:600;font-size:.9rem;
    transition:all .3s;text-decoration:none;cursor:pointer;
    box-shadow:0 6px 20px rgba(244,114,11,.35);
    font-family:'DM Sans',sans-serif;
}

.btn-saffron:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 28px rgba(244,114,11,.45);
    color:#fff;
}

.btn-outline-fn{
    display:flex;align-items:center;justify-content:center;gap:.5rem;
    background:transparent;
    color:var(--charcoal);
    border:2px solid var(--border);
    border-radius:50px;
    padding:.78rem 1.5rem;font-weight:600;font-size:.9rem;
    transition:all .3s;text-decoration:none;cursor:pointer;
    font-family:'DM Sans',sans-serif;
}

.btn-outline-fn:hover{
    border-color:var(--saffron);
    color:var(--saffron);
}

/* ── NUTRITION MINI-GRID ─────────────────────────────── */
.nutrition-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:.7rem;
    margin-top:1.2rem;
}

.nut-cell{
    background:var(--cream);
    border:1px solid var(--border);
    border-radius:12px;
    padding:.8rem .5rem;
    text-align:center;
}

.nut-val{
    font-family:'Playfair Display',serif;
    font-size:1.1rem;font-weight:700;
    color:var(--charcoal);
    display:block;
}

.nut-lbl{
    font-size:.68rem;font-weight:600;
    color:var(--muted);
    text-transform:uppercase;letter-spacing:.04em;
    display:block;margin-top:2px;
}

/* ── RELATED RECIPES ─────────────────────────────────── */
.related-section{margin-top:4rem;}

.section-eyebrow{
    font-size:.78rem;font-weight:600;
    letter-spacing:.08em;text-transform:uppercase;
    color:var(--saffron);margin-bottom:.5rem;
}

.section-title{
    font-family:'Playfair Display',serif;
    font-size:clamp(1.6rem,3vw,2.2rem);
    color:var(--charcoal);line-height:1.2;
}

.related-card{
    background:#fff;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
    transition:all .35s cubic-bezier(.34,1.56,.64,1);
    height:100%;
}

.related-card:hover{
    transform:translateY(-7px);
    box-shadow:var(--shadow-md);
    border-color:rgba(244,114,11,.3);
}

.related-card-img{
    width:100%;height:200px;
    object-fit:cover;
    transition:transform .5s ease;
}

.related-card:hover .related-card-img{transform:scale(1.06);}

.related-card-body{padding:1.1rem 1.2rem;}

.related-card-title{
    font-size:1rem;font-weight:700;
    color:var(--charcoal);margin-bottom:.7rem;
    line-height:1.3;
    display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}

.view-all-link{
    font-size:.9rem;font-weight:600;
    color:var(--saffron);text-decoration:none;
    display:inline-flex;align-items:center;gap:.3rem;
    transition:gap .2s;
}
.view-all-link:hover{gap:.6rem;color:var(--ember);}

/* ── BREADCRUMB ──────────────────────────────────────── */
.fn-breadcrumb{
    display:flex;align-items:center;gap:.4rem;
    flex-wrap:wrap;
    font-size:.82rem;color:var(--muted);
    margin-bottom:1.5rem;
}
.fn-breadcrumb a{color:var(--muted);text-decoration:none;}
.fn-breadcrumb a:hover{color:var(--saffron);}
.fn-breadcrumb i{font-size:.6rem;}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media(max-width:991px){
    .rd-hero{height:380px;}
    .rd-hero-content{padding:1.8rem 2rem;}
    .info-sidebar{position:static;}
}

@media(max-width:767px){
    .rd-hero{height:300px;border-radius:18px;}
    .rd-hero-title{font-size:1.6rem;}
    .rd-hero-content{padding:1.4rem 1.5rem;}
    .fn-card{padding:1.4rem 1.5rem;}
    .nutrition-grid{grid-template-columns:repeat(2,1fr);}
}
</style>

<div class="container py-4" style="max-width:1140px;">

    {{-- Breadcrumb --}}
    <nav class="fn-breadcrumb" data-aos="fade-right" data-aos-duration="600">
        <a href="{{ route('home') }}">Home</a>
        <i class="bi bi-chevron-right"></i>
        <a href="{{ route('home') }}">Recipes</a>
        <i class="bi bi-chevron-right"></i>
        @if($recipe->category)
            <a href="{{ route('category.recipes', $recipe->category->id) }}">
    {{ $recipe->category->name }}
</a>
            <i class="bi bi-chevron-right"></i>
        @endif
        <span style="color:var(--charcoal);font-weight:500;">{{ Str::limit($recipe->title, 40) }}</span>
    </nav>

    {{-- ── HERO ── --}}
    <section class="rd-hero mb-5" data-aos="fade-up" data-aos-duration="800">

        <img src="{{ asset('recipes/'.$recipe->cover_image) }}"
             class="rd-hero-img"
             alt="{{ $recipe->title }}">

        <div class="rd-hero-overlay"></div>

        <div class="rd-hero-content">

            @if($recipe->category)
                <div class="rd-hero-badge">
                    🍽 {{ $recipe->category->name }}
                </div>
            @endif

            <h1 class="rd-hero-title">{{ $recipe->title }}</h1>

            <div class="rd-hero-meta">
                <span class="rd-meta-pill">
                    <i class="bi bi-person-circle"></i>
                    {{ $recipe->user->name }}
                </span>
                <span class="rd-meta-pill">
                    <i class="bi bi-clock"></i>
                    {{ $recipe->cook_time }} Min
                </span>
                <span class="rd-meta-pill">
                    <i class="bi bi-people"></i>
                    {{ $recipe->servings }} Servings
                </span>
                <span class="rd-meta-pill">
                    <i class="bi bi-eye"></i>
                    {{ $recipe->views ?? 0 }} Views
                </span>
                @if($recipe->is_premium)
                    <span class="rd-meta-pill" style="background:rgba(244,196,48,.2);border-color:rgba(244,196,48,.4);">
                        ⭐ Premium Recipe
                    </span>
                @endif
            </div>

        </div>
    </section>


    {{-- ── MAIN CONTENT + SIDEBAR ── --}}
    <div class="row g-4">

        {{-- LEFT: description / ingredients / instructions --}}
        <div class="col-lg-8">

            {{-- Description --}}
            <div class="fn-card mb-4" data-aos="fade-up" data-aos-delay="60">
                <h3 class="fn-card-title">
                    <i class="bi bi-chat-quote"></i> About This Recipe
                </h3>
                <p style="color:var(--muted);line-height:1.8;font-size:.97rem;margin:0;">
                    {{ $recipe->description }}
                </p>

                {{-- Optional nutrition mini grid --}}
                @if(isset($recipe->calories))
                <div class="nutrition-grid">
                    <div class="nut-cell">
                        <span class="nut-val">{{ $recipe->calories ?? '—' }}</span>
                        <span class="nut-lbl">Calories</span>
                    </div>
                    <div class="nut-cell">
                        <span class="nut-val">{{ $recipe->protein ?? '—' }}g</span>
                        <span class="nut-lbl">Protein</span>
                    </div>
                    <div class="nut-cell">
                        <span class="nut-val">{{ $recipe->carbs ?? '—' }}g</span>
                        <span class="nut-lbl">Carbs</span>
                    </div>
                    <div class="nut-cell">
                        <span class="nut-val">{{ $recipe->fat ?? '—' }}g</span>
                        <span class="nut-lbl">Fat</span>
                    </div>
                </div>
                @endif
            </div>

            {{-- Ingredients --}}
            <div class="fn-card mb-4" data-aos="fade-up" data-aos-delay="120">
                <h3 class="fn-card-title">
                    <i class="bi bi-basket2"></i> Ingredients
                </h3>
                <ul class="ingredient-list">
@foreach(preg_split('/\r\n|\r|\n/', $recipe->ingredients) as $item)

    @if(trim($item) != '')

        <li>
            <span class="ing-dot"></span>
            <span>{{ trim($item) }}</span>
        </li>

    @endif

@endforeach
</ul>
            </div>
           
            {{-- Instructions --}}
            <div class="fn-card" data-aos="fade-up" data-aos-delay="180">
                <h3 class="fn-card-title">
                    <i class="bi bi-list-ol"></i> Step-by-Step Instructions
                </h3>
                <ol class="step-list">
                   @foreach(preg_split('/\r\n|\r|\n/', trim($recipe->instructions)) as $index => $step)
    @if(trim($step))
        <li class="step-item">
            <span class="step-num">{{ $loop->iteration }}</span>
            <p class="step-text">{{ trim($step) }}</p>
        </li>
    @endif
@endforeach
                </ol>
            </div>

        </div>

        {{-- RIGHT: info sidebar --}}
        <div class="col-lg-4" data-aos="fade-left" data-aos-delay="100">

            <div class="info-sidebar">

                <div class="info-sidebar-header">
                    <h4>Recipe Info</h4>
                    <p>Everything you need to know</p>
                </div>

                <div class="info-sidebar-body">

                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-clock"></i> Cook Time</span>
                        <span class="info-value">{{ $recipe->cook_time }} Min</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-people"></i> Servings</span>
                        <span class="info-value">{{ $recipe->servings }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-eye"></i> Views</span>
                        <span class="info-value">{{ number_format($recipe->views ?? 0) }}</span>
                    </div>

                    @if($recipe->category)
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-tag"></i> Category</span>
                        <span class="info-value">{{ $recipe->category->name }}</span>
                    </div>
                    @endif

                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-shield-star"></i> Type</span>
                        <span class="info-value">
                            @if($recipe->is_premium)
                                <span class="badge-premium-pill">⭐ Premium</span>
                            @else
                                <span class="badge-free-pill">✓ Free</span>
                            @endif
                        </span>
                    </div>

                </div>

                <div class="info-sidebar-cta">
                    <button class="btn-saffron" onclick="toggleSave(this, {{ $recipe->id }})">
                        <i class="bi bi-bookmark-plus"></i>
                        Save Recipe
                    </button>
                   <a href="{{ route('home') }}" class="btn-outline-fn">
    <i class="bi bi-grid"></i>
    More Recipes
</a>
                </div>

            </div>

        </div>

    </div>

         {{-- Rating Summary --}}
<div class="fn-card mt-4">

    <h3 class="fn-card-title">
        <i class="bi bi-star-fill"></i>
        Ratings & Reviews
    </h3>

    <div class="mb-4">
        <h2 style="color:#F4720B;">
            ⭐ {{ number_format($avgRating ?? 0,1) }}/5
        </h2>

        <p class="text-muted">
            {{ $recipe->ratings->count() }} Reviews
        </p>
    </div>

    @auth

    <form action="{{ route('rating.store') }}"
          method="POST">

        @csrf

        <input type="hidden"
               name="recipe_id"
               value="{{ $recipe->id }}">

        <div class="mb-3">

            <label class="fw-bold">
                Your Rating
            </label>

            <select name="rating"
                    class="form-control"
                    required>

                <option value="">Choose Rating</option>
                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                <option value="4">⭐⭐⭐⭐ Very Good</option>
                <option value="3">⭐⭐⭐ Good</option>
                <option value="2">⭐⭐ Fair</option>
                <option value="1">⭐ Poor</option>

            </select>

        </div>

        <div class="mb-3">

            <label class="fw-bold">
                Review
            </label>

            <textarea
                name="review"
                class="form-control"
                rows="4"
                placeholder="Share your experience..."></textarea>

        </div>

        <button class="btn-saffron">
            Submit Review
        </button>

    </form>

    <hr class="my-4">

    @endauth

    {{-- Reviews List --}}
    @forelse($recipe->ratings as $rating)

        <div class="border-bottom pb-3 mb-3">

            <h6 class="mb-1">
                {{ $rating->user->name }}
            </h6>

            <div class="mb-2">
                ⭐ {{ $rating->rating }}/5
            </div>

            <p class="mb-1">
                {{ $rating->review }}
            </p>

            <small class="text-muted">
                {{ $rating->created_at->diffForHumans() }}
            </small>

        </div>

    @empty

        <p class="text-muted">
            No reviews yet.
        </p>

    @endforelse

</div>

    {{-- ── RELATED RECIPES ── --}}
    @if(isset($relatedRecipes) && $relatedRecipes->count())

    <div class="related-section">

        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4"
             data-aos="fade-up">
            <div>
                <p class="section-eyebrow">You Might Also Like</p>
                <h2 class="section-title">Related Recipes</h2>
            </div>
            <a href="{{ route('home') }}" class="view-all-link">
    View all <i class="bi bi-arrow-right"></i>
</a>
        </div>

        <div class="row g-4">
            @foreach($relatedRecipes as $item)
                <div class="col-lg-4 col-md-6"
                     data-aos="fade-up"
                     data-aos-delay="{{ ($loop->index % 3) * 90 }}">

                    <div class="related-card">

                        <div style="overflow:hidden;">
                            <img src="{{ asset('recipes/'.$item->cover_image) }}"
                                 class="related-card-img"
                                 alt="{{ $item->title }}"
                                 loading="lazy">
                        </div>

                        <div class="related-card-body">
                            <h5 class="related-card-title">{{ $item->title }}</h5>

                            <div style="display:flex;align-items:center;gap:.8rem;margin-bottom:.9rem;font-size:.8rem;color:var(--muted);">
                                <span><i class="bi bi-clock me-1"></i>{{ $item->cook_time }} min</span>
                                <span><i class="bi bi-people me-1"></i>{{ $item->servings }} srv</span>
                            </div>

                            <a href="{{ route('recipe.details', $item->slug) }}"
                               class="btn-saffron"
                               style="font-size:.85rem;padding:.6rem 1.2rem;">
                                <i class="bi bi-arrow-right-circle"></i>
                                View Recipe
                            </a>
                        </div>

                    </div>

                </div>
            @endforeach
        </div>

    </div>

    @endif

</div>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ once:true, easing:'ease-out-cubic', duration:700, offset:60 });

function toggleSave(btn, recipeId){
    const icon = btn.querySelector('i');
    fetch(`/recipes/${recipeId}/save`,{
        method:'POST',
        headers:{
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept':'application/json'
        }
    })
    .then(r=>r.json())
    .then(data=>{
        if(data.saved){
            icon.classList.replace('bi-bookmark-plus','bi-bookmark-fill');
            btn.innerHTML = '<i class="bi bi-bookmark-fill"></i> Saved!';
            btn.style.background = 'linear-gradient(135deg,#3CB371,#2E8B57)';
        } else {
            btn.innerHTML = '<i class="bi bi-bookmark-plus"></i> Save Recipe';
            btn.style.background = '';
        }
    })
    .catch(()=>{ window.location.href='/login'; });
}
</script>

@endsection