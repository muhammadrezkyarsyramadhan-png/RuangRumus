@extends('layouts.public')

@section('title', $subtopic->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-1 small">
        <li class="breadcrumb-item">
            <a href="{{ route('classes.show', $subtopic->subject->schoolClass->slug) }}" class="rr-breadcrumb-link">
                {{ $subtopic->subject->schoolClass->name }}
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('subjects.show', $subtopic->subject->slug) }}" class="rr-breadcrumb-link">
                Daftar Materi
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('subjects.show', $subtopic->subject->slug) }}" class="rr-breadcrumb-link">
                {{ $subtopic->subject->name }}
            </a>
        </li>
        <li class="breadcrumb-item active text-secondary" aria-current="page">
            {{ $subtopic->name }}
        </li>
    </ol>
</nav>

<h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">
    {{ $subtopic->name }}
</h1>
<p class="mb-4" style="color:var(--rr-muted);font-size:1rem;">
    Pilih bagian pembahasan di bawah ini untuk memulai mempelajari konsep dasar {{ strtolower($subtopic->name) }} secara terstruktur.
</p>

<div class="row g-3">
    @forelse($slides as $slide)
        <div class="col-md-6">
            <article class="rr-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="rr-num">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="rr-pill">Materi Aktif</span>
                </div>
                <h2 class="h4 fw-bold mb-2" style="color:var(--rr-ink)">{{ $slide->title }}</h2>
                <p class="small flex-fill mb-4" style="color:var(--rr-muted);line-height:1.6;">
                    {{ \Illuminate\Support\Str::limit(strip_tags($slide->content), 120) }}
                </p>
                <a class="rr-btn w-100 text-center" href="{{ route('slides.show', [$subtopic->slug, 'hal' => $loop->iteration]) }}">
                    Buka Materi <i class="ti ti-arrow-right"></i>
                </a>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="rr-card p-4 text-center text-secondary">
                Belum ada bagian materi untuk submateri ini.
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    <a href="{{ route('subjects.show', $subtopic->subject->slug) }}" class="rr-back-link">
        <i class="ti ti-arrow-left"></i> Kembali ke Daftar Materi
    </a>
</div>
@endsection
