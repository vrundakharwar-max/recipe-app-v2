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
    --card-bg:#FFFAF4;
    --border:rgba(244,114,11,.15);
    --shadow-sm:0 4px 20px rgba(26,18,9,.08);
    --shadow-md:0 12px 40px rgba(26,18,9,.14);
    --shadow-lg:0 24px 80px rgba(26,18,9,.20);
    --radius:22px;
}

*,
*::before,
*::after{
    box-sizing:border-box;
}

body{
    font-family:'DM Sans',sans-serif;
    background:var(--cream);
    color:var(--charcoal);
}

h1,h2,h3,h4{
    font-family:'Playfair Display',serif;
}

/* =========================
   CONTAINER
========================= */

.container{
    max-width:1400px;
    margin:auto;
    padding:0 20px;
}

/* =========================
   HEADER
========================= */

.sub-header{
    text-align:center;
    padding:4rem 1rem 2rem;
}

.sub-eyebrow{
    display:inline-flex;
    align-items:center;
    gap:.4rem;
    background:rgba(244,114,11,.10);
    color:var(--saffron);
    font-size:.75rem;
    font-weight:700;
    padding:.35rem 1rem;
    border-radius:50px;
    border:1px solid rgba(244,114,11,.22);
    letter-spacing:.06em;
    text-transform:uppercase;
    margin-bottom:1.2rem;
}

.sub-title{
    font-size:clamp(2rem,5vw,3.6rem);
    color:var(--charcoal);
    line-height:1.1;
    margin-bottom:1rem;
}

.sub-title em{
    color:var(--saffron);
    font-style:italic;
}

.sub-desc{
    max-width:650px;
    margin:auto;
    color:var(--muted);
    line-height:1.8;
    font-size:1.05rem;
}

/* =========================
   TRUST STRIP
========================= */

.trust-strip{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:2rem;
    margin:2rem 0 4rem;
}

.trust-item{
    display:flex;
    align-items:center;
    gap:.5rem;
    color:var(--muted);
    font-size:.9rem;
}

.trust-item i{
    color:var(--saffron);
}

/* =========================
   PRICING GRID
========================= */

.pricing-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:2rem;
    max-width:1350px;
    margin:auto;
    align-items:stretch;
}

/* =========================
   CARD
========================= */

.pricing-card{
    background:#fff;
    border:2px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
    position:relative;
    transition:.35s ease;
    box-shadow:var(--shadow-sm);
    display:flex;
    flex-direction:column;
    min-height:720px;
}

.pricing-card:hover{
    transform:translateY(-10px);
    box-shadow:var(--shadow-lg);
}

/* =========================
   FEATURED CARD
========================= */

.pricing-card.featured{
    border-color:#F4C430;
    transform:scale(1.03);
    box-shadow:0 20px 60px rgba(244,196,48,.25);
}

.pricing-card.featured:hover{
    transform:translateY(-10px) scale(1.03);
}

.popular-ribbon{
    position:absolute;
    top:18px;
    right:-38px;
    background:linear-gradient(135deg,#F4C430,#E8A000);
    color:#fff;
    padding:.45rem 3rem;
    transform:rotate(35deg);
    font-size:.72rem;
    font-weight:700;
    text-transform:uppercase;
}

/* =========================
   CARD HEADER
========================= */

.pricing-card-header{
    padding:2rem;
    border-bottom:1px solid var(--border);
}

.plan-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.7rem;
    margin-bottom:1rem;
}

.plan-icon.monthly{
    background:rgba(244,114,11,.12);
}

.plan-icon.yearly{
    background:rgba(244,196,48,.15);
}

.plan-name{
    font-size:.8rem;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:var(--muted);
    font-weight:700;
    margin-bottom:.7rem;
}

.plan-price-wrap{
    display:flex;
    align-items:flex-end;
    gap:.2rem;
}

.plan-currency{
    font-size:1.8rem;
    font-weight:700;
    margin-bottom:.4rem;
}

.plan-price{
    font-size:3.5rem;
    font-weight:900;
    line-height:1;
    font-family:'Playfair Display',serif;
}

.plan-price.gold{
    color:#C8860A;
}

.plan-duration{
    margin-top:.8rem;
    color:var(--muted);
}

.plan-savings{
    display:inline-block;
    margin-top:.8rem;
    background:#EAF8EF;
    color:#2E8B57;
    padding:.35rem .8rem;
    border-radius:50px;
    font-size:.75rem;
    font-weight:700;
}

