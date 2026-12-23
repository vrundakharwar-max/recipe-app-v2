<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlavorNest – Discover Amazing Recipes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --saffron:   #F4720B;
            --ember:     #D94F0F;
            --cream:     #FDF6EC;
            --charcoal:  #1A1209;
            --ink:       #2C1A0E;
            --muted:     #7A6352;
            --card-bg:   #FFFAF4;
            --border:    rgba(244,114,11,.15);
            --shadow-sm: 0 4px 20px rgba(26,18,9,.08);
            --shadow-md: 0 12px 40px rgba(26,18,9,.14);
            --shadow-lg: 0 24px 80px rgba(26,18,9,.20);
            --radius:    18px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }
        h1,h2,h3,h4 { font-family: 'Playfair Display', serif; }

        /* FLOATING FOOD EMOJIS */
        .emoji-float {
            position: fixed;
            pointer-events: none;
            z-index: 0;
            font-size: clamp(1.2rem, 2vw, 2rem);
            opacity: 0;
            animation: floatUp linear infinite;
            user-select: none;
        }
        @keyframes floatUp {
            0%   { transform: translateY(0) rotate(0deg) scale(1);   opacity: 0; }
            10%  { opacity: .35; }
            90%  { opacity: .20; }
            100% { transform: translateY(-110vh) rotate(360deg) scale(1.3); opacity: 0; }
        }
        .emoji-float:nth-child(1)  { left: 5%;  animation-duration: 14s; animation-delay: 0s;   font-size: 1.6rem; }
        .emoji-float:nth-child(2)  { left: 12%; animation-duration: 18s; animation-delay: 2s;   font-size: 1.2rem; }
        .emoji-float:nth-child(3)  { left: 22%; animation-duration: 12s; animation-delay: 4s;   font-size: 2.0rem; }
        .emoji-float:nth-child(4)  { left: 35%; animation-duration: 20s; animation-delay: 1s;   font-size: 1.4rem; }
        .emoji-float:nth-child(5)  { left: 50%; animation-duration: 16s; animation-delay: 3s;   font-size: 1.8rem; }
        .emoji-float:nth-child(6)  { left: 63%; animation-duration: 13s; animation-delay: 5s;   font-size: 1.3rem; }
        .emoji-float:nth-child(7)  { left: 74%; animation-duration: 22s; animation-delay: 0.5s; font-size: 2.2rem; }
        .emoji-float:nth-child(8)  { left: 85%; animation-duration: 17s; animation-delay: 2.5s; font-size: 1.5rem; }
        .emoji-float:nth-child(9)  { left: 93%; animation-duration: 11s; animation-delay: 6s;   font-size: 1.1rem; }
        .emoji-float:nth-child(10) { left: 42%; animation-duration: 19s; animation-delay: 7s;   font-size: 1.7rem; }
        .emoji-float:nth-child(11) { left: 58%; animation-duration: 15s; animation-delay: 3.5s; font-size: 1.9rem; }
        .emoji-float:nth-child(12) { left: 78%; animation-duration: 21s; animation-delay: 8s;   font-size: 1.4rem; }
        .emoji-layer { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }

        /* NAVBAR */
        .main-nav {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(253,246,236,.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: .85rem 0;
            transition: box-shadow .3s;
        }
        .main-nav.scrolled { box-shadow: 0 4px 30px rgba(26,18,9,.10); }
        .nav-brand { font-family: 'Playfair Display', serif; font-size: 1.7rem; font-weight: 900; color: var(--charcoal); text-decoration: none; letter-spacing: -.5px; }
        .nav-brand span { color: var(--saffron); }
        .nav-link { color: var(--ink) !important; font-weight: 500; font-size: .93rem; padding: .4rem .9rem !important; border-radius: 50px; transition: all .25s; position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: 2px; left: 50%; transform: translateX(-50%) scaleX(0); width: 60%; height: 2px; background: var(--saffron); border-radius: 2px; transition: transform .25s; }
        .nav-link:hover::after, .nav-link.active::after { transform: translateX(-50%) scaleX(1); }
        .nav-link:hover { color: var(--saffron) !important; }
        .btn-nav-cta { background: var(--saffron); color: #fff !important; border-radius: 50px; padding: .45rem 1.3rem !important; font-weight: 600; font-size: .88rem; box-shadow: 0 4px 14px rgba(244,114,11,.35); transition: all .25s; }
        .btn-nav-cta:hover { background: var(--ember); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(244,114,11,.45); }
        .btn-nav-cta::after { display: none !important; }
        .navbar-toggler { border: none; padding: .3rem .5rem; color: var(--charcoal); }
        .navbar-toggler:focus { box-shadow: none; }

        /* HERO */
        .hero {
            position: relative; min-height: 92vh; display: flex; align-items: center; overflow: hidden;
            background: radial-gradient(ellipse 80% 60% at 60% 50%, rgba(244,114,11,.07) 0%, transparent 65%),
                        radial-gradient(ellipse 50% 40% at 20% 80%, rgba(244,114,11,.05) 0%, transparent 60%),
                        var(--cream);
            padding: 6rem 0 4rem;
        }
        .hero-badge { display: inline-flex; align-items: center; gap: .5rem; background: rgba(244,114,11,.12); color: var(--saffron); font-size: .8rem; font-weight: 600; padding: .35rem 1rem; border-radius: 50px; border: 1px solid rgba(244,114,11,.25); letter-spacing: .04em; text-transform: uppercase; margin-bottom: 1.4rem; }
        .hero-title { font-size: clamp(2.8rem, 6vw, 5.2rem); line-height: 1.08; letter-spacing: -.03em; color: var(--charcoal); margin-bottom: 1.4rem; }
        .hero-title em { font-style: italic; color: var(--saffron); position: relative; }
        .hero-title em::after { content: ''; position: absolute; left: 0; bottom: -4px; width: 100%; height: 3px; background: linear-gradient(90deg, var(--saffron), var(--ember)); border-radius: 2px; }
        .hero-desc { font-size: 1.1rem; color: var(--muted); line-height: 1.75; max-width: 480px; margin-bottom: 2.2rem; }
        .hero-cta-group { display: flex; flex-wrap: wrap; gap: .85rem; align-items: center; }
        .btn-primary-orange { background: linear-gradient(135deg, var(--saffron) 0%, var(--ember) 100%); color: #fff; border: none; padding: .85rem 2.2rem; border-radius: 50px; font-weight: 600; font-size: 1rem; box-shadow: 0 8px 28px rgba(244,114,11,.40); transition: all .3s; text-decoration: none; display: inline-flex; align-items: center; gap: .5rem; }
        .btn-primary-orange:hover { transform: translateY(-3px); box-shadow: 0 14px 38px rgba(244,114,11,.50); color: #fff; }
        .btn-outline-dark-food { background: transparent; color: var(--charcoal); border: 2px solid rgba(26,18,9,.15); padding: .83rem 1.8rem; border-radius: 50px; font-weight: 600; font-size: 1rem; transition: all .3s; text-decoration: none; display: inline-flex; align-items: center; gap: .5rem; }
        .btn-outline-dark-food:hover { border-color: var(--saffron); color: var(--saffron); transform: translateY(-2px); }
        .hero-stats { display: flex; gap: 2.5rem; margin-top: 2.8rem; padding-top: 2rem; border-top: 1px solid var(--border); }
        .hero-stat-num { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 900; color: var(--charcoal); }
        .hero-stat-label { font-size: .78rem; color: var(--muted); font-weight: 500; letter-spacing: .03em; text-transform: uppercase; }
        .hero-visual { position: relative; }
        .hero-dish-wrap { position: relative; display: flex; justify-content: center; }
        .hero-main-img { width: min(440px, 100%); height: 440px; object-fit: cover; border-radius: 50% 50% 50% 50% / 40% 40% 60% 60%; box-shadow: var(--shadow-lg); }
        .hero-float-card { position: absolute; background: #fff; border-radius: 16px; padding: .9rem 1.1rem; box-shadow: var(--shadow-md); display: flex; align-items: center; gap: .7rem; animation: bobFloat 3.5s ease-in-out infinite; }
        .hero-float-card.card-1 { bottom: 15%; left: -5%; animation-delay: 0s; }
        .hero-float-card.card-2 { top: 12%; right: -5%; animation-delay: 1.2s; }
        @keyframes bobFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        .float-card-icon { width: 42px; height: 42px; border-radius: 12px; background: rgba(244,114,11,.12); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .float-card-title { font-weight: 600; font-size: .85rem; color: var(--charcoal); }
        .float-card-sub { font-size: .72rem; color: var(--muted); }
        .hero-bg-ring { position: absolute; border-radius: 50%; border: 1.5px solid rgba(244,114,11,.12); pointer-events: none; }
        .ring-1 { width: 520px; height: 520px; top: 50%; left: 50%; transform: translate(-50%,-50%); }
        .ring-2 { width: 640px; height: 640px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation: rotateSlow 30s linear infinite; }
        .ring-3 { width: 780px; height: 780px; top: 50%; left: 50%; transform: translate(-50%,-50%); border-style: dashed; animation: rotateSlow 50s linear infinite reverse; }
        @keyframes rotateSlow { from { transform: translate(-50%,-50%) rotate(0deg); } to { transform: translate(-50%,-50%) rotate(360deg); } }

        /* SEARCH SECTION */
        .search-section { padding: 3.5rem 0; background: #fff; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); position: relative; z-index: 2; }
        .search-pill { background: var(--cream); border: 2px solid var(--border); border-radius: 60px; display: flex; align-items: center; padding: .5rem .5rem .5rem 1.5rem; gap: .8rem; box-shadow: var(--shadow-sm); transition: border-color .3s, box-shadow .3s; max-width: 700px; margin: 0 auto; }
        .search-pill:focus-within { border-color: var(--saffron); box-shadow: 0 0 0 4px rgba(244,114,11,.12); }
        .search-pill input { flex: 1; border: none; background: transparent; font-size: 1rem; color: var(--charcoal); font-family: 'DM Sans', sans-serif; outline: none; }
        .search-pill input::placeholder { color: #b0a090; }
        .search-pill select { border: none; background: transparent; outline: none; color: var(--muted); font-family: 'DM Sans', sans-serif; font-size: .9rem; padding-right: .5rem; cursor: pointer; }
        .btn-search { background: linear-gradient(135deg, var(--saffron), var(--ember)); color: #fff; border: none; padding: .75rem 1.8rem; border-radius: 50px; font-weight: 600; font-size: .95rem; transition: all .25s; display: flex; align-items: center; gap: .45rem; cursor: pointer; }
        .btn-search:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(244,114,11,.4); color: #fff; }
        .search-tags { display: flex; flex-wrap: wrap; gap: .5rem; justify-content: center; margin-top: 1.2rem; }
        .search-tag { background: rgba(244,114,11,.08); color: var(--saffron); border: 1px solid rgba(244,114,11,.2); border-radius: 50px; padding: .3rem .9rem; font-size: .8rem; font-weight: 500; cursor: pointer; transition: all .2s; text-decoration: none; }
        .search-tag:hover, .search-tag.active { background: var(--saffron); color: #fff; }

        /* SECTION TITLES */
        .section-eyebrow { font-size: .78rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--saffron); margin-bottom: .6rem; }
        .section-title { font-size: clamp(1.8rem, 3.5vw, 2.8rem); color: var(--charcoal); line-height: 1.15; margin-bottom: .6rem; }
        .section-sub { color: var(--muted); font-size: 1rem; max-width: 520px; }

        /* CATEGORIES */
        .categories-section { padding: 5rem 0; }
        .cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 1rem; margin-top: 2.5rem; }
        .cat-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); padding: 1.5rem 1rem; text-align: center; cursor: pointer; transition: all .3s cubic-bezier(.34,1.56,.64,1); text-decoration: none; display: block; }
        .cat-card:hover { border-color: var(--saffron); transform: translateY(-6px); box-shadow: var(--shadow-md); }
        .cat-emoji { font-size: 2.2rem; display: block; margin-bottom: .6rem; transition: transform .3s; }
        .cat-card:hover .cat-emoji { transform: scale(1.2) rotate(-5deg); }
        .cat-name { font-size: .85rem; font-weight: 600; color: var(--charcoal); display: block; margin-bottom: .2rem; }
        .cat-count { font-size: .72rem; color: var(--muted); }

        /* RECIPE CARDS */
        .recipes-section { padding: 5rem 0; background: #fff; }
        .recipe-card { background: var(--card-bg); border: 1.5px solid var(--border); border-radius: var(--radius); overflow: hidden; transition: all .35s cubic-bezier(.34,1.56,.64,1); height: 100%; position: relative; }
        .recipe-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); border-color: rgba(244,114,11,.3); }
        .recipe-img-wrap { position: relative; overflow: hidden; height: 220px; }
        .recipe-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .recipe-card:hover .recipe-img-wrap img { transform: scale(1.08); }
        .recipe-badges { position: absolute; top: .8rem; left: .8rem; display: flex; gap: .4rem; flex-wrap: wrap; }
        .badge-cuisine { background: rgba(26,18,9,.7); color: #fff; font-size: .68rem; font-weight: 600; padding: .3rem .7rem; border-radius: 50px; backdrop-filter: blur(6px); letter-spacing: .03em; }
        .badge-premium { background: linear-gradient(135deg, #F4C430, #E8A000); color: #fff; font-size: .68rem; font-weight: 700; padding: .3rem .7rem; border-radius: 50px; }
        .badge-new { background: linear-gradient(135deg, #3CB371, #2E8B57); color: #fff; font-size: .68rem; font-weight: 700; padding: .3rem .7rem; border-radius: 50px; }
        .recipe-save-btn { position: absolute; top: .8rem; right: .8rem; width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,.85); border: none; display: flex; align-items: center; justify-content: center; font-size: 1rem; color: var(--muted); transition: all .25s; backdrop-filter: blur(4px); cursor: pointer; }
        .recipe-save-btn:hover { background: #fff; color: #E53935; transform: scale(1.1); }
        .recipe-card-body { padding: 1.2rem 1.3rem 1.4rem; }
        .recipe-category-tag { font-size: .72rem; font-weight: 600; color: var(--saffron); letter-spacing: .05em; text-transform: uppercase; margin-bottom: .5rem; }
        .recipe-card-title { font-size: 1.1rem; font-weight: 700; color: var(--charcoal); line-height: 1.3; margin-bottom: .7rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .recipe-meta { display: flex; gap: 1rem; margin-bottom: 1rem; font-size: .78rem; color: var(--muted); align-items: center; }
        .recipe-meta-item { display: flex; align-items: center; gap: .3rem; }
        .recipe-meta-item i { font-size: .85rem; }
        .recipe-card-footer { display: flex; align-items: center; justify-content: space-between; border-top: 1px solid var(--border); padding-top: .9rem; margin-top: .5rem; }
        .recipe-author { display: flex; align-items: center; gap: .5rem; }
        .author-avatar { width: 28px; height: 28px; border-radius: 50%; object-fit: cover; }
        .author-avatar-initials { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, var(--saffron), var(--ember)); color: #fff; font-size: .7rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .author-name { font-size: .78rem; font-weight: 500; color: var(--ink); }
        .recipe-rating { display: flex; align-items: center; gap: .3rem; font-size: .78rem; font-weight: 600; color: var(--charcoal); }
        .recipe-rating i { color: #F4C430; font-size: .85rem; }
        .diff-easy   { background: rgba(60,179,113,.12); color: #2E8B57; }
        .diff-medium { background: rgba(244,144,11,.12); color: var(--saffron); }
        .diff-hard   { background: rgba(233,30,99,.12);  color: #C2185B; }
        .diff-pill { font-size: .65rem; font-weight: 700; padding: .2rem .65rem; border-radius: 50px; text-transform: uppercase; letter-spacing: .04em; }

        /* TICKER */
        .ticker-section { background: linear-gradient(135deg, var(--charcoal), var(--ink)); padding: 1rem 0; overflow: hidden; }
        .ticker-label { background: var(--saffron); color: #fff; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; padding: .3rem .9rem; border-radius: 4px; white-space: nowrap; flex-shrink: 0; }
        .ticker-track { display: flex; animation: ticker 22s linear infinite; white-space: nowrap; }
        .ticker-item { color: rgba(255,255,255,.75); font-size: .82rem; font-weight: 500; padding: 0 2rem; display: flex; align-items: center; gap: .5rem; }
        .ticker-item span { color: var(--saffron); }
        @keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* PREMIUM SECTION */
        .premium-section { padding: 6rem 0; background: radial-gradient(ellipse 70% 60% at 80% 50%, rgba(244,114,11,.06) 0%, transparent 60%), var(--cream); }
        .premium-badge-wrap { display: inline-flex; align-items: center; gap: .5rem; background: linear-gradient(135deg, #F4C430, #E8A000); color: #fff; font-size: .75rem; font-weight: 700; padding: .35rem 1rem; border-radius: 50px; letter-spacing: .05em; text-transform: uppercase; margin-bottom: 1.2rem; box-shadow: 0 4px 16px rgba(232,160,0,.35); }
        .premium-card { background: linear-gradient(145deg, #1A1209 0%, #2C1A0E 100%); border-radius: 28px; overflow: hidden; position: relative; padding: 3.5rem; }
        .premium-card::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 80% 20%, rgba(244,114,11,.25) 0%, transparent 60%); pointer-events: none; }
        .premium-card-title { color: #fff; font-size: clamp(1.8rem, 3vw, 2.6rem); line-height: 1.2; margin-bottom: 1rem; }
        .premium-card-title em { color: #F4C430; font-style: italic; }
        .premium-card-desc { color: rgba(255,255,255,.65); font-size: 1rem; line-height: 1.7; margin-bottom: 2rem; max-width: 420px; }
        .premium-feature-list { list-style: none; padding: 0; margin-bottom: 2rem; display: flex; flex-wrap: wrap; gap: .7rem; }
        .premium-feature-list li { display: flex; align-items: center; gap: .5rem; color: rgba(255,255,255,.85); font-size: .88rem; font-weight: 500; }
        .premium-feature-list li i { color: #F4C430; font-size: .95rem; }
        .btn-gold { background: linear-gradient(135deg, #F4C430, #E8A000); color: #1A1209; border: none; padding: .9rem 2.4rem; border-radius: 50px; font-weight: 700; font-size: 1rem; transition: all .3s; text-decoration: none; display: inline-flex; align-items: center; gap: .5rem; box-shadow: 0 8px 28px rgba(232,160,0,.40); }
        .btn-gold:hover { transform: translateY(-3px); box-shadow: 0 14px 38px rgba(232,160,0,.55); color: #1A1209; }
        .premium-img-side { position: relative; }
        .premium-img-stack { position: relative; height: 380px; }
        .prem-img { position: absolute; object-fit: cover; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,.5); }
        .prem-img-1 { width: 75%; height: 70%; bottom: 0; right: 0; }
        .prem-img-2 { width: 55%; height: 55%; top: 0; left: 0; border: 3px solid rgba(244,196,48,.3); }
        .prem-floating-badge { position: absolute; bottom: 2rem; left: -1rem; background: rgba(244,196,48,.15); border: 1px solid rgba(244,196,48,.35); border-radius: 14px; padding: .8rem 1rem; backdrop-filter: blur(10px); }
        .prem-floating-badge .num { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; color: #F4C430; }
        .prem-floating-badge .lbl { font-size: .72rem; color: rgba(255,255,255,.65); }

        /* NEWSLETTER */
        .newsletter-section { padding: 5rem 0; background: #fff; }
        .newsletter-card { background: linear-gradient(135deg, #FFF5E6 0%, #FFF0DC 100%); border: 1.5px solid rgba(244,114,11,.18); border-radius: 28px; padding: 4rem 3rem; text-align: center; position: relative; overflow: hidden; }
        .newsletter-card::before, .newsletter-card::after { content: ''; position: absolute; border-radius: 50%; background: rgba(244,114,11,.06); }
        .newsletter-card::before { width: 400px; height: 400px; top: -200px; right: -100px; }
        .newsletter-card::after  { width: 300px; height: 300px; bottom: -150px; left: -80px; }
        .newsletter-emoji { font-size: 3.5rem; display: block; margin-bottom: 1rem; animation: pulse 2.5s ease-in-out infinite; }
        @keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.12); } }
        .newsletter-form { display: flex; max-width: 480px; margin: 1.8rem auto 0; gap: .5rem; }
        .newsletter-input { flex: 1; border: 2px solid var(--border); border-radius: 50px; padding: .8rem 1.4rem; font-size: .95rem; font-family: 'DM Sans', sans-serif; background: #fff; color: var(--charcoal); outline: none; transition: border-color .25s; }
        .newsletter-input:focus { border-color: var(--saffron); }
        .newsletter-input::placeholder { color: #b0a090; }
        .newsletter-privacy { font-size: .75rem; color: var(--muted); margin-top: .9rem; }

        /* FOOTER */
        .main-footer { background: var(--charcoal); color: rgba(255,255,255,.75); padding: 4rem 0 2rem; }
        .footer-brand { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: #fff; }
        .footer-brand span { color: var(--saffron); }
        .footer-tagline { font-size: .9rem; color: rgba(255,255,255,.5); margin-top: .4rem; margin-bottom: 1.5rem; }
        .footer-socials { display: flex; gap: .6rem; }
        .social-btn { width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.65); font-size: 1rem; transition: all .25s; text-decoration: none; }
        .social-btn:hover { background: var(--saffron); border-color: var(--saffron); color: #fff; transform: translateY(-2px); }
        .footer-heading { color: #fff; font-size: .85rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; margin-bottom: 1.2rem; font-family: 'DM Sans', sans-serif; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: .55rem; }
        .footer-links a { color: rgba(255,255,255,.55); text-decoration: none; font-size: .88rem; transition: color .2s; display: flex; align-items: center; gap: .4rem; }
        .footer-links a:hover { color: var(--saffron); }
        .footer-links a i { font-size: .75rem; }
        .footer-divider { border-color: rgba(255,255,255,.08); margin: 2.5rem 0 1.5rem; }
        .footer-bottom { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
        .footer-copyright { font-size: .8rem; color: rgba(255,255,255,.35); }
        .footer-bottom-links a { font-size: .8rem; color: rgba(255,255,255,.35); text-decoration: none; margin-left: 1.2rem; transition: color .2s; }
        .footer-bottom-links a:hover { color: var(--saffron); }

        /* MISC */
        .btn-load-more { background: transparent; border: 2px solid var(--border); color: var(--charcoal); padding: .85rem 2.5rem; border-radius: 50px; font-weight: 600; font-size: .95rem; transition: all .3s; text-decoration: none; display: inline-block; cursor: pointer; }
        .btn-load-more:hover { border-color: var(--saffron); color: var(--saffron); transform: translateY(-2px); }
        .text-saffron { color: var(--saffron) !important; }
        .view-all-link { font-size: .9rem; font-weight: 600; color: var(--saffron); text-decoration: none; display: inline-flex; align-items: center; gap: .3rem; transition: gap .2s; }
        .view-all-link:hover { gap: .6rem; color: var(--ember); }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .hero { padding: 4rem 0 3rem; min-height: auto; }
            .hero-visual { margin-top: 3rem; }
            .hero-main-img { height: 340px; }
            .hero-float-card.card-1 { left: -2%; }
            .hero-float-card.card-2 { right: -2%; }
            .premium-card { padding: 2.5rem 2rem; }
        }
        @media (max-width: 767px) {
            .hero-stats { gap: 1.5rem; }
            .hero-float-card { display: none; }
            .cat-grid { grid-template-columns: repeat(3, 1fr); }
            .premium-img-stack { display: none; }
            .newsletter-form { flex-direction: column; }
            .newsletter-form .btn-primary-orange { width: 100%; justify-content: center; }
            .ticker-section { display: none; }
        }
        @media (max-width: 480px) {
            .cat-grid { grid-template-columns: repeat(2, 1fr); }
            .hero-cta-group .btn-outline-dark-food { display: none; }
        }
    </style>
</head>
<body>

<!-- FLOATING FOOD EMOJI LAYER -->
<div class="emoji-layer" aria-hidden="true">
    <div class="emoji-float">🍕</div>
    <div class="emoji-float">🥘</div>
    <div class="emoji-float">🍜</div>
    <div class="emoji-float">🥗</div>
    <div class="emoji-float">🍣</div>
    <div class="emoji-float">🥩</div>
    <div class="emoji-float">🍰</div>
    <div class="emoji-float">🥐</div>
    <div class="emoji-float">🍱</div>
    <div class="emoji-float">🌮</div>
    <div class="emoji-float">🫕</div>
    <div class="emoji-float">🍛</div>
</div>

<!-- NAVBAR -->
<nav class="main-nav" id="mainNav">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between w-100">
            <a class="nav-brand" href="#">Flavor<span>Nest</span></a>

            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="#" class="nav-link active">Home</a>
                <a href="#recipes" class="nav-link">Recipes</a>
                <a href="#categories" class="nav-link">Categories</a>
                <a href="#chefs" class="nav-link">Chefs</a>
                   @auth
    <a href="{{ route('subscription.my') }}" class="nav-link">
        My Subscription
    </a>
    @else
    <a href="#blog" class="nav-link">
        Blog
    </a>
    @endauth
            </div>

            <div class="d-none d-lg-flex align-items-center gap-2">
                @guest

<a href="{{ url('/login') }}" class="nav-link">
    Sign In
</a>

<a href="{{ url('/register') }}" class="nav-link btn-nav-cta">
    Get Started
</a>

@endguest


@auth

<div class="d-flex align-items-center gap-3">

    <div class="dropdown">

        <a href="#"
           class="position-relative text-dark text-decoration-none"
           data-bs-toggle="dropdown">

            🔔

            @if(auth()->user()->unreadNotifications->count() > 0)

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                    {{ auth()->user()->unreadNotifications->count() }}

                </span>

            @endif

        </a>

        <ul class="dropdown-menu dropdown-menu-end p-2"
            style="width:320px">

            @forelse(auth()->user()->notifications->take(5) as $notification)

                <li class="mb-2 border-bottom pb-2">

                    {{ $notification->data['message'] }}

                    <br>

                    <small class="text-muted">
                        {{ $notification->created_at->diffForHumans() }}
                    </small>

                </li>

            @empty

                <li>No Notifications</li>

            @endforelse

        </ul>

    </div>

    <span class="nav-link">
        👋 {{ auth()->user()->name }}
    </span>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit"
                class="btn-nav-cta border-0">
            Logout
        </button>
    </form>

</div>

@endauth
            </div>

            <button class="navbar-toggler d-lg-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mobileNav"
                    aria-controls="mobileNav" aria-expanded="false">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>

        <div class="collapse mt-2" id="mobileNav">
            <div class="d-flex flex-column gap-1 pb-2">
                <a href="#" class="nav-link">Home</a>
                <a href="#recipes" class="nav-link">Recipes</a>
                <a href="#categories" class="nav-link">Categories</a>
<a href="#chefs" class="nav-link">Chefs</a>

@auth
<a href="{{ route('subscription.my') }}" class="nav-link">
    My Subscription
</a>
@endauth

<a href="#" class="nav-link">Sign In</a>
<a href="#" class="btn-nav-cta nav-link text-center mt-1">
    Get Started Free
</a>
            </div>
        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                <div class="hero-badge">
                    <i class="bi bi-fire"></i>
                    Over 12,000 Recipes &amp; Counting
                </div>

                <h1 class="hero-title">
                    Cook with<br>
                    <em>Passion</em>,<br>
                    Eat with Joy
                </h1>

                <p class="hero-desc">
                    Discover handcrafted recipes from world-class chefs and home cooks. Your next
                    favourite dish is just one search away.
                </p>

                <div class="hero-cta-group">
                    <a href="#recipes" class="btn-primary-orange">
                        <i class="bi bi-compass"></i> Explore Recipes
                    </a>
                    <a href="#watch-and-cook" class="btn-outline-dark-food">
                        <i class="bi bi-play-circle"></i> Watch &amp; Cook
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num">12K+</div>
                        <div class="hero-stat-label">Recipes</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">320+</div>
                        <div class="hero-stat-label">Expert Chefs</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">98%</div>
                        <div class="hero-stat-label">Happy Cooks</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900" data-aos-delay="150">
                <div class="hero-visual">
                    <div class="hero-dish-wrap">
                        <div class="hero-bg-ring ring-1"></div>
                        <div class="hero-bg-ring ring-2"></div>
                        <div class="hero-bg-ring ring-3"></div>

                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=700&q=80"
                             class="hero-main-img" alt="Delicious featured dish">

                        <div class="hero-float-card card-1">
                            <div class="float-card-icon">🏆</div>
                            <div>
                                <div class="float-card-title">Chef's Pick</div>
                                <div class="float-card-sub">Spicy Arrabiata</div>
                            </div>
                        </div>

                        <div class="hero-float-card card-2">
                            <div class="float-card-icon">⚡</div>
                            <div>
                                <div class="float-card-title">Quick &amp; Easy</div>
                                <div class="float-card-sub">Ready in 20 min</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>





<!-- CATEGORIES SECTION -->
<section class="categories-section" id="categories">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-1" data-aos="fade-up">
            <div>
                <p class="section-eyebrow">Browse by Type</p>
                <h2 class="section-title">All the Flavours<br>You Love</h2>
            </div>
            <a href="#" class="view-all-link">View all <i class="bi bi-arrow-right"></i></a>
        </div>

        <p class="section-sub mb-0" data-aos="fade-up" data-aos-delay="80">
            From quick weeknight dinners to weekend feasts — find your perfect category.
        </p>

       <div class="cat-grid">

@foreach($categories as $category)

<a href="{{ route('subcategories',$category->id) }}"
   class="cat-card">

    <span class="cat-emoji">🍽️</span>

    <span class="cat-name">
        {{ $category->name }}
    </span>

</a>

@endforeach

</div>
    </div>
</section>


<!-- TRENDING TICKER -->
<div class="ticker-section" aria-hidden="true">
    <div class="d-flex align-items-center overflow-hidden" style="gap:1.5rem; padding:0 1rem;">
        <div class="ticker-label">🔥 Trending Now</div>
        <div class="ticker-track">
            <span class="ticker-item"><span>★</span> Butter Chicken</span>
            <span class="ticker-item"><span>★</span> Spaghetti Carbonara</span>
            <span class="ticker-item"><span>★</span> Pad Thai</span>
            <span class="ticker-item"><span>★</span> Korean BBQ</span>
            <span class="ticker-item"><span>★</span> Shakshuka</span>
            <span class="ticker-item"><span>★</span> Croissants</span>
            <span class="ticker-item"><span>★</span> Pho Soup</span>
            <span class="ticker-item"><span>★</span> Mango Lassi</span>
            <span class="ticker-item"><span>★</span> Tiramisu</span>
            <span class="ticker-item"><span>★</span> Birria Tacos</span>
            <span class="ticker-item"><span>★</span> Masala Dosa</span>
            <span class="ticker-item"><span>★</span> Lobster Bisque</span>
            <span class="ticker-item"><span>★</span> Cheese Fondue</span>
            <span class="ticker-item"><span>★</span> Jerk Chicken</span>
            <span class="ticker-item"><span>★</span> Baklava</span>
            <!-- Duplicate for seamless loop -->
            <span class="ticker-item"><span>★</span> Butter Chicken</span>
            <span class="ticker-item"><span>★</span> Spaghetti Carbonara</span>
            <span class="ticker-item"><span>★</span> Pad Thai</span>
            <span class="ticker-item"><span>★</span> Korean BBQ</span>
            <span class="ticker-item"><span>★</span> Shakshuka</span>
            <span class="ticker-item"><span>★</span> Croissants</span>
            <span class="ticker-item"><span>★</span> Pho Soup</span>
            <span class="ticker-item"><span>★</span> Mango Lassi</span>
            <span class="ticker-item"><span>★</span> Tiramisu</span>
            <span class="ticker-item"><span>★</span> Birria Tacos</span>
            <span class="ticker-item"><span>★</span> Masala Dosa</span>
            <span class="ticker-item"><span>★</span> Lobster Bisque</span>
            <span class="ticker-item"><span>★</span> Cheese Fondue</span>
            <span class="ticker-item"><span>★</span> Jerk Chicken</span>
            <span class="ticker-item"><span>★</span> Baklava</span>
        </div>
    </div>
</div>


<!-- FEATURED RECIPES SECTION -->
<section class="recipes-section" id="recipes">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-1" data-aos="fade-up">
            <div>
                <p class="section-eyebrow">Hand-Picked For You</p>
                <h2 class="section-title">Featured<br>Recipes</h2>
            </div>
            <a href="#" class="view-all-link">All Recipes <i class="bi bi-arrow-right"></i></a>
        </div>

        <p class="section-sub mb-4" data-aos="fade-up" data-aos-delay="80">
            Curated by our editorial team — new picks every week.
        </p>

        <div class="d-flex gap-2 flex-wrap mb-4" data-aos="fade-up" data-aos-delay="120">
            <a href="#" class="search-tag active">All</a>
            <a href="#" class="search-tag">Quick</a>
            <a href="#" class="search-tag">Vegetarian</a>
            <a href="#" class="search-tag">Popular</a>
            <a href="#" class="search-tag">New</a>
        </div>

      

           <div class="row g-4">

@foreach($recipes as $recipe)

<div class="col-sm-6 col-lg-4 col-xl-3">
    <div class="recipe-card">

        <div class="recipe-img-wrap">

            <img src="{{ asset('recipes/'.$recipe->cover_image) }}"
                 alt="{{ $recipe->title }}">

            <div class="recipe-badges">

                @if($recipe->is_premium)
                    <span class="badge-premium">⭐ Premium</span>
                @endif

                <span class="badge-cuisine">
                    {{ $recipe->category->name ?? 'Recipe' }}
                </span>

            </div>

        </div>

        <div class="recipe-card-body">

            <div class="recipe-category-tag">
                {{ $recipe->category->name ?? '' }}
            </div>

            <h3 class="recipe-card-title">
               <a href="{{ route('recipe.details',$recipe->slug) }}"
                   class="text-decoration-none"
                   style="color:inherit;">
                    {{ $recipe->title }}
                </a>
            </h3>

            <div class="recipe-meta">

                <span class="recipe-meta-item">
                    <i class="bi bi-clock"></i>
                    {{ $recipe->cook_time ?? 30 }} min
                </span>

                <span class="recipe-meta-item">
                    <i class="bi bi-people"></i>
                    {{ $recipe->servings ?? 2 }} servings
                </span>

            </div>

            <div class="recipe-card-footer">

                <div class="recipe-author">

                    <div class="author-avatar-initials">
                        {{ strtoupper(substr($recipe->chef->name ?? 'C',0,2)) }}
                    </div>

                    <span class="author-name">
    {{ $recipe->user->name ?? 'Chef' }}
</span>

                </div>

            </div>

        </div>

    </div>
</div>

@endforeach

</div>

        

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('all.recipes') }}"
   class="btn-load-more">
    View More Recipes
</a>
        </div>
    </div>
</section>


<!-- WATCH & COOK VIDEO SECTION -->
<section class="py-5" id="watch-and-cook" style="background:linear-gradient(180deg,#FFF8EE 0%,#FDF6EC 100%);">
    <div class="container py-3">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-2" data-aos="fade-up">
            <div>
                <p class="section-eyebrow"><i class="bi bi-play-circle-fill me-1"></i> Video Tutorials</p>
                <h2 class="section-title mb-0">Watch &amp;<br><em>Cook</em> Along</h2>
            </div>
            <a href="{{ route('watch.cook') }}" class="view-all-link">All Videos <i class="bi bi-arrow-right"></i></a>
        </div>

        <p class="section-sub mb-4" data-aos="fade-up" data-aos-delay="80">
            Step-by-step cooking videos from our chefs &amp; kitchen team — press play and start cooking!
        </p>

        <div class="row g-4">
            @forelse($cookingVideos as $video)
                <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="60">
                    <div class="recipe-card h-100 d-flex flex-column">
                        <div class="recipe-img-wrap position-relative"
                             style="cursor:pointer;"
                             data-bs-toggle="modal"
                             data-bs-target="#homeWatchVideoModal"
                             data-title="{{ $video->title }}"
                             data-type="{{ $video->isUpload() ? 'upload' : ($video->embed_url ? 'embed' : 'direct') }}"
                             data-src="{{ $video->embed_url ?? $video->video_source_url }}"
                             data-detail="{{ route('watch.cook.show', $video->slug) }}">
                            @if($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="min-height:190px;background:linear-gradient(135deg,#2C1A0E,#1A1209);">
                                    <i class="bi bi-film text-white-50" style="font-size:2.8rem;"></i>
                                </div>
                            @endif

                            <div style="position:absolute;inset:0;background:rgba(26,18,9,.32);display:flex;align-items:center;justify-content:center;">
                                <span style="width:54px;height:54px;border-radius:50%;background:var(--saffron,#F4720B);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;box-shadow:0 8px 24px rgba(244,114,11,.45);padding-left:3px;">
                                    <i class="bi bi-play-fill"></i>
                                </span>
                            </div>

                            <div class="recipe-badges">
                                @if($video->category)
                                    <span class="badge-cuisine">{{ $video->category->name }}</span>
                                @endif
                                @if($video->duration)
                                    <span class="badge-premium" style="background:rgba(26,18,9,.85);color:#fff;">
                                        <i class="bi bi-clock me-1"></i>{{ $video->duration }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="recipe-card-body d-flex flex-column flex-grow-1">
                            <div class="recipe-category-tag">
                                {{ $video->category->name ?? 'Cooking Video' }}
                            </div>
                            <h3 class="recipe-card-title">
                                <a href="{{ route('watch.cook.show', $video->slug) }}" class="text-decoration-none" style="color:inherit;">
                                    {{ $video->title }}
                                </a>
                            </h3>
                            <div class="recipe-card-footer mt-auto">
                                <div class="recipe-author">
                                    <div class="author-avatar-initials">
                                        {{ strtoupper(substr($video->user->name ?? 'C', 0, 2)) }}
                                    </div>
                                    <span class="author-name">{{ $video->user->name ?? 'Chef' }}</span>
                                </div>
                                <span class="text-muted small"><i class="bi bi-eye me-1"></i>{{ $video->views }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 rounded-4 border" style="background:#fff;">
                        <i class="bi bi-play-btn text-muted" style="font-size:3rem;"></i>
                        <h4 class="mt-3 mb-2">Cooking Videos Coming Soon!</h4>
                        <p class="text-muted mb-3">Our chefs and admin team can now upload Watch &amp; Cook videos from their dashboards.</p>
                        <a href="{{ route('watch.cook') }}" class="btn-primary-orange text-decoration-none d-inline-flex align-items-center gap-2">
                            <i class="bi bi-play-circle"></i> Open Watch &amp; Cook Page
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($cookingVideos->count() > 0)
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('watch.cook') }}" class="btn-load-more">
                    Explore All Videos
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Home Watch & Cook Video Modal -->
<div class="modal fade" id="homeWatchVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-secondary">
                <h5 class="modal-title mb-0" id="homeWatchVideoTitle">Watch &amp; Cook</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9 bg-black" id="homeWatchVideoBody"></div>
            </div>
            <div class="modal-footer border-secondary justify-content-between">
                <a href="#" id="homeWatchVideoDetailLink" class="btn btn-warning btn-sm fw-semibold">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Full Video Page
                </a>
                <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- PREMIUM SECTION -->
<section class="premium-section" id="premium">
    <div class="container">
        <div class="premium-card" data-aos="fade-up" data-aos-duration="1000">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="premium-badge-wrap">⭐ FlavorNest Premium</div>

                    <h2 class="premium-card-title">
                        Unlock <em>Chef-Level</em><br>
                        Recipes &amp; Secrets
                    </h2>

                    <p class="premium-card-desc">
                        Get exclusive access to 3,000+ premium recipes, step-by-step video guides,
                        personalised meal plans, and direct Q&amp;A with our master chefs.
                    </p>

                    <ul class="premium-feature-list">
                        <li><i class="bi bi-check-circle-fill"></i> 3,000+ exclusive recipes</li>
                        <li><i class="bi bi-check-circle-fill"></i> HD video tutorials</li>
                        <li><i class="bi bi-check-circle-fill"></i> Personalised meal plans</li>
                        <li><i class="bi bi-check-circle-fill"></i> Chef Q&amp;A sessions</li>
                        <li><i class="bi bi-check-circle-fill"></i> Ad-free experience</li>
                        <li><i class="bi bi-check-circle-fill"></i> Early recipe access</li>
                    </ul>

                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <a href="#" class="btn-gold">
                            <i class="bi bi-crown-fill"></i>
                            Start Free Trial
                        </a>
                        <span style="color:rgba(255,255,255,.45);font-size:.82rem;">
                            From ₹299/month · Cancel anytime
                        </span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="premium-img-side">
                        <div class="premium-img-stack">
                            <img class="prem-img prem-img-1"
                                 src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80"
                                 alt="Premium dish">
                            <img class="prem-img prem-img-2"
                                 src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=500&q=80"
                                 alt="Restaurant plating">
                            <div class="prem-floating-badge">
                                <div class="num">3K+</div>
                                <div class="lbl">Premium Recipes</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- OUR CHEFS SECTION -->
<section class="py-5" id="chefs" style="background:#FFF8EE;">
    <div class="container py-3">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-2" data-aos="fade-up">
            <div>
                <p class="section-eyebrow"><i class="bi bi-award-fill me-1"></i> Culinary Experts</p>
                <h2 class="section-title mb-0">Meet Our<br><em>Expert</em> Chefs</h2>
            </div>
            <a href="{{ route('all.recipes') }}" class="view-all-link">Explore Recipes <i class="bi bi-arrow-right"></i></a>
        </div>
        <p class="section-sub mb-4" data-aos="fade-up" data-aos-delay="80">
            Learn from passionate chefs sharing authentic, tested recipes every day.
        </p>

        <div class="row g-4">
            @forelse($chefs as $chef)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="80">
                    <div class="recipe-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                @if($chef->profile_image)
                                    <img src="{{ asset('uploads/profiles/'.$chef->profile_image) }}"
                                         alt="{{ $chef->name }}"
                                         style="width:58px;height:58px;border-radius:50%;object-fit:cover;">
                                @else
                                    <div style="width:58px;height:58px;border-radius:50%;background:linear-gradient(135deg,#F4720B,#E05A00);color:#fff;font-size:1.35rem;font-weight:700;display:flex;align-items:center;justify-content:center;">
                                        {{ strtoupper(substr($chef->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h5 class="mb-1 fw-bold" style="color:var(--charcoal);">{{ $chef->name }}</h5>
                                    <span class="badge rounded-pill" style="background:rgba(244,114,11,.12);color:var(--saffron);font-size:.75rem;">
                                        {{ $chef->recipes_count }} {{ Str::plural('Recipe', $chef->recipes_count) }}
                                    </span>
                                </div>
                            </div>
                            <p class="text-muted small mb-0" style="line-height:1.6;">
                                {{ $chef->bio ?? 'Passionate chef crafting delicious homemade & gourmet recipes.' }}
                            </p>
                        </div>
                        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="small text-success fw-semibold"><i class="bi bi-patch-check-fill me-1"></i>Verified Chef</span>
                            <a href="{{ route('all.recipes') }}" class="text-decoration-none fw-semibold small" style="color:var(--saffron);">
                                View Dishes <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">No chefs available yet.</div>
            @endforelse
        </div>
    </div>
</section>


<!-- BLOG & COOKING TIPS SECTION -->
<section class="py-5" id="blog" style="background:#FDF6EC;">
    <div class="container py-3">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-2" data-aos="fade-up">
            <div>
                <p class="section-eyebrow"><i class="bi bi-journal-richtext me-1"></i> FlavorNest Journal</p>
                <h2 class="section-title mb-0">Cooking Tips &amp;<br><em>Kitchen</em> Blog</h2>
            </div>
            <a href="{{ route('watch.cook') }}" class="view-all-link">Watch Tutorials <i class="bi bi-arrow-right"></i></a>
        </div>
        <p class="section-sub mb-4" data-aos="fade-up" data-aos-delay="80">
            Practical kitchen guides, spice secrets, and time-saving techniques from our chefs.
        </p>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="60">
                <div class="recipe-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge rounded-pill mb-2" style="background:rgba(244,114,11,.12);color:var(--saffron);">Spice Guide</span>
                        <h5 class="fw-bold mb-2" style="color:var(--charcoal);">5 Secrets to Restaurant-Style Paneer Gravies</h5>
                        <p class="text-muted small" style="line-height:1.6;">
                            Learn how slow-cooked onions, cashew paste, and kasuri methi transform everyday paneer dishes into rich restaurant favorites.
                        </p>
                    </div>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center small text-muted">
                        <span><i class="bi bi-clock me-1"></i>4 min read</span>
                        <a href="#recipes" class="fw-semibold text-decoration-none" style="color:var(--saffron);">Try Recipes →</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="120">
                <div class="recipe-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge rounded-pill mb-2" style="background:rgba(60,179,113,.12);color:#2E8B57;">Quick Meals</span>
                        <h5 class="fw-bold mb-2" style="color:var(--charcoal);">20-Minute Weeknight Dinners That Taste Gourmet</h5>
                        <p class="text-muted small" style="line-height:1.6;">
                            Prep smart with one-pan pasta, crispy stir-fries, and protein bowls that get dinner on the table fast without sacrificing flavor.
                        </p>
                    </div>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center small text-muted">
                        <span><i class="bi bi-clock me-1"></i>3 min read</span>
                        <a href="{{ route('watch.cook') }}" class="fw-semibold text-decoration-none" style="color:var(--saffron);">Watch &amp; Cook →</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="180">
                <div class="recipe-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge rounded-pill mb-2" style="background:rgba(244,196,48,.18);color:#9A6700;">Regional Classics</span>
                        <h5 class="fw-bold mb-2" style="color:var(--charcoal);">Mastering Authentic Gujarati Undhiyu &amp; Locho</h5>
                        <p class="text-muted small" style="line-height:1.6;">
                            From balancing green masala to steaming soft surti locho, discover the traditional techniques behind Gujarat's most loved dishes.
                        </p>
                    </div>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center small text-muted">
                        <span><i class="bi bi-clock me-1"></i>5 min read</span>
                        <a href="#recipes" class="fw-semibold text-decoration-none" style="color:var(--saffron);">Explore →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- NEWSLETTER SECTION -->
<section class="newsletter-section" id="newsletter">
    <div class="container">
        <div class="newsletter-card" data-aos="fade-up">
            <span class="newsletter-emoji" aria-hidden="true">✉️</span>

            <h2 class="section-title" style="position:relative;z-index:1;">
                Get Recipes Straight<br>to Your Inbox
            </h2>
            <p class="section-sub mx-auto mt-2" style="position:relative;z-index:1;">
                Join 40,000+ food lovers. Get fresh recipes, cooking tips and exclusive deals every week.
            </p>

            <div class="newsletter-form" style="position:relative;z-index:1;">
                <input type="email" class="newsletter-input" placeholder="your@email.com">
                <button class="btn-primary-orange" style="white-space:nowrap;">
                    <i class="bi bi-send-fill"></i> Subscribe
                </button>
            </div>

            <p class="newsletter-privacy" style="position:relative;z-index:1;">
                <i class="bi bi-shield-check me-1"></i>
                No spam, ever. Unsubscribe any time.
            </p>
        </div>
    </div>
</section>


<!-- FOOTER -->
<footer class="main-footer">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">Flavor<span>Nest</span></div>
                <p class="footer-tagline">Where passion meets the plate.</p>
                <p style="font-size:.87rem;color:rgba(255,255,255,.5);line-height:1.7;margin-bottom:1.3rem;">
                    FlavorNest is your go-to kitchen companion — from quick weeknight dinners to
                    weekend showstoppers. Explore, cook, and share.
                </p>
                <div class="footer-socials">
                    <a href="#" class="social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="social-btn" aria-label="Pinterest"><i class="bi bi-pinterest"></i></a>
                    <a href="#" class="social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-btn" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <h4 class="footer-heading">Explore</h4>
                <ul class="footer-links">
                    <li><a href="#recipes"><i class="bi bi-chevron-right"></i>All Recipes</a></li>
                    <li><a href="#categories"><i class="bi bi-chevron-right"></i>Categories</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Trending</a></li>
                    <li><a href="#chefs"><i class="bi bi-chevron-right"></i>Our Chefs</a></li>
                    <li>@auth
<a href="{{ route('subscription.my') }}" class="nav-link">
    My Subscription
</a>
@else
<a href="#blog" class="nav-link">
    Blog
</a>
@endauth</li>
                    <li><a href="#premium"><i class="bi bi-chevron-right"></i>Premium</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <h4 class="footer-heading">Account</h4>
                <ul class="footer-links">
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Sign Up Free</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Login</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>My Profile</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Saved Recipes</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Meal Planner</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Submit Recipe</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h4 class="footer-heading">Get in Touch</h4>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:40px;height:40px;border-radius:10px;background:rgba(244,114,11,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-envelope" style="color:var(--saffron);"></i>
                        </div>
                        <div>
                            <div style="font-size:.78rem;color:rgba(255,255,255,.4);margin-bottom:2px;">Email us</div>
                            <a href="mailto:hello@flavornest.com" style="color:rgba(255,255,255,.8);text-decoration:none;font-size:.9rem;">hello@flavornest.com</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:40px;height:40px;border-radius:10px;background:rgba(244,114,11,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-telephone" style="color:var(--saffron);"></i>
                        </div>
                        <div>
                            <div style="font-size:.78rem;color:rgba(255,255,255,.4);margin-bottom:2px;">Call us</div>
                            <a href="tel:+918000000000" style="color:rgba(255,255,255,.8);text-decoration:none;font-size:.9rem;">+91 80000 00000</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:40px;height:40px;border-radius:10px;background:rgba(244,114,11,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-geo-alt" style="color:var(--saffron);"></i>
                        </div>
                        <div>
                            <div style="font-size:.78rem;color:rgba(255,255,255,.4);margin-bottom:2px;">Location</div>
                            <span style="color:rgba(255,255,255,.8);font-size:.9rem;">Mumbai, India</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p class="footer-copyright">© 2026 FlavorNest. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({
    once: true,
    duration: 800
});

document.addEventListener('DOMContentLoaded', function () {
    const homeModal = document.getElementById('homeWatchVideoModal');
    if (!homeModal) return;

    const modalTitle = document.getElementById('homeWatchVideoTitle');
    const modalBody = document.getElementById('homeWatchVideoBody');
    const detailLink = document.getElementById('homeWatchVideoDetailLink');

    homeModal.addEventListener('show.bs.modal', function (event) {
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

    homeModal.addEventListener('hidden.bs.modal', function () {
        modalBody.innerHTML = '';
    });
});
</script>

</body>
</html>