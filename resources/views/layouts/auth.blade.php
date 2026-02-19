<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>@yield('title', config('app.name', 'MFS'))</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root{
            --mfs-yellow:#f4ca5c;
            --mfs-yellow-2:#f6d98a;
            --mfs-text:#111;
            --mfs-muted:#6b7280;
            --mfs-border:#e5e7eb;
        }

        body{
            background: linear-gradient(180deg, rgba(246,217,138,.35), rgba(245,245,245,1) 55%);
            color: var(--mfs-text);
            font-family: 'Tajawal', system-ui, -apple-system, sans-serif;
        }

        .auth-shell{
            min-height: 100vh;
            display:flex;
            flex-direction:column;
        }

        .auth-topbar{
            position: sticky;
            top: 0;
            z-index: 1035;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(17,17,17,.08);
        }

        .brand{
            text-decoration:none;
            color:#111;
            display:inline-flex;
            align-items:center;
            gap:.6rem;
        }
        .brand-logo{
            width:42px;
            height:42px;
            display:block;
        }
        .brand-text{
            font-weight:800;
            letter-spacing:.02em;
            color:#111;
        }

        .lang-pill{
            display:inline-flex;
            align-items:center;
            gap:.45rem;
            padding:.55rem .9rem;
            border-radius:999px;
            background: rgba(255,255,255,.65);
            border: 1px solid rgba(17,17,17,.15);
            color:#111;
            text-decoration:none;
            font-weight:600;
            font-size:.95rem;
        }
        .lang-pill:hover{ text-decoration:none; opacity:1; }

        .auth-main{
            flex:1;
            display:flex;
            align-items:center;
            padding: 2.5rem 0;
        }

        .auth-card{
            border: 1px solid rgba(17,17,17,.08);
            border-radius: 1.25rem;
            box-shadow: 0 18px 45px rgba(17,17,17,.10);
            overflow:hidden;
            background:#fff;
        }

        .auth-card__header{
            padding: 1.75rem 1.75rem 0;
        }
        .auth-title{
            font-weight:800;
            margin:0 0 .35rem;
            font-size: 2rem;
        }
        .auth-subtitle{
            color: var(--mfs-muted);
            margin:0;
        }

        .auth-card__body{
            padding: 1.75rem;
        }

        .form-label{
            font-weight:700;
            font-size:.95rem;
        }

        /* Inputs */
        .form-control{
            border-radius: .85rem;
            border-color: rgba(17,17,17,.14);
            padding: .85rem 1rem;
        }

        .form-select{
            border-radius: .85rem;
            border-color: rgba(17,17,17,.14);
            padding: .85rem 1rem;
            padding-inline-end: 3rem;
            background-position: right 1rem center;
        }
        [dir="rtl"] .form-select{
            background-position: left 1rem center;
        }

        .form-control:focus, .form-select:focus{
            border-color: rgba(244,202,92,.85);
            box-shadow: 0 0 0 .25rem rgba(244,202,92,.22);
        }

        .btn-primary-mfs{
            background: var(--mfs-yellow);
            border: 0;
            color:#111;
            border-radius: .95rem;
            padding: .95rem 1rem;
            font-weight:800;
            font-size: 1.02rem;
        }
        .btn-primary-mfs:hover,
        .btn-primary-mfs:focus,
        .btn-primary-mfs:active{
            background: var(--mfs-yellow);
            color:#111;
            box-shadow:none !important;
            transform:none !important;
        }

        .link-accent{
            color:#b98200;
            font-weight:700;
            text-decoration:none;
        }
        .link-accent:hover{ text-decoration:underline; }

        .side-visual{
            border-radius: 1.25rem;
            background: radial-gradient(1100px 420px at 15% 10%, rgba(244,202,92,.45), transparent 55%),
                        radial-gradient(900px 380px at 90% 40%, rgba(17,17,17,.10), transparent 50%),
                        rgba(255,255,255,.55);
            border: 1px solid rgba(17,17,17,.08);
            min-height: 520px;
            box-shadow: 0 18px 45px rgba(17,17,17,.08);
        }
        .side-visual__inner{
            padding: 2.5rem;
            height:100%;
            display:flex;
            flex-direction: column;
            align-items:center;
            justify-content:center;
            position: relative;
        }
        .side-logo{
            width: 120px;
            height: auto;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));
        }
        .side-welcome{
            font-weight: 900;
            font-size: 2.5rem;
            letter-spacing: -0.02em;
        }
        .side-visual__tag{
            position: absolute;
            bottom: 1.5rem;
            right: 1.5rem;
            display:inline-flex;
            align-items:center;
            gap:.5rem;
            padding:.55rem .95rem;
            border-radius:999px;
            background: rgba(17,17,17,.88);
            color:#fff;
            font-weight:700;
            font-size:.92rem;
        }
        [dir="rtl"] .side-visual__tag{
            right: auto;
            left: 1.5rem;
        }
            color: var(--mfs-muted);
            font-size: 1.1rem;
            line-height: 1.6;
            max-width: 400px;
        }

        .auth-footer{
            padding: 1.25rem 0;
            color: rgba(17,17,17,.55);
            font-size: .9rem;
        }
    </style>
</head>
<body>
@php
    $isAr = app()->getLocale() === 'ar';
    $targetLocale = $isAr ? 'en' : 'ar';
    $langLabel = $isAr ? __('ui.lang.toggle_en') : __('ui.lang.toggle_ar');
@endphp

<div class="auth-shell">
    <div class="auth-topbar py-3">
        <div class="container d-flex align-items-center justify-content-between">
            {{-- Brand --}}
            <a class="brand" href="{{ url('/') }}" aria-label="{{ config('app.name', 'MFS') }}">
                <img class="brand-logo" src="{{ asset('assets/logo.svg') }}" alt="{{ config('app.name', 'MFS') }} logo">
                <span class="brand-text">{{ config('app.name', 'MFS') }}</span>
            </a>
            <a class="lang-pill" href="{{ route('lang.switch', $targetLocale) }}">
                <i class="ti ti-world"></i>
                <span>{{ $langLabel }}</span>
            </a>
        </div>
    </div>

    <main class="auth-main">
        <div class="container">
            <div class="row g-4 align-items-stretch justify-content-center">
                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="side-visual h-100">
                        <div class="side-visual__inner">
                            <div class="text-center mb-5">
                                <img src="{{ asset('assets/logo.svg') }}" alt="Logo" class="side-logo mb-4">
                                <h2 class="side-welcome mb-3 text-dark">{{ config('app.name', 'MFS') }}</h2>
                                <p class="side-text mx-auto">{{ __('ui.hero.desc') }}</p>
                            </div>
                            
                            <span class="side-visual__tag">
                                <i class="ti ti-shield-check"></i>
                                <span>{{ __('ui.hero.badge') }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 order-1 order-lg-2">
                    <div class="auth-card">
                        <div class="auth-card__header">
                            @yield('header')
                        </div>
                        <div class="auth-card__body">
                            @yield('content')
                        </div>
                    </div>

                    <div class="text-center auth-footer">
                        © {{ date('Y') }} {{ config('app.name', 'MFS') }}.
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

