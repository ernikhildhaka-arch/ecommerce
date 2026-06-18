@extends('frontend.layouts.app')
@section('title', 'Abhinandan — Premium Chai, Spices & Pure Oils')
@push('styles')
<style>
/* ============================================================
   ABHINANDAN BRAND — CSS VARIABLES & BASE
   ============================================================ */
:root {
    --gold:        #c9a84c;
    --gold-light:  #f0d98a;
    --gold-pale:   #fdf6e3;
    --green:       #1e4d2b;
    --green-mid:   #2e7d46;
    --green-light: #edf7f0;
    --spice:       #8b3a0f;
    --spice-light: #fdf0e8;
    --cream:       #faf8f4;
    --text:        #1a1a1a;
    --muted:       #6b7280;
    --border:      #e5e0d8;
    --white:       #ffffff;
    --radius:      12px;
    --shadow:      0 8px 32px rgba(30,77,43,0.10);
    --shadow-gold: 0 4px 24px rgba(201,168,76,0.18);
    --serif:       'Georgia', 'Times New Roman', serif;
    --font:        'Segoe UI', system-ui, sans-serif;
}

/* ============================================================
   HERO
   ============================================================ */
.ab-hero {
    background: linear-gradient(135deg, #1a3d24 0%, #2e7d46 60%, #1e4d2b 100%);
    padding: 64px 24px 56px;
    position: relative;
    overflow: hidden;
}
.ab-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle at 80% 20%, rgba(201,168,76,0.12) 0%, transparent 50%),
        radial-gradient(circle at 10% 80%, rgba(201,168,76,0.08) 0%, transparent 40%);
    pointer-events: none;
}
.ab-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Ccircle cx='40' cy='40' r='1' fill='%23c9a84c' fill-opacity='0.06'/%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none;
}
.ab-hero-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 48px;
    align-items: center;
    position: relative;
    z-index: 1;
}
.ab-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(201,168,76,0.18);
    color: var(--gold-light);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 12.5px;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    margin-bottom: 20px;
    border: 1px solid rgba(201,168,76,0.3);
}
.ab-hero h1 {
    font-family: var(--serif);
    font-size: 50px;
    color: #fff;
    line-height: 1.12;
    margin-bottom: 18px;
    font-weight: 700;
}
.ab-hero h1 em {
    font-style: normal;
    color: var(--gold);
    display: block;
}
.ab-hero-sub {
    font-size: 15.5px;
    color: rgba(255,255,255,0.78);
    line-height: 1.75;
    margin-bottom: 30px;
    max-width: 460px;
}
.ab-hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }
.ab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 26px;
    border-radius: 9px;
    font-size: 14.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all .22s;
    border: none;
    font-family: var(--font);
    text-decoration: none;
    letter-spacing: .01em;
}
.ab-btn-gold { background: var(--gold); color: #1a3d24; }
.ab-btn-gold:hover { background: #b8963e; transform: translateY(-2px); box-shadow: var(--shadow-gold); }
.ab-btn-outline {
    background: transparent;
    color: white;
    border: 1.5px solid rgba(255,255,255,0.38);
}
.ab-btn-outline:hover { border-color: var(--gold-light); color: var(--gold-light); background: rgba(201,168,76,0.08); }

.ab-hero-stats {
    display: flex;
    gap: 32px;
    margin-top: 36px;
    padding-top: 28px;
    border-top: 1px solid rgba(255,255,255,0.1);
}
.ab-stat-num {
    font-family: var(--serif);
    font-size: 26px;
    color: var(--gold-light);
    font-weight: 700;
    line-height: 1;
}
.ab-stat-label {
    font-size: 11.5px;
    color: rgba(255,255,255,0.55);
    margin-top: 4px;
    letter-spacing: .04em;
}

/* Hero Right — Brand Showcase */
.ab-hero-right {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.ab-brand-pill {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(201,168,76,0.25);
    border-radius: 14px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    backdrop-filter: blur(8px);
    transition: all .22s;
}
.ab-brand-pill:hover {
    background: rgba(255,255,255,0.13);
    border-color: rgba(201,168,76,0.5);
    transform: translateX(6px);
}
.ab-brand-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
}
.ab-brand-icon.tea   { background: rgba(46,125,70,0.5); }
.ab-brand-icon.spice { background: rgba(139,58,15,0.5); }
.ab-brand-icon.oil   { background: rgba(201,168,76,0.25); }
.ab-brand-pill-text h4 {
    font-family: var(--serif);
    font-size: 15px;
    color: white;
    margin-bottom: 2px;
}
.ab-brand-pill-text p {
    font-size: 12px;
    color: rgba(255,255,255,0.55);
}

/* ============================================================
   TRUST BAR
   ============================================================ */
.ab-trust {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    padding: 0;
}
.ab-trust-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
}
.ab-trust-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px 24px;
    border-right: 1px solid var(--border);
    transition: background .2s;
}
.ab-trust-item:last-child { border-right: none; }
.ab-trust-item:hover { background: var(--gold-pale); }
.ab-trust-ico {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    background: var(--green-light);
    color: var(--green);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.ab-trust-title { font-size: 13.5px; font-weight: 600; color: var(--text); margin-bottom: 2px; }
.ab-trust-desc { font-size: 12px; color: var(--muted); }

/* ============================================================
   SECTION COMMONS
   ============================================================ */
.ab-section { padding: 56px 0; }
.ab-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
.ab-section-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 32px;
}
.ab-section-label {
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 6px;
}
.ab-section-title {
    font-family: var(--serif);
    font-size: 28px;
    color: var(--text);
    line-height: 1.2;
}
.ab-section-title span { color: var(--green); }
.ab-view-all {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    color: var(--green);
    font-weight: 600;
    text-decoration: none;
    padding: 8px 16px;
    border: 1.5px solid var(--green);
    border-radius: 7px;
    transition: all .2s;
    white-space: nowrap;
}
.ab-view-all:hover { background: var(--green); color: white; }

