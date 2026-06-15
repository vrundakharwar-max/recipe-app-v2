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
h1,h2,h3,h4{font-family:'Playfair Display',serif;}

/* ── PAGE WRAPPER ────────────────────────────────────── */
.pay-page{
    min-height:85vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:3rem 1rem;
}

/* ── MAIN CARD ───────────────────────────────────────── */
.pay-card{
    background:#fff;
    border:1.5px solid var(--border);
    border-radius:var(--radius);
    box-shadow:var(--shadow-lg);
    width:100%;
    max-width:500px;
    overflow:hidden;
}

/* ── CARD HEADER ─────────────────────────────────────── */
.pay-card-header{
    background:linear-gradient(135deg,var(--charcoal) 0%,var(--ink) 100%);
    padding:2.2rem 2.5rem 1.8rem;
    position:relative;
    overflow:hidden;
}

.pay-card-header::before{
    content:'';
    position:absolute;
    width:260px;height:260px;border-radius:50%;
    background:rgba(244,114,11,.12);
    top:-80px;right:-60px;
    pointer-events:none;
}

.pay-card-header::after{
    content:'';
    position:absolute;
    width:160px;height:160px;border-radius:50%;
    background:rgba(244,196,48,.07);
    bottom:-60px;left:-40px;
    pointer-events:none;
}

.pay-brand{
    font-family:'Playfair Display',serif;
    font-size:1.5rem;font-weight:900;
    color:#fff;margin-bottom:.2rem;
    position:relative;z-index:1;
}

.pay-brand span{color:var(--saffron);}

.pay-brand-sub{
    font-size:.78rem;color:rgba(255,255,255,.45);
    position:relative;z-index:1;
    letter-spacing:.04em;
}

.pay-plan-chip{
    display:inline-flex;align-items:center;gap:.4rem;
    background:rgba(244,114,11,.18);
    border:1px solid rgba(244,114,11,.35);
    color:rgba(255,255,255,.9);
    font-size:.72rem;font-weight:700;
    padding:.3rem .85rem;border-radius:50px;
    letter-spacing:.05em;text-transform:uppercase;
    margin-top:1.2rem;
    position:relative;z-index:1;
}

/* ── AMOUNT DISPLAY ──────────────────────────────────── */
.pay-amount-block{
    padding:2rem 2.5rem 1.5rem;
    border-bottom:1px solid var(--border);
    text-align:center;
}

.pay-amount-label{
    font-size:.78rem;font-weight:600;
    letter-spacing:.07em;text-transform:uppercase;
    color:var(--muted);margin-bottom:.5rem;
}

.pay-amount-value{
    font-family:'Playfair Display',serif;
    font-size:3.4rem;font-weight:900;
    color:var(--charcoal);line-height:1;
    display:flex;align-items:flex-start;justify-content:center;gap:.1rem;
}

.pay-amount-currency{
    font-size:1.6rem;margin-top:.5rem;color:var(--saffron);
}

.pay-amount-note{
    font-size:.78rem;color:var(--muted);margin-top:.5rem;
}

/* ── PLAN INCLUDES ───────────────────────────────────── */
.pay-includes{
    padding:1.4rem 2.5rem;
    border-bottom:1px solid var(--border);
}

.pay-includes-title{
    font-size:.75rem;font-weight:700;
    letter-spacing:.07em;text-transform:uppercase;
    color:var(--muted);margin-bottom:.9rem;
}

.pay-includes-grid{
    display:grid;grid-template-columns:1fr 1fr;
    gap:.5rem;
}

.pay-include-item{
    display:flex;align-items:center;gap:.45rem;
    font-size:.82rem;color:var(--ink);font-weight:500;
}

.pay-include-item i{color:var(--saffron);font-size:.85rem;}

/* ── PAYMENT BUTTON AREA ─────────────────────────────── */
.pay-action{
    padding:1.8rem 2.5rem 2rem;
}

/* Razorpay button override */
.razorpay-payment-button{
    display:flex !important;
    align-items:center;
    justify-content:center;
    gap:.55rem;
    width:100% !important;
    background:linear-gradient(135deg,var(--saffron) 0%,var(--ember) 100%) !important;
    color:#fff !important;
    border:none !important;
    border-radius:50px !important;
    padding:.95rem 2rem !important;
    font-family:'DM Sans',sans-serif !important;
    font-weight:700 !important;
    font-size:1.05rem !important;
    letter-spacing:.01em !important;
    cursor:pointer !important;
    box-shadow:0 8px 28px rgba(244,114,11,.40) !important;
    transition:all .3s !important;
    margin:0 !important;
}

.razorpay-payment-button:hover{
    transform:translateY(-3px) !important;
    box-shadow:0 14px 36px rgba(244,114,11,.50) !important;
}

/* styled wrapper label sits above the Razorpay iframe/button */
.pay-btn-label{
    font-size:.78rem;color:var(--muted);
    text-align:center;margin-bottom:.85rem;
    display:flex;align-items:center;justify-content:center;gap:.4rem;
}

.pay-btn-label i{font-size:.85rem;color:var(--saffron);}

/* ── TRUST ROW ───────────────────────────────────────── */
.pay-trust{
    display:flex;align-items:center;justify-content:center;
    flex-wrap:wrap;gap:1rem;
    padding:.2rem 2.5rem 1.8rem;
}

.pay-trust-item{
    display:flex;align-items:center;gap:.35rem;
    font-size:.75rem;color:var(--muted);font-weight:500;
}

.pay-trust-item i{color:var(--saffron);font-size:.8rem;}

