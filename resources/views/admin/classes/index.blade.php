@extends('layouts.admin')
@section('title', 'Kelola Kelas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">Kelola Kelas</h1>
        <div class="text-secondary">Manajemen tingkatan kelas aktif untuk kurikulum matematika SMA.</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="rr-btn-line" data-bs-toggle="modal" data-bs-target="#import-kelas-modal">
            <i class="ti ti-file-spreadsheet"></i> Import Excel
        </button>
        <button type="button" class="rr-btn" id="buka-tambah">
            <i class="ti ti-plus"></i> Tambah Kelas Baru
        </button>
    </div>
</div>

<div class="rr-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-vcenter mb-0 rr rr-datatable">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Tingkatan Kelas</th>
                    <th>Kurikulum</th>
                    <th>Jumlah Materi</th>
                    <th>Jumlah Siswa</th>
                    <th>Deskripsi Kurikulum</th>
                    <th style="width:140px;" class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                    <tr class="rr-class-row" data-class-detail="class-students-{{ $class->id }}" style="cursor:pointer;">
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold" style="color:var(--rr-ink)">{{ $class->name }}</td>
                        <td>
                            <span class="rr-badge-purple">{{ $class->curriculum ?? '-' }}</span>
                        </td>
                        <td>{{ $class->subjects_count }} Materi Pelajaran</td>
                        <td>{{ $class->students_count }} Siswa</td>
                        <td class="text-secondary">{{ \Illuminate\Support\Str::limit($class->description, 50) }}</td>
                        <td class="text-nowrap">
                            <button type="button" class="rr-edit buka-edit me-1"
                                onclick="event.stopPropagation()"
                                data-action="{{ route('admin.classes.update', $class) }}"
                                data-name="{{ $class->name }}"
                                data-slug="{{ $class->slug }}"
                                data-curriculum="{{ $class->curriculum }}"
                                data-description="{{ $class->description }}"
                                data-order="{{ $class->sort_order }}">
                                Edit
                            </button>
                            <button type="button" class="rr-del" onclick="event.stopPropagation(); bukaModalHapus('{{ route('admin.classes.destroy', $class) }}')">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <tr class="collapse" id="class-students-{{ $class->id }}">
                        <td colspan="7" class="p-0" style="background:#fbfaff;">
                            <div class="p-3 p-md-4">
                                <div class="d-flex justify-content-between align-items-center gap-3 mb-3 flex-wrap">
                                    <div>
                                        <div class="fw-bold" style="color:var(--rr-ink)">Daftar Siswa — {{ $class->name }}</div>
                                        <div class="small text-secondary">{{ $class->students_count }} siswa terdaftar di kelas ini</div>
                                    </div>
                                    <button type="button" class="rr-btn-line btn-close-class-detail" data-target="class-students-{{ $class->id }}">
                                        <i class="ti ti-chevron-up"></i> Tutup
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width:70px;">No</th>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th style="width:160px;">Kelas</th>
                                                <th style="width:180px;">NIS</th>
                                                <th style="width:100px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($class->students as $student)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="fw-bold">{{ $student->name }}</td>
                                                    <td class="text-break">{{ $student->email }}</td>
                                                    <td><span class="rr-badge-purple">{{ $class->name }}</span></td>
                                                    <td>
                                                        @if($student->nis)
                                                            <span class="fw-semibold">{{ $student->nis }}</span>
                                                        @else
                                                            <span class="text-secondary">Belum ada NIS</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button type="button"
                                                                class="rr-edit btn-edit-student-nis"
                                                                data-action="{{ route('admin.classes.students.nis.update', [$class, $student]) }}"
                                                                data-name="{{ $student->name }}"
                                                                data-nis="{{ $student->nis }}"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#student-nis-modal">
                                                            NIS
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-secondary py-4">Belum ada siswa di kelas ini.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-secondary">Belum ada kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="import-kelas-modal" tabindex="-1" aria-labelledby="import-kelas-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST" action="{{ route('admin.classes.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0">
                    <h2 class="modal-title h3 fw-bold" id="import-kelas-title" style="color:var(--rr-ink)">Import Siswa ke Kelas</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-0">
                    <p class="text-secondary">
                        Unggah file Excel (.xlsx) atau CSV (.csv) dengan kolom:
                        <strong>Nama, Email, Kelas, NIS</strong>. Kolom tambahan seperti <strong>index</strong> boleh ada.
                    </p>
                    <p class="small text-secondary mb-3">
                        Email harus sudah terdaftar sebagai akun siswa, dan nama kelas harus sama dengan kelas di aplikasi.
                        Nama pada file hanya sebagai referensi; nama akun siswa tidak diubah.
                        Jika siswa sudah ada di kelas lain, impor akan memindahkannya ke kelas pada file.
                    </p>
                    <p class="small text-secondary mb-3">
                        Contoh: <code>Nama, Email, Kelas, NIS</code><br>
                        <code>Ani, ani@example.com, Kelas X, 12345678</code>
                    </p>
                    <p class="small text-secondary mb-3">
                        NIS harus minimal 8 digit angka dan tidak boleh dipakai siswa lain.
                    </p>
                    <label class="form-label" for="student-import-file">File Excel atau CSV (maks. 5 MB)</label>
                    <input class="form-control" id="student-import-file" name="file" type="file" accept=".xlsx,.csv,.txt" required>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="rr-btn-line" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="rr-btn">
                        <i class="ti ti-upload"></i> Import Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="student-nis-modal" tabindex="-1" aria-labelledby="student-nis-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST" id="student-nis-form" action="#">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header border-0">
                    <div>
                        <div class="small text-secondary">Edit Identitas Siswa</div>
                        <h2 class="modal-title h3 fw-bold" id="student-nis-title" style="color:var(--rr-ink)">NIS Siswa</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="mb-3">
                        <label class="form-label" for="student-nis-name">Nama Siswa</label>
                        <input class="form-control" id="student-nis-name" type="text" readonly>
                    </div>
                    <div>
                        <label class="form-label" for="student-nis-value">Nomor Induk Siswa (NIS)</label>
                        <input class="form-control" id="student-nis-value" name="nis" type="text"
                               inputmode="numeric" pattern="[0-9]{8,20}" minlength="8" maxlength="20"
                               placeholder="Contoh: 12345678" required>
                        <div class="form-text">Minimal 8 digit angka dan unik untuk setiap siswa.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="rr-btn-line" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="rr-btn">Simpan NIS</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT KELAS (Sesuai Figma kelola-kelas) --}}