/* ============================================================
   CATEGORY CARDS
   ============================================================ */
.ab-cat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
.ab-cat-card {
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: 14px;
    padding: 24px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    cursor: pointer;
    transition: all .22s;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}
.ab-cat-card::before {
    content: '';
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity .22s;
}
.ab-cat-card.tea    { --cat-color: #2e7d46; --cat-bg: #edf7f0; }
.ab-cat-card.spice  { --cat-color: #8b3a0f; --cat-bg: #fdf0e8; }
.ab-cat-card.oil    { --cat-color: #c9a84c; --cat-bg: #fdf6e3; }
.ab-cat-card::before { background: linear-gradient(135deg, var(--cat-bg), transparent); }
.ab-cat-card:hover { border-color: var(--cat-color); transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.08); }
.ab-cat-card:hover::before { opacity: 1; }
.ab-cat-ico {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    flex-shrink: 0;
    background: var(--cat-bg);
    position: relative;
    z-index: 1;
}
.ab-cat-info { position: relative; z-index: 1; }
.ab-cat-name {
    font-family: var(--serif);
    font-size: 16px;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 3px;
}
.ab-cat-desc { font-size: 12.5px; color: var(--muted); line-height: 1.5; }
.ab-cat-arrow {
    margin-left: auto;
    color: var(--muted);
    font-size: 18px;
    position: relative;
    z-index: 1;
    transition: transform .2s, color .2s;
}
.ab-cat-card:hover .ab-cat-arrow { transform: translateX(4px); color: var(--cat-color); }

/* ============================================================
   PRODUCT CARDS
   ============================================================ */
.ab-prod-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}
.ab-prod-card {
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    transition: all .22s;
    position: relative;
    display: flex;
    flex-direction: column;
}
.ab-prod-card:hover {
    box-shadow: var(--shadow);
    transform: translateY(-5px);
    border-color: var(--gold);
}
.ab-prod-img {
    height: 170px;
    background: var(--cream);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 72px;
    position: relative;
    overflow: hidden;
}
.ab-prod-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s;
}
.ab-prod-card:hover .ab-prod-img img { transform: scale(1.05); }

