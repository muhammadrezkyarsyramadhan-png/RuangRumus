@extends('layouts.public')

@section('title', 'Tentang')

@section('content')
<div class="mb-4">
    <span class="rr-pill mb-2">RUANGRUMUS</span>
    <h1 class="fw-bold mb-2 mt-2" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">Tentang Platform</h1>
    <p style="color:var(--rr-muted);max-width:720px;font-size:1.05rem;line-height:1.6;">
        RuangRumus adalah website pembelajaran matematika untuk siswa SMA kelas X dan XI.
        Materi disusun secara bertahap mulai dari konsep dasar, rumus, contoh soal, hingga latihan terstruktur.
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="rr-card p-4 h-100">
            <div class="rr-icon-box mb-3">
                <i class="ti ti-school"></i>
            </div>
            <h2 class="h4 fw-bold mb-2" style="color:var(--rr-ink)">Untuk Siswa</h2>
            <p class="mb-0 small" style="color:var(--rr-muted);line-height:1.6;">
                Pilih kelas, buka topik materi, pelajari slide demi slide secara runtut,
                dan uji pemahaman dengan latihan soal interaktif.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="rr-card p-4 h-100">
            <div class="rr-icon-box mb-3">
                <i class="ti ti-user-check"></i>
            </div>
            <h2 class="h4 fw-bold mb-2" style="color:var(--rr-ink)">Untuk Guru & Admin</h2>
            <p class="mb-0 small" style="color:var(--rr-muted);line-height:1.6;">
                Kelola kurikulum, kelas, materi, submateri, visualisasi rumus, dan link latihan soal
                dengan mudah melalui panel administrasi.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="rr-card p-4 h-100">
            <div class="rr-icon-box mb-3">
                <i class="ti ti-math"></i>
            </div>
            <h2 class="h4 fw-bold mb-2" style="color:var(--rr-ink)">Fokus Materi</h2>
            <p class="mb-0 small" style="color:var(--rr-muted);line-height:1.6;">
                Kurikulum Matematika SMA: Matriks, Bilangan, Statistika, SPLTV, Trigonometri,
                Peluang, Fungsi, dan Geometri Terstruktur.
            </p>
        </div>
    </div>
</div>

<div class="rr-card p-4 mb-4">
    <h2 class="h4 fw-bold mb-3" style="color:var(--rr-ink)">Cara Belajar di RuangRumus</h2>
    <ol class="mb-0" style="color:var(--rr-ink);padding-left:1.2rem;line-height:1.8;">
        <li class="mb-2">Buka beranda, pilih <strong>Kelas X</strong> atau <strong>Kelas XI</strong>.</li>
        <li class="mb-2">Pilih materi utama yang ingin dipelajari (misal: Matriks).</li>
        <li class="mb-2">Buka submateri, lalu baca setiap slide penjelasan dan rumus secara bertahap.</li>
        <li class="mb-0">Klik tombol <strong>Kerjakan Soal</strong> untuk menguji pemahaman konsep.</li>
    </ol>
</div>

<div class="rr-card p-4 mb-4">
    <h2 class="h4 fw-bold mb-2" style="color:var(--rr-ink)">Tentang Pengembang</h2>
    <p class="mb-1" style="color:var(--rr-ink)">
        Platform ini dikembangkan dengan identitas brand <strong>RuangRumus</strong> oleh <strong>RzkyRsy</strong>.
    </p>
    <p class="mb-0 small" style="color:var(--rr-muted)">© 2026 RuangRumus · RzkyRsy. Semua hak dilindungi.</p>
</div>

<div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('home') }}" class="rr-btn">Kembali ke Beranda</a>
    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="rr-btn-line">Panel Admin</a>
        @endif
    @endauth
</div>
@endsection
