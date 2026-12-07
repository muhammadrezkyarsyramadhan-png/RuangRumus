@extends('layouts.admin')
@section('title', 'Edit Kelas')
@section('content')
<div class="rr-card p-4" style="max-width:520px">
    <h1 class="h2 fw-bold">Edit Data</h1>
    <form method="POST" action="{{ route('admin.classes.update', $class) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Tingkatan Kelas</label><input name="name" value="{{ old('name', $class->name) }}" class="form-control" required>@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Slug</label><input name="slug" value="{{ old('slug', $class->slug) }}" class="form-control" required>@error('slug')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Kurikulum</label><input name="curriculum" value="{{ old('curriculum', $class->curriculum) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description', $class->description) }}</textarea></div>
        <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" value="{{ old('sort_order', $class->sort_order) }}" class="form-control" required></div>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.classes.index') }}" class="rr-btn-modal-cancel text-decoration-none">Batal</a>
            <button type="submit" class="rr-btn-modal-save">Simpan</button>
        </div>
    </form>
</div>
@endsection
