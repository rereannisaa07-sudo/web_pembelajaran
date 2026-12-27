@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="bg-white rounded-2xl shadow p-6">
    <h1 class="text-xl font-bold text-slate-800">Dashboard Admin</h1>
    <p class="text-slate-500 mt-1">Halo, {{ auth()->user()->name }}! Kelola pengguna dan seluruh data pembelajaran dari sini.</p>
</div>

<div class="grid gap-4 mt-4 sm:grid-cols-3">
    <div class="bg-white rounded-2xl shadow p-5">
        <p class="text-sm text-slate-500">Total Pengguna</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ \App\Models\User::count() }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5">
        <p class="text-sm text-slate-500">Guru</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ \App\Models\User::where('role', 'guru')->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5">
        <p class="text-sm text-slate-500">Siswa</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ \App\Models\User::where('role', 'siswa')->count() }}</p>
    </div>
</div>
@endsection