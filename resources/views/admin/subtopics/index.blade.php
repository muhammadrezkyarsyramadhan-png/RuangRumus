@extends('layouts.admin')
@section('title', 'Kelola Submateri')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold mb-1" style="color:var(--rr-ink);font-size:clamp(1.75rem, 3vw, 2.25rem);">Kelola Submateri</h1>
        <div class="text-secondary">Kelola bagian materi yang terhubung ke materi utama.</div>
    </div>
    <button type="button" class="rr-btn" id="buka-tambah">
        <i class="ti ti-plus"></i> Tambah Submateri Baru
    </button>
</div>

<div class="rr-card">
    <div class="table-responsive" style="overflow-x:visible; min-height: 280px;">
        <table class="table table-vcenter mb-0 rr rr-datatable">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama Submateri</th>
                    <th>Materi Induk</th>
                    <th>Kelas</th>
                    <th style="width:70px;">Urutan</th>
                    <th style="width:140px;" class="no-sort">Jumlah Slide</th>
                    <th style="width:210px;" class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subtopics as $subtopic)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold" style="color:var(--rr-ink)">{{ $subtopic->name }}</td>
                        <td>{{ $subtopic->subject->name ?? '-' }}</td>
                        <td>
                            <span class="rr-badge-purple">{{ $subtopic->subject->schoolClass->name ?? '-' }}</span>
                        </td>
                        <td>{{ $subtopic->sort_order }}</td>
                        
                        {{-- DROPDOWN JUMLAH SLIDE (Sesuai Desain Gambar & Polished UI) --}}
                        <td>
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-sm d-inline-flex align-items-center justify-content-between"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="true"
                                        aria-expanded="false"
                                        style="background:#f1f4fa; border:1px solid #dce2ee; border-radius:6px; padding:3px 8px 3px 10px; font-size:13px; font-weight:500; color:var(--rr-ink); gap:8px;">
                                    <span>{{ $subtopic->slides_count ?? 0 }} Slide</span>
                                    <span style="font-size:9px; color:#475569; border-left:1px solid #dce2ee; padding-left:6px;">▼</span>
                                </button>
                                <div class="dropdown-menu p-3 shadow-lg border-0" style="min-width: 290px; max-width: 340px; border-radius: 14px; border: 1px solid #E2D5FC !important; z-index: 1050; box-shadow: 0 12px 32px rgba(118, 67, 228, 0.14) !important;">
                                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2" style="border-bottom: 1px solid #EEF0F4;">
                                        <span class="fw-bold text-uppercase" style="font-size:11.5px; color:#64748B; letter-spacing:.05em;">
                                            <i class="ti ti-presentation" style="color:var(--rr-primary); font-size:14px; margin-right:3px;"></i> DAFTAR SLIDE
                                        </span>
                                        <span class="badge" style="background:#F4F0FD; color:#7643E4; font-size:11px; font-weight:700; border-radius:6px; padding:3px 8px;">
                                            {{ $subtopic->slides->count() }} Slide
                                        </span>
                                    </div>
                                    <div class="my-2" style="max-height: 200px; overflow-y: auto;">
                                        @forelse($subtopic->slides as $s)
                                            <div class="d-flex align-items-center justify-content-between p-2 rounded mb-1" style="background:#F8F9FB;">
                                                <div class="d-flex align-items-center gap-2 overflow-hidden me-2">
                                                    <span style="background:#7643E4; color:#fff; font-size:10.5px; font-weight:700; border-radius:5px; padding:2px 6px; flex-shrink:0;">
                                                        #{{ $s->sort_order }}
                                                    </span>
                                                    <span class="text-truncate fw-medium" style="font-size:12.5px; color:#111827; max-width:160px;" title="{{ $s->title }}">
                                                        {{ $s->title }}
                                                    </span>
                                                </div>
                                                <div class="d-flex gap-1 flex-shrink-0">
                                                    <button type="button" class="btn btn-sm btn-buka-edit-slide"
                                                        data-action="{{ route('admin.slides.update', $s) }}"
                                                        data-subtopic-id="{{ $subtopic->id }}"
                                                        data-subtopic-name="{{ $subtopic->name }}"
                                                        data-title="{{ $s->title }}"
                                                        data-type="{{ $s->type }}"
                                                        data-sort-order="{{ $s->sort_order }}"
                                                        data-content="{{ $s->content }}"
                                                            data-latex-formula="{{ $s->latex_formula }}"
                                                        data-formula-caption="{{ $s->formula_image_caption }}"
                                                        data-illustration-caption="{{ $s->illustration_image_caption }}"
                                                        data-formula-image="{{ $s->imageUrl('formula') }}"
                                                        data-illustration-image="{{ $s->imageUrl('illustration') }}"
                                                        data-steps="{{ is_array($s->steps) ? implode("\n", $s->steps) : '' }}"
                                                        data-note="{{ $s->note }}"
                                                        data-status="{{ $s->status }}"
                                                        style="background:#fff; border:1px solid #7643E4; color:#7643E4; font-size:11px; font-weight:600; padding:2px 8px; border-radius:6px; flex-shrink:0;">
                                                        Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm"
                                                        onclick="bukaModalHapus('{{ route('admin.slides.destroy', $s) }}')"
                                                        title="Hapus slide ini"
                                                        style="background:#fff; border:1px solid #FCA5A5; color:#D04A45; font-size:11px; font-weight:600; padding:2px 8px; border-radius:6px; flex-shrink:0;">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="p-3 text-center text-secondary small">Belum ada slide</div>
                                        @endforelse
                                    </div>
                                    <div class="pt-2 mt-1" style="border-top: 1px dashed #E2D5FC;">
                                        <button type="button" class="btn w-100 btn-buka-slide-modal d-flex align-items-center justify-content-center gap-1"
                                                data-subtopic-id="{{ $subtopic->id }}"
                                                data-subtopic-name="{{ $subtopic->name }}"
                                                data-next-order="{{ ($subtopic->slides_count ?? 0) + 1 }}"
                                                style="background:#F4F0FD; color:#7643E4; font-weight:650; font-size:12px; border:1px dashed #7643E4; border-radius:8px; padding:7px 12px; transition:all .15s ease;">
                                            <i class="ti ti-plus" style="font-size:13px;"></i> Tambah Slide Baru
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- AKSI: TAMBAH SLIDE LANGSUNG, EDIT, HAPUS --}}
                        <td class="text-nowrap">
                            <button type="button" class="rr-btn btn-buka-slide-modal me-1"
                                data-subtopic-id="{{ $subtopic->id }}"
                                data-subtopic-name="{{ $subtopic->name }}"
                                data-next-order="{{ ($subtopic->slides_count ?? 0) + 1 }}"
                                style="padding: 5px 11px; font-size: 12px; border-radius: 8px;"
                                title="Tambah slide untuk submateri ini">
                                <i class="ti ti-plus"></i> Slide
                            </button>
                            <button type="button" class="rr-edit buka-edit me-1"
                                data-action="{{ route('admin.subtopics.update', $subtopic) }}"
                                data-name="{{ $subtopic->name }}"
                                data-slug="{{ $subtopic->slug }}"
                                data-subject="{{ $subtopic->subject_id }}"
                                data-description="{{ $subtopic->description }}"
                                data-order="{{ $subtopic->sort_order }}">
                                Edit
                            </button>
                            <button type="button" class="rr-del" onclick="bukaModalHapus('{{ route('admin.subtopics.destroy', $subtopic) }}')">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-secondary">Belum ada submateri.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT SUBMATERI --}}
