@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-4 gap-4">
    <div class="bg-white border rounded-2xl p-4">
        <p class="text-sm text-slate-500">Jumlah Kelas</p>
        <p class="text-3xl font-bold">{{ $jumlahKelas }}</p>
    </div>

    <div class="bg-white border rounded-2xl p-4">
        <p class="text-sm text-slate-500">Jumlah Materi</p>
        <p class="text-3xl font-bold">{{ $jumlahMateri }}</p>
    </div>

    <div class="bg-white border rounded-2xl p-4">
        <p class="text-sm text-slate-500">Jumlah Submateri</p>
        <p class="text-3xl font-bold">{{ $jumlahSubmateri }}</p>
    </div>

    <div class="bg-white border rounded-2xl p-4">
        <p class="text-sm text-slate-500">Jumlah Slide</p>
        <p class="text-3xl font-bold">{{ $jumlahSlide }}</p>
    </div>
</div>
@endsection