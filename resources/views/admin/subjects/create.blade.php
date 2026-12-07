@extends('layouts.admin')
@section('title', 'Tambah Materi')
@section('content')
<div class="rr-card p-4" style="max-width:520px">
    <h1 class="h2 fw-bold">Tambah Data</h1>
    <form method="POST" action="{{ route('admin.subjects.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Pilih kelas</label>
            <select name="class_id" class="form-select" required>
                <option value="">kelas...</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
            @error('class_id')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3"><label class="form-label">Judul</label><input name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama data" required>@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Slug</label><input name="slug" value="{{ old('slug') }}" class="form-control" placeholder="persamaan-linear" required>@error('slug')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Ikon</label><input name="icon" value="{{ old('icon') }}" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3" placeholder="Tuliskan ringkasan singkat">{{ old('description') }}</textarea></div>
        <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" value="{{ old('sort_order', 1) }}" class="form-control" required></div>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.subjects.index') }}" class="rr-btn-modal-cancel text-decoration-none">Batal</a>
            <button type="submit" class="rr-btn-modal-save">Simpan</button>
        </div>
    </form>
</div>
@endsection
