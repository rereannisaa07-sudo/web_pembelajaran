@extends('layouts.app')

@section('title', $announcement ? 'Edit Pengumuman' : 'Buat Pengumuman')

@section('content')
<div class="bg-white rounded-2xl shadow p-6 max-w-xl">
    <h1 class="text-xl font-bold text-slate-800 mb-4">{{ $announcement ? 'Edit Pengumuman' : 'Buat Pengumuman' }}</h1>

    <form method="POST" action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="space-y-4">
        @csrf
        @if ($announcement) @method('PUT') @endif

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title', $announcement?->title) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="body" class="block text-sm font-medium text-slate-700 mb-1">Isi Pengumuman</label>
            <textarea id="body" name="body" rows="6" required
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('body', $announcement?->body) }}</textarea>
            @error('body') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.announcements.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Batal</a>
        </div>
    </form>
</div>
@endsection