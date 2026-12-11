@extends('layouts.admin')
@section('title', 'Detail Materi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">
            {{ $subject->name }}
        </h1>
        <div class="text-secondary">
            {{ $subject->schoolClass->name }}{{ filled($subject->description) ? ' · '.$subject->description : '' }}
        </div>
    </div>
    <a href="{{ route('admin.subjects.index') }}" class="rr-btn-line">
        <i class="ti ti-arrow-left"></i> Kembali ke Kelola Materi
    </a>
</div>

<div class="d-flex flex-column gap-4">
    @forelse($subject->quizzes as $quiz)
        <section class="rr-card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
                <div>
                    <div class="small text-secondary mb-1">Soal {{ $loop->iteration }}</div>
                    <h2 class="h3 fw-bold mb-0" style="color:var(--rr-ink)">{{ $quiz->title }}</h2>
                </div>
                <span class="rr-badge-purple">{{ $quiz->is_active ? 'Aktif' : 'Tidak aktif' }}</span>
            </div>

            @if($quiz->googleFormEmbedUrl())
                <iframe
                    src="{{ $quiz->googleFormEmbedUrl() }}"
                    title="Google Form: {{ $quiz->title }}"
                    class="w-100 border rounded"
                    height="760"
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                ></iframe>
                <a href="{{ $quiz->link }}" target="_blank" rel="noopener" class="rr-back-link d-inline-flex mt-3">
                    Buka Google Form di tab baru <i class="ti ti-external-link ms-1"></i>
                </a>
            @else
                <div class="alert alert-warning mb-3">
                    Tautan ini bukan tautan Google Forms yang bisa ditampilkan di halaman.
                </div>
                <a href="{{ $quiz->link }}" target="_blank" rel="noopener" class="rr-btn-line">
                    Buka tautan soal <i class="ti ti-external-link"></i>
                </a>
            @endif
        </section>
    @empty
        <div class="rr-card p-4 text-center text-secondary">
            Belum ada soal untuk materi ini.
        </div>
    @endforelse
</div>
@endsection