<div class="rr-overlay" id="overlay-submateri">
    <form class="rr-modal" method="POST" id="form-submateri" action="{{ route('admin.subtopics.store') }}">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST" disabled>
        <input type="hidden" name="slug" id="field-slug">
        <input type="hidden" name="icon" value="">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold mb-0 h3" id="judul-overlay" style="color:var(--rr-ink)">Tambah Data</h2>
            <button type="button" class="btn-close" id="tutup-overlay"></button>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Masukan submateri</label>
                <span class="rr-hint">?<span class="rr-hint-box">Nama bagian materi, contoh: Pengertian Matriks.</span></span>
            </div>
            <input name="name" id="field-name" class="form-control" placeholder="Nama submateri" required>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Pilih materi induk</label>
                <span class="rr-hint">?<span class="rr-hint-box">Submateri ini akan muncul di bawah materi yang dipilih.</span></span>
            </div>
            <select name="subject_id" id="field-subject" class="form-select" required>
                <option value="">materi....</option>
                @foreach($subjects as $s)
                    <option value="{{ $s->id }}">{{ $s->schoolClass->name ?? '-' }} — {{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <div class="rr-label-row">
                <label class="form-label mb-0">Deskripsi</label>
                <span class="rr-hint">?<span class="rr-hint-box">Ringkasan singkat submateri untuk siswa.</span></span>
            </div>
            <textarea name="description" id="field-description" class="form-control" rows="3" maxlength="150"
                placeholder="Tuliskan ringkasan singkat tentang apa yang akan dipelajari siswa pada materi ini (Maksimal 150 karakter)."></textarea>
        </div>

        <div class="mb-4">
            <div class="rr-label-row">
                <label class="form-label mb-0">Urutan</label>
                <span class="rr-hint">?<span class="rr-hint-box">Angka kecil tampil lebih dulu di daftar siswa.</span></span>
            </div>
            <input name="sort_order" id="field-order" type="number" class="form-control" value="1" min="0" required>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="rr-btn-modal-cancel" id="batal-overlay">Batal</button>
            <button type="submit" class="rr-btn-modal-save">Simpan</button>
        </div>
    </form>
</div>

{{-- MODAL TAMBAH SLIDE LANGSUNG DARI SUBMATERI --}}
<div class="rr-overlay" id="overlay-slide">
    <section class="rr-modal rr-slide-modal" role="dialog" aria-modal="true">
        <form method="POST" action="{{ route('admin.slides.store') }}" enctype="multipart/form-data" id="form-tambah-slide">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ route('admin.subtopics.index') }}">
            <input type="hidden" name="subtopic_id" id="slide-field-subtopic-id" required>

            <input type="hidden" name="_method" id="slide-form-method" value="PUT" disabled>

            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h2 class="h2 fw-bold mb-1" id="judul-overlay-slide" style="color:var(--rr-ink)">Tambah Slide Baru</h2>
                    <p class="text-secondary mb-0">
                        Submateri: <span id="label-subtopic-display" class="fw-bold" style="color:var(--rr-primary)"></span>
                    </p>
                </div>
                <button type="button" class="btn-close" id="tutup-overlay-slide" aria-label="Tutup"></button>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="slide-modal-title" class="form-label">Judul Materi / Slide</label>
                    <input id="slide-modal-title" name="title" class="form-control" placeholder="Contoh: Definisi Dasar" required>
                </div>
                <div class="col-md-3">
                    <label for="slide-modal-type" class="form-label">Jenis Materi</label>
                    <select id="slide-modal-type" name="type" class="form-select" required>
                        <option value="pengertian">Pengertian</option>
                        <option value="rumus">Rumus</option>
                        <option value="contoh">Contoh Soal</option>
                        <option value="langkah">Langkah Pengerjaan</option>
                        <option value="catatan">Catatan</option>
                        <option value="teks-ilustrasi">Teks dan Ilustrasi</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="slide-modal-sort-order" class="form-label">Urutan Slide</label>
                    <input id="slide-modal-sort-order" type="number" name="sort_order" value="1" min="1" class="form-control" required>
                </div>
                <div class="col-12">
                    <label for="slide-modal-content" class="form-label">Penjelasan</label>
                    <textarea id="slide-modal-content" name="content" class="form-control" rows="4" placeholder="Tuliskan penjelasan materi slide disini..." required></textarea>
                </div>
            </div>

            {{-- UPLOAD GAMBAR RUMUS --}}
            <div class="my-4 rr-form-section">
                <div class="rr-form-section-title mb-3"><span>01</span> Gambar Rumus (Opsional)</div>
                <input id="modal_formula_image" name="formula_image" type="file" class="form-control mt-2"
                       accept="image/png,image/jpeg,image/webp" data-modal-image-upload>
                <div class="form-text">PNG, JPG, atau WEBP. Maksimal 5 MB. Kosongkan jika gambar yang tersimpan tidak diganti.</div>
                <div id="modal_formula_image_preview" class="rr-image-preview mt-3" hidden>
                    <img id="modal_formula_image_preview_image" src="" alt="Preview gambar rumus">
                    <button type="button" class="btn btn-outline-danger btn-sm mt-2" data-modal-remove-image="modal_formula_image">Hapus Gambar</button>
                </div>
                <input type="hidden" name="remove_formula_image" id="remove_modal_formula_image" value="0">
                <div class="mt-3">
                    <label for="modal_formula_image_caption" class="form-label">Keterangan gambar rumus</label>
                    <input id="modal_formula_image_caption" name="formula_image_caption" maxlength="255" class="form-control" placeholder="Contoh: Rumus determinan matriks ordo 2x2">
                </div>
            </div>

            {{-- LATEX FORMULA --}}
            <div class="my-4 rr-form-section">
                <div class="rr-form-section-title mb-3"><span>01b</span> Rumus LaTeX (Opsional)</div>
                
                {{-- MathLive Editor --}}
                <math-field 
                    id="slide-modal-latex" 
                    name="latex_formula"
                    virtual-keyboard-mode="onfocus"
                    virtual-keyboard-policy="auto"
                    placeholder="Ketik rumus atau gunakan keyboard matematika (klik untuk buka keyboard)..."
                    style="height: 140px; min-height: 140px;"
                    class="form-control mt-2"
                    data-latex-value="{{ old('latex_formula', '') }}"
                ></math-field>
                
                <input type="hidden" name="latex_formula" id="latex_formula_hidden" value="{{ old('latex_formula', '') }}">
                
                <div class="form-text mt-2">
                    <i class="ti ti-info-circle me-1"></i>
                    Gunakan keyboard virtual matematika untuk memasukkan simbol, pecahan, akar, sigma, integral, matrix, dll. 
                    Hasil akan tersimpan sebagai kode LaTeX standar.
                </div>
                
                {{-- Live Preview --}}
                <div class="mt-3">
                    <label class="form-label small fw-bold">Pratinjau Langsung:</label>
                    <div id="latex-live-preview" class="p-3 border rounded bg-light" style="min-height: 60px; background: #fafafa;"></div>
                </div>
            </div>

            {{-- UPLOAD GAMBAR ILUSTRASI --}}
            <div class="my-4 rr-form-section">
                <div class="rr-form-section-title mb-3"><span>02</span> Gambar Ilustrasi (Opsional)</div>
                <input id="modal_illustration_image" name="illustration_image" type="file" class="form-control mt-2"
                       accept="image/png,image/jpeg,image/webp" data-modal-image-upload>
                <div class="form-text">PNG, JPG, atau WEBP. Maksimal 5 MB. Kosongkan jika gambar yang tersimpan tidak diganti.</div>
                <div id="modal_illustration_image_preview" class="rr-image-preview mt-3" hidden>
                    <img id="modal_illustration_image_preview_image" src="" alt="Preview gambar ilustrasi">
                    <button type="button" class="btn btn-outline-danger btn-sm mt-2" data-modal-remove-image="modal_illustration_image">Hapus Gambar</button>
                </div>
                <input type="hidden" name="remove_illustration_image" id="remove_modal_illustration_image" value="0">
                <div class="mt-3">
                    <label for="modal_illustration_image_caption" class="form-label">Keterangan gambar ilustrasi</label>
                    <input id="modal_illustration_image_caption" name="illustration_image_caption" maxlength="255" class="form-control" placeholder="Contoh: Ilustrasi visual grafik">
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="slide-modal-steps" class="form-label">Langkah Pengerjaan (Satu baris satu langkah, opsional)</label>
                    <textarea id="slide-modal-steps" name="steps_text" class="form-control" rows="3" placeholder="Langkah 1&#10;Langkah 2"></textarea>
                </div>
                <div class="col-md-4">
                    <label for="slide-modal-status" class="form-label">Status</label>
                    <select id="slide-modal-status" name="status" class="form-select" required>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <div class="col-12">
                    <label for="slide-modal-note" class="form-label">Catatan Penting (Opsional)</label>
                    <textarea id="slide-modal-note" name="note" class="form-control" rows="2" placeholder="Catatan khusus atau tips pengerjaan"></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <button type="button" class="rr-btn-modal-cancel" id="batal-overlay-slide">Batal</button>
                <button type="submit" class="rr-btn-modal-save" id="tombol-simpan-slide">Simpan Slide</button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
