@extends('layouts.admin')
@section('title', 'Kelola Kelas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">Kelola Kelas</h1>
        <div class="text-secondary">Manajemen tingkatan kelas aktif untuk kurikulum matematika SMA.</div>
    </div>
    <button type="button" class="rr-btn" id="buka-tambah">
        <i class="ti ti-plus"></i> Tambah Kelas Baru
    </button>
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
                    <th>Deskripsi Kurikulum</th>
                    <th style="width:140px;" class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold" style="color:var(--rr-ink)">{{ $class->name }}</td>
                        <td>
                            <span class="rr-badge-purple">{{ $class->curriculum ?? '-' }}</span>
                        </td>
                        <td>{{ $class->subjects_count }} Materi Pelajaran</td>
                        <td class="text-secondary">{{ \Illuminate\Support\Str::limit($class->description, 50) }}</td>
                        <td class="text-nowrap">
                            <button type="button" class="rr-edit buka-edit me-1"
                                data-action="{{ route('admin.classes.update', $class) }}"
                                data-name="{{ $class->name }}"
                                data-slug="{{ $class->slug }}"
                                data-curriculum="{{ $class->curriculum }}"
                                data-description="{{ $class->description }}"
                                data-order="{{ $class->sort_order }}">
                                Edit
                            </button>
                            <button type="button" class="rr-del" onclick="bukaModalHapus('{{ route('admin.classes.destroy', $class) }}')">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-secondary">Belum ada kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
</script>
@endpush
