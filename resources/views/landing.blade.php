<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'MFS') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap (CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Landing page styles (simple + clean). */
        :root{
            --lp-yellow:#f4ca5c;
            --lp-dark:#111318;
            --lp-muted:#6b7280;
            --lp-border:#e5e7eb;
        }
        body{ background:#fff; font-family: 'Tajawal', system-ui, -apple-system, sans-serif; }
        /* Hero background */
        .lp-hero{ background:#f6d98a; padding:3.5rem 0 2.5rem; }
        .lp-section{ padding:3.25rem 0; }
        .lp-title{ font-weight:800; letter-spacing:-0.02em; }
        .lp-muted{ color:var(--lp-muted); }
        .lp-badge{
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.45rem .95rem; border-radius:999px;
            font-weight:700; background:rgba(17,19,24,.92); color:#fff; font-size:.85rem;
        }
        .lp-hero-card{
            background:rgba(255,255,255,.92);
            border-radius:1.25rem; box-shadow:0 18px 40px rgba(0,0,0,.18);
            padding:1.5rem;
        }
        .lp-hero-visual{
            border-radius:1rem; border:1px solid rgba(0,0,0,.12);
            background:#fff; min-height:320px; overflow:hidden;
            padding: 1rem;
        }
        .lp-hero-illustration{
            width:100%;
            height:auto;
            display:block;
        }
        .lp-card{
            border:1px solid var(--lp-border);
            border-radius:1rem; padding:1.25rem; height:100%;
            /* No motion */
            transition:none;
            background:#fff;
        }
        /* No hover effect */
        .lp-card:hover{ transform:none; box-shadow:none; border-color:var(--lp-border); }
        .lp-dark{ background:var(--lp-dark); color:#fff; }
        .lp-dark .lp-muted{ color:rgba(255,255,255,.75); }
        .lp-solutions-visual{
            min-height: 380px;
            background: rgba(244,202,92,0.18);
            border: 1px solid rgba(255,255,255,.12);
            padding: 1.25rem;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
        }
        .lp-solutions-visual img{
            width:100%;
            height:auto;
            max-height: 340px;
            object-fit: contain;
            display:block;
        }
        /* Buttons (light) */
        .lp-cta{
            border-radius:999px;
            padding:.75rem 1.6rem;
            font-weight:600;
            font-size:.98rem;
            line-height:1.2;
            border:0 !important;
            box-shadow:none !important;
        }
        /* No hover effect */
        .btn.lp-cta:hover,
        .btn.lp-cta:focus,
        .btn.lp-cta:active{
            filter:none !important;
            opacity:1 !important;
            transform:none !important;
            box-shadow:none !important;
        }
        /* Keep button colors consistent */
        .btn.lp-cta-dark:hover,
        .btn.lp-cta-dark:focus{ background:var(--lp-dark) !important; color:#fff !important; border-color:transparent !important; }
        .btn.lp-cta-outline:hover,
        .btn.lp-cta-outline:focus{ background:rgba(255,255,255,.75) !important; color:var(--lp-dark) !important; border-color:transparent !important; }

        /* Bigger cards */
        .lp-card--feature{
            padding: 1.6rem 1.75rem;
            border-radius: 1.25rem;
            min-height: 140px;
        }
        .lp-feature-head{
            display:flex;
            align-items:flex-start;
            gap: 1rem;
        }
        .lp-feature-icon{
            width:56px;
            height:56px;
            flex: 0 0 auto;
            border-radius: 12px;
            overflow:hidden;
            box-shadow: 0 14px 26px rgba(17,17,17,.10);
            display:block;
        }
        .lp-feature-text{
            flex:1 1 auto;
        }
        .lp-feature-text h5{ margin: .15rem 0 .5rem; }
        .lp-feature-text p{ margin:0; }
        .lp-card--pricing{
            padding:1.75rem;
            border-radius:1.25rem;
            min-height: 360px;
            text-align:center;
        }
        .lp-card--feature h5{ font-size:1.25rem; font-weight:800; }
        .lp-card--feature p{ font-size:1.02rem; }
        .lp-card--pricing h5{ font-size:1.35rem; font-weight:800; }
        .lp-cta-dark{ background:var(--lp-dark); border-color:transparent; color:#fff; }
        .lp-cta-outline{ background:rgba(255,255,255,.75); border-color:transparent; color:var(--lp-dark); }
        .lp-plan-list{
            list-style-position: inside;
            padding:0;
            margin: 0 0 1rem;
            text-align:center;
        }
        .lp-logo-strip span{
            display:inline-flex; align-items:center; justify-content:center;
            height:28px; padding:0 .75rem; border:1px dashed rgba(0,0,0,.25);
            border-radius:999px; color:#111; background:rgba(255,255,255,.6);
            font-size:.85rem;
        }
        .lp-footer{ background:var(--lp-dark); color:#fff; padding:2.5rem 0 1rem; }
        .lp-footer a{ color:rgba(255,255,255,.85); text-decoration:none; }
        .lp-footer a:hover{ text-decoration:underline; }

        /* Navbar */
        .lp-navbar{
            position: sticky;
            top: 0;
            z-index: 1035;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(17,17,17,.08);
        }
        .lp-brand{
            display:inline-flex;
            align-items:center;
            gap:.6rem;
            text-decoration:none;
            color:#111;
        }
        .lp-brand:hover{ color:#111; }
        .lp-logo{
            width:42px;
            height:42px;
            display:block;
        }

        /* Language link */
        .lp-lang-link{
            color:#111 !important;
            text-decoration:none !important;
            font-weight:600;
            font-size:.95rem;
            padding:.25rem .35rem;
            opacity:.9;
            background:transparent !important;
            line-height:1.2;
            position:relative;
            display:inline-block;
            padding-bottom:.45rem; /* Reserve space for underline */
        }
        /* Underline (works well with RTL too) */
        .lp-lang-link::after{
            content:"";
            position:absolute;
            left:.35rem;
            right:.35rem;
            bottom:.15rem;
            height:2px;
            background:#111;
            opacity:0;
        }
        .lp-lang-link:hover,
        .lp-lang-link:focus,
        .lp-lang-link:active,
        .lp-lang-link:visited{
            color:#111 !important;
        }
        .lp-lang-link:hover,
        .lp-lang-link:focus{
            opacity:1;
            background:transparent !important;
        }
        .lp-lang-link:hover::after,
        .lp-lang-link:focus::after{
            opacity:1;
        }

        .lp-nav-btn{
            border-radius:999px !important;
            padding:.65rem 1.25rem !important;
            font-weight:600 !important;
            font-size:.95rem !important;
            line-height:1.2;
            box-shadow:none !important;
        }
        .lp-nav-btn--outline{
            background:rgba(255,255,255,.65) !important;
            border:1px solid rgba(17,17,17,.35) !important;
            color:#111 !important;
        }
        .lp-nav-btn--solid{
            background:#111 !important;
            border:1px solid #111 !important;
            color:#fff !important;
        }
        .lp-nav-btn:hover,
        .lp-nav-btn:focus,
        .lp-nav-btn:active{
            transform:none !important;
            box-shadow:none !important;
            filter:none !important;
            opacity:1 !important;
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg lp-navbar">
    <div class="container">
        <a class="navbar-brand lp-brand" href="#home" aria-label="{{ config('app.name', 'MFS') }}">
            <img class="lp-logo" src="{{ asset('assets/logo.svg') }}" alt="{{ config('app.name', 'MFS') }} logo">
            <span class="fw-bold">{{ config('app.name', 'MFS') }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#features">{{ __('ui.nav.features') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="#solutions">{{ __('ui.nav.solutions') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pricing') }}">{{ __('ui.nav.pricing') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">{{ __('ui.nav.faq') }}</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                {{-- Language toggle --}}
                @php
                    $isAr = app()->getLocale() === 'ar';
                    $targetLocale = $isAr ? 'en' : 'ar';
                    $langLabel = $isAr ? __('ui.lang.toggle_en') : __('ui.lang.toggle_ar');
                @endphp
                <a class="lp-lang-link" href="{{ route('lang.switch', $targetLocale) }}">{{ $langLabel }}</a>

                @auth
                    <form method="post" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button class="btn lp-nav-btn lp-nav-btn--outline" type="submit">{{ __('ui.auth.logout') }}</button>
                    </form>
                @else
                    <a class="btn lp-nav-btn lp-nav-btn--outline" href="{{ route('login') }}">{{ __('ui.auth.login') }}</a>
                    <a class="btn lp-nav-btn lp-nav-btn--solid" href="{{ route('register') }}">{{ __('ui.auth.register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section id="home" class="lp-hero">
    <div class="container">
        <div class="row gy-4 align-items-center">
            <div class="col-lg-6">
                <span class="lp-badge mb-3">{{ __('ui.hero.badge') }}</span>

                <h1 class="lp-title mb-3" style="font-size:2.25rem; color:#111;">
                    {{ __('ui.hero.title') }}
                </h1>

                <p class="mb-4" style="font-size:1.05rem; color:#222;">
                    {{ __('ui.hero.desc') }}
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('pricing') }}#plans" class="btn lp-cta lp-cta-dark">{{ __('ui.hero.cta_primary') }}</a>
                    <a href="#features" class="btn lp-cta lp-cta-outline">{{ __('ui.hero.cta_secondary') }}</a>
                </div>

                <ul class="mt-3 mb-0 ps-3" style="color:#222;">
                    <li>{{ __('ui.hero.bullet_1') }}</li>
                    <li>{{ __('ui.hero.bullet_2') }}</li>
                    <li>{{ __('ui.hero.bullet_3') }}</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="lp-hero-card">
                    <div class="lp-hero-visual d-flex align-items-center justify-content-center">
                        <img
                            class="lp-hero-illustration"
                            src="{{ asset('assets/accounting-system-illustration.svg') }}"
                            alt="Accounting system illustration"
                        >
                    </div>
                </div>
            </div>
        </div>

        {{-- Logo strip removed --}}
    </div>
</section>

{{-- FEATURES --}}
<section id="features" class="lp-section">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="lp-title">{{ __('ui.features.title') }}</h2>
            <p class="lp-muted mb-0">{{ __('ui.features.subtitle') }}</p>
        </div>

        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <div class="lp-card lp-card--feature">
                    <div class="lp-feature-head">
                        <img class="lp-feature-icon" src="{{ asset('assets/step-1.svg') }}" alt="">
                        <div class="lp-feature-text">
                            <h5>{{ __('ui.features.card_1_title') }}</h5>
                            <p class="lp-muted">{{ __('ui.features.card_1_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="lp-card lp-card--feature">
                    <div class="lp-feature-head">
                        <img class="lp-feature-icon" src="{{ asset('assets/step-2.svg') }}" alt="">
                        <div class="lp-feature-text">
                            <h5>{{ __('ui.features.card_2_title') }}</h5>
                            <p class="lp-muted">{{ __('ui.features.card_2_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="lp-card lp-card--feature">
                    <div class="lp-feature-head">
                        <img class="lp-feature-icon" src="{{ asset('assets/step-5.svg') }}" alt="">
                        <div class="lp-feature-text">
                            <h5>{{ __('ui.features.card_3_title') }}</h5>
                            <p class="lp-muted">{{ __('ui.features.card_3_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CTA --}}
        <div class="text-center mt-4">
            <a href="{{ route('pricing') }}" class="btn lp-cta lp-cta-dark">{{ __('ui.features.cta_pricing') }}</a>
        </div>
    </div>
</section>

{{-- SOLUTIONS --}}
<section id="solutions" class="lp-section lp-dark">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <h2 class="lp-title mb-2">{{ __('ui.solutions.title') }}</h2>
                <p class="lp-muted mb-4">{{ __('ui.solutions.desc') }}</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="lp-card" style="background:transparent;border-color:rgba(255,255,255,.15);">
                            <h6 class="mb-2">{{ __('ui.solutions.accounting_title') }}</h6>
                            <p class="mb-0 lp-muted">{{ __('ui.solutions.accounting_desc') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="lp-card" style="background:transparent;border-color:rgba(255,255,255,.15);">
                            <h6 class="mb-2">{{ __('ui.solutions.pos_title') }}</h6>
                            <p class="mb-0 lp-muted">{{ __('ui.solutions.pos_desc') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="lp-card" style="background:transparent;border-color:rgba(255,255,255,.15);">
                            <h6 class="mb-2">{{ __('ui.solutions.inventory_title') }}</h6>
                            <p class="mb-0 lp-muted">{{ __('ui.solutions.inventory_desc') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="lp-card" style="background:transparent;border-color:rgba(255,255,255,.15);">
                            <h6 class="mb-2">{{ __('ui.solutions.tax_title') }}</h6>
                            <p class="mb-0 lp-muted">{{ __('ui.solutions.tax_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="lp-card" style="border:0;background:rgba(255,255,255,0.06);">
                    {{-- Visual placeholder --}}
                    <div class="rounded-4 lp-solutions-visual">
                        <img src="{{ asset('assets/accounting-dashboard.svg') }}" alt="Accounting dashboard">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PRICING --}}
<section id="pricing" class="lp-section" style="background:#f7f7f8;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="lp-title">{{ __('ui.pricing.title') }}</h2>
            <p class="lp-muted mb-0">{{ __('ui.pricing.subtitle') }}</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-4">
                <div class="lp-card lp-card--pricing">
                    <h5 class="mb-2">{{ __('ui.pricing.starter') }}</h5>
                    <div class="mb-2" style="font-size:1.6rem;font-weight:800;">{{ __('ui.pricing.starter_price') }} <small class="text-muted" style="font-weight:600;font-size:.9rem;">{{ __('ui.pricing.per_month') }}</small></div>
                    <ul class="lp-muted lp-plan-list">
                        <li>{{ __('ui.pricing.starter_f1') }}</li>
                        <li>{{ __('ui.pricing.starter_f2') }}</li>
                        <li>{{ __('ui.pricing.starter_f3') }}</li>
                    </ul>
                    <div class="d-grid"><a href="{{ route('pricing') }}#plans" class="btn lp-cta lp-cta-dark">{{ __('ui.pricing.start_now') }}</a></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="lp-card lp-card--pricing" style="border-color: var(--lp-yellow);">
                    <h5 class="mb-2">{{ __('ui.pricing.pro') }}</h5>
                    <div class="mb-2" style="font-size:1.6rem;font-weight:800;">{{ __('ui.pricing.pro_price') }} <small class="text-muted" style="font-weight:600;font-size:.9rem;">{{ __('ui.pricing.per_month') }}</small></div>
                    <ul class="lp-muted lp-plan-list">
                        <li>{{ __('ui.pricing.pro_f1') }}</li>
                        <li>{{ __('ui.pricing.pro_f2') }}</li>
                        <li>{{ __('ui.pricing.pro_f3') }}</li>
                    </ul>
                    <div class="d-grid"><a href="{{ route('pricing') }}#plans" class="btn lp-cta lp-cta-dark">{{ __('ui.pricing.start_now') }}</a></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="lp-card lp-card--pricing">
                    <h5 class="mb-2">{{ __('ui.pricing.business') }}</h5>
                    <div class="mb-2" style="font-size:1.6rem;font-weight:800;">{{ __('ui.pricing.business_price') }} <small class="text-muted" style="font-weight:600;font-size:.9rem;">{{ __('ui.pricing.per_month') }}</small></div>
                    <ul class="lp-muted lp-plan-list">
                        <li>{{ __('ui.pricing.business_f1') }}</li>
                        <li>{{ __('ui.pricing.business_f2') }}</li>
                        <li>{{ __('ui.pricing.business_f3') }}</li>
                    </ul>
                    <div class="d-grid"><a href="{{ route('pricing') }}#plans" class="btn lp-cta lp-cta-dark">{{ __('ui.pricing.start_now') }}</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="lp-section">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="lp-title">{{ __('ui.faq.title') }}</h2>
            <p class="lp-muted mb-0">{{ __('ui.faq.subtitle') }}</p>
        </div>

        <div class="row g-3">
            <div class="col-lg-8 mx-auto">
                <div class="accordion accordion-flush" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q1">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#a1">
                                {{ __('ui.faq.q1') }}
                            </button>
                        </h2>
                        <div id="a1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body lp-muted">{{ __('ui.faq.a1') }}</div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q2">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#a2">
                                {{ __('ui.faq.q2') }}
                            </button>
                        </h2>
                        <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body lp-muted">{{ __('ui.faq.a2') }}</div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    {{-- Contact CTA --}}
                    <a class="btn lp-cta lp-cta-dark" href="#">{{ __('ui.faq.contact') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="lp-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="fw-bold mb-2">{{ config('app.name', 'MFS') }}</div>
                <p class="lp-muted mb-0">{{ __('ui.footer.desc') }}</p>
            </div>
            <div class="col-lg-4">
                <h6 class="mb-3">{{ __('ui.footer.links') }}</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="#features">{{ __('ui.nav.features') }}</a></li>
                    <li class="mb-2"><a href="{{ route('pricing') }}">{{ __('ui.nav.pricing') }}</a></li>
                    <li class="mb-2"><a href="#faq">{{ __('ui.nav.faq') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="mb-3">{{ __('ui.footer.support') }}</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="#">{{ __('ui.footer.help_center') }}</a></li>
                    <li class="mb-2"><a href="#">{{ __('ui.footer.contact') }}</a></li>
                    <li class="mb-2"><a href="#">{{ __('ui.footer.privacy') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 pt-3"
             style="border-top:1px solid rgba(255,255,255,.12);">
            <small class="lp-muted mb-0">© {{ date('Y') }} {{ config('app.name', 'MFS') }}. {{ __('ui.footer.rights') }}</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