function slugDari(t) {
    return t.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
}
function bukaSubmateri() {
    $('#overlay-submateri').addClass('tampil');
    $('body').addClass('rr-modal-open');
}
function tutupSubmateri() {
    $('#overlay-submateri').removeClass('tampil');
    $('body').removeClass('rr-modal-open');
}

$('#buka-tambah').on('click', function() {
    $('#judul-overlay').text('Tambah Data');
    $('#form-submateri').attr('action', '{{ route('admin.subtopics.store') }}');
    $('#form-method').prop('disabled', true).val('POST');
    $('#field-name, #field-description, #field-slug').val('');
    $('#field-subject').val('');
    $('#field-order').val('1');
    bukaSubmateri();
});

$('.buka-edit').on('click', function() {
    $('#judul-overlay').text('Edit Data');
    $('#form-submateri').attr('action', $(this).data('action'));
    $('#form-method').prop('disabled', false).val('PUT');
    $('#field-name').val($(this).data('name'));
    $('#field-slug').val($(this).data('slug'));
    $('#field-subject').val($(this).data('subject'));
    $('#field-description').val($(this).data('description'));
    $('#field-order').val($(this).data('order'));
    bukaSubmateri();
});

$('#field-name').on('input', function() {
    $('#field-slug').val(slugDari($(this).val()));
});

