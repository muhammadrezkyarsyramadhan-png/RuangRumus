@extends('layouts.admin')
@section('title', 'Tambah Submateri')
@section('content')
<div class="rr-card p-4" style="max-width:520px">
    <h1 class="h2 fw-bold">Tambah Data</h1>
    <form method="POST" action="{{ route('admin.subtopics.store') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Nama submateri</label><input name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama submateri" required>@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="mb-3">
            <label class="form-label">Pilih materi induk</label>
            <select name="subject_id" class="form-select" required>
                <option value="">materi...</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->schoolClass->name ?? '-' }} — {{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3"><label class="form-label">Slug</label><input name="slug" value="{{ old('slug') }}" class="form-control" required>@error('slug')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Ikon</label><input name="icon" value="{{ old('icon') }}" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
        <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" value="{{ old('sort_order', 1) }}" class="form-control" required></div>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.subtopics.index') }}" class="rr-btn-modal-cancel text-decoration-none">Batal</a>
            <button type="submit" class="rr-btn-modal-save">Simpan</button>
        </div>
    </form>
</div>
@endsection
