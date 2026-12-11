<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RuangRumus') — RuangRumus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/math-background.css') }}">
    <style>
        :root {
            --rr-ink: #111827;
            --rr-primary: #714ADB;
            --rr-primary-hover: #5F38C7;
            --rr-primary-active: #502CB2;
            --rr-soft: #F4F0FD;
            --rr-page: #F8F9FB;
            --rr-line: #EEF0F4;
            --rr-border-soft: #D8C6FA;
            --rr-muted: #64748B;
            --rr-danger: #D04A45;
            --rr-danger-hover: #B93B36;
        }
        body { min-height: 100vh; color: var(--rr-ink); background: var(--rr-page) !important; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        body > .page-body { flex: 1 0 auto; }
        .rr-card { background: #fff; border: 1px solid var(--rr-line); border-radius: 18px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04); transition: transform .18s ease, box-shadow .18s ease; }
        .rr-card:hover { box-shadow: 0 12px 30px rgba(113, 74, 219, 0.08); }
        .rr-home-class-card { min-height: 260px; }
        .rr-btn { background: #714ADB !important; color: #fff !important; border: 0 !important; border-radius: 12px !important; padding: 10px 20px !important; text-decoration: none !important; font-size: 14px !important; font-weight: 600 !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; transition: all .18s ease !important; cursor: pointer !important; box-shadow: 0 2px 6px rgba(113, 74, 219, 0.25) !important; }
        .rr-btn:hover { background: #5F38C7 !important; color: #fff !important; transform: translateY(-1px) !important; box-shadow: 0 6px 18px rgba(113, 74, 219, 0.38) !important; }
        .rr-btn-line { background: #714ADB !important; color: #fff !important; border: 0 !important; border-radius: 12px !important; padding: 10px 20px !important; text-decoration: none !important; font-size: 14px !important; font-weight: 600 !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; transition: all .18s ease !important; cursor: pointer !important; box-shadow: 0 2px 6px rgba(113, 74, 219, 0.25) !important; }
        .rr-btn-line:hover { background: #5F38C7 !important; color: #fff !important; transform: translateY(-1px) !important; box-shadow: 0 6px 18px rgba(113, 74, 219, 0.38) !important; }
        .rr-num { width: 38px; height: 38px; border-radius: 50%; background: var(--rr-primary); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .rr-pill { display: inline-block; padding: 5px 14px; border-radius: 999px; background: var(--rr-soft); color: var(--rr-primary); font-size: 12px; font-weight: 700; letter-spacing: .02em; }
        .navbar { background: #fff !important; border-bottom: 1px solid var(--rr-line) !important; }
        .navbar-brand { color: var(--rr-primary) !important; font-weight: 750; font-size: 1.25rem; display: flex; align-items: center; gap: 8px; }
        .nav-link { color: #475569 !important; font-weight: 500; transition: color .18s ease; }
        .nav-link.active, .nav-link:hover { color: var(--rr-primary) !important; font-weight: 600; }
        .rr-material-image { display: block; max-width: min(100%, 900px); max-height: 72vh; width: auto; height: auto; margin: 0 auto; object-fit: contain; border-radius: 12px; }
        .rr-material-figure { margin: 1.5rem 0 0; padding: clamp(12px, 2vw, 22px); background: var(--rr-soft); border: 1px solid var(--rr-border-soft); border-radius: 18px; }
        .rr-material-figure a { display: block; cursor: zoom-in; }
        .rr-material-caption { margin: .85rem 0 0; color: var(--rr-muted); text-align: center; font-size: .95rem; }
        .rr-breadcrumb-link, .rr-back-link { color: var(--rr-primary) !important; text-decoration: none; font-weight: 600; }
        .rr-breadcrumb-link:hover, .rr-back-link:hover { color: var(--rr-primary-hover) !important; text-decoration: underline; }
        .rr-learning-title { color: #111827; font-size: clamp(1.5rem, 3vw, 2rem); }
        .rr-learning-content { color: var(--rr-ink); font-size: 1.02rem; line-height: 1.65; white-space: pre-line; word-break: break-word; }
        .rr-learning-steps { background: #fff; border: 1px solid var(--rr-line); border-radius: 14px; }
        .rr-learning-note { color: #664d03; background: #fff3cd; border: 1px solid #ffecb5; border-radius: 14px; }
        .rr-slide-pill-active { background: var(--rr-primary) !important; color: #fff !important; border-color: var(--rr-primary) !important; }
        .rr-icon-box { width: 44px; height: 44px; border-radius: 12px; background: var(--rr-soft); color: var(--rr-primary); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    </style>
</head>
<body class="d-flex flex-column">
@include('components.math-background')
<header class="navbar navbar-expand-md">
    <div class="container-xl">
        <a class="navbar-brand" href="{{ route('home') }}">
            <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0">
                <rect width="32" height="32" rx="8" fill="#7643E4"/>
                <path d="M10 10H8V22H10" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                <path d="M22 10H24V22H22" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                <circle cx="13.5" cy="16" r="1.6" fill="white"/>
                <circle cx="18.5" cy="16" r="1.6" fill="white"/>
            </svg>
            <span>RuangRumus</span>
        </a>
        <div class="navbar-nav ms-auto flex-row gap-3 align-items-center">
            @auth
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
            @endauth
            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-link nav-link p-0">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</header>

<main class="page-body">
    <div class="container-xl py-4">
        @yield('content')
    </div>
</main>

<footer class="text-center text-secondary py-3 border-top bg-white small">
    © 2026 RuangRumus · RzkyRsy. Hak cipta dilindungi.
</footer>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/js/tabler.min.js"></script>
@stack('scripts')
</body>
</html>
