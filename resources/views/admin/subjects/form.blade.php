@extends('layouts.app')

@section('title', $subject ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran')

@section('content')
<div class="bg-white rounded-2xl shadow p-6 max-w-xl">
    <h1 class="text-xl font-bold text-slate-800 mb-4">{{ $subject ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h1>

    <form method="POST" action="{{ $subject ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}" class="space-y-4">
        @csrf
        @if ($subject) @method('PUT') @endif

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Pelajaran</label>
            <input type="text" id="name" name="name" value="{{ old('name', $subject?->name) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode (opsional)</label>
            <input type="text" id="code" name="code" value="{{ old('code', $subject?->code) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('code') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="teacher" class="block text-sm font-medium text-slate-700 mb-1">Pengajar (opsional)</label>
            <input type="text" id="teacher" name="teacher" value="{{ old('teacher', $subject?->teacher) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('teacher') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.subjects.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Batal</a>
        </div>
    </form>
</div>
@endsection