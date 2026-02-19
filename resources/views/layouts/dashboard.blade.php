<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('ui.dashboard.nav.dashboard') }} - {{ config('app.name', 'MFS') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-yellow: #F4CA5C;
            --bg-light: #FDFDFC;
            --sidebar-bg: #FFFFFF;
            --text-main: #1b1b18;
            --text-muted: #888;
            --search-bg: #f4f4f4;
        }

        body {
            font-family: 'Inter', 'Tajawal', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            display: flex;
            min-height: 100vh;
            color: var(--text-main);
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .sidebar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-yellow);
            line-height: 1;
        }

        .sidebar-brand span {
            display: block;
            font-size: 0.8rem;
            color: var(--primary-yellow);
            margin-top: 2px;
        }

        .search-box {
            padding: 0 24px 16px;
        }

        .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-container i {
            position: absolute;
            left: 12px;
            color: #999;
            font-size: 1.1rem;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px;
            padding-left: 40px;
            background: var(--search-bg);
            border: none;
            border-radius: 24px; /* Pill shape */
            font-size: 0.95rem;
            outline: none;
            color: #333;
            font-family: 'Inter', 'Tajawal', sans-serif;
        }

        .search-input::placeholder {
            color: #999;
        }

        .nav-section {
            padding: 0 16px;
            margin-bottom: 32px; /* Increased spacing between sections */
        }

        .nav-section-title {
            font-size: 0.7rem;
            color: #999;
            margin-bottom: 16px;
            margin-top: 24px;
            padding-left: 12px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 700;
            font-family: 'Inter', 'Tajawal', sans-serif;
        }

        .nav-item i {
            font-size: 1.25rem;
            color: #1b1b18;
            stroke-width: 2.5; /* This makes the icons look bold */
            transition: color 0.2s;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 10px 12px;
            color: #000;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s;
            font-size: 0.95rem;
            font-weight: 500; /* Medium weight for text */
            font-family: 'Inter', 'Tajawal', sans-serif;
            margin-bottom: 8px;
        }

        .nav-item:hover {
            background: rgba(0, 0, 0, 0.03);
        }

        .nav-item.active {
            background: transparent;
            color: var(--text-main);
            font-weight: 600;
        }
        
        .nav-item.active i {
            color: var(--text-main);
        }

        .icon-box-yellow {
            width: 32px;
            height: 32px;
            background: var(--primary-yellow);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.9;
        }

        .icon-box-yellow i {
            color: #fff !important;
            font-size: 1.2rem !important;
            stroke-width: 3 !important;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 24px 100px;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 24px;
            margin-bottom: 60px;
            padding: 16px 100px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            margin-left: -100px; /* Stretch to left edge */
            margin-right: -100px; /* Stretch to right edge */
            margin-top: -24px; /* Align with top edge */
            background: #fff;
        }

        .lang-switcher {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f4f4f4;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            color: #1b1b18;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            background: var(--primary-yellow);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #fff;
            box-shadow: 0 2px 10px rgba(244, 202, 92, 0.2);
        }

        .user-info {
            text-align: left;
        }

        .user-name {
            font-family: 'Inter', 'Tajawal', sans-serif;
            font-weight: 600; /* Semi-Bold */
            font-size: 0.9rem;
            color: #1b1b18;
            display: block;
            line-height: 1.2;
        }

        .user-subtext {
            font-family: 'Inter', 'Tajawal', sans-serif;
            font-weight: 500; /* Medium */
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Dashboard Welcome Context */
        .welcome-card {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            background: transparent;
            padding: 0;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
            gap: 60px;
        }

        .welcome-text {
            flex: 1;
        }

        .welcome-title {
            font-size: 2.4rem;
            font-weight: 800; /* Extra Bold */
            line-height: 1.1;
            margin-bottom: 12px;
            color: #000;
            letter-spacing: -0.03em;
            font-family: 'Inter', 'Tajawal', sans-serif;
        }

        .welcome-subtitle {
            font-size: 2.1rem;
            font-weight: 800; /* Extra Bold */
            margin-bottom: 40px;
            color: #000;
            letter-spacing: -0.03em;
            font-family: 'Inter', 'Tajawal', sans-serif;
        }

        .welcome-description {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #777; /* Lighter gray */
            margin-bottom: 40px;
            max-width: 650px;
            font-weight: 500;
            font-family: 'Inter', 'Tajawal', sans-serif;
        }

        .get-started-btn {
            display: inline-block;
            background: var(--primary-yellow);
            color: #000;
            padding: 16px 48px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .get-started-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .welcome-image-box {
            width: 380px;
            height: 420px;
            background: #D9D9D9;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-shrink: 0;
            border-radius: 4px;
        }

        .welcome-image-box::before,
        .welcome-image-box::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 1px;
            background: #ccc;
        }

        .welcome-image-box::before { transform: rotate(48deg); }
        .welcome-image-box::after { transform: rotate(-48deg); }

        @media (max-width: 1024px) {
            .welcome-card { flex-direction: column; align-items: center; text-align: center; }
            .welcome-description { margin-left: auto; margin-right: auto; }
            .welcome-image-box { width: 100%; height: 300px; }
            .welcome-title { font-size: 2.5rem; }
            .welcome-subtitle { font-size: 2.2rem; }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; margin-right: 0; padding: 20px; }
            .top-bar { margin-bottom: 30px; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header" style="display: flex; align-items: center; gap: 12px; padding: 32px 24px;">
            <img src="{{ asset('assets/logo.svg') }}" alt="MFS" class="sidebar-logo">
            <div class="sidebar-brand">
                MFS
                <span>M5AZN</span>
            </div>
        </div>

        <div class="search-box">
            <div class="search-container">
                <i class="ti ti-search"></i>
                <input type="text" class="search-input" placeholder="{{ __('ui.dashboard.search_placeholder') }}">
            </div>
        </div>

        <div style="overflow-y: auto; flex: 1;">
            <nav class="nav-section">
                <div class="nav-section-title">{{ __('ui.dashboard.sections.general') }}</div>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="ti ti-layout-grid"></i>
                    {{ __('ui.dashboard.nav.dashboard') }}
                </a>
            </nav>

            <nav class="nav-section">
                <div class="nav-section-title">{{ __('ui.dashboard.sections.accounting') }}</div>
                <a href="{{ route('sales.dashboard') }}" class="nav-item {{ request()->routeIs('sales.dashboard') ? 'active' : '' }}">
                    <i class="ti ti-chart-pie"></i>
                    {{ __('ui.dashboard.nav.sales') }}
                </a>
                <a href="{{ route('purchase.dashboard') }}" class="nav-item {{ request()->routeIs('purchase.dashboard') ? 'active' : '' }}">
                    <i class="ti ti-box"></i>
                    {{ __('ui.dashboard.nav.purchase') }}
                </a>
                <a href="#" class="nav-item">
                    <i class="ti ti-building-store"></i>
                    {{ __('ui.dashboard.nav.products') }}
                </a>
                <a href="#" class="nav-item">
                    <i class="ti ti-calculator"></i>
                    {{ __('ui.dashboard.nav.accounting') }}
                </a>
                <a href="#" class="nav-item">
                    <i class="ti ti-file-text"></i>
                    {{ __('ui.dashboard.nav.reports') }}
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <a href="#" class="nav-item">
                <div class="icon-box-yellow">
                    <i class="ti ti-help"></i>
                </div>
                {{ __('ui.dashboard.footer.help') }}
            </a>
            <a href="#" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="ti ti-settings"></i>
                {{ __('ui.dashboard.footer.settings') }}
            </a>
        </div>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            {{-- Language switcher removed as per user request --}}

            <div class="user-profile">
                <div class="user-avatar">
                   <i class="ti ti-user" style="font-size: 1.5rem;"></i>
                </div>
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-subtext">M5azn</span>
                </div>
                <i class="ti ti-chevron-down" style="color: var(--primary-yellow); font-size: 1.2rem;"></i>
            </div>
        </div>

        <div class="content-body">
            @yield('content')
        </div>
    </main>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</body>
</html>