/* ── BACK LINK ───────────────────────────────────────── */
.pay-back{
    display:flex;align-items:center;justify-content:center;gap:.4rem;
    font-size:.82rem;color:var(--muted);font-weight:500;
    text-decoration:none;
    margin-top:1.4rem;
    transition:color .2s;
}

.pay-back:hover{color:var(--saffron);}

/* ── RAZORPAY LOGO STRIP ─────────────────────────────── */
.pay-razorpay-strip{
    display:flex;align-items:center;justify-content:center;gap:.4rem;
    padding:.6rem;
    background:rgba(244,114,11,.04);
    border-top:1px solid var(--border);
    font-size:.7rem;color:var(--muted);
    font-weight:500;
}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media(max-width:540px){
    .pay-card-header{padding:1.8rem 1.6rem 1.4rem;}
    .pay-amount-block{padding:1.6rem 1.6rem 1.2rem;}
    .pay-includes{padding:1.2rem 1.6rem;}
    .pay-action{padding:1.5rem 1.6rem 1.6rem;}
    .pay-trust{padding:.2rem 1.6rem 1.5rem;}
    .pay-amount-value{font-size:2.8rem;}
    .pay-includes-grid{grid-template-columns:1fr;}
}
</style>

<div class="pay-page">
    <div data-aos="fade-up" data-aos-duration="700" style="width:100%;max-width:500px;">

        <div class="pay-card">

            {{-- ── HEADER ── --}}
            <div class="pay-card-header">
                <div class="pay-brand">Flavor<span>Nest</span></div>
                <div class="pay-brand-sub">Secure Checkout</div>

               <div class="pay-plan-chip">
    👑 {{ $plan->name }}
</div>
            </div>

            {{-- ── AMOUNT ── --}}
            <div class="pay-amount-block">
                <p class="pay-amount-label">Total Amount Due</p>
                <div class="pay-amount-value">
                    <span class="pay-amount-currency">₹</span>
                    <span>{{ number_format($finalAmount) }}</span>
                </div>
                <p class="pay-amount-note">
                   {{ $plan->duration_days }} Days Access
                </p>
            </div>

            @if($discount > 0)

<div class="mt-3">

    <div class="d-flex justify-content-between">
        <span>Original Price</span>
        <span>₹{{ $plan->price }}</span>
    </div>

    <div class="d-flex justify-content-between text-success">
        <span>Coupon ({{ $coupon->code }})</span>
        <span>-₹{{ $discount }}</span>
    </div>

    <hr>

    <div class="d-flex justify-content-between fw-bold">
        <span>Total Payable</span>
        <span>₹{{ $finalAmount }}</span>
    </div>

</div>

@endif

            {{-- ── PLAN INCLUDES ── --}}
            <div class="pay-includes">
                <p class="pay-includes-title">What's included</p>
                <div class="pay-includes-grid">
                    <div class="pay-include-item"><i class="bi bi-check-circle-fill"></i>3,000+ premium recipes</div>
                    <div class="pay-include-item"><i class="bi bi-check-circle-fill"></i>HD video tutorials</div>
                    <div class="pay-include-item"><i class="bi bi-check-circle-fill"></i>Weekly meal planner</div>
                    <div class="pay-include-item"><i class="bi bi-check-circle-fill"></i>Ad-free experience</div>
                    @if($plan->duration_days >= 365)
                        <div class="pay-include-item"><i class="bi bi-check-circle-fill"></i>Chef Q&amp;A sessions</div>
                        <div class="pay-include-item"><i class="bi bi-check-circle-fill"></i>Early recipe access</div>
                    @endif
                </div>
            </div>

            {{-- ── RAZORPAY FORM ── --}}
            <div class="pay-action">
                <p class="pay-btn-label">
                    <i class="bi bi-lock-fill"></i>
                    256-bit SSL encrypted · Powered by Razorpay
                </p>

                <form action="{{ route('subscription.success') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">

                    {{-- Razorpay injects its button here --}}
                    <script
                        src="https://checkout.razorpay.com/v1/checkout.js"
                        data-key="{{ config('services.razorpay.key') }}"
                        data-amount="{{ $finalAmount * 100 }}"
                        data-currency="INR"
                        data-order_id="{{ $order['id'] }}"
                        data-buttontext="🔒 Pay ₹{{ number_format($finalAmount) }} Securely"
                        data-theme.color="#F4720B">
                    </script>
                </form>
            </div>

            {{-- ── TRUST BADGES ── --}}
            <div class="pay-trust">
                <span class="pay-trust-item"><i class="bi bi-shield-check"></i> Secure</span>
                <span class="pay-trust-item"><i class="bi bi-arrow-repeat"></i> Cancel Anytime</span>
                <span class="pay-trust-item"><i class="bi bi-patch-check"></i> 7-Day Refund</span>
                <span class="pay-trust-item"><i class="bi bi-headset"></i> 24/7 Support</span>
            </div>

            {{-- ── RAZORPAY STRIP ── --}}
            <div class="pay-razorpay-strip">
                <i class="bi bi-lock" style="font-size:.8rem;color:var(--saffron);"></i>
                Payments secured by <strong style="color:var(--charcoal);margin-left:.2rem;">Razorpay</strong>
            </div>

        </div>

        {{-- Back link --}}
       <a href="{{ route('subscription.plans') }}" class="pay-back">
            <i class="bi bi-arrow-left"></i> Change plan
        </a>

    </div>
</div>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({once:true,duration:700});</script>

@endsection