$('#tutup-overlay, #batal-overlay').on('click', tutupSubmateri);
$('#overlay-submateri').on('click', function(e) {
    if ($(e.target).is('#overlay-submateri')) tutupSubmateri();
});

/* SCRIPT MODAL TAMBAH / EDIT SLIDE */
// Helper untuk set nilai MathLive field
function setMathFieldValue(fieldId, value) {
    const field = document.getElementById(fieldId);
    if (field && typeof field.setValue === 'function') {
        field.setValue(value || '');
    }
    // Update hidden input juga
    $('#latex_formula_hidden').val(value || '');
}

// Helper untuk get nilai MathLive field
function getMathFieldValue(fieldId) {
    const field = document.getElementById(fieldId);
    if (field && typeof field.getValue === 'function') {
        return field.getValue();
    }
    return $('#latex_formula_hidden').val();
}

function resetFormSlide() {
    $('#form-tambah-slide').attr('action', '{{ route('admin.slides.store') }}');
    $('#slide-form-method').prop('disabled', true).val('POST');
    $('#judul-overlay-slide').text('Tambah Slide Baru');
    $('#tombol-simpan-slide').text('Simpan Slide');
    $('#slide-modal-title, #slide-modal-content, #modal_formula_image_caption, #modal_illustration_image_caption, #slide-modal-steps, #slide-modal-note').val('');
    setMathFieldValue('slide-modal-latex', '');
    $('#slide-modal-type').val('pengertian');
    $('#slide-modal-status').val('published');
    $('#modal_formula_image, #modal_illustration_image').val('');
    $('#remove_modal_formula_image, #remove_modal_illustration_image').val('0');
    $('#modal_formula_image_preview, #modal_illustration_image_preview').attr('hidden', true);
    $('#modal_formula_image_preview_image, #modal_illustration_image_preview_image').attr('src', '');
    $('#latex-live-preview').empty();
}