/* Discount badge */
.ab-prod-discount {
    position: absolute;
    top: 10px;
    left: 10px;
    background: var(--spice);
    color: white;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 5px;
    letter-spacing: .02em;
}
/* Category badge */
.ab-prod-catbadge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(255,255,255,0.9);
    color: var(--green);
    font-size: 10px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 4px;
    letter-spacing: .03em;
    text-transform: uppercase;
}
.ab-prod-wish {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: var(--muted);
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all .2s;
    border: none;
}
.ab-prod-wish:hover { color: #ef4444; transform: scale(1.1); }

.ab-prod-body { padding: 14px 14px 16px; flex: 1; display: flex; flex-direction: column; }
.ab-prod-cat-label {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 5px;
}
.ab-prod-name {
    font-size: 14px;
    font-weight: 500;
    color: var(--text);
    line-height: 1.45;
    margin-bottom: 6px;
    flex: 1;
}
.ab-prod-weight {
    font-size: 11.5px;
    color: var(--muted);
    margin-bottom: 12px;
}
.ab-prod-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.ab-prod-prices { display: flex; align-items: baseline; gap: 6px; }
.ab-prod-sale {
    font-family: var(--serif);
    font-size: 19px;
    font-weight: 700;
    color: var(--green);
}
.ab-prod-orig {
    font-size: 12px;
    color: var(--muted);
    text-decoration: line-through;
}
.ab-add-btn {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: var(--green);
    color: white;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    cursor: pointer;
    transition: all .2s;
    flex-shrink: 0;
}
.ab-add-btn:hover { background: var(--green-mid); transform: scale(1.08); box-shadow: 0 4px 12px rgba(30,77,43,0.3); }

/* ============================================================
   BRAND OFFER BANNERS
   ============================================================ */
.ab-offer-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 16px;
    margin: 0 0 56px;
}
.ab-offer-card {
    border-radius: 14px;
    padding: 28px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    position: relative;
    gap: 12px;
}
.ab-offer-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(45deg, rgba(0,0,0,0.15) 0%, transparent 60%);
    pointer-events: none;
}
.ab-offer-tea   { background: linear-gradient(135deg, #1a3d24, #2e7d46); }
.ab-offer-spice { background: linear-gradient(135deg, #5c1f05, #9b4710); }
.ab-offer-oil   { background: linear-gradient(135deg, #3d2e07, #8a6a18); }

.ab-offer-content { position: relative; z-index: 1; }
.ab-offer-tag {
    display: inline-block;
    background: rgba(255,255,255,0.15);
    color: rgba(255,255,255,0.9);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 3px 10px;
    border-radius: 20px;
    margin-bottom: 8px;
}
.ab-offer-card h3 {
    font-family: var(--serif);
    font-size: 20px;
    color: white;
    margin-bottom: 4px;
    line-height: 1.2;
}
.ab-offer-card p {
    font-size: 12.5px;
    color: rgba(255,255,255,0.72);
    margin-bottom: 14px;
    line-height: 1.5;
}
.ab-offer-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: rgba(255,255,255,0.15);
    color: white;
    font-size: 12.5px;
    font-weight: 600;
    padding: 7px 14px;
    border-radius: 7px;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,0.25);
    transition: all .2s;
}
.ab-offer-link:hover { background: rgba(255,255,255,0.28); transform: translateY(-2px); }
.ab-offer-emoji { font-size: 64px; opacity: .75; position: relative; z-index: 1; flex-shrink: 0; }

/* ============================================================
   PURE PROMISE STRIP
   ============================================================ */
.ab-promise {
    background: var(--green);
    padding: 40px 20px;
}
.ab-promise-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    text-align: center;
}
.ab-promise-item { padding: 16px; }
.ab-promise-ico {
    font-size: 28px;
    margin-bottom: 10px;
}
.ab-promise-title {
    font-family: var(--serif);
    font-size: 15px;
    color: white;
    margin-bottom: 4px;
}
.ab-promise-desc { font-size: 12px; color: rgba(255,255,255,0.6); line-height: 1.55; }

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media(max-width: 1024px) {
    .ab-prod-grid { grid-template-columns: repeat(3, 1fr); }
    .ab-offer-grid { grid-template-columns: 1fr 1fr; }
    .ab-offer-tea { display: none; }
    .ab-trust-inner { grid-template-columns: repeat(2, 1fr); }
    .ab-trust-item:nth-child(2) { border-right: none; }
    .ab-trust-item:nth-child(3) { border-top: 1px solid var(--border); }
    .ab-trust-item:nth-child(4) { border-top: 1px solid var(--border); border-right: none; }
}
@media(max-width: 768px) {
    .ab-hero-inner { grid-template-columns: 1fr; }
    .ab-hero-right { display: none; }
    .ab-hero h1 { font-size: 34px; }
    .ab-hero-stats { gap: 20px; }
    .ab-prod-grid { grid-template-columns: repeat(2, 1fr); }
    .ab-offer-grid { grid-template-columns: 1fr; }
    .ab-offer-tea { display: flex; }
    .ab-cat-grid { grid-template-columns: 1fr; }
    .ab-promise-inner { grid-template-columns: repeat(2, 1fr); }
    .ab-trust-inner { grid-template-columns: 1fr; }
    .ab-trust-item { border-right: none; border-bottom: 1px solid var(--border); }
    .ab-trust-item:last-child { border-bottom: none; }
    .ab-section-head { flex-direction: column; align-items: flex-start; gap: 12px; }
}
@media(max-width: 480px) {
    .ab-hero { padding: 44px 16px 40px; }
    .ab-prod-grid { gap: 12px; }
    .ab-prod-img { height: 140px; }
}
</style>
@endpush

@section('content')

{{-- ============================================================
     HERO
     ============================================================ --}}
     {{-- BANNER SLIDER --}}
@if($banners->count() > 0)
<section style="position:relative;overflow:hidden;">
    @foreach($banners as $i => $banner)
    <div class="banner-slide" style="display:{{ $i == 0 ? 'block' : 'none' }};position:relative;">
        <img src="{{ asset('storage/'.$banner->image) }}"
             alt="{{ $banner->title }}"
             style="width:100%;height:460px;object-fit:cover;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.38);
                    display:flex;align-items:center;justify-content:center;flex-direction:column;text-align:center;padding:20px;">
            <h2 style="font-family:var(--serif);font-size:38px;color:#fff;margin-bottom:10px;">
                {{ $banner->title }}
            </h2>
            @if($banner->subtitle)
            <p style="font-size:16px;color:rgba(255,255,255,0.85);margin-bottom:18px;">
                {{ $banner->subtitle }}
            </p>
            @endif
            @if($banner->link)
            <a href="{{ $banner->link }}" class="ab-btn ab-btn-gold">
                <i class="ti ti-shopping-bag"></i> Shop Now
            </a>
            @endif
        </div>
    </div>
    @endforeach

    @if($banners->count() > 1)
    <button onclick="bannerSlide(-1)"
            style="position:absolute;left:16px;top:50%;transform:translateY(-50%);
                   width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,0.2);
                   border:none;color:#fff;font-size:20px;cursor:pointer;">
        <i class="ti ti-chevron-left"></i>
    </button>
    <button onclick="bannerSlide(1)"
            style="position:absolute;right:16px;top:50%;transform:translateY(-50%);
                   width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,0.2);
                   border:none;color:#fff;font-size:20px;cursor:pointer;">
        <i class="ti ti-chevron-right"></i>
    </button>
    @endif
</section>
@endif

<section class="ab-hero">
    <div class="ab-hero-inner">
        <div>
            <div class="ab-hero-tag">
                <i class="ti ti-award"></i> Abhinandan Brand — Pure &amp; Trusted
            </div>
            <h1>
                Pure Taste,
                <em>The Promise of Trust</em>
            </h1>
            <p class="ab-hero-sub">
                Premium CTC Tea, Hand-Ground Spices, and Cold Pressed Oils — delivered straight to your doorstep.
                No chemicals, no adulteration. Just pure quality.
            </p>
            <div class="ab-hero-btns">
                <a href="{{ route('home') }}" class="ab-btn ab-btn-gold">
                    <i class="ti ti-shopping-bag"></i> Shop Now
                </a>
                <a href="{{ route('home') }}" class="ab-btn ab-btn-outline">
                    <i class="ti ti-category"></i> View Categories
                </a>
            </div>
            <div class="ab-hero-stats">
                <div>
                    <div class="ab-stat-num">3+</div>
                    <div class="ab-stat-label">Brand Lines</div>
                </div>
                <div>
                    <div class="ab-stat-num">100%</div>
                    <div class="ab-stat-label">Pure Quality</div>
                </div>
                <div>
                    <div class="ab-stat-num">No</div>
                    <div class="ab-stat-label">Preservatives</div>
                </div>
            </div>
        </div>

        {{-- Brand Pills --}}
        <div class="ab-hero-right">
            <div class="ab-brand-pill">
                <div class="ab-brand-icon tea">☕</div>
                <div class="ab-brand-pill-text">
                    <h4>Abhinandan Gold Chai</h4>
                    <p>Premium CTC Tea • Gold Standard Taste</p>
                </div>
            </div>
            <div class="ab-brand-pill">
                <div class="ab-brand-icon spice">🌶️</div>
                <div class="ab-brand-pill-text">
                    <h4>Old Touch Spices</h4>
                    <p>Hand-ground masalas • No artificial color</p>
                </div>
            </div>
            <div class="ab-brand-pill">
                <div class="ab-brand-icon oil">🫙</div>
                <div class="ab-brand-pill-text">
                    <h4>Abhinandan Pure Oils</h4>
                    <p>Cold pressed mustard oil • No chemicals</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     TRUST BAR
     ============================================================ --}}
