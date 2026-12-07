@extends('layouts.admin')
@section('title', 'Edit Materi')
@section('content')
<div class="rr-card p-4" style="max-width:520px">
    <h1 class="h2 fw-bold">Edit Data</h1>
    <form method="POST" action="{{ route('admin.subjects.update', $subject) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Pilih kelas</label>
            <select name="class_id" class="form-select" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(old('class_id', $subject->class_id) == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3"><label class="form-label">Judul</label><input name="name" value="{{ old('name', $subject->name) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Slug</label><input name="slug" value="{{ old('slug', $subject->slug) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Ikon</label><input name="icon" value="{{ old('icon', $subject->icon) }}" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description', $subject->description) }}</textarea></div>
        <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" value="{{ old('sort_order', $subject->sort_order) }}" class="form-control" required></div>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.subjects.index') }}" class="rr-btn-modal-cancel text-decoration-none">Batal</a>
            <button type="submit" class="rr-btn-modal-save">Simpan</button>
        </div>
    </form>
</div>
@endsection
