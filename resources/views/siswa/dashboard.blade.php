@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="bg-white rounded-2xl shadow p-6">
    <h1 class="text-xl font-bold text-slate-800">Dashboard Siswa</h1>
    <p class="text-slate-500 mt-1">Halo, {{ auth()->user()->name }}! Di sini nanti kamu melihat kelas, materi, dan tugasmu.</p>
</div>

<div class="grid gap-4 mt-4 sm:grid-cols-3">
    <div class="bg-white rounded-2xl shadow p-5">
        <h2 class="font-semibold text-slate-800">Kelas Saya</h2>
        <p class="text-sm text-slate-500 mt-1">Segera hadir</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5">
        <h2 class="font-semibold text-slate-800">Materi</h2>
        <p class="text-sm text-slate-500 mt-1">Segera hadir</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5">
        <h2 class="font-semibold text-slate-800">Tugas</h2>
        <p class="text-sm text-slate-500 mt-1">Segera hadir</p>
    </div>
</div>
@endsection