<div class="ab-trust">
    <div class="ab-trust-inner">
        <div class="ab-trust-item">
            <div class="ab-trust-ico"><i class="ti ti-truck-delivery"></i></div>
            <div>
                <div class="ab-trust-title">Free Delivery</div>
                <div class="ab-trust-desc">On orders above ₹500</div>
            </div>
        </div>
        <div class="ab-trust-item">
            <div class="ab-trust-ico"><i class="ti ti-leaf"></i></div>
            <div>
                <div class="ab-trust-title">100% Pure</div>
                <div class="ab-trust-desc">No adulteration, no chemicals</div>
            </div>
        </div>
        <div class="ab-trust-item">
            <div class="ab-trust-ico"><i class="ti ti-shield-check"></i></div>
            <div>
                <div class="ab-trust-title">Secure Payment</div>
                <div class="ab-trust-desc">UPI, Card, COD — all accepted</div>
            </div>
        </div>
        <div class="ab-trust-item">
            <div class="ab-trust-ico"><i class="ti ti-headset"></i></div>
            <div>
                <div class="ab-trust-title">Customer Support</div>
                <div class="ab-trust-desc">Mon–Sat, 9am – 6pm</div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     CATEGORIES
     ============================================================ --}}
<section class="ab-section" style="background: var(--cream);">
    <div class="ab-container">
        <div class="ab-section-head">
            <div>
                <div class="ab-section-label">Our Collections</div>
                <h2 class="ab-section-title">Shop by <span>Category</span></h2>
            </div>
            <a href="{{ route('home') }}" class="ab-view-all">
                View All <i class="ti ti-arrow-right"></i>
            </a>
        </div>

        <div class="ab-cat-grid">
            @forelse($categories as $cat)
                @php
                    $slug = $cat->slug ?? '';
                    $cardClass = 'tea';
                    $emoji = '🛒';
                    $desc = $cat->short_description ?? 'Quality products';

                    if(str_contains($slug,'tea') || str_contains($slug,'beverage') || str_contains(strtolower($cat->name),'chai')) {
                        $cardClass = 'tea'; $emoji = '☕';
                        $desc = 'Premium CTC Chai — Gold Standard Taste';
                    } elseif(str_contains($slug,'spice') || str_contains($slug,'masala') || str_contains(strtolower($cat->name),'spice')) {
                        $cardClass = 'spice'; $emoji = '🌶️';
                        $desc = 'Pure hand-ground masalas — no preservatives';
                    } elseif(str_contains($slug,'oil') || str_contains($slug,'ghee') || str_contains(strtolower($cat->name),'oil')) {
                        $cardClass = 'oil'; $emoji = '🫙';
                        $desc = 'Cold pressed oils — no chemicals';
                    }
                @endphp
                <a href="{{ '#' }}" class="ab-cat-card {{ $cardClass }}">
                    <div class="ab-cat-ico">
                        @if($cat->image)
                            <img src="{{ asset('storage/'.$cat->image) }}"
                                 style="width:38px;height:38px;object-fit:cover;border-radius:8px;">
                        @else
                            {{ $emoji }}
                        @endif
                    </div>
                    <div class="ab-cat-info">
                        <div class="ab-cat-name">{{ $cat->name }}</div>
                        <div class="ab-cat-desc">{{ $desc }}</div>
                    </div>
                    <div class="ab-cat-arrow"><i class="ti ti-chevron-right"></i></div>
                </a>
            @empty
                {{-- Fallback static cards --}}
                <a href="#" class="ab-cat-card tea">
                    <div class="ab-cat-ico">☕</div>
                    <div class="ab-cat-info">
                        <div class="ab-cat-name">Tea &amp; Beverages</div>
                        <div class="ab-cat-desc">Premium CTC Chai — Gold Standard Taste</div>
                    </div>
                    <div class="ab-cat-arrow"><i class="ti ti-chevron-right"></i></div>
                </a>
                <a href="#" class="ab-cat-card spice">
                    <div class="ab-cat-ico">🌶️</div>
                    <div class="ab-cat-info">
                        <div class="ab-cat-name">Spices &amp; Masala</div>
                        <div class="ab-cat-desc">Pure hand-ground masalas — no preservatives</div>
                    </div>
                    <div class="ab-cat-arrow"><i class="ti ti-chevron-right"></i></div>
                </a>
                <a href="#" class="ab-cat-card oil">
                    <div class="ab-cat-ico">🫙</div>
                    <div class="ab-cat-info">
                        <div class="ab-cat-name">Oils &amp; Ghee</div>
                        <div class="ab-cat-desc">Cold pressed oils — no chemicals</div>
                    </div>
                    <div class="ab-cat-arrow"><i class="ti ti-chevron-right"></i></div>
                </a>
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================================
     FEATURED PRODUCTS
     ============================================================ --}}
