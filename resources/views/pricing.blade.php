<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('ui.pricing_page.title') }} - {{ config('app.name', 'MFS') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root{
            --lp-yellow:#f4ca5c;
            --lp-dark:#111318;
            --lp-muted:#6b7280;
            --lp-border:#e5e7eb;
            --lp-bg:#f7f7f8;
        }
        body{ background:#fff; font-family: 'Tajawal', system-ui, -apple-system, sans-serif; }
        .lp-muted{ color:var(--lp-muted); }

        .lp-navbar{
            position: sticky;
            top: 0;
            z-index: 1035;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(17,17,17,.08);
        }
        .lp-brand{
            display:inline-flex; align-items:center; gap:.6rem;
            text-decoration:none; color:#111;
        }
        .lp-brand:hover{ color:#111; }
        .lp-logo{ width:42px; height:42px; display:block; }

        .lp-lang-link{
            color:#111 !important;
            text-decoration:none !important;
            font-weight:600;
            font-size:.95rem;
            padding:.25rem .35rem;
            opacity:.9;
            position:relative;
            display:inline-block;
            padding-bottom:.45rem;
        }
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
        .lp-lang-link:focus{ opacity:1; }
        .lp-lang-link:hover::after,
        .lp-lang-link:focus::after{ opacity:1; }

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

        .page-hero{
            background: linear-gradient(180deg, rgba(246,217,138,.55), rgba(255,255,255,1) 70%);
            padding: 2.5rem 0 1.25rem;
        }
        .page-title{ font-weight:900; letter-spacing:-0.02em; }

        .toggle{
            display:inline-flex;
            gap:.35rem;
            padding:.35rem;
            border-radius:999px;
            background:#fff;
            border:1px solid rgba(17,17,17,.12);
        }
        .toggle button{
            border:0;
            border-radius:999px;
            padding:.55rem 1.1rem;
            font-weight:700;
            background:transparent;
        }
        .toggle button.is-active{
            background: var(--lp-dark);
            color:#fff;
        }

        .hero-intro{
            max-width: 56rem;
            margin: 0 auto;
        }
        .hero-intro .page-title{ margin-bottom: .35rem !important; }
        .hero-intro .lp-muted{ margin-bottom: 1rem !important; }
        .hero-intro .toggle{ margin-top: .1rem; }
        .hero-intro .hero-note{ margin-top: .5rem !important; }

        .lp-card{
            border:1px solid var(--lp-border);
            border-radius:1.25rem;
            padding:1.6rem;
            background:#fff;
            height:100%;
        }
        .plan-name{ font-weight:900; }
        .plan-price{
            font-size:2.4rem;
            font-weight:900;
            letter-spacing:-0.02em;
        }
        .plan-currency{ font-size:1.05rem; font-weight:800; opacity:.85; }
        .plan-cycle{ font-size:.95rem; font-weight:700; color:var(--lp-muted); }

        .plan-cta{
            border-radius: .95rem;
            padding: .95rem 1rem;
            font-weight:900;
            border:0;
            width:100%;
        }
        .plan-cta--primary{ background: var(--lp-yellow); color:#111; }
        .plan-cta--dark{ background: #111; color:#fff; }
        .plan-cta:hover,
        .plan-cta:focus{ box-shadow:none; transform:none; filter:none; }

        .lp-card{
            display:flex;
            flex-direction:column;
        }
        .plan-cta{ margin-top:auto; }

        .feat-title{
            font-weight:900;
            margin: 1rem 0 .75rem;
        }
        .feat-list{
            list-style:none;
            padding:0;
            margin:0 0 1.25rem;
            display:flex;
            flex-direction:column;
            gap:.55rem;
        }
        .feat-item{
            display:flex;
            align-items:flex-start;
            gap:.6rem;
            color: var(--lp-muted);
        }
        .feat-icon{
            width:1.35rem;
            height:1.35rem;
            border-radius:999px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            font-weight:900;
            flex: 0 0 auto;
            margin-top:.12rem;
        }
        .is-yes .feat-icon{
            color:#0f766e;
            background: rgba(15,118,110,.10);
        }
        .is-no .feat-icon{
            color:#b91c1c;
            background: rgba(185,28,28,.08);
        }

        .back-link{
            display:inline-flex;
            align-items:center;
            gap:.5rem;
            text-decoration:none;
            color:#111;
            font-weight:700;
            opacity:.9;
        }
        .back-link:hover,
        .back-link:focus{ opacity:1; text-decoration:underline; }

        .compare-wrap{
            border:1px solid rgba(17,17,17,.10);
            border-radius: 1.25rem;
            overflow:hidden;
            background:#fff;
            box-shadow: 0 16px 40px rgba(17,17,17,.06);
        }
        .compare-table{
            margin:0;
        }
        .compare-table th{
            background: rgba(244,202,92,.28);
            border-color: rgba(17,17,17,.10) !important;
            font-weight:900;
        }
        .compare-table td{
            border-color: rgba(17,17,17,.10) !important;
        }
        .cmp-feature{
            text-align:left;
        }
        [dir="rtl"] .cmp-feature{
            text-align:right;
        }
        .cmp-feature-head{
            text-align:left;
        }
        [dir="rtl"] .cmp-feature-head{
            text-align:right;
        }
        .cmp-yes{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:1.75rem;
            height:1.75rem;
            border-radius:999px;
            background: rgba(15,118,110,.10);
            color:#0f766e;
            font-weight:900;
        }
        .cmp-no{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:1.75rem;
            height:1.75rem;
            border-radius:999px;
            background: rgba(185,28,28,.08);
            color:#b91c1c;
            font-weight:900;
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg lp-navbar">
    <div class="container">
        <a class="navbar-brand lp-brand" href="{{ url('/') }}" aria-label="{{ config('app.name', 'MFS') }}">
            <img class="lp-logo" src="{{ asset('assets/logo.svg') }}" alt="{{ config('app.name', 'MFS') }} logo">
            <span class="fw-bold">{{ config('app.name', 'MFS') }}</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ url('/#features') }}">{{ __('ui.nav.features') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/#solutions') }}">{{ __('ui.nav.solutions') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pricing') }}">{{ __('ui.nav.pricing') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/#faq') }}">{{ __('ui.nav.faq') }}</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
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
<header class="page-hero">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a class="back-link" href="{{ url('/') }}">
                @if (app()->getLocale() === 'ar')
                    <span>→</span>
                @else
                    <span>←</span>
                @endif
                <span>{{ __('ui.pricing_page.back') }}</span>
            </a>
            <span class="lp-muted" style="font-size:.95rem;">{{ config('app.name', 'MFS') }}</span>
        </div>

        <div class="text-center">
            <div class="hero-intro">
                <h1 class="page-title">{{ __('ui.pricing_page.heading') }}</h1>
                <p class="lp-muted">{{ __('ui.pricing_page.subheading') }}</p>

                <div class="d-flex justify-content-center">
                    <div class="toggle" role="tablist" aria-label="Billing cycle">
                        <button type="button" class="is-active" data-cycle="monthly">{{ __('ui.pricing_page.monthly') }}</button>
                        <button type="button" data-cycle="yearly">{{ __('ui.pricing_page.yearly') }}</button>
                    </div>
                </div>
                <div class="lp-muted hero-note" style="font-size:.95rem;">
                    {{ __('ui.pricing_page.yearly_note') }}
                </div>
            </div>
        </div>
    </div>
</header>

{{-- PLANS --}}
<section class="py-4" id="plans">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="lp-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="plan-name mb-1">{{ __('ui.pricing_page.plan_basic') }}</div>
                            <div class="lp-muted">{{ __('ui.pricing_page.plan_basic_tag') }}</div>
                        </div>
                    </div>

                    <div class="mt-3 mb-3">
                        <div class="plan-price" data-monthly="49" data-yearly="490">49</div>
                        <div>
                            <span class="plan-currency">{{ __('ui.pricing_page.currency') }}</span>
                            <span class="plan-cycle" data-cycle-label>{{ __('ui.pricing_page.per_month') }}</span>
                        </div>
                    </div>

                    <button class="plan-cta plan-cta--primary" onclick="location.href='{{ route('register') }}'">
                        {{ __('ui.pricing_page.cta') }}
                    </button>

                    <div class="feat-title">{{ __('ui.pricing_page.feature') }}</div>
                    <ul class="feat-list">
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_invoices') }}</span></li>
                        <li class="feat-item is-no"><span class="feat-icon">✕</span><span>{{ __('ui.pricing_page.cmp_inventory') }}</span></li>
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_reports') }}</span></li>
                        <li class="feat-item is-no"><span class="feat-icon">✕</span><span>{{ __('ui.pricing_page.cmp_multi_user') }}</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="lp-card" style="border-color: rgba(17,17,17,.22);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="plan-name mb-1">{{ __('ui.pricing_page.plan_pro') }}</div>
                            <div class="lp-muted">{{ __('ui.pricing_page.plan_pro_tag') }}</div>
                        </div>
                    </div>

                    <div class="mt-3 mb-3">
                        <div class="plan-price" data-monthly="99" data-yearly="990">99</div>
                        <div>
                            <span class="plan-currency">{{ __('ui.pricing_page.currency') }}</span>
                            <span class="plan-cycle" data-cycle-label>{{ __('ui.pricing_page.per_month') }}</span>
                        </div>
                    </div>

                    <button class="plan-cta plan-cta--dark" onclick="location.href='{{ route('register') }}'">
                        {{ __('ui.pricing_page.cta') }}
                    </button>

                    <div class="feat-title">{{ __('ui.pricing_page.feature') }}</div>
                    <ul class="feat-list">
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_invoices') }}</span></li>
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_inventory') }}</span></li>
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_reports') }}</span></li>
                        <li class="feat-item is-no"><span class="feat-icon">✕</span><span>{{ __('ui.pricing_page.cmp_multi_user') }}</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="lp-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="plan-name mb-1">{{ __('ui.pricing_page.plan_business') }}</div>
                            <div class="lp-muted">{{ __('ui.pricing_page.plan_business_tag') }}</div>
                        </div>
                    </div>

                    <div class="mt-3 mb-3">
                        <div class="plan-price" data-monthly="199" data-yearly="1990">199</div>
                        <div>
                            <span class="plan-currency">{{ __('ui.pricing_page.currency') }}</span>
                            <span class="plan-cycle" data-cycle-label>{{ __('ui.pricing_page.per_month') }}</span>
                        </div>
                    </div>

                    <button class="plan-cta plan-cta--primary" onclick="location.href='{{ route('register') }}'">
                        {{ __('ui.pricing_page.cta') }}
                    </button>

                    <div class="feat-title">{{ __('ui.pricing_page.feature') }}</div>
                    <ul class="feat-list">
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_invoices') }}</span></li>
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_inventory') }}</span></li>
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_reports') }}</span></li>
                        <li class="feat-item is-yes"><span class="feat-icon">✓</span><span>{{ __('ui.pricing_page.cmp_multi_user') }}</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- COMPARISON --}}
<section class="py-4" id="compare">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="page-title mb-2" style="font-size:1.75rem;">{{ __('ui.pricing_page.compare_title') }}</h2>
            <p class="lp-muted mb-0">{{ __('ui.pricing_page.compare_subtitle') }}</p>
        </div>

        <div class="compare-wrap">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center compare-table">
                    <thead>
                        <tr>
                            <th class="cmp-feature-head" style="width:34%;">{{ __('ui.pricing_page.feature') }}</th>
                            <th>{{ __('ui.pricing_page.plan_basic') }}</th>
                            <th>{{ __('ui.pricing_page.plan_pro') }}</th>
                            <th>{{ __('ui.pricing_page.plan_business') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="cmp-feature">{{ __('ui.pricing_page.cmp_invoices') }}</td>
                            <td><span class="cmp-yes">✓</span></td>
                            <td><span class="cmp-yes">✓</span></td>
                            <td><span class="cmp-yes">✓</span></td>
                        </tr>
                        <tr>
                            <td class="cmp-feature">{{ __('ui.pricing_page.cmp_inventory') }}</td>
                            <td><span class="cmp-no">✕</span></td>
                            <td><span class="cmp-yes">✓</span></td>
                            <td><span class="cmp-yes">✓</span></td>
                        </tr>
                        <tr>
                            <td class="cmp-feature">{{ __('ui.pricing_page.cmp_reports') }}</td>
                            <td><span class="cmp-yes">✓</span></td>
                            <td><span class="cmp-yes">✓</span></td>
                            <td><span class="cmp-yes">✓</span></td>
                        </tr>
                        <tr>
                            <td class="cmp-feature">{{ __('ui.pricing_page.cmp_multi_user') }}</td>
                            <td><span class="cmp-no">✕</span></td>
                            <td><span class="cmp-no">✕</span></td>
                            <td><span class="cmp-yes">✓</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        const toggle = document.querySelector('.toggle');
        if (!toggle) return;

        const priceEls = Array.from(document.querySelectorAll('.plan-price'));
        const cycleLabels = Array.from(document.querySelectorAll('[data-cycle-label]'));

        function setCycle(cycle) {
            toggle.querySelectorAll('button').forEach(btn => {
                btn.classList.toggle('is-active', btn.dataset.cycle === cycle);
            });

            priceEls.forEach(el => {
                const v = el.dataset[cycle];
                if (v) el.textContent = v;
            });

            cycleLabels.forEach(el => {
                el.textContent = cycle === 'yearly'
                    ? @json(__('ui.pricing_page.per_year'))
                    : @json(__('ui.pricing_page.per_month'));
            });
        }

        toggle.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-cycle]');
            if (!btn) return;
            setCycle(btn.dataset.cycle);
        });
    })();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

