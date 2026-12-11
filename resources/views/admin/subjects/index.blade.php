@extends('layouts.admin')
@section('title', 'Kelola Materi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">Kelola Materi</h1>
        <div class="text-secondary">Kelola daftar utama materi pelajaran matematika.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.export.subjects-csv') }}" class="rr-btn-line">
            <i class="ti ti-download"></i> Export Excel (CSV)
        </a>
        <button type="button" class="rr-btn" id="buka-tambah">
            <i class="ti ti-plus"></i> Tambah Materi Baru
        </button>
    </div>
</div>

<div class="rr-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-vcenter mb-0 rr rr-datatable">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama Materi</th>
                    <th>Kelas</th>
                    <th>Deskripsi</th>
                    <th style="width:160px;" class="no-sort">Soal</th>
                    <th style="width:220px;" class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold" style="color:var(--rr-ink)">{{ $subject->name }}</td>
                        <td>
                            <span class="rr-badge-purple">{{ $subject->schoolClass->name ?? '-' }}</span>
                        </td>
                        <td class="text-secondary">{{ \Illuminate\Support\Str::limit($subject->description, 60) }}</td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm d-inline-flex align-items-center gap-2"
                                        type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                        style="background:#f1f4fa; border:1px solid #dce2ee; border-radius:6px; padding:4px 10px; font-size:13px; color:var(--rr-ink);">
                                    <span>{{ $subject->quizzes_count }} Soal</span>
                                    <i class="ti ti-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu p-3 shadow-lg border-0" style="min-width:320px; max-width:380px; border-radius:14px;">
                                    <div class="fw-bold small text-uppercase text-secondary mb-2">Daftar Soal</div>
                                    <div class="my-2" style="max-height:220px; overflow-y:auto;">
                                        @forelse($subject->quizzes as $quiz)
                                            <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded mb-1" style="background:#F8F9FB;">
                                                <div class="text-truncate">
                                                    <span class="badge bg-purple-lt">#{{ $quiz->sort_order }}</span>
                                                    <span class="fw-medium small" title="{{ $quiz->title }}">{{ $quiz->title }}</span>
                                                </div>
                                                <div class="d-flex gap-1 flex-shrink-0">
                                                    <button type="button" class="btn btn-sm btn-edit-soal"
                                                            data-action="{{ route('admin.subjects.quizzes.update', [$subject, $quiz]) }}"
                                                            data-title="{{ $quiz->title }}"
                                                            data-link="{{ $quiz->link }}"
                                                            data-order="{{ $quiz->sort_order }}"
                                                            data-active="{{ $quiz->is_active ? '1' : '0' }}"
                                                            style="background:#fff; border:1px solid var(--rr-primary); color:var(--rr-primary); font-size:11px; padding:2px 8px; border-radius:6px;">
                                                        Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm"
                                                            onclick="bukaModalHapus('{{ route('admin.subjects.quizzes.destroy', [$subject, $quiz]) }}')"
                                                            style="background:#fff; border:1px solid #FCA5A5; color:#D04A45; font-size:11px; padding:2px 8px; border-radius:6px;">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="p-3 text-center text-secondary small">Belum ada soal.</div>
                                        @endforelse
                                    </div>
                                    <button type="button" class="btn w-100 btn-buka-soal-modal"
                                            data-subject-name="{{ $subject->name }}"
                                            data-store-action="{{ route('admin.subjects.quizzes.store', $subject) }}"
                                            data-next-order="{{ ($subject->quizzes_count ?? 0) + 1 }}"
                                            style="background:#F4F0FD; color:var(--rr-primary); font-weight:650; font-size:12px; border:1px dashed var(--rr-primary); border-radius:8px; padding:7px 12px;">
                                        <i class="ti ti-plus"></i> Tambah Soal
                                    </button>
                                </div>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.subjects.show', $subject) }}" class="rr-edit me-1 text-decoration-none">
                                Detail
                            </a>
                            <button type="button" class="rr-edit buka-edit me-1"
                                data-action="{{ route('admin.subjects.update', $subject) }}"
                                data-name="{{ $subject->name }}"
                                data-slug="{{ $subject->slug }}"
                                data-class="{{ $subject->class_id }}"
                                data-description="{{ $subject->description }}"
                                data-order="{{ $subject->sort_order }}">
                                Edit
                            </button>
                            <button type="button" class="rr-del" onclick="bukaModalHapus('{{ route('admin.subjects.destroy', $subject) }}')">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-secondary">Belum ada materi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT MATERI (Sesuai Figma kelola-materi) --}}
<div class="rr-overlay" id="overlay-materi">
    <form class="rr-modal" method="POST" id="form-materi" action="{{ route('admin.subjects.store') }}">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST" disabled>
        <input type="hidden" name="slug" id="field-slug">
        <input type="hidden" name="sort_order" id="field-order" value="1">
        <input type="hidden" name="icon" value="">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold mb-0 h3" id="judul-overlay" style="color:var(--rr-ink)">Tambah Data</h2>
            <button type="button" class="btn-close" id="tutup-overlay"></button>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Judul</label>
                <span class="rr-hint">?<span class="rr-hint-box">Nama materi yang tampil di daftar siswa, contoh: Matriks.</span></span>
            </div>
            <input name="name" id="field-name" class="form-control" placeholder="Nama data" required>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Pilih kelas</label>
                <span class="rr-hint">?<span class="rr-hint-box">Pilih kelas tempat materi ini diajarkan (Kelas X / XI).</span></span>
            </div>
            <select name="class_id" id="field-class" class="form-select" required>
                <option value="">kelas...</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Deskripsi</label>
                <span class="rr-hint">?<span class="rr-hint-box">Ringkasan singkat tentang materi ini (Maksimal 150 karakter).</span></span>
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

<div class="rr-overlay" id="overlay-soal">
    <form class="rr-modal" method="POST" id="form-soal" action="#">
        @csrf
        <input type="hidden" name="_method" id="soal-form-method" value="POST" disabled>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="fw-bold mb-0 h3" id="soal-judul-overlay" style="color:var(--rr-ink)">Tambah Soal</h2>
                <div class="text-secondary small mt-1">
                    Materi: <span id="soal-label-subject" class="fw-bold" style="color:var(--rr-primary)"></span>
                </div>
            </div>
            <button type="button" class="btn-close" id="tutup-overlay-soal"></button>
        </div>

        <div class="mb-3">
            <label for="soal-field-title" class="form-label">Judul Soal</label>
            <input name="title" id="soal-field-title" class="form-control" placeholder="Contoh: Latihan Persamaan Kuadrat" required>
        </div>
        <div class="mb-3">
            <label for="soal-field-link" class="form-label">Link Soal</label>
            <input name="link" id="soal-field-link" type="text" class="form-control"
                   placeholder="Contoh: https://forms.gle/..." required>
        </div>
        <div class="mb-3">
            <label for="soal-field-order" class="form-label">Urutan</label>
            <input name="sort_order" id="soal-field-order" type="number" class="form-control" value="1" min="0" required>
        </div>
        <label class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" id="soal-field-active" value="1" checked>
            <span class="form-check-label fw-semibold">Aktif (tampil di siswa)</span>
        </label>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="rr-btn-modal-cancel" id="batal-overlay-soal">Batal</button>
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
    $('#overlay-materi').addClass('tampil');
    $('body').addClass('rr-modal-open');
}
function tutup() {
    $('#overlay-materi').removeClass('tampil');
    $('body').removeClass('rr-modal-open');
}

