@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="bg-white rounded-2xl shadow p-6">
    <h1 class="text-xl font-bold text-slate-800">Halo, {{ auth()->user()->name }}!</h1>
    <p class="text-slate-500 mt-1">Selamat datang di EduTask. Atur jadwal, tugas, dan aktivitas belajarmu di sini.</p>
</div>

<div class="grid gap-4 mt-4 sm:grid-cols-3">
    <div class="bg-white rounded-2xl shadow p-5">
        <h2 class="font-semibold text-slate-800">Tugas</h2>
        <p class="text-sm text-slate-500 mt-1">Segera hadir</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5">
        <h2 class="font-semibold text-slate-800">Jadwal Kelas</h2>
        <p class="text-sm text-slate-500 mt-1">Segera hadir</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5">
        <h2 class="font-semibold text-slate-800">Progress Belajar</h2>
        <p class="text-sm text-slate-500 mt-1">Segera hadir</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow p-5 mt-4">
    <h2 class="font-semibold text-slate-800 mb-3">Pengumuman</h2>
    <ul class="divide-y divide-slate-100">
        @forelse ($announcements as $a)
            <li class="py-3">
                <p class="text-slate-800 font-medium">{{ $a->title }}</p>
                <p class="text-sm text-slate-600 mt-1">{{ $a->body }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $a->created_at->format('d M Y') }} &middot; {{ $a->author->name }}</p>
            </li>
        @empty
            <li class="py-3 text-sm text-slate-500">Belum ada pengumuman.</li>
        @endforelse
    </ul>
</div>
@endsection