function bukaModalSlide(subtopicId, subtopicName, nextOrder) {
    resetFormSlide();
    $('#slide-field-subtopic-id').val(subtopicId);
    $('#label-subtopic-display').text(subtopicName);
    $('#slide-modal-sort-order').val(nextOrder || 1);
    $('#overlay-slide').addClass('tampil');
    $('body').addClass('rr-modal-open');
}

function bukaModalEditSlide(tombol) {
    resetFormSlide();
    $('#form-tambah-slide').attr('action', tombol.data('action'));
    $('#slide-form-method').prop('disabled', false).val('PUT');
    $('#judul-overlay-slide').text('Edit Slide');
    $('#tombol-simpan-slide').text('Simpan Perubahan');
    $('#slide-field-subtopic-id').val(tombol.data('subtopic-id'));
    $('#label-subtopic-display').text(tombol.data('subtopic-name'));
    $('#slide-modal-title').val(tombol.data('title'));
    $('#slide-modal-type').val(tombol.data('type'));
    $('#slide-modal-sort-order').val(tombol.data('sort-order'));
    $('#slide-modal-content').val(tombol.data('content'));
    setMathFieldValue('slide-modal-latex', tombol.data('latex-formula'));
    $('#modal_formula_image_caption').val(tombol.data('formula-caption'));
    $('#modal_illustration_image_caption').val(tombol.data('illustration-caption'));
    $('#slide-modal-steps').val(tombol.data('steps'));
    $('#slide-modal-note').val(tombol.data('note'));
    $('#slide-modal-status').val(tombol.data('status'));

    ['formula', 'illustration'].forEach((jenis) => {
        const url = tombol.data(jenis + '-image');
        if (!url) return;

        $('#modal_' + jenis + '_image_preview_image').attr('src', url);
        $('#modal_' + jenis + '_image_preview').removeAttr('hidden');
    });

    $('#overlay-slide').addClass('tampil');
    $('body').addClass('rr-modal-open');
}

function tutupModalSlide() {
    $('#overlay-slide').removeClass('tampil');
    $('body').removeClass('rr-modal-open');
}

$(document).on('click', '.btn-buka-slide-modal', function() {
    bukaModalSlide($(this).data('subtopic-id'), $(this).data('subtopic-name'), $(this).data('next-order'));
});

