@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<div class="text-center rr-hero pt-4 pb-3">
    <span class="rr-pill">MATEMATIKA SMA LEBIH SERU</span>
    <h1 class="mt-3 mb-3 fw-bold" style="font-size:clamp(1.85rem, 3.5vw, 2.75rem);color:var(--rr-ink);line-height:1.2;">
        Belajar Matematika Jadi<br>Lebih Mudah
    </h1>
    <p class="mx-auto mb-5" style="max-width:580px;color:var(--rr-muted);font-size:1.05rem;line-height:1.6;">
        Temukan konsep dasar, rumus praktis, dan materi pelajaran matematika terstruktur khusus untuk siswa Kelas X dan Kelas XI.
    </p>
</div>

<div class="row g-4 justify-content-center">
    @foreach($classes as $class)
        @php
            $isXi = str_contains($class->name, 'XI') && !str_contains($class->name, 'XII');
            $label = $isXi ? 'XI' : (str_contains($class->name, 'XII') ? 'XII' : 'X');
        @endphp
        <div class="col-md-6 col-lg-5">
            <article class="rr-card rr-home-class-card p-4 p-lg-5 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="rr-icon-box">
                        <i class="ti ti-book"></i>
                    </span>
                    <span style="font-size:1.25rem;font-weight:800;color:var(--rr-primary);background:var(--rr-soft);padding:4px 14px;border-radius:999px;line-height:1.2;">
                        {{ $label }}
                    </span>
                </div>
                <h2 class="h3 fw-bold mb-2" style="color:var(--rr-ink)">Materi {{ $class->name }}</h2>
                <p class="mb-4" style="color:var(--rr-muted);flex:1;font-size:0.95rem;line-height:1.6;">{{ $class->description }}</p>
                <a class="rr-btn align-self-start" href="{{ route('classes.show', $class->slug) }}">
                    Buka Materi <i class="ti ti-arrow-right"></i>
                </a>
            </article>
        </div>
    @endforeach
</div>
@endsection