<section class="ab-section">
    <div class="ab-container">
        <div class="ab-section-head">
            <div>
                <div class="ab-section-label">Best Sellers</div>
                <h2 class="ab-section-title">Featured <span>Products</span></h2>
            </div>
            <a href="{{ route('home') }}" class="ab-view-all">
                All Products <i class="ti ti-arrow-right"></i>
            </a>
        </div>

        <div class="ab-prod-grid">
            @forelse($featured as $product)
                @php
                    $discount = '';
                    if($product->sale_price && $product->price > $product->sale_price) {
                        $pct = round((($product->price - $product->sale_price) / $product->price) * 100);
                        $discount = $pct . '% OFF';
                    }
                    $catName = $product->category->name ?? 'Abhinandan';
                    $catSlug = $product->category->slug ?? '';
                    $emoji = '🛒';
                    if(str_contains($catSlug,'tea') || str_contains(strtolower($catName),'chai')) $emoji = '☕';
                    elseif(str_contains($catSlug,'spice') || str_contains($catSlug,'masala')) $emoji = '🌶️';
                    elseif(str_contains($catSlug,'oil') || str_contains($catSlug,'ghee')) $emoji = '🫙';
                @endphp
                <div class="ab-prod-card">
                    <div class="ab-prod-img">
                        <a href="{{ route('product.show', $product->slug) }}" style="display: block; color: inherit;">
                            @if($product->main_image)
                                <img src="{{ asset('storage/'.$product->main_image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="text-5xl" style="padding: 20px 0;">{{ $emoji }}</div>
                            @endif
                        </a>
                        @if($discount)
                            <span class="ab-prod-discount">{{ $discount }}</span>
                        @endif
                        <span class="ab-prod-catbadge">{{ $catName }}</span>
                        <button class="ab-prod-wish @auth @if(\App\Models\WishlistItem::whereHas('wishlist', function($q){$q->where('user_id', auth()->id());})->where('product_id', $product->id)->exists()) active @endif @endauth" 
                                onclick="toggleHomeWishlist(this, {{ $product->id }})"
                                title="Add to Wishlist">
                            @auth
                                @if(\App\Models\WishlistItem::whereHas('wishlist', function($q){$q->where('user_id', auth()->id());})->where('product_id', $product->id)->exists())
                                    <i class="ti ti-heart-filled"></i>
                                @else
                                    <i class="ti ti-heart"></i>
                                @endif
                            @else
                                <i class="ti ti-heart"></i>
                            @endauth
                        </button>
                    </div>
                    <div class="ab-prod-body">
                        <a href="{{ route('product.show', $product->slug) }}" style="display: block; color: inherit;">
                            <div class="ab-prod-name">{{ $product->name }}</div>
                        </a>
                        @if($product->weight)
                            <div class="ab-prod-weight">{{ $product->weight }}</div>
                        @endif
                        <div class="ab-prod-foot">
                            <div class="ab-prod-prices">
                                <span class="ab-prod-sale">
                                    ₹{{ number_format($product->sale_price ?? $product->price, 0) }}
                                </span>
                                @if($product->sale_price && $product->price > $product->sale_price)
                                    <span class="ab-prod-orig">₹{{ number_format($product->price, 0) }}</span>
                                @endif
                            </div>

                            {{-- ADD TO CART BUTTON --}}
                            @auth
                                <button class="ab-add-btn add-to-cart"
                                        data-product="{{ $product->id }}"
                                        title="Add to Cart">
                                    <i class="ti ti-plus"></i>
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="ab-add-btn" title="Login to add">
                                    <i class="ti ti-plus"></i>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column:1/-1;padding:24px;border:1px solid var(--border);border-radius:8px;background:var(--white);">No featured products found.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================================
     BRAND OFFER BANNERS
     ============================================================ --}}