$(document).on('click', '.btn-buka-edit-slide', function() {
    bukaModalEditSlide($(this));
});

$('#tutup-overlay-slide, #batal-overlay-slide').on('click', tutupModalSlide);
$('#overlay-slide').on('click', function(e) {
    if ($(e.target).is('#overlay-slide')) tutupModalSlide();
});

/* PREVIEW GAMBAR MODAL SLIDE */
document.querySelectorAll('[data-modal-image-upload]').forEach((input) => {
    const key = input.id;
    const preview = document.getElementById(`${key}_preview`);
    const previewImage = document.getElementById(`${key}_preview_image`);
    const removeButton = document.querySelector(`[data-modal-remove-image="${key}"]`);
    let previewUrl = null;

    const removeField = document.getElementById(`remove_${key}`);

    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return;

        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);
        previewImage.src = previewUrl;
        preview.hidden = false;
        if (removeButton) removeButton.hidden = false;
        if (removeField) removeField.value = '0';
    });

    if (removeButton) {
        removeButton.addEventListener('click', () => {
            input.value = '';
            preview.hidden = true;
            previewImage.src = '';
            if (removeField) removeField.value = '1';
        });
    }
});

/* MATHLIVE EDITOR + LIVE PREVIEW */
document.addEventListener('DOMContentLoaded', function() {
    // Load MathLive dari CDN
    if (typeof MathfieldElement === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/mathlive@0.100.0';
        script.defer = true;
        document.head.appendChild(script);
    }

    // Load KaTeX untuk preview (fallback jika belum ada)
    if (typeof katex === 'undefined' && !document.querySelector('link[href*="katex"]')) {
        const katexCss = document.createElement('link');
        katexCss.rel = 'stylesheet';
        katexCss.href = 'https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css';
        katexCss.integrity = 'sha384-n8MVd4RsNIU0tAv4ct0nTaAbDJwPJzDEaqSD1odI+WdtXRGWt2kTvGFasHpSy3SV';
        katexCss.crossOrigin = 'anonymous';
        document.head.appendChild(katexCss);
        
        const katexJs = document.createElement('script');
        katexJs.src = 'https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js';
        katexJs.integrity = 'sha384-XjKyOOlGwcjNTAIQHIpgOno0Hl1YQqzUOEleOLALmuqehneUG+vnGctmUb0ZY0l8';
        katexJs.crossOrigin = 'anonymous';
        document.head.appendChild(katexJs);
    }

    // Inisialisasi live preview setelah MathLive siap
    function initMathLivePreview() {
        const mathField = document.getElementById('slide-modal-latex');
        const previewDiv = document.getElementById('latex-live-preview');
        const hiddenInput = document.getElementById('latex_formula_hidden');

        if (!mathField || !previewDiv) return;

        // Fungsi render preview
        function renderPreview(latex) {
            if (!latex || !latex.trim()) {
                previewDiv.innerHTML = '<span class="text-muted small">Pratinjau akan muncul di sini saat Anda mengetik...</span>';
                return;
            }

            if (typeof katex !== 'undefined') {
                try {
                    katex.render(latex, previewDiv, {
                        throwOnError: false,
                        displayMode: true,
                        trust: true
                    });
                } catch (e) {
                    previewDiv.innerHTML = '<span class="text-danger small">Error render: ' + e.message + '</span>';
                }
            } else {
                previewDiv.innerHTML = '<span class="text-warning small">Memuat KaTeX...</span>';
                // Retry sebentar
                setTimeout(() => renderPreview(latex), 500);
            }
        }

        // Initial render dari hidden input (untuk edit mode)
        const initialValue = hiddenInput?.value || '';
        if (initialValue) {
            renderPreview(initialValue);
        }

        // Listen untuk perubahan real-time
        mathField.addEventListener('input', function() {
            const latex = mathField.getValue();
            hiddenInput.value = latex;
            renderPreview(latex);
        });

        // Juga listen virtual keyboard close
        mathField.addEventListener('virtual-keyboard-toggle', function() {
            const latex = mathField.getValue();
            hiddenInput.value = latex;
            renderPreview(latex);
        });
    }

    // Tunggu MathLive load
    function waitForMathLive() {
        if (typeof MathfieldElement !== 'undefined') {
            initMathLivePreview();
        } else {
            setTimeout(waitForMathLive, 100);
        }
    }
    waitForMathLive();
});
</script>
@endpush
