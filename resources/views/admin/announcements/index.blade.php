@extends('layouts.admin')

@section('page-title', 'Manajemen Pengumuman')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('admin.announcements.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">+ Tambah Pengumuman</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Judul</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($announcements as $item)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="font-semibold text-slate-900">{{ $item->title }}</div>
                            <div class="text-xs text-slate-400">/{{ $item->slug }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $item->is_published ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ optional($item->published_at)->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.announcements.edit', $item) }}" class="text-indigo-600 font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $announcements->links() }}</div>
@endsection