$('#buka-tambah').on('click', function() {
    $('#judul-overlay').text('Tambah Data');
    $('#form-materi').attr('action', '{{ route('admin.subjects.store') }}');
    $('#form-method').prop('disabled', true).val('POST');
    $('#field-name, #field-description, #field-slug').val('');
    $('#field-class').val('');
    $('#field-order').val('1');
    buka();
});

$('.buka-edit').on('click', function() {
    $('#judul-overlay').text('Edit Data');
    $('#form-materi').attr('action', $(this).data('action'));
    $('#form-method').prop('disabled', false).val('PUT');
    $('#field-name').val($(this).data('name'));
    $('#field-slug').val($(this).data('slug'));
    $('#field-class').val($(this).data('class'));
    $('#field-description').val($(this).data('description'));
    $('#field-order').val($(this).data('order'));
    buka();
});

$('#field-name').on('input', function() {
    $('#field-slug').val(slugDari($(this).val()));
});

$('#tutup-overlay, #batal-overlay').on('click', tutup);
$('#overlay-materi').on('click', function(e) {
    if ($(e.target).is('#overlay-materi')) tutup();
});

function bukaSoal() {
    $('#overlay-soal').addClass('tampil');
    $('body').addClass('rr-modal-open');
}
function tutupSoal() {
    $('#overlay-soal').removeClass('tampil');
    $('body').removeClass('rr-modal-open');
}

$(document).on('click', '.btn-buka-soal-modal', function() {
    $('#soal-judul-overlay').text('Tambah Soal');
    $('#form-soal').attr('action', $(this).attr('data-store-action'));
    $('#soal-form-method').prop('disabled', true).val('POST');
    $('#soal-label-subject').text($(this).attr('data-subject-name'));
    $('#soal-field-title, #soal-field-link').val('');
    $('#soal-field-order').val($(this).attr('data-next-order') || '1');
    $('#soal-field-active').prop('checked', true);
    bukaSoal();
});

$(document).on('click', '.btn-edit-soal', function() {
    const row = $(this).closest('.dropdown-menu');
    const addButton = row.find('.btn-buka-soal-modal');
    $('#soal-judul-overlay').text('Edit Soal');
    $('#form-soal').attr('action', $(this).data('action'));
    $('#soal-form-method').prop('disabled', false).val('PUT');
    $('#soal-label-subject').text(addButton.attr('data-subject-name'));
    $('#soal-field-title').val($(this).data('title'));
    $('#soal-field-link').val($(this).data('link'));
    $('#soal-field-order').val($(this).data('order'));
    $('#soal-field-active').prop('checked', $(this).attr('data-active') === '1');
    bukaSoal();
});

$('#tutup-overlay-soal, #batal-overlay-soal').on('click', tutupSoal);
$('#overlay-soal').on('click', function(e) {
    if ($(e.target).is('#overlay-soal')) tutupSoal();
});

</script>
@endpush