<div class="ab-container">
    <div class="ab-offer-grid">
        <div class="ab-offer-card ab-offer-tea">
            <div class="ab-offer-content">
                <span class="ab-offer-tag">Best Seller</span>
                <h3>Abhinandan Gold Chai</h3>
                <p>Premium CTC Tea — bold flavor, rich color. Direct from the gardens to your home.</p>
                <a href="{{ '#' }}" class="ab-offer-link">
                    <i class="ti ti-arrow-right"></i> Shop Chai
                </a>
            </div>
            <div class="ab-offer-emoji">☕</div>
        </div>
        <div class="ab-offer-card ab-offer-spice">
            <div class="ab-offer-content">
                <span class="ab-offer-tag">Pure Quality</span>
                <h3>Old Touch Spices</h3>
                <p>Hand-ground masalas — no artificial colors, no preservatives.</p>
                <a href="{{ '#' }}" class="ab-offer-link">
                    <i class="ti ti-arrow-right"></i> Shop Spices
                </a>
            </div>
            <div class="ab-offer-emoji">🌶️</div>
        </div>
        <div class="ab-offer-card ab-offer-oil">
            <div class="ab-offer-content">
                <span class="ab-offer-tag">Cold Pressed</span>
                <h3>Abhinandan Pure Oils</h3>
                <p>Unrefined mustard oil — no palm oil, no chemicals, no preservatives.</p>
                <a href="{{ '#' }}" class="ab-offer-link">
                    <i class="ti ti-arrow-right"></i> Shop Oils
                </a>
            </div>
            <div class="ab-offer-emoji">🫙</div>
        </div>
    </div>
