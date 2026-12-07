@extends('layouts.public')

@section('title', 'Materi '.$schoolClass->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-1 small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="rr-breadcrumb-link">Dashboard</a></li>
        <li class="breadcrumb-item active text-secondary" aria-current="page">{{ $schoolClass->name }}</li>
    </ol>
</nav>

<h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">
    Materi {{ $schoolClass->name }}
</h1>
<p class="mb-4" style="color:var(--rr-muted);font-size:1rem;">
    Pilih topik pembelajaran di bawah ini untuk memulai belajar secara gratis.
</p>

<div class="row g-3">
    @forelse($subjects as $subject)
        @php
            $nameLower = strtolower($subject->name);
            $iconName = match(true) {
                str_contains($nameLower, 'matrik') => 'ti-grid-dots',
                str_contains($nameLower, 'vektor') => 'ti-arrows-split-2',
                str_contains($nameLower, 'trigonometri') => 'ti-triangle',
                str_contains($nameLower, 'statistika') => 'ti-chart-bar',
                str_contains($nameLower, 'peluang') => 'ti-dice',
                str_contains($nameLower, 'fungsi') => 'ti-math-function',
                str_contains($nameLower, 'lingkaran') || str_contains($nameLower, 'geometri') => 'ti-circle-dotted',
                str_contains($nameLower, 'bilangan') => 'ti-numbers',
                str_contains($nameLower, 'persamaan') || str_contains($nameLower, 'spltv') => 'ti-variable',
                str_contains($nameLower, 'bunga') || str_contains($nameLower, 'anuitas') => 'ti-percentage',
                default => 'ti-math',
            };
        @endphp
        <div class="col-sm-6 col-lg-3">
            <article class="rr-card p-4 h-100 d-flex flex-column">
                <div class="mb-3">
                    <span class="rr-icon-box">
                        <i class="ti {{ $iconName }}"></i>
                    </span>
                </div>
                <h2 class="h4 fw-bold mb-2" style="color:var(--rr-ink)">{{ $subject->name }}</h2>
                <p class="small flex-fill mb-4" style="color:var(--rr-muted);line-height:1.6;">
                    {{ $subject->description }}
                </p>
                <a class="rr-btn text-center w-100" href="{{ route('subjects.show', $subject->slug) }}">
                    Buka Materi <i class="ti ti-arrow-right"></i>
                </a>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="rr-card p-4 text-center text-secondary">Belum ada materi untuk kelas ini.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    <a href="{{ route('home') }}" class="rr-back-link">
        <i class="ti ti-arrow-left"></i> Kembali ke Beranda
    </a>
</div>
@endsection
