<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $isRegister ? 'Register' : 'Login' }} — RuangRumus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/math-background.css') }}">
    <style>
        :root {
            --rr-ink: #111827;
            --rr-primary: #7643E4;
            --rr-primary-hover: #6330D0;
            --rr-soft: #F4F0FD;
            --rr-page: #F8F9FB;
            --rr-line: #EEF0F4;
            --rr-muted: #64748B;
        }
        body { min-height: 100vh; background: #fff; color: var(--rr-ink); font-family: system-ui, -apple-system, sans-serif; }
        .rr-auth-page .rr-math-symbol { opacity: calc(var(--opacity) * 2.5); }
        .rr-auth-navbar { min-height: 72px; display: flex; align-items: center; padding: 12px clamp(24px, 5vw, 72px); background: #fff; border-bottom: 1px solid var(--rr-line); }
        .rr-auth-shell { min-height: calc(100vh - 72px); display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); }
        .rr-auth-intro { display: flex; flex-direction: column; justify-content: center; padding: clamp(28px, 5vw, 72px); background: rgba(244, 240, 253, .82); }
        .rr-auth-intro-content { width: 100%; max-width: 480px; margin: auto; }
        .rr-brand { color: var(--rr-primary); font-weight: 750; font-size: 1.25rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .rr-auth-image { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border: 1px solid rgba(118, 67, 228, .14); border-radius: 24px; box-shadow: 0 18px 42px rgba(15, 23, 42, .12); }
        .rr-auth-about { margin-top: 28px; }
        .rr-auth-about h2 { color: var(--rr-ink); font-size: clamp(1.5rem, 2.6vw, 2rem); font-weight: 750; margin-bottom: 10px; }
        .rr-auth-about p { color: var(--rr-muted); font-size: 1rem; line-height: 1.7; margin: 0; }
        .rr-auth-form-side { display: flex; align-items: center; justify-content: center; padding: clamp(28px, 5vw, 72px); }
        .rr-card { width: 100%; max-width: 640px; background: #fff; border-radius: 20px; border: 1px solid var(--rr-line); margin: 0; padding: clamp(40px, 4.5vw, 60px); box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06); }
        .rr-card h1 { font-size: clamp(2rem, 2.4vw, 2.5rem); }
        .rr-card .form-control { min-height: 58px; }
        .rr-btn { width: 100%; background: var(--rr-primary); color: #fff; border: 0; border-radius: 12px; padding: 15px; font-weight: 650; font-size: 16px; cursor: pointer; transition: all .18s ease; }
        .rr-btn:hover { background: var(--rr-primary-hover); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(118, 67, 228, 0.35); }
        .form-control:focus { border-color: var(--rr-primary); box-shadow: 0 0 0 .2rem rgba(118, 67, 228, 0.18); }
        .form-label { font-weight: 600; color: var(--rr-ink); font-size: 14px; }
        @media (max-width: 767.98px) {
            .rr-auth-navbar { min-height: 64px; }
            .rr-auth-shell { min-height: calc(100vh - 64px); grid-template-columns: 1fr; }
            .rr-auth-intro { padding: 28px 24px; }
            .rr-auth-intro-content { max-width: 520px; }
            .rr-auth-image { aspect-ratio: 16 / 9; max-height: 260px; }
            .rr-auth-about { margin-top: 20px; }
            .rr-auth-form-side { padding: 32px 24px; }
            .rr-card { padding: 28px 24px; }
        }
    </style>
</head>
<body class="rr-auth-page">
    @include('components.math-background')
    <header class="rr-auth-navbar">
        <a class="rr-brand" href="{{ route('home') }}">
            <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0">
                <rect width="32" height="32" rx="8" fill="#7643E4"/>
                <path d="M10 10H8V22H10" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                <path d="M22 10H24V22H22" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                <circle cx="13.5" cy="16" r="1.6" fill="white"/>
                <circle cx="18.5" cy="16" r="1.6" fill="white"/>
            </svg>
            <span>RuangRumus</span>
        </a>
    </header>
    <main class="rr-auth-shell">
        <section class="rr-auth-intro">
            <div class="rr-auth-intro-content">
                <img class="rr-auth-image" src="{{ asset('images/login-math.png') }}" alt="Siswa belajar matematika dengan rumus-rumus di buku">
                <div class="rr-auth-about">
                    <h2>Belajar Matematika Lebih Mudah</h2>
                    <p>RuangRumus membantu kamu memahami matematika SMA lewat materi kelas X dan XI yang tersusun bertahap. Pelajari konsep dasar, rumus penting, dan contoh penerapannya dengan nyaman sesuai kecepatan belajarmu.</p>
                </div>
            </div>
        </section>
        <section class="rr-auth-form-side">
            <form class="rr-card" method="POST" action="{{ $isRegister ? route('register.store') : route('login') }}">
            @csrf
            <h1 class="h2 text-center fw-bold mb-2" style="color:var(--rr-ink)">
                {{ $isRegister ? 'Buat Akun' : 'Masuk ke RuangRumus' }}
            </h1>
            <p class="text-secondary text-center small mb-4">
                {{ $isRegister ? 'Daftar untuk mulai belajar di RuangRumus.' : 'Murid, guru, dan admin masuk menggunakan akun masing-masing.' }}
            </p>

            @if($isRegister)
                <label class="form-label" for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control mb-3" placeholder="Nama lengkap" required autofocus autocomplete="name" style="border-radius:10px;padding:10px 14px;">
                @error('name') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
            @endif

            <label class="form-label" for="email">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" placeholder="nama@email.com" required @if(!$isRegister) autofocus @endif autocomplete="email" style="border-radius:10px;padding:10px 14px;">
            @error('email') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

            <label class="form-label" for="password">Kata Sandi</label>
            <input id="password" type="password" name="password" class="form-control {{ $isRegister ? 'mb-3' : 'mb-4' }}" placeholder="Minimal 8 karakter" required autocomplete="{{ $isRegister ? 'new-password' : 'current-password' }}" style="border-radius:10px;padding:10px 14px;">
            @error('password') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
            @if($isRegister)
                <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control mb-4" placeholder="Ulangi kata sandi" required autocomplete="new-password" style="border-radius:10px;padding:10px 14px;">
            @endif

            <button class="rr-btn">{{ $isRegister ? 'Daftar' : 'Masuk' }}</button>
            <p class="text-center small text-secondary mt-4 mb-0">
                @if($isRegister)
                    Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold" style="color:var(--rr-primary)">Login</a>
                @else
                    Belum ada akun? <a href="{{ route('register') }}" class="fw-semibold" style="color:var(--rr-primary)">Register</a>
                @endif
            </p>
            </form>
        </section>
    </main>
</body>
</html>
