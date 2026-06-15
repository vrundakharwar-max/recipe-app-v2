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
    --radius:22px;
}

*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--charcoal);}
h1,h2,h3,h4,h5{font-family:'Playfair Display',serif;}

/* ── PAGE WRAPPER ────────────────────────────────────── */
.sub-page{
    min-height:85vh;
    padding:3.5rem 0 5rem;
}

/* ── BREADCRUMB ──────────────────────────────────────── */
.fn-breadcrumb{
    display:flex;align-items:center;gap:.4rem;
    flex-wrap:wrap;
    font-size:.82rem;color:var(--muted);
    margin-bottom:2rem;
}
.fn-breadcrumb a{color:var(--muted);text-decoration:none;transition:color .2s;}
.fn-breadcrumb a:hover{color:var(--saffron);}
.fn-breadcrumb i{font-size:.6rem;}

/* ── PAGE TITLE AREA ─────────────────────────────────── */
.page-title-area{margin-bottom:2.5rem;}

.page-eyebrow{
    display:inline-flex;align-items:center;gap:.4rem;
    background:rgba(244,114,11,.10);color:var(--saffron);
    font-size:.72rem;font-weight:700;
    padding:.3rem .85rem;border-radius:50px;
    border:1px solid rgba(244,114,11,.22);
    letter-spacing:.06em;text-transform:uppercase;
    margin-bottom:.9rem;
}

.page-title{
    font-size:clamp(1.8rem,3.5vw,2.6rem);
    color:var(--charcoal);line-height:1.15;
    margin:0;
}

.page-title em{font-style:italic;color:var(--saffron);}

/* ══════════════════════════════════════════════════════
   ACTIVE SUBSCRIPTION CARD
══════════════════════════════════════════════════════ */
.sub-card{
    background:linear-gradient(145deg,var(--charcoal) 0%,var(--ink) 100%);
    border-radius:var(--radius);
    overflow:hidden;
    position:relative;
    box-shadow:var(--shadow-lg);
}

/* decorative blobs */
.sub-card::before{
    content:'';position:absolute;
    width:420px;height:420px;border-radius:50%;
    background:radial-gradient(circle,rgba(244,114,11,.18) 0%,transparent 65%);
    top:-150px;right:-100px;pointer-events:none;
}
.sub-card::after{
    content:'';position:absolute;
    width:260px;height:260px;border-radius:50%;
    background:radial-gradient(circle,rgba(244,196,48,.10) 0%,transparent 65%);
    bottom:-80px;left:-60px;pointer-events:none;
}

/* ── CARD TOP HEADER ─────────────────────────────────── */
.sub-card-top{
    padding:2.5rem 2.8rem 2rem;
    border-bottom:1px solid rgba(255,255,255,.07);
    display:flex;align-items:flex-start;justify-content:space-between;
    flex-wrap:wrap;gap:1.2rem;
    position:relative;z-index:1;
}

.sub-plan-icon{
    width:56px;height:56px;border-radius:18px;
    background:linear-gradient(135deg,#F4C430,#E8A000);
    display:flex;align-items:center;justify-content:center;
    font-size:1.8rem;
    box-shadow:0 8px 24px rgba(232,160,0,.35);
    flex-shrink:0;
}

.sub-plan-name{
    font-family:'Playfair Display',serif;
    font-size:1.5rem;font-weight:900;color:#fff;
    margin-bottom:.2rem;
}

.sub-plan-sub{
    font-size:.8rem;color:rgba(255,255,255,.45);
}

.sub-status-badge{
    display:inline-flex;align-items:center;gap:.4rem;
    border-radius:50px;
    padding:.4rem 1.1rem;
    font-size:.75rem;font-weight:700;
    letter-spacing:.04em;text-transform:uppercase;
}

.sub-status-badge.active{
    background:rgba(60,179,113,.18);
    border:1px solid rgba(60,179,113,.35);
    color:#4CD080;
}

.sub-status-badge.expired{
    background:rgba(233,30,99,.15);
    border:1px solid rgba(233,30,99,.3);
    color:#FF6B8A;
}

.sub-status-badge.pending{
    background:rgba(244,196,48,.15);
    border:1px solid rgba(244,196,48,.3);
    color:#F4C430;
}

.sub-status-dot{
    width:7px;height:7px;border-radius:50%;
    animation:pulse-dot 1.8s ease-in-out infinite;
}

.sub-status-badge.active .sub-status-dot{background:#4CD080;}
.sub-status-badge.expired .sub-status-dot{background:#FF6B8A;animation:none;}
.sub-status-badge.pending .sub-status-dot{background:#F4C430;}

@keyframes pulse-dot{
    0%,100%{opacity:1;transform:scale(1);}
    50%{opacity:.5;transform:scale(1.4);}
}

/* ── STATS ROW ───────────────────────────────────────── */
.sub-stats-row{
    padding:1.8rem 2.8rem;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:1px;
    border-bottom:1px solid rgba(255,255,255,.07);
    position:relative;z-index:1;
}

.sub-stat{
    padding:1rem 1.2rem 1rem 0;
    position:relative;
}

.sub-stat:not(:last-child)::after{
    content:'';
    position:absolute;right:0;top:15%;
    width:1px;height:70%;
    background:rgba(255,255,255,.08);
}

.sub-stat-label{
    font-size:.72rem;font-weight:600;
    letter-spacing:.06em;text-transform:uppercase;
    color:rgba(255,255,255,.4);margin-bottom:.4rem;
}

.sub-stat-value{
    font-family:'Playfair Display',serif;
    font-size:1.3rem;font-weight:700;color:#fff;
    line-height:1.2;
}

.sub-stat-value.gold{color:#F4C430;}

/* ── PROGRESS BAR ────────────────────────────────────── */
.sub-progress-wrap{
    padding:1.6rem 2.8rem 2rem;
    position:relative;z-index:1;
}

.sub-progress-label{
    display:flex;align-items:center;justify-content:space-between;
    font-size:.78rem;font-weight:600;
    color:rgba(255,255,255,.5);
    margin-bottom:.7rem;
}

.sub-progress-label span:last-child{color:rgba(255,255,255,.75);}

.sub-progress-bar{
    width:100%;height:6px;
    background:rgba(255,255,255,.08);
    border-radius:50px;
    overflow:hidden;
}

.sub-progress-fill{
    height:100%;border-radius:50px;
    background:linear-gradient(90deg,var(--saffron),#F4C430);
    box-shadow:0 0 10px rgba(244,114,11,.5);
    transition:width 1.2s ease;
}

/* ── FEATURES GRID ───────────────────────────────────── */
.sub-features{
    padding:0 2.8rem 2rem;
    position:relative;z-index:1;
    border-bottom:1px solid rgba(255,255,255,.07);
}

.sub-features-title{
    font-size:.72rem;font-weight:700;
    letter-spacing:.07em;text-transform:uppercase;
    color:rgba(255,255,255,.35);margin-bottom:1rem;
}

.sub-features-grid{
    display:grid;grid-template-columns:repeat(2,1fr);
    gap:.6rem;
}

.sub-feature-item{
    display:flex;align-items:center;gap:.6rem;
    font-size:.85rem;font-weight:500;
    color:rgba(255,255,255,.75);
}

.sub-feature-item i{color:#F4C430;font-size:.9rem;flex-shrink:0;}

/* ── CARD FOOTER ACTIONS ─────────────────────────────── */
.sub-card-footer{
    padding:1.6rem 2.8rem 2.2rem;
    display:flex;align-items:center;
    flex-wrap:wrap;gap:.85rem;
    position:relative;z-index:1;
}

.btn-gold{
    display:inline-flex;align-items:center;gap:.5rem;
    background:linear-gradient(135deg,#F4C430,#E8A000);
    color:#1A1209;border:none;border-radius:50px;
    padding:.8rem 2rem;font-weight:700;font-size:.92rem;
    transition:all .3s;text-decoration:none;cursor:pointer;
    box-shadow:0 6px 22px rgba(232,160,0,.35);
    font-family:'DM Sans',sans-serif;
}

.btn-gold:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 32px rgba(232,160,0,.50);
    color:#1A1209;
}

.btn-ghost{
    display:inline-flex;align-items:center;gap:.5rem;
    background:rgba(255,255,255,.07);
    color:rgba(255,255,255,.65);
    border:1px solid rgba(255,255,255,.12);
    border-radius:50px;
    padding:.78rem 1.6rem;font-weight:600;font-size:.88rem;
    transition:all .3s;text-decoration:none;
    font-family:'DM Sans',sans-serif;
}

.btn-ghost:hover{
    background:rgba(255,255,255,.12);
    color:#fff;
    border-color:rgba(255,255,255,.22);
}

/* ══════════════════════════════════════════════════════
   EXPIRY WARNING BANNER
══════════════════════════════════════════════════════ */
.expiry-warn{
    background:rgba(244,196,48,.10);
    border:1.5px solid rgba(244,196,48,.3);
    border-radius:16px;
    padding:1rem 1.4rem;
    display:flex;align-items:center;gap:.8rem;
    margin-top:1.2rem;
    font-size:.85rem;
    color:rgba(255,255,255,.75);
}

.expiry-warn i{color:#F4C430;font-size:1.1rem;flex-shrink:0;}

/* ══════════════════════════════════════════════════════
   SIDEBAR INFO CARDS
══════════════════════════════════════════════════════ */
.side-card{
    background:#fff;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:var(--shadow-sm);
    margin-bottom:1.2rem;
}

.side-card-header{
    padding:1.2rem 1.5rem;
    border-bottom:1px solid var(--border);
    display:flex;align-items:center;gap:.6rem;
}

.side-card-header i{color:var(--saffron);font-size:1.1rem;}

.side-card-header h5{
    font-size:1rem;margin:0;color:var(--charcoal);
}

.side-card-body{padding:1.2rem 1.5rem;}

.info-row{
    display:flex;align-items:center;justify-content:space-between;
    padding:.6rem 0;
    border-bottom:1px solid var(--border);
    font-size:.87rem;
}

.info-row:last-child{border-bottom:none;}

.info-row-label{
    color:var(--muted);font-weight:500;
    display:flex;align-items:center;gap:.4rem;
}

.info-row-label i{font-size:.85rem;color:var(--saffron);}

.info-row-value{font-weight:600;color:var(--charcoal);}

/* plan type badges */
.plan-badge-monthly{
    background:rgba(244,114,11,.10);color:var(--saffron);
    border:1px solid rgba(244,114,11,.25);
    font-size:.7rem;font-weight:700;
    padding:.2rem .65rem;border-radius:50px;
    text-transform:uppercase;letter-spacing:.04em;
}

.plan-badge-yearly{
    background:rgba(244,196,48,.12);color:#C8860A;
    border:1px solid rgba(244,196,48,.3);
    font-size:.7rem;font-weight:700;
    padding:.2rem .65rem;border-radius:50px;
    text-transform:uppercase;letter-spacing:.04em;
}

/* ── CTA UPGRADE SIDE CARD ───────────────────────────── */
.upgrade-card{
    background:linear-gradient(145deg,var(--charcoal),var(--ink));
    border-radius:var(--radius);
    padding:1.8rem;
    position:relative;overflow:hidden;
    box-shadow:var(--shadow-md);
}

.upgrade-card::before{
    content:'';position:absolute;
    width:180px;height:180px;border-radius:50%;
    background:radial-gradient(circle,rgba(244,114,11,.2) 0%,transparent 70%);
    top:-50px;right:-40px;pointer-events:none;
}

.upgrade-card-title{
    font-size:1.05rem;color:#fff;margin-bottom:.5rem;
    position:relative;z-index:1;
}

.upgrade-card-desc{
    font-size:.82rem;color:rgba(255,255,255,.5);
    line-height:1.6;margin-bottom:1.2rem;
    position:relative;z-index:1;
}

/* ══════════════════════════════════════════════════════
   NO SUBSCRIPTION STATE
══════════════════════════════════════════════════════ */
.no-sub-card{
    background:#fff;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    padding:4rem 3rem;
    text-align:center;
    box-shadow:var(--shadow-sm);
    max-width:600px;
    margin:0 auto;
}

.no-sub-emoji{
    font-size:4rem;
    display:block;margin-bottom:1.2rem;
    animation:bobble 2.5s ease-in-out infinite;
}

@keyframes bobble{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-10px);}
}

.no-sub-title{
    font-size:1.7rem;color:var(--charcoal);margin-bottom:.7rem;
}

.no-sub-desc{
    font-size:.95rem;color:var(--muted);
    line-height:1.75;max-width:420px;margin:0 auto 2rem;
}

.perks-grid{
    display:grid;grid-template-columns:repeat(2,1fr);
    gap:.7rem;text-align:left;margin-bottom:2rem;
}

.perk-item{
    display:flex;align-items:center;gap:.55rem;
    background:rgba(244,114,11,.06);
    border:1px solid var(--border);
    border-radius:12px;padding:.7rem .9rem;
    font-size:.83rem;font-weight:500;color:var(--ink);
}

.perk-item i{color:var(--saffron);flex-shrink:0;}

.btn-saffron{
    display:inline-flex;align-items:center;gap:.5rem;
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    color:#fff;border:none;border-radius:50px;
    padding:.9rem 2.4rem;font-weight:700;font-size:1rem;
    transition:all .3s;text-decoration:none;
    box-shadow:0 8px 28px rgba(244,114,11,.38);
    font-family:'DM Sans',sans-serif;
}

.btn-saffron:hover{
    transform:translateY(-3px);
    box-shadow:0 14px 38px rgba(244,114,11,.50);
    color:#fff;
}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media(max-width:991px){
    .sub-stats-row{grid-template-columns:repeat(3,1fr);}
}

@media(max-width:767px){
    .sub-card-top{padding:1.8rem 1.6rem 1.5rem;}
    .sub-stats-row{padding:1.4rem 1.6rem;grid-template-columns:repeat(3,1fr);}
    .sub-progress-wrap,.sub-features,.sub-card-footer{padding-left:1.6rem;padding-right:1.6rem;}
    .sub-features-grid{grid-template-columns:1fr;}
    .sub-stat-value{font-size:1.1rem;}
}

@media(max-width:480px){
    .sub-stats-row{grid-template-columns:1fr 1fr;}
    .perks-grid{grid-template-columns:1fr;}
    .sub-card-footer{flex-direction:column;}
    .sub-card-footer a,.sub-card-footer button{width:100%;justify-content:center;}
}
</style>

@if(session('error'))
<div class="alert alert-warning">
    {{ session('error') }}
</div>
@endif

<div class="sub-page">
<div class="container" style="max-width:1080px;">

    {{-- Breadcrumb --}}
    <nav class="fn-breadcrumb" data-aos="fade-right" data-aos-duration="500">
        <a href="{{ route('home') }}">Home</a>
        <i class="bi bi-chevron-right"></i>
      <a href="{{ route('profile') }}">My Account</a>
        <i class="bi bi-chevron-right"></i>
        <span style="color:var(--charcoal);font-weight:500;">My Subscription</span>
    </nav>

    {{-- Page Title --}}
    <div class="page-title-area" data-aos="fade-up" data-aos-duration="600">
        <div class="page-eyebrow">
            <i class="bi bi-crown-fill"></i> Membership
        </div>
        <h1 class="page-title">My <em>Subscription</em></h1>
    </div>


    @if($subscription)

    {{-- ════════════════════════════════
         ACTIVE SUBSCRIPTION
    ════════════════════════════════ --}}

    @php
        $start     = \Carbon\Carbon::parse($subscription->starts_at);
        $end       = \Carbon\Carbon::parse($subscription->ends_at);
        $total     = $start->diffInDays($end);
        $elapsed   = $start->diffInDays(now());
        $remaining = max(0, $end->diffInDays(now()));
        $percent   = $total > 0 ? min(100, round(($elapsed / $total) * 100)) : 0;
        $status    = strtolower($subscription->status);
        $isExpiring = $remaining <= 7 && $remaining > 0;
    @endphp

    <div class="row g-4">

        {{-- ── LEFT: Main subscription card ── --}}
        <div class="col-lg-8" data-aos="fade-up" data-aos-duration="700">

            <div class="sub-card">

                {{-- Header --}}
                <div class="sub-card-top">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sub-plan-icon">👑</div>
                        <div>
                            <div class="sub-plan-name">
                                {{ $subscription->plan->name ?? 'FlavorNest Premium' }}
                            </div>
                            <div class="sub-plan-sub">
                                @if(isset($subscription->plan) && str_contains(strtolower($subscription->plan->name), 'yearly'))
                                    Annual membership · Renews {{ $end->format('d M Y') }}
                                @else
                                    Monthly membership · Renews {{ $end->format('d M Y') }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="sub-status-badge {{ $status }}">
                        <span class="sub-status-dot"></span>
                        {{ ucfirst($status) }}
                    </div>
                </div>

                {{-- Stats row --}}
                <div class="sub-stats-row">
                    <div class="sub-stat">
                        <div class="sub-stat-label">Amount Paid</div>
                        <div class="sub-stat-value gold">₹{{ number_format($subscription->amount) }}</div>
                    </div>
                    <div class="sub-stat">
                        <div class="sub-stat-label">Started On</div>
                        <div class="sub-stat-value">{{ $start->format('d M Y') }}</div>
                    </div>
                    <div class="sub-stat">
                        <div class="sub-stat-label">Days Left</div>
                        <div class="sub-stat-value {{ $remaining <= 7 ? 'gold' : '' }}">
                            {{ $remaining }}
                            <span style="font-size:.75rem;font-weight:400;color:rgba(255,255,255,.4);font-family:'DM Sans',sans-serif;">days</span>
                        </div>
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="sub-progress-wrap">
                    <div class="sub-progress-label">
                        <span>{{ $start->format('d M Y') }}</span>
                        <span>{{ $percent }}% used · {{ $remaining }} days remaining</span>
                        <span>{{ $end->format('d M Y') }}</span>
                    </div>
                    <div class="sub-progress-bar">
                        <div class="sub-progress-fill" style="width:{{ $percent }}%;"></div>
                    </div>

                    @if($isExpiring)
                    <div class="expiry-warn">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Your subscription expires in <strong style="color:#F4C430;">&nbsp;{{ $remaining }} days</strong>. Renew now to keep your access.
                    </div>
                    @endif
                </div>

                {{-- Features included --}}
                <div class="sub-features">
                    <div class="sub-features-title">Your plan includes</div>
                    <div class="sub-features-grid">
                        <div class="sub-feature-item"><i class="bi bi-check-circle-fill"></i> 3,000+ premium recipes</div>
                        <div class="sub-feature-item"><i class="bi bi-check-circle-fill"></i> HD video tutorials</div>
                        <div class="sub-feature-item"><i class="bi bi-check-circle-fill"></i> Weekly meal planner</div>
                        <div class="sub-feature-item"><i class="bi bi-check-circle-fill"></i> Ad-free experience</div>
                        <div class="sub-feature-item"><i class="bi bi-check-circle-fill"></i> Chef Q&amp;A sessions</div>
                        <div class="sub-feature-item"><i class="bi bi-check-circle-fill"></i> Early recipe access</div>
                    </div>
                </div>

                {{-- Actions --}}
                <a href="{{ route('subscription.history') }}"
   class="btn-ghost">
    <i class="bi bi-clock-history"></i>
    Subscription History
</a>

                <div class="sub-card-footer">
                   <a href="{{ route('subscription.plans') }}" class="btn-gold">
    <i class="bi bi-arrow-repeat"></i>
    Renew / Upgrade
</a>
                    <a href="{{ route('all.recipes', ['filter' => 'premium']) }}" class="btn-ghost">
    <i class="bi bi-grid"></i>
    Browse Premium Recipes
</a>
                </div>

            </div>

        </div>

        {{-- ── RIGHT: sidebar cards ── --}}
        <div class="col-lg-4" data-aos="fade-left" data-aos-delay="120">

            {{-- Order details --}}
            <div class="side-card">
                <div class="side-card-header">
                    <i class="bi bi-receipt"></i>
                    <h5>Order Details</h5>
                </div>
                <div class="side-card-body">

                    <div class="info-row">
                        <span class="info-row-label">
                            <i class="bi bi-tag"></i> Plan Type
                        </span>
                        <span class="info-row-value">
                            @php $pName = strtolower($subscription->plan->name ?? ''); @endphp
                            @if(str_contains($pName,'yearly') || str_contains($pName,'annual'))
                                <span class="plan-badge-yearly">Yearly</span>
                            @else
                                <span class="plan-badge-monthly">Monthly</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="info-row-label">
                            <i class="bi bi-currency-rupee"></i> Amount
                        </span>
                        <span class="info-row-value">₹{{ number_format($subscription->amount) }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-row-label">
                            <i class="bi bi-calendar-check"></i> Start Date
                        </span>
                        <span class="info-row-value">{{ $start->format('d M Y') }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-row-label">
                            <i class="bi bi-calendar-x"></i> Expiry Date
                        </span>
                        <span class="info-row-value" style="{{ $remaining <= 7 ? 'color:var(--saffron);' : '' }}">
                            {{ $end->format('d M Y') }}
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="info-row-label">
                            <i class="bi bi-shield-check"></i> Status
                        </span>
                        <span class="info-row-value">
                            <span style="
                                display:inline-flex;align-items:center;gap:.3rem;
                                font-size:.72rem;font-weight:700;padding:.2rem .65rem;border-radius:50px;
                                {{ $status === 'active'
                                    ? 'background:rgba(60,179,113,.12);color:#2E8B57;border:1px solid rgba(60,179,113,.25);'
                                    : 'background:rgba(233,30,99,.10);color:#C2185B;border:1px solid rgba(233,30,99,.2);' }}
                            ">
                                <span style="width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block;"></span>
                                {{ ucfirst($status) }}
                            </span>
                        </span>
                    </div>

                </div>
            </div>

            {{-- Need help --}}
            <div class="side-card">
                <div class="side-card-header">
                    <i class="bi bi-headset"></i>
                    <h5>Need Help?</h5>
                </div>
                <div class="side-card-body">
                    <p style="font-size:.85rem;color:var(--muted);line-height:1.65;margin-bottom:1rem;">
                        Have questions about your subscription or billing? Our support team is available 24/7.
                    </p>
                    <a href="mailto:hello@flavornest.com"
                       style="display:flex;align-items:center;gap:.45rem;font-size:.85rem;font-weight:600;color:var(--saffron);text-decoration:none;">
                        <i class="bi bi-envelope-fill"></i>
                        hello@flavornest.com
                    </a>
                </div>
            </div>

        </div>

    </div>


    @else

    {{-- ════════════════════════════════
         NO SUBSCRIPTION STATE
    ════════════════════════════════ --}}

    <div data-aos="fade-up" data-aos-duration="700">
        <div class="no-sub-card">

            <span class="no-sub-emoji">👑</span>

            <h2 class="no-sub-title">No Active Subscription</h2>

            <p class="no-sub-desc">
                You don't have an active Premium membership yet. Unlock thousands of exclusive
                recipes, HD tutorials and personalised meal plans.
            </p>

            <div class="perks-grid">
                <div class="perk-item"><i class="bi bi-check-circle-fill"></i> 3,000+ exclusive recipes</div>
                <div class="perk-item"><i class="bi bi-check-circle-fill"></i> HD video tutorials</div>
                <div class="perk-item"><i class="bi bi-check-circle-fill"></i> Weekly meal planner</div>
                <div class="perk-item"><i class="bi bi-check-circle-fill"></i> Ad-free experience</div>
                <div class="perk-item"><i class="bi bi-check-circle-fill"></i> Chef Q&amp;A sessions</div>
                <div class="perk-item"><i class="bi bi-check-circle-fill"></i> 7-day money-back</div>
            </div>
<a href="{{ route('subscription.plans') }}" class="btn-saffron">
    <i class="bi bi-crown-fill"></i>
    Get Premium — From ₹299/month
</a>

            <p style="font-size:.76rem;color:var(--muted);margin-top:.9rem;">
                <i class="bi bi-shield-check me-1" style="color:var(--saffron);"></i>
                Cancel anytime · Secured by Razorpay
            </p>

        </div>
    </div>

    @endif

</div>
</div>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ once:true, easing:'ease-out-cubic', duration:700, offset:60 });
</script>

@endsection