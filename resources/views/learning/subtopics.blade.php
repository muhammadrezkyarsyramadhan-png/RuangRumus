@extends('layouts.public')

@section('title', $subject->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-1 small">
        <li class="breadcrumb-item">
            <a href="{{ route('classes.show', $subject->schoolClass->slug) }}" class="rr-breadcrumb-link">
                {{ $subject->schoolClass->name }}
            </a>
        </li>
        <li class="breadcrumb-item active text-secondary" aria-current="page">Daftar Materi</li>
    </ol>
</nav>

<h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">
    {{ $subject->name }}
</h1>

<p class="mb-4" style="color:var(--rr-muted);font-size:1rem;">
    {{ $subject->description ?: 'Daftar ' . $subtopics->count() . ' submateri pembelajaran konsep dasar ' . strtolower($subject->name) . ' hingga penerapannya.' }}
</p>

<div class="d-flex flex-column gap-3 mb-4">
    @forelse($subtopics as $subtopic)
        <div class="rr-card p-3 p-md-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="rr-num">
                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                </span>
                <div>
                    <h2 class="h4 fw-bold mb-1" style="color:var(--rr-ink)">{{ $subtopic->name }}</h2>
                    <div class="small" style="color:var(--rr-muted);line-height:1.5;">
                        {{ $subtopic->description }}
                    </div>
                </div>
            </div>
            <a href="{{ route('subtopics.show', $subtopic->slug) }}" class="rr-btn">
                Buka Submateri <i class="ti ti-arrow-right"></i>
            </a>
        </div>
    @empty
        <div class="rr-card p-4 text-center text-secondary">
            Belum ada submateri untuk materi ini.
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-3">
    <a href="{{ route('classes.show', $subject->schoolClass->slug) }}" class="rr-back-link">
        <i class="ti ti-arrow-left"></i> Kembali ke Daftar Materi
    </a>

    @php
        $quiz = $subject->relationLoaded('quizzes')
            ? $subject->quizzes->where('is_active', true)->sortBy('sort_order')->first()
            : $subject->quizzes()->where('is_active', true)->orderBy('sort_order')->first();
        $quizLink = $quiz?->link ?? $subject->quiz_url;
    @endphp

    @if(filled($quizLink))
        <a href="{{ $quizLink }}" target="_blank" rel="noopener" class="rr-btn">
            Kerjakan Soal <i class="ti ti-arrow-right"></i>
        </a>
    @endif
</div>
@endsection
