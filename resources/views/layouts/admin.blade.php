<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Admin RuangRumus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/math-background.css') }}">
    <style>
        :root {
            --rr-ink: #111827;
            --rr-primary: #7643E4;
            --rr-primary-hover: #6330D0;
            --rr-primary-active: #5223B8;
            --rr-soft: #F4F0FD;
            --rr-page: #F8F9FB;
            --rr-line: #EEF0F4;
            --rr-border-soft: #D8C6FA;
            --rr-muted: #64748B;
            --rr-danger: #D04A45;
            --rr-danger-hover: #B93B36;
            --rr-danger-soft: #FDF2F2;
            --rr-danger-border: #FCA5A5;
        }
        body { background: var(--rr-page); color: var(--rr-ink); font-family: system-ui, -apple-system, sans-serif; }
        .rr-side { width: 256px; flex: 0 0 256px; background: #fff; border-right: 1px solid var(--rr-line); min-height: 100vh; padding: 24px 16px; display: flex; flex-direction: column; }
        .rr-brand { color: var(--rr-primary); font-weight: 750; font-size: 1.25rem; display: flex; align-items: center; gap: 8px; text-decoration: none; margin-bottom: 28px; padding-left: 8px; }
        .rr-link { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 12px; color: var(--rr-muted); text-decoration: none; font-size: 14px; font-weight: 500; margin-bottom: 4px; transition: all .18s ease; }
        .rr-link i { font-size: 18px; }
        .rr-link.active { background: var(--rr-soft); color: var(--rr-primary); font-weight: 650; }
        .rr-link:hover:not(.active) { background: #f8f9fa; color: var(--rr-primary); }
        .rr-link-back { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 12px; color: var(--rr-primary); text-decoration: none; font-size: 13.5px; font-weight: 650; background: var(--rr-soft); border: 1px solid var(--rr-border-soft); transition: all .18s ease; margin-bottom: 6px; }
        .rr-link-back:hover { background: #EAE3FC; color: var(--rr-primary-hover); transform: translateX(-2px); }
        .rr-card { background: #fff; border: 1px solid var(--rr-line); border-radius: 18px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04); }
        .rr-btn { background: var(--rr-primary); color: #fff !important; border: 0; border-radius: 12px; padding: 10px 18px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: all .18s ease; cursor: pointer; }
        .rr-btn:hover { background: var(--rr-primary-hover); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(118, 67, 228, 0.3); }
        .rr-btn-line { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border: 1px solid var(--rr-primary); color: var(--rr-primary) !important; background: #fff; border-radius: 12px; padding: 9px 16px; text-decoration: none; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .18s ease; }
        .rr-btn-line:hover { color: var(--rr-primary) !important; background: var(--rr-soft); border-color: var(--rr-primary); }
        .rr-badge-purple { background: var(--rr-soft); color: var(--rr-primary); border: 1px solid var(--rr-border-soft); font-weight: 600; border-radius: 8px; padding: 4px 10px; font-size: 12px; display: inline-block; }
        .rr-stat-icon { width: 44px; height: 44px; border-radius: 12px; background: var(--rr-soft); color: var(--rr-primary); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .rr-image-preview { max-width: 100%; padding: 14px; border: 1px solid var(--rr-border-soft); border-radius: 14px; background: var(--rr-soft); }
        .rr-image-preview img { display: block; max-width: 100%; max-height: 320px; margin: auto; object-fit: contain; border-radius: 9px; }
        .rr-form-section input[type="file"] { background: #fff; border-style: dashed; border-color: var(--rr-border-soft); padding: 12px; }
        .rr-form-section input[type="file"]:hover { border-color: var(--rr-primary); }
        .rr-edit { border: 1px solid var(--rr-primary); color: var(--rr-primary) !important; background: #fff; border-radius: 8px; padding: 6px 12px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all .15s ease; text-decoration: none; display: inline-block; }
        .rr-edit:hover { background: var(--rr-soft); }
        .rr-del { border: 1px solid var(--rr-danger-border); color: var(--rr-danger) !important; background: #fff; border-radius: 8px; padding: 6px 12px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all .15s ease; text-decoration: none; display: inline-block; }
        .rr-del:hover { background: var(--rr-danger-soft); }
        table.rr th { background: #fcfbfe; color: var(--rr-muted); font-weight: 650; font-size: 12px; text-transform: uppercase; letter-spacing: .03em; border-bottom: 1px solid var(--rr-line); padding: 14px 16px; white-space: nowrap; }
        table.rr td { vertical-align: middle; padding: 14px 16px; border-bottom: 1px solid var(--rr-line); font-size: 14px; color: var(--rr-ink); }
        .rr-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, .45); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: opacity .25s ease, visibility .25s ease; z-index: 50; padding: 16px; }
        .rr-overlay[hidden] { display: none; }
        .rr-overlay.tampil { opacity: 1; visibility: visible; }
        .rr-modal { width: 100%; max-width: 480px; background: #fff; border: 1px solid var(--rr-line); border-radius: 20px; padding: 28px; transform: translateY(12px); transition: transform .25s ease; max-height: 90vh; overflow: auto; box-shadow: 0 24px 60px rgba(15, 23, 42, .18); }
        .rr-modal.rr-slide-modal { max-width: 920px; max-height: calc(100vh - 32px); padding: clamp(20px, 3vw, 36px); }
        .rr-overlay.tampil .rr-modal { transform: translateY(0); }
        body.rr-modal-open { overflow: hidden; }
        .rr-overlay-page { opacity: 1; visibility: visible; }
        .rr-overlay-page .rr-modal { transform: translateY(0); }
        .rr-form-section { padding: 18px; background: var(--rr-soft); border: 1px solid var(--rr-border-soft); border-radius: 16px; }
        .rr-form-section-title { display: flex; align-items: center; gap: 10px; color: var(--rr-ink); font-weight: 700; }
        .rr-form-section-title span { display: inline-flex; width: 30px; height: 30px; align-items: center; justify-content: center; border-radius: 9px; background: #fff; color: var(--rr-primary); font-weight: 700; }
        .form-label { color: var(--rr-ink); font-weight: 600; font-size: 13.5px; margin-bottom: 6px; }
        .form-control, .form-select { border-radius: 10px; border-color: #d1d5db; padding: 9px 12px; font-size: 14px; }
        .form-control:focus, .form-select:focus { border-color: var(--rr-primary); box-shadow: 0 0 0 .2rem rgba(118, 67, 228, .18); }
        .form-text { color: var(--rr-muted); }
        main.flex-fill { min-width: 0; padding: clamp(18px, 3vw, 36px) !important; }
        
        .rr-btn-modal-cancel { border: 1px solid #d1d5db; background: #fff; color: #4b5563; border-radius: 10px; padding: 9px 18px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .15s ease; }
        .rr-btn-modal-cancel:hover { background: #f3f4f6; }
        .rr-btn-modal-save { background: var(--rr-primary); color: #fff; border: 0; border-radius: 10px; padding: 9px 22px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .15s ease; }
        .rr-btn-modal-save:hover { background: var(--rr-primary-hover); }
        .rr-btn-modal-delete { background: var(--rr-danger); color: #fff; border: 0; border-radius: 10px; padding: 9px 22px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .15s ease; }
        .rr-btn-modal-delete:hover { background: var(--rr-danger-hover); }

        /* DATATABLES CUSTOM STYLING */
        .dataTables_wrapper { padding: 18px 20px 20px; }
        .dataTables_wrapper .dataTables_length select { border-radius: 8px; border: 1px solid #d1d5db; padding: 5px 28px 5px 10px; font-size: 13px; outline: none; }
        .dataTables_wrapper .dataTables_length select:focus { border-color: var(--rr-primary); box-shadow: 0 0 0 3px rgba(118,67,228,.15); }
        .dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 1px solid #d1d5db; padding: 6px 12px; font-size: 13px; outline: none; margin-left: 6px; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--rr-primary); box-shadow: 0 0 0 3px rgba(118,67,228,.15); }
        .dataTables_wrapper .dataTables_info { font-size: 13px; color: var(--rr-muted); padding-top: 14px; }
        .dataTables_wrapper .dataTables_paginate { padding-top: 10px; }
        .dataTables_wrapper .dataTables_paginate .page-item.active .page-link { background-color: var(--rr-primary) !important; border-color: var(--rr-primary) !important; color: #fff !important; border-radius: 8px; }
        .dataTables_wrapper .dataTables_paginate .page-link { border-radius: 8px; margin: 0 2px; color: var(--rr-ink); font-size: 13px; border: 1px solid #e5e7eb; padding: 6px 12px; }
        .dataTables_wrapper .dataTables_paginate .page-link:hover { background-color: var(--rr-soft); color: var(--rr-primary); border-color: var(--rr-border-soft); }
        table.dataTable.no-footer { border-bottom: 1px solid var(--rr-line) !important; }

        @media (max-width: 767.98px) {
            .rr-side { width: 68px; flex-basis: 68px; padding: 16px 8px; align-items: center; }
            .rr-side .rr-brand span { display: none; }
            .rr-side .rr-link { width: 48px; justify-content: center; font-size: 0; padding: 12px 8px; }
            .rr-side .rr-link i { font-size: 18px; }
            .rr-side form { width: 100%; }
            .rr-side form button span { display: none; }
            .rr-side form button { width: 48px; justify-content: center; padding: 10px 0; }
        }

        /* HINT TOOLTIP */
        .rr-label-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: .35rem; }
        .rr-hint { position: relative; cursor: help; color: var(--rr-primary); font-weight: 700; width: 18px; height: 18px; border-radius: 50%; border: 1px solid var(--rr-border-soft); display: inline-flex; align-items: center; justify-content: center; font-size: 11px; flex-shrink: 0; }
        .rr-hint-box { display: none; position: absolute; right: 0; top: 100%; margin-top: 0; width: 260px; background: #0f172a; color: #fff; font-size: 12px; font-weight: 400; line-height: 1.45; padding: 10px 12px; border-radius: 10px; z-index: 60; box-shadow: 0 8px 24px rgba(0,0,0,.2); text-align: left; pointer-events: auto; }
        .rr-hint-box::before { content: ""; position: absolute; left: 0; right: 0; top: -10px; height: 10px; }
        .rr-hint-box a { color: #93c5fd; text-decoration: underline; }
        .rr-hint:hover .rr-hint-box, .rr-hint-box:hover { display: block; }
    </style>
</head>
<body class="d-flex">
    @include('components.math-background')
    <aside class="rr-side">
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
        <nav class="flex-fill">
            <a class="rr-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="ti ti-layout-dashboard"></i> <span>Dashboard</span>
            </a>
            <a class="rr-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}" href="{{ route('admin.classes.index') }}">
                <i class="ti ti-school"></i> <span>Kelola Kelas</span>
            </a>
            <a class="rr-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}" href="{{ route('admin.subjects.index') }}">
                <i class="ti ti-book"></i> <span>Kelola Materi</span>
            </a>
            <a class="rr-link {{ request()->routeIs('admin.subtopics.*') ? 'active' : '' }}" href="{{ route('admin.subtopics.index') }}">
                <i class="ti ti-list-details"></i> <span>Kelola Submateri</span>
            </a>
        </nav>
        <div class="pt-3 border-top d-flex flex-column gap-1">
            <a href="{{ route('home') }}" class="rr-link-back" title="Kembali ke halaman publik RuangRumus">
                <i class="ti ti-arrow-left" style="font-size:18px;"></i> <span>Kembali ke Beranda</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-link p-2 text-decoration-none d-flex align-items-center gap-2 w-100" style="color:var(--rr-danger);font-weight:600;font-size:14px;">
                    <i class="ti ti-logout" style="font-size:18px;"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-fill">
        {{-- TOP BAR ADMIN: TOMBOL KEMBALI KE BERANDA & STATUS --}}
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge" style="background:var(--rr-soft); color:var(--rr-primary); font-size:12px; font-weight:700; border:1px solid var(--rr-border-soft); border-radius:8px; padding:4px 10px;">
                    PANEL ADMIN
                </span>
                <span class="text-secondary small d-none d-sm-inline">RuangRumus · Kurikulum Matematika SMA</span>
            </div>
            <a href="{{ route('home') }}" class="rr-btn-line" style="padding: 7px 16px; font-size: 13px;">
                <i class="ti ti-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius:12px;border:1px solid #bbf7d0;background:#f0fdf4;color:#166534;">
                <i class="ti ti-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius:12px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b;">
                <i class="ti ti-alert-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius:12px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b;">
                <div class="fw-bold mb-1"><i class="ti ti-alert-circle me-2"></i> Terjadi kesalahan validasi:</div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- MODAL HAPUS UNIVERSAL (Sesuai Figma Hapus-data) --}}
    <div class="rr-overlay" id="overlay-hapus-universal">
        <div class="rr-modal" style="max-width:420px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold mb-0 h3" style="color:var(--rr-ink)">Hapus Data</h2>
                <button type="button" class="btn-close" id="tutup-overlay-hapus"></button>
            </div>
            <p class="text-secondary mb-4" style="line-height:1.5;">Apakah anda yakin untuk menghapus data tersebut?</p>
            <div class="d-flex justify-content-end gap-2">
                <button type="button" class="rr-btn-modal-cancel" id="batal-overlay-hapus">Batal</button>
                <form id="form-hapus-universal" method="POST" action="" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rr-btn-modal-delete">Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/js/tabler.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        function bukaModalHapus(actionUrl) {
            $('#form-hapus-universal').attr('action', actionUrl);
            $('#overlay-hapus-universal').addClass('tampil');
            $('body').addClass('rr-modal-open');
        }
        function tutupModalHapus() {
            $('#overlay-hapus-universal').removeClass('tampil');
            $('body').removeClass('rr-modal-open');
        }
        $('#tutup-overlay-hapus, #batal-overlay-hapus').on('click', tutupModalHapus);
        $('#overlay-hapus-universal').on('click', function(e) {
            if ($(e.target).is('#overlay-hapus-universal')) tutupModalHapus();
        });

        /* INISIALISASI DATATABLES OTOMATIS */
        $(document).ready(function() {
            if ($.fn.DataTable) {
                $('.rr-datatable').each(function() {
                    if (!$.fn.DataTable.isDataTable(this)) {
                        $(this).DataTable({
                            language: {
                                search: "Cari:",
                                searchPlaceholder: "Ketik kata kunci...",
                                lengthMenu: "Tampilkan _MENU_ baris",
                                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                                infoEmpty: "Menampilkan 0 data",
                                infoFiltered: "(difilter dari _MAX_ total data)",
                                zeroRecords: "Tidak ada data yang sesuai",
                                paginate: {
                                    first: "«",
                                    previous: "‹",
                                    next: "›",
                                    last: "»"
                                }
                            },
                            pageLength: 10,
                            autoWidth: false,
                            columnDefs: [
                                { orderable: false, targets: 'no-sort' }
                            ]
                        });
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
