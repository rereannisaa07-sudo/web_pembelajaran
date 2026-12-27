@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-xl font-bold text-slate-800">Pengumuman</h1>
    <a href="{{ route('admin.announcements.create') }}"
       class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">+ Buat Pengumuman</a>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-4 py-3 font-semibold">Judul</th>
                <th class="px-4 py-3 font-semibold">Penulis</th>
                <th class="px-4 py-3 font-semibold">Tanggal</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($announcements as $announcement)
                <tr>
                    <td class="px-4 py-3">
                        <p class="text-slate-800">{{ $announcement->title }}</p>
                        <p class="text-slate-500 text-xs mt-0.5">{{ \Illuminate\Support\Str::limit($announcement->body, 70) }}</p>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $announcement->author->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $announcement->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.announcements.edit', $announcement) }}"
                               class="rounded-lg bg-indigo-50 px-3 py-1.5 text-indigo-700 hover:bg-indigo-100">Edit</a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                  onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-red-700 hover:bg-red-100">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada pengumuman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $announcements->links() }}</div>
@endsection