<div class="rr-overlay" id="overlay-kelas">
    <form class="rr-modal" method="POST" id="form-kelas" action="{{ route('admin.classes.store') }}">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST" disabled>
        <input type="hidden" name="slug" id="field-slug">
        <input type="hidden" name="sort_order" id="field-order" value="1">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold mb-0 h3" id="judul-overlay" style="color:var(--rr-ink)">Tambah Data</h2>
            <button type="button" class="btn-close" id="tutup-overlay"></button>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Pilih kelas / Tingkatan</label>
                <span class="rr-hint">?<span class="rr-hint-box">Nama tingkatan kelas, contoh: Kelas X atau Kelas XI.</span></span>
            </div>
            <input name="name" id="field-name" class="form-control" placeholder="Contoh: Kelas X" required>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Masukan kurikulum</label>
                <span class="rr-hint">?<span class="rr-hint-box">Nama kurikulum yang dipakai, contoh: Kurikulum Merdeka.</span></span>
            </div>
            <input name="curriculum" id="field-curriculum" class="form-control" placeholder="Nama kurikulum">
        </div>

        <div class="mb-4">
            <div class="rr-label-row">
                <label class="form-label mb-0">Deskripsi</label>
                <span class="rr-hint">?<span class="rr-hint-box">Tuliskan ringkasan singkat tentang materi atau tingkatan kelas ini.</span></span>
            </div>
            <textarea name="description" id="field-description" class="form-control" rows="3" maxlength="150"
                placeholder="Tuliskan ringkasan singkat tentang apa yang akan dipelajari siswa pada materi ini (Maksimal 150 karakter)."></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="rr-btn-modal-cancel" id="batal-overlay">Batal</button>
            <button type="submit" class="rr-btn-modal-save">Simpan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function slugDari(t) {
    return t.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
}
function buka() {
    $('#overlay-kelas').addClass('tampil');
    $('body').addClass('rr-modal-open');
}
function tutup() {
    $('#overlay-kelas').removeClass('tampil');
    $('body').removeClass('rr-modal-open');
}

$('#buka-tambah').on('click', function() {
    $('#judul-overlay').text('Tambah Data');
    $('#form-kelas').attr('action', '{{ route('admin.classes.store') }}');
    $('#form-method').prop('disabled', true).val('POST');
    $('#field-name, #field-curriculum, #field-description, #field-slug').val('');
    $('#field-order').val('1');
    buka();
});

$('.buka-edit').on('click', function() {
    $('#judul-overlay').text('Edit Data');
    $('#form-kelas').attr('action', $(this).data('action'));
    $('#form-method').prop('disabled', false).val('PUT');
    $('#field-name').val($(this).data('name'));
    $('#field-slug').val($(this).data('slug'));
    $('#field-curriculum').val($(this).data('curriculum'));
    $('#field-description').val($(this).data('description'));
    $('#field-order').val($(this).data('order'));
    buka();
});

$('#field-name').on('input', function() {
    $('#field-slug').val(slugDari($(this).val()));
});

$('#tutup-overlay, #batal-overlay').on('click', tutup);
$('#overlay-kelas').on('click', function(e) {
    if ($(e.target).is('#overlay-kelas')) tutup();
});

$('.rr-class-row').on('click', function() {
    const targetId = $(this).attr('data-class-detail');
    const target = document.getElementById(targetId);
    if (! target) return;

    bootstrap.Collapse.getOrCreateInstance(target).toggle();
});

$('.btn-close-class-detail').on('click', function(e) {
    e.stopPropagation();
    const target = document.getElementById($(this).attr('data-target'));
    if (target) bootstrap.Collapse.getOrCreateInstance(target).hide();
});

$(document).on('click', '.btn-edit-student-nis', function() {
    $('#student-nis-form').attr('action', $(this).attr('data-action'));
    $('#student-nis-name').val($(this).attr('data-name'));
    $('#student-nis-value').val($(this).attr('data-nis') || '');
});
</script>
@endpush