</div>

{{-- ============================================================
     PURE PROMISE STRIP
     ============================================================ --}}
<div class="ab-promise">
    <div class="ab-promise-inner">
        <div class="ab-promise-item">
            <div class="ab-promise-ico">🚫</div>
            <div class="ab-promise-title">No Preservatives</div>
            <div class="ab-promise-desc">No artificial preservatives used</div>
        </div>
        <div class="ab-promise-item">
            <div class="ab-promise-ico">🌿</div>
            <div class="ab-promise-title">No Artificial Color</div>
            <div class="ab-promise-desc">100% natural color — what you see is what you get</div>
        </div>
        <div class="ab-promise-item">
            <div class="ab-promise-ico">🧪</div>
            <div class="ab-promise-title">No Chemicals</div>
            <div class="ab-promise-desc">Cold pressed oils, pure spices — straight from nature</div>
        </div>
        <div class="ab-promise-item">
            <div class="ab-promise-ico">✅</div>
            <div class="ab-promise-title">Quality Guaranteed</div>
            <div class="ab-promise-desc">Not satisfied? 100% money-back guarantee</div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// BANNER SLIDER
let bc = 0;
const bSlides = document.querySelectorAll('.banner-slide');
function bannerSlide(dir) {
    if(!bSlides.length) return;
    bSlides[bc].style.display = 'none';
    bc = (bc + dir + bSlides.length) % bSlides.length;
    bSlides[bc].style.display = 'block';
}
if(bSlides.length > 1) setInterval(() => bannerSlide(1), 4500);

