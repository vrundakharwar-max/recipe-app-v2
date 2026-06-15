@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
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
    --shadow-lg:0 24px 80px rgba(26,18,9,.20);
    --radius:18px;
}

*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--charcoal);}
h1,h2,h3,h4,h5{font-family:'Playfair Display',serif;}

/* ── PAGE HERO BANNER ────────────────────────────────── */
.recipes-banner{
    background:linear-gradient(135deg,var(--charcoal) 0%,var(--ink) 100%);
    padding:3.5rem 0 3rem;
    position:relative;
    overflow:hidden;
    margin-bottom:0;
}

.recipes-banner::before{
    content:'';
    position:absolute;
    width:500px;height:500px;border-radius:50%;
    background:radial-gradient(circle,rgba(244,114,11,.18) 0%,transparent 70%);
    top:-150px;right:-100px;pointer-events:none;
}

.recipes-banner::after{
    content:'';
    position:absolute;
    width:300px;height:300px;border-radius:50%;
    background:radial-gradient(circle,rgba(244,196,48,.08) 0%,transparent 70%);
    bottom:-100px;left:-50px;pointer-events:none;
}

.banner-eyebrow{
    display:inline-flex;align-items:center;gap:.4rem;
    background:rgba(244,114,11,.18);color:rgba(255,255,255,.9);
    font-size:.72rem;font-weight:700;
    padding:.3rem .85rem;border-radius:50px;
    border:1px solid rgba(244,114,11,.3);
    letter-spacing:.07em;text-transform:uppercase;
    margin-bottom:1rem;
    position:relative;z-index:1;
}

.banner-title{
    font-size:clamp(2rem,4.5vw,3rem);
    color:#fff;line-height:1.15;
    margin-bottom:.8rem;
    position:relative;z-index:1;
}

.banner-title em{
    font-style:italic;color:var(--saffron);
}

.banner-desc{
    color:rgba(255,255,255,.55);
    font-size:.97rem;line-height:1.7;
    max-width:480px;
    position:relative;z-index:1;
}

.banner-stats{
    display:flex;flex-wrap:wrap;gap:2rem;
    margin-top:1.8rem;
    position:relative;z-index:1;
}

.banner-stat-num{
    font-family:'Playfair Display',serif;
    font-size:1.6rem;font-weight:900;color:#fff;
}

.banner-stat-lbl{
    font-size:.73rem;color:rgba(255,255,255,.45);
    font-weight:500;letter-spacing:.04em;text-transform:uppercase;
}

/* ── SEARCH + FILTER BAR ─────────────────────────────── */
.filter-bar{
    background:#fff;
    border-bottom:1px solid var(--border);
    padding:1.2rem 0;
    position:sticky;top:0;z-index:100;
    box-shadow:var(--shadow-sm);
}

.search-pill{
    background:var(--cream);
    border:1.5px solid var(--border);
    border-radius:50px;
    display:flex;align-items:center;
    padding:.45rem .45rem .45rem 1.2rem;
    gap:.7rem;
    transition:border-color .25s,box-shadow .25s;
}

.search-pill:focus-within{
    border-color:var(--saffron);
    box-shadow:0 0 0 4px rgba(244,114,11,.10);
}

.search-pill input{
    flex:1;border:none;background:transparent;
    font-size:.92rem;color:var(--charcoal);
    font-family:'DM Sans',sans-serif;outline:none;
    min-width:0;
}

