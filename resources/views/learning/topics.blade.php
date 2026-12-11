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
                @if(auth()->user()->role === 'student')
                    <button
                        class="rr-btn w-100 text-center btn-open-student-data"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#student-data-modal"
                        data-material-url="{{ route('slides.show', [$subtopic->slug, 'hal' => $loop->iteration]) }}"
                        data-material-title="{{ $slide->title }}"
                    >
                        Buka Materi <i class="ti ti-arrow-right"></i>
                    </button>
                @else
                    <a class="rr-btn w-100 text-center" href="{{ route('slides.show', [$subtopic->slug, 'hal' => $loop->iteration]) }}">
                        Buka Materi <i class="ti ti-arrow-right"></i>
                    </a>
                @endif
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

@if($slides->isNotEmpty() && auth()->user()->role === 'student')
    <div class="modal fade" id="student-data-modal" tabindex="-1" aria-labelledby="student-data-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <div class="rr-pill mb-2">Konfirmasi sebelum belajar</div>
                        <h2 class="modal-title h3 fw-bold" id="student-data-modal-title" style="color:var(--rr-ink)">
                            Data Siswa
                        </h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary mb-3">Pastikan data akun dan materi yang akan dibuka sudah benar.</p>
                    <dl class="row mb-0">
                        <dt class="col-4 text-secondary">Nama</dt>
                        <dd class="col-8 fw-semibold">{{ auth()->user()->name }}</dd>
                        <dt class="col-4 text-secondary">Email</dt>
                        <dd class="col-8 fw-semibold text-break">{{ auth()->user()->email }}</dd>
                        <dt class="col-4 text-secondary">Kelas</dt>
                        <dd class="col-8 fw-semibold" id="student-data-class">{{ auth()->user()->schoolClass?->name ?? 'Belum ditetapkan' }}</dd>
                        <dt class="col-4 text-secondary">Materi</dt>
                        <dd class="col-8 fw-semibold" id="student-data-material-title"></dd>
                    </dl>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="rr-btn-line" data-bs-dismiss="modal">Batal</button>
                    <a href="#" class="rr-btn" id="student-data-start-link">
                        Mulai Belajar <i class="ti ti-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="mt-4">
    <a href="{{ route('subjects.show', $subtopic->subject->slug) }}" class="rr-back-link">
        <i class="ti ti-arrow-left"></i> Kembali ke Daftar Materi
    </a>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('student-data-modal')?.addEventListener('show.bs.modal', function (event) {
    const trigger = event.relatedTarget;

    document.getElementById('student-data-material-title').textContent = trigger.dataset.materialTitle;
    document.getElementById('student-data-start-link').href = trigger.dataset.materialUrl;
});
</script>
@endpush