// ADD TO CART
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.product;
        const icon      = this.querySelector('i');
        const self      = this;

        icon.className = 'ti ti-loader';
        self.disabled  = true;

        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        })
        .then(res => {
            if (res.status === 401) {
                showCartToast('Please login to add items to your basket!', 'error');
                setTimeout(() => window.location.href = '{{ route("login") }}', 1500);
                throw new Error('Unauthenticated');
            }
            return res.json();
        })
        .then(data => {
            if(data.success) {
                icon.className        = 'ti ti-check';
                self.style.background = '#c9a84c';
                self.disabled         = false;
                setTimeout(() => {
                    icon.className        = 'ti ti-plus';
                    self.style.background = '';
                }, 1800);
                const cartCount = document.querySelector('.cart-count');
                if(cartCount) cartCount.textContent = data.count;
                showCartToast(data.message, 'success');
            }
        })
        .catch((err) => {
            icon.className = 'ti ti-plus';
            self.disabled  = false;
            if (err.message !== 'Unauthenticated') {
                showCartToast('Something went wrong!', 'error');
            }
        });
    });
});

function showCartToast(msg, type = 'success') {
    if (window.showToast) return window.showToast(msg, type);
    const existing = document.querySelector('.cart-toast');
    if(existing) existing.remove();
    const t = document.createElement('div');
    t.className = 'cart-toast';
    t.style.cssText = `
        position:fixed;bottom:24px;right:24px;
        background:${type === 'success' ? '#1e4d2b' : '#8b3a0f'};
        color:#fff;padding:13px 20px;border-radius:10px;
        font-size:14px;font-weight:500;z-index:9999;
        box-shadow:0 8px 24px rgba(0,0,0,0.18);
        display:flex;align-items:center;gap:8px;
        animation:slideUp .3s ease;
    `;
    t.innerHTML = `<i class="ti ti-${type === 'success' ? 'circle-check' : 'alert-circle'}"></i> ${msg}`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3000);
}

function toggleHomeWishlist(btn, productId) {
    @auth
        fetch('{{ route("wishlist.toggle") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const icon = btn.querySelector('i');
                if(data.in_wishlist) {
                    btn.classList.add('active');
                    if(icon) icon.className = 'ti ti-heart-filled';
                } else {
                    btn.classList.remove('active');
                    if(icon) icon.className = 'ti ti-heart';
                }
                showCartToast(data.message, 'success');
            }
        })
        .catch(() => {
            showCartToast('Unable to update wishlist!', 'error');
        });
    @else
        window.location.href = '{{ route("login") }}';
    @endauth
}
</script>

<style>
@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
}
.ab-prod-wish.active {
    background: #fef2f2 !important;
    color: #ef4444 !important;
    border-color: #fca5a5 !important;
}
.ab-prod-wish.active i {
    font-weight: 900 !important;
}
</style>
@endpush