.search-pill input::placeholder{color:#b5a898;}

.search-pill select{
    border:none;background:transparent;
    font-size:.85rem;color:var(--muted);
    font-family:'DM Sans',sans-serif;
    outline:none;padding-right:.5rem;
    cursor:pointer;
    max-width:130px;
}

.btn-search{
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    color:#fff;border:none;border-radius:50px;
    padding:.65rem 1.5rem;
    font-weight:600;font-size:.88rem;
    display:flex;align-items:center;gap:.4rem;
    transition:all .25s;cursor:pointer;
    white-space:nowrap;
    font-family:'DM Sans',sans-serif;
}

.btn-search:hover{
    transform:translateY(-1px);
    box-shadow:0 6px 18px rgba(244,114,11,.4);
}

.filter-chips{
    display:flex;align-items:center;gap:.5rem;
    flex-wrap:nowrap;overflow-x:auto;
    padding-bottom:2px;
    scrollbar-width:none;
}

.filter-chips::-webkit-scrollbar{display:none;}

.filter-chip{
    white-space:nowrap;
    background:var(--cream);
    border:1.5px solid var(--border);
    color:var(--muted);
    border-radius:50px;
    padding:.38rem .95rem;
    font-size:.8rem;font-weight:600;
    cursor:pointer;
    transition:all .2s;
    text-decoration:none;
    display:inline-block;
}

.filter-chip:hover,
.filter-chip.active{
    background:var(--saffron);
    border-color:var(--saffron);
    color:#fff;
}

/* ── RESULTS BAR ─────────────────────────────────────── */
.results-bar{
    display:flex;align-items:center;justify-content:space-between;
    flex-wrap:wrap;gap:.8rem;
    padding:1.5rem 0 1rem;
}

.results-count{
    font-size:.88rem;color:var(--muted);font-weight:500;
}

.results-count strong{color:var(--charcoal);}

.sort-select{
    border:1.5px solid var(--border);
    border-radius:50px;
    padding:.4rem 1rem;
    font-size:.82rem;color:var(--ink);
    font-family:'DM Sans',sans-serif;
    background:var(--cream);
    outline:none;cursor:pointer;
}

/* ── RECIPE CARDS ────────────────────────────────────── */
.recipe-card{
    background:#fff;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
    transition:all .35s cubic-bezier(.34,1.56,.64,1);
    height:100%;
    display:flex;flex-direction:column;
}

.recipe-card:hover{
    transform:translateY(-8px);
    box-shadow:var(--shadow-lg);
    border-color:rgba(244,114,11,.28);
}

.recipe-img-wrap{
    position:relative;
    overflow:hidden;
    height:220px;
    flex-shrink:0;
}

.recipe-img-wrap img{
    width:100%;height:100%;
    object-fit:cover;
    transition:transform .5s ease;
}

.recipe-card:hover .recipe-img-wrap img{transform:scale(1.08);}

.recipe-badges{
    position:absolute;top:.75rem;left:.75rem;
    display:flex;gap:.35rem;flex-wrap:wrap;
}

.badge-cat{
    background:rgba(26,18,9,.65);
    color:#fff;font-size:.65rem;font-weight:700;
    padding:.28rem .65rem;border-radius:50px;
    backdrop-filter:blur(6px);
    letter-spacing:.03em;
    text-transform:uppercase;
}

.badge-premium{
    background:linear-gradient(135deg,#F4C430,#E8A000);
    color:#fff;font-size:.65rem;font-weight:700;
    padding:.28rem .65rem;border-radius:50px;
}

.badge-new{
    background:linear-gradient(135deg,#3CB371,#2E8B57);
    color:#fff;font-size:.65rem;font-weight:700;
    padding:.28rem .65rem;border-radius:50px;
}

.save-btn{
    position:absolute;top:.75rem;right:.75rem;
    width:34px;height:34px;border-radius:50%;
    background:rgba(255,255,255,.88);
    border:none;display:flex;align-items:center;justify-content:center;
    font-size:.95rem;color:var(--muted);
    transition:all .25s;backdrop-filter:blur(4px);
    cursor:pointer;
}

.save-btn:hover{background:#fff;color:#E53935;transform:scale(1.1);}

.recipe-card-body{
    padding:1.2rem 1.3rem 1rem;
    flex:1;display:flex;flex-direction:column;
}

.recipe-cat-tag{
    font-size:.7rem;font-weight:700;
    color:var(--saffron);
    letter-spacing:.05em;text-transform:uppercase;
    margin-bottom:.45rem;
}

.recipe-title{
    font-size:1.05rem;font-weight:700;
    color:var(--charcoal);line-height:1.3;
    margin-bottom:.7rem;
    flex:1;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

.recipe-meta{
    display:flex;align-items:center;gap:.8rem;
    font-size:.77rem;color:var(--muted);
    margin-bottom:1rem;
    flex-wrap:wrap;
}

.recipe-meta-item{
    display:flex;align-items:center;gap:.3rem;
}

.diff-pill{
    font-size:.63rem;font-weight:700;
    padding:.2rem .6rem;border-radius:50px;
    text-transform:uppercase;letter-spacing:.04em;
}

.diff-easy  {background:rgba(60,179,113,.12);color:#2E8B57;}
.diff-medium{background:rgba(244,114,11,.12);color:var(--saffron);}
.diff-hard  {background:rgba(233,30,99,.12); color:#C2185B;}

.recipe-card-footer{
    display:flex;align-items:center;justify-content:space-between;
    border-top:1px solid var(--border);
    padding-top:.85rem;
    margin-top:auto;
}

.author-wrap{
    display:flex;align-items:center;gap:.45rem;
}

.author-avatar-initials{
    width:26px;height:26px;border-radius:50%;
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    color:#fff;font-size:.65rem;font-weight:700;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
}

.author-name{
    font-size:.75rem;font-weight:500;color:var(--ink);
}

.rating{
    display:flex;align-items:center;gap:.25rem;
    font-size:.77rem;font-weight:700;color:var(--charcoal);
}

.rating i{color:#F4C430;font-size:.82rem;}

/* ── VIEW RECIPE LINK ─────────────────────────────────── */
.btn-view{
    display:flex;align-items:center;justify-content:center;gap:.45rem;
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    color:#fff;border:none;border-radius:50px;
    padding:.6rem 1.3rem;
    font-weight:600;font-size:.82rem;
    transition:all .25s;
    text-decoration:none;
    box-shadow:0 4px 14px rgba(244,114,11,.28);
    font-family:'DM Sans',sans-serif;
    margin-top:.8rem;
}

.btn-view:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 22px rgba(244,114,11,.40);
    color:#fff;
}

/* ── PAGINATION ──────────────────────────────────────── */
.fn-pagination{
    display:flex;align-items:center;justify-content:center;
    gap:.4rem;flex-wrap:wrap;
    margin-top:3rem;padding-bottom:1rem;
}

.fn-pagination .page-item .page-link{
    border:1.5px solid var(--border);
    color:var(--charcoal);
    border-radius:10px;
    padding:.5rem .9rem;
    font-family:'DM Sans',sans-serif;
    font-weight:600;font-size:.85rem;
    transition:all .2s;
    background:#fff;
}

.fn-pagination .page-item .page-link:hover{
    background:var(--saffron);
    border-color:var(--saffron);
    color:#fff;
}

.fn-pagination .page-item.active .page-link{
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    border-color:var(--saffron);
    color:#fff;
    box-shadow:0 4px 14px rgba(244,114,11,.35);
}

/* ── EMPTY STATE ─────────────────────────────────────── */
.empty-state{
    text-align:center;
    padding:5rem 1rem;
}

.empty-state-emoji{
    font-size:4.5rem;
    display:block;margin-bottom:1rem;
    animation:bobble 2.5s ease-in-out infinite;
}

@keyframes bobble{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-10px);}
}

.empty-state-title{
    font-size:1.6rem;color:var(--charcoal);margin-bottom:.6rem;
}

.empty-state-sub{
    color:var(--muted);font-size:.95rem;max-width:360px;margin:0 auto 1.8rem;
}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media(max-width:991px){
    .banner-stats{gap:1.5rem;}
}

@media(max-width:767px){
    .recipes-banner{padding:2.5rem 0 2rem;}
    .filter-bar .d-flex{flex-wrap:wrap;gap:.6rem;}
    .search-pill select{display:none;}
}

@media(max-width:480px){
    .results-bar{flex-direction:column;align-items:flex-start;}
}
</style>


{{-- ── BANNER ── --}}
<div class="recipes-banner">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center g-4">

            <div class="col-lg-7" data-aos="fade-right" data-aos-duration="800">
                <div class="banner-eyebrow">
                    <i class="bi bi-grid-3x3-gap-fill"></i> Recipe Collection
                </div>
                <h1 class="banner-title">
                    Explore <em>All</em> Recipes
                </h1>
                <p class="banner-desc">
                    From quick weeknight dinners to weekend showstoppers — find your next
                    favourite dish from our ever-growing collection.
                </p>
                <div class="banner-stats">
                    <div>
                        <div class="banner-stat-num">{{ $recipes->count() }}0+</div>
                        <div class="banner-stat-lbl">Recipes</div>
                    </div>
                    <div>
                        <div class="banner-stat-num">{{ $categories->count() ?? '20' }}+</div>
                        <div class="banner-stat-lbl">Categories</div>
                    </div>
                    <div>
                        <div class="banner-stat-num">Free</div>
                        <div class="banner-stat-lbl">To Browse</div>
                    </div>
                </div>
            </div>

            {{-- floating emoji decoration --}}
            <div class="col-lg-5 d-none d-lg-flex justify-content-end align-items-center"
                 data-aos="fade-left" data-aos-delay="150">
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.6rem;opacity:.65;font-size:2rem;pointer-events:none;user-select:none;">
                    @foreach(['🍕','🥘','🍜','🥗','🍣','🥩','🍰','🌮','🍛','🥐','🫕','🍱'] as $e)
                        <span style="display:flex;align-items:center;justify-content:center;width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);">{{ $e }}</span>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>


{{-- ── FILTER BAR ── --}}
<div class="filter-bar">
    <div class="container">
<livewire:recipefilter />

    </div>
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
    .then(r => r.json())
    .then(data => {
        if(data.saved){
            icon.classList.replace('bi-bookmark','bi-bookmark-fill');
            icon.style.color = '#E53935';
        } else {
            icon.classList.replace('bi-bookmark-fill','bi-bookmark');
            icon.style.color = '';
        }
    })
    .catch(() => { window.location.href = '/login'; });
}
</script>

@endsection