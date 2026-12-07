<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — RuangRumus</title>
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
        body { background: var(--rr-page); color: var(--rr-ink); font-family: system-ui, -apple-system, sans-serif; }
        .rr-brand { color: var(--rr-primary); font-weight: 750; font-size: 1.25rem; display: flex; align-items: center; gap: 8px; text-decoration: none; }
        .rr-card { background: #fff; border-radius: 20px; border: 1px solid var(--rr-line); max-width: 440px; margin: 56px auto; padding: 36px; box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06); }
        .rr-btn { width: 100%; background: var(--rr-primary); color: #fff; border: 0; border-radius: 12px; padding: 12px; font-weight: 650; font-size: 15px; cursor: pointer; transition: all .18s ease; }
        .rr-btn:hover { background: var(--rr-primary-hover); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(118, 67, 228, 0.35); }
        .form-control:focus { border-color: var(--rr-primary); box-shadow: 0 0 0 .2rem rgba(118, 67, 228, 0.18); }
        .form-label { font-weight: 600; color: var(--rr-ink); font-size: 14px; }
        .rr-back-link { color: var(--rr-muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: color .18s ease; }
        .rr-back-link:hover { color: var(--rr-primary); }
    </style>
</head>
<body>
    @include('components.math-background')
    <header class="bg-white border-bottom">
        <div class="container-xl d-flex justify-content-between align-items-center" style="height:72px">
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
            <a class="rr-back-link" href="{{ route('home') }}">Kembali ke Beranda →</a>
        </div>
    </header>
    <main class="container-xl px-3">
        <form class="rr-card" method="POST" action="{{ route('login') }}">
            @csrf
            <h1 class="h2 text-center fw-bold mb-2" style="color:var(--rr-ink)">Login Admin</h1>
            <p class="text-secondary text-center small mb-4">
                Akses panel pengelolaan kurikulum matematika RuangRumus.<br>
                <span class="text-muted">Login hanya untuk admin</span>
            </p>
            
            <label class="form-label">Alamat Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" placeholder="admin@ruangrumus.test" required autofocus style="border-radius:10px;padding:10px 14px;">
            @error('email') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
            
            <label class="form-label">Kata Sandi</label>
            <input type="password" name="password" class="form-control mb-4" placeholder="••••••••" required style="border-radius:10px;padding:10px 14px;">
            @error('password') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
            
            <button class="rr-btn">Masuk ke Dashboard</button>
        </form>
    </main>
</body>
</html>