/* =========================
   FEATURES
========================= */

.pricing-card-features{
    padding:2rem;
    flex:1;
}

.feature-list{
    list-style:none;
    margin:0;
    padding:0;
}

.feature-list li{
    display:flex;
    gap:.8rem;
    padding:.9rem 0;
    border-bottom:1px solid rgba(244,114,11,.08);
    color:var(--ink);
    line-height:1.6;
}

.feature-list li:last-child{
    border:none;
}

.feature-list li i{
    color:var(--saffron);
    margin-top:3px;
}

.feature-list li.dimmed{
    color:#aaa;
}

.feature-list li.dimmed i{
    color:#ccc;
}

/* =========================
   CTA
========================= */

.pricing-card-cta{
    padding:0 2rem 2rem;
}

.btn-plan-monthly,
.btn-plan-yearly{
    width:100%;
    border:none;
    border-radius:50px;
    padding:1rem;
    font-size:1rem;
    font-weight:700;
    cursor:pointer;
    transition:.3s;
    text-decoration:none;
    display:flex;
    justify-content:center;
    align-items:center;
}

.btn-plan-monthly{
    background:linear-gradient(135deg,var(--saffron),var(--ember));
    color:#fff;
}

.btn-plan-yearly{
    background:linear-gradient(135deg,#F4C430,#E8A000);
    color:#1A1209;
}

.btn-plan-monthly:hover,
.btn-plan-yearly:hover{
    transform:translateY(-3px);
}

.plan-note{
    margin-top:.8rem;
    text-align:center;
    font-size:.8rem;
    color:var(--muted);
}

/* =========================
   GUARANTEE
========================= */

.guarantee-strip{
    max-width:800px;
    margin:5rem auto 0;
    background:#fff;
    border-radius:22px;
    padding:2rem;
    display:flex;
    gap:1.5rem;
    align-items:center;
    box-shadow:var(--shadow-sm);
}

.guarantee-icon{
    font-size:3rem;
}

.guarantee-title{
    font-size:1.1rem;
    font-weight:700;
}

.guarantee-desc{
    color:var(--muted);
    line-height:1.7;
}

/* =========================
   TABLET
========================= */

@media(max-width:1100px){

    .pricing-grid{
        grid-template-columns:repeat(2,1fr);
        max-width:900px;
    }

}

/* =========================
   MOBILE
========================= */

@media(max-width:768px){

    .pricing-grid{
        grid-template-columns:1fr;
        max-width:450px;
    }

    .pricing-card.featured{
        transform:none;
    }

    .pricing-card.featured:hover{
        transform:translateY(-8px);
    }

    .guarantee-strip{
        flex-direction:column;
        text-align:center;
    }

    .sub-header{
        padding:2.5rem 1rem;
    }

    .plan-price{
        font-size:3rem;
    }
}
/* =========================
   FAQ SECTION
========================= */

.faq-section{
    max-width:900px;
    margin:5rem auto 0;
}

.faq-eyebrow{
    color:var(--saffron);
    font-size:.85rem;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.08em;
    margin-bottom:.8rem;
    text-align:center;
}

.faq-title{
    font-size:clamp(2rem,4vw,3rem);
    text-align:center;
    margin-bottom:2rem;
    color:var(--charcoal);
}

.faq-item{
    background:#fff;
    border:1px solid var(--border);
    border-radius:16px;
    margin-bottom:1rem;
    padding:1.2rem 1.5rem;
    cursor:pointer;
    transition:.3s;
    box-shadow:var(--shadow-sm);
}

.faq-item:hover{
    border-color:var(--saffron);
}

.faq-q{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-weight:600;
    color:var(--charcoal);
}

.faq-q i{
    color:var(--saffron);
    transition:.3s;
}

.faq-a{
    display:none;
    margin-top:1rem;
    color:var(--muted);
    line-height:1.8;
}

.faq-item.open .faq-a{
    display:block;
}

.faq-item.open .faq-q i{
    transform:rotate(45deg);
}
</style>

<div style="min-height:80vh;padding-bottom:4rem;">

    {{-- ── PAGE HEADER ── --}}
    <div class="sub-header" data-aos="fade-up" data-aos-duration="800">

        <div class="sub-eyebrow">
            ⭐ FlavorNest Premium
        </div>

        <h1 class="sub-title">
            Choose Your<br>
            <em>Perfect Plan</em>
        </h1>

        <p class="sub-desc">
            Unlock 3,000+ exclusive recipes, HD video tutorials, personalised meal plans
            and direct access to master chefs — all in one membership.
        </p>

        <div class="trust-strip" data-aos="fade-up" data-aos-delay="100">
            <span class="trust-item"><i class="bi bi-shield-check"></i> Secure Payment</span>
            <span class="trust-item"><i class="bi bi-arrow-repeat"></i> Cancel Anytime</span>
            <span class="trust-item"><i class="bi bi-stars"></i> 40,000+ Happy Members</span>
            <span class="trust-item"><i class="bi bi-headset"></i> 24/7 Support</span>
        </div>

    </div>

@if(session('error'))
<div class="alert alert-warning text-center mb-4">
    {{ session('error') }}
</div>
@endif
    {{-- ── PRICING CARDS ── --}}
    <div class="container">

        <div class="pricing-grid">

            {{-- ─ MONTHLY ─ --}}
            @foreach($plans as $plan)

<div class="pricing-card {{ $loop->iteration == 2 ? 'featured' : '' }}">

    @if($loop->iteration == 2)
        <div class="popular-ribbon">
            Best Value
        </div>
    @endif

    <div class="pricing-card-header">

        <div class="plan-icon">
            👑
        </div>

        <p class="plan-name">

            {{ strtoupper($plan->name) }}

        </p>

        <div class="plan-price-wrap">

            <span class="plan-currency">₹</span>

            <span class="plan-price">

                {{ $plan->price }}

            </span>

        </div>

        <p class="plan-duration">

            {{ $plan->duration_days }} Days Access

        </p>

    </div>

    <div class="pricing-card-features">

        <ul class="feature-list">

            <li>
                <i class="bi bi-check-circle-fill"></i>
                {{ $plan->description }}
            </li>

            <li>
                <i class="bi bi-check-circle-fill"></i>
                Unlimited Premium Recipes
            </li>

            <li>
                <i class="bi bi-check-circle-fill"></i>
                HD Video Tutorials
            </li>

        </ul>

    </div>

    <div class="pricing-card-cta">

    <form method="POST"
          action="{{ route('subscription.pay') }}">

        @csrf

        <input
            type="hidden"
            name="plan_id"
            value="{{ $plan->id }}">

        <div class="mb-3">

            <input
                type="text"
                name="coupon_code"
                class="form-control"
                placeholder="Enter Coupon Code">

        </div>
        <div class="coupon-preview mt-2">
    @if(old('coupon_code'))
        <small class="text-success">
            Coupon Applied
        </small>
    @endif
</div>

        <button
            type="submit"
            class="btn-plan-monthly">

            Subscribe Now

        </button>

    </form>

</div>

</div>

@endforeach

        </div>


        {{-- ── GUARANTEE ── --}}
        <div class="guarantee-strip" data-aos="fade-up" data-aos-delay="100">
            <div class="guarantee-icon">🛡️</div>
            <div>
                <p class="guarantee-title">7-Day Money-Back Guarantee</p>
                <p class="guarantee-desc">
                    Not satisfied? Get a full refund within 7 days — no questions asked.
                    We're confident you'll love FlavorNest Premium.
                </p>
            </div>
        </div>


        {{-- ── FAQ ── --}}
        <div class="faq-section" data-aos="fade-up">

            <p class="faq-eyebrow">Got Questions?</p>
            <h2 class="faq-title">Frequently Asked Questions</h2>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-q">
                    Can I cancel my subscription anytime?
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div class="faq-a">
                    Yes — you can cancel at any time from your account settings with just one click.
                    Your access continues until the end of your billing period.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-q">
                    What payment methods are accepted?
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div class="faq-a">
                    We accept all major UPI apps (GPay, PhonePe, Paytm), credit/debit cards,
                    net banking, and wallets via Razorpay — India's most trusted payment gateway.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-q">
                    Can I switch from Monthly to Yearly later?
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div class="faq-a">
                    Absolutely. You can upgrade to the Yearly plan at any time from your account
                    dashboard and we'll prorate the remaining days on your monthly plan.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-q">
                    Are new recipes added regularly?
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div class="faq-a">
                    Yes! We add 50+ new recipes every week, including exclusive Premium-only drops
                    from our partner chefs and culinary experts around the world.
                </div>
            </div>

        </div>

    </div>
</div>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ once:true, easing:'ease-out-cubic', duration:700, offset:50 });

function toggleFaq(el){
    const isOpen = el.classList.contains('open');
    document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
    if(!isOpen) el.classList.add('open');
}
</script>

@endsection