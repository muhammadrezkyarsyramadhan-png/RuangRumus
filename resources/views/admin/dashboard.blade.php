@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">Dashboard Admin</h1>
    <div class="text-secondary" style="font-size:1rem;">Ringkasan data dan kurikulum aktif pada platform RuangRumus.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl">
        <div class="rr-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-bold text-uppercase">Jumlah Kelas</span>
                <span class="rr-stat-icon"><i class="ti ti-school"></i></span>
            </div>
            <div class="fs-1 fw-bold" style="color:var(--rr-ink);line-height:1;">{{ $jumlahKelas }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="rr-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-bold text-uppercase">Jumlah Materi</span>
                <span class="rr-stat-icon"><i class="ti ti-book"></i></span>
            </div>
            <div class="fs-1 fw-bold" style="color:var(--rr-ink);line-height:1;">{{ $jumlahMateri }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="rr-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-bold text-uppercase">Jumlah Submateri</span>
                <span class="rr-stat-icon"><i class="ti ti-list-details"></i></span>
            </div>
            <div class="fs-1 fw-bold" style="color:var(--rr-ink);line-height:1;">{{ $jumlahSubmateri }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="rr-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-bold text-uppercase">Jumlah Slide</span>
                <span class="rr-stat-icon"><i class="ti ti-presentation"></i></span>
            </div>
            <div class="fs-1 fw-bold" style="color:var(--rr-ink);line-height:1;">{{ $jumlahSlide }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="rr-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-bold text-uppercase">Jumlah Soal</span>
                <span class="rr-stat-icon"><i class="ti ti-help-circle"></i></span>
            </div>
            <div class="fs-1 fw-bold" style="color:var(--rr-ink);line-height:1;">{{ $jumlahSoal }}</div>
        </div>
    </div>
</div>

{{-- Welcome banner card (Sesuai Figma admin-dashboard) --}}
<div class="rr-card p-4 mb-4">
    <div class="d-flex align-items-start gap-3">
        <div style="width:48px;height:48px;border-radius:50%;background:var(--rr-soft);color:var(--rr-primary);display:inline-flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
            <i class="ti ti-sparkles"></i>
        </div>
        <div>
            <h2 class="h4 fw-bold mb-1" style="color:var(--rr-ink)">Selamat Datang Kembali, Admin Utama!</h2>
            <p class="text-secondary mb-0" style="font-size:0.95rem;line-height:1.6;">
                Kelola modul pembelajaran matematika SMA dengan mudah. Silakan kelola kelas, materi, submateri, atau slide yang ingin disesuaikan untuk kurikulum aktif.
            </p>
        </div>
    </div>
</div>

<div class="rr-card p-4">
    <h3 class="h4 fw-bold mb-3" style="color:var(--rr-ink)">Grafik Ringkasan Konten</h3>
    <canvas id="chartKonten" height="110"></canvas>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartKonten'), {
    type: 'bar',
    data: {
        labels: ['Kelas', 'Materi', 'Submateri', 'Slide', 'Soal'],
        datasets: [{
            label: 'Jumlah Konten',
            data: [
                {{ $jumlahKelas }},
                {{ $jumlahMateri }},
                {{ $jumlahSubmateri }},
                {{ $jumlahSlide }},
                {{ $jumlahSoal }}
            ],
            backgroundColor: '#7643E4',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>
@endpush
