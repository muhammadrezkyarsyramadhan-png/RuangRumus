@extends('layouts.public')

@section('title', $slide->title . ' — ' . $subtopic->name)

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
                {{ $subtopic->subject->name }}
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('subtopics.show', $subtopic->slug) }}" class="rr-breadcrumb-link">
                {{ $subtopic->name }}
            </a>
        </li>
        <li class="breadcrumb-item active text-secondary" aria-current="page">
            Slide {{ $hal }}
        </li>
    </ol>
</nav>

{{-- Header: Judul Submateri & Navigasi Slide --}}
<div class="d-flex justify-content-between align-items-center gap-3 mb-3 flex-wrap">
    <div>
        <h1 class="fw-bold mb-1 rr-learning-title" style="color:var(--rr-ink)">{{ $subtopic->name }}</h1>
        <div class="text-secondary small">
            Slide {{ $hal }} dari {{ $total }} — <strong>{{ $slide->title }}</strong>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if(!empty($prevUrl))
            <a href="{{ $prevUrl }}" class="rr-btn-line" title="Tekan panah kiri ← di keyboard">
                <i class="ti ti-arrow-left"></i> Kembali
            </a>
        @endif

        @if(!empty($nextUrl))
            <a href="{{ $nextUrl }}" class="rr-btn" title="Tekan panah kanan → di keyboard">
                Lanjut <i class="ti ti-arrow-right"></i>
            </a>
        @elseif(!empty($nextSubtopicUrl))
            <a href="{{ $nextSubtopicUrl }}" class="rr-btn" title="Lanjut ke submateri berikutnya">
                Submateri Berikutnya <i class="ti ti-arrow-right"></i>
            </a>
        @elseif(!empty($doneUrl))
            <a href="{{ $doneUrl }}" class="rr-btn">
                Selesai Submateri ✓
            </a>
        @endif
    </div>
</div>

{{-- Slide Step Indicator (Pills Cepat Pindah Antar Slide) --}}
@if($total > 1)
<div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
    @foreach($slides as $index => $item)
        @php $num = $index + 1; @endphp
        <a href="{{ route('slides.show', [$subtopic->slug, 'hal' => $num]) }}"
           class="badge px-3 py-2 text-decoration-none rounded-pill {{ $num === $hal ? 'rr-slide-pill-active' : 'bg-white text-secondary border' }}"
           style="font-size:12px;font-weight:600;">
            Slide {{ $num }}: {{ \Illuminate\Support\Str::limit($item->title, 24) }}
        </a>
    @endforeach
</div>
@endif

{{-- Kartu Konten Slide Pembelajaran --}}
<div class="rr-card p-4 p-md-5 mb-4">
    <div class="mb-3">
        <span class="rr-pill">{{ ucfirst(str_replace('-', ' ', $slide->type ?: 'Materi')) }}</span>
    </div>

    <h2 class="h3 fw-bold mb-3" style="color:var(--rr-ink)">{{ $slide->title }}</h2>

    @php
        $formattedContent = preg_replace("/\r\n|\r/", "\n", trim($slide->content));
        $formattedContent = preg_replace("/\n{3,}/", "\n\n", $formattedContent);
    @endphp
    <div class="rr-learning-content">{{ $formattedContent }}</div>

    @if($formulaImageUrl)
        <figure class="rr-material-figure">
            <a href="{{ $formulaImageUrl }}" target="_blank" rel="noopener" aria-label="Perbesar gambar rumus">
                <img class="rr-material-image"
                     src="{{ $formulaImageUrl }}"
                     alt="{{ $slide->formula_image_caption ?: 'Gambar rumus untuk '.$slide->title }}"
                     onerror="this.closest('figure').remove()">
            </a>
            @if(filled($slide->formula_image_caption))
                <figcaption class="rr-material-caption">{{ $slide->formula_image_caption }}</figcaption>
            @endif
        </figure>
    @endif

    @if($illustrationImageUrl)
        <figure class="rr-material-figure">
            <a href="{{ $illustrationImageUrl }}" target="_blank" rel="noopener" aria-label="Perbesar gambar ilustrasi">
                <img class="rr-material-image"
                     src="{{ $illustrationImageUrl }}"
                     alt="{{ $slide->illustration_image_caption ?: 'Gambar ilustrasi untuk '.$slide->title }}"
                     onerror="this.closest('figure').remove()">
            </a>
            @if(filled($slide->illustration_image_caption))
                <figcaption class="rr-material-caption">{{ $slide->illustration_image_caption }}</figcaption>
            @endif
        </figure>
    @endif
</div>

<div class="mt-4">
    <a href="{{ route('subtopics.show', $subtopic->slug) }}" class="rr-back-link">
        <i class="ti ti-arrow-left"></i> Kembali ke Daftar Submateri
    </a>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('keydown', function(event) {
    if (['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) return;
    @if(!empty($prevUrl))
        if (event.key === 'ArrowLeft') window.location.href = @json($prevUrl);
    @endif
    @if(!empty($nextUrl))
        if (event.key === 'ArrowRight') window.location.href = @json($nextUrl);
    @endif
});
</script>
@endpush
