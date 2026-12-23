@extends('layouts.admin')

@section('page-title', 'Portofolio Proyek Mahasiswa')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <form action="{{ route('admin.projects.index') }}" method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari proyek atau mahasiswa..."
               class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold">Cari</button>
    </form>
    <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold text-center">
        + Tambah Proyek
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Judul &amp; Slug</th>
                    <th class="px-5 py-3">Mahasiswa</th>
                    <th class="px-5 py-3">Tag</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($projects as $project)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="font-semibold text-slate-900">{{ $project->title }}</div>
                            <div class="text-xs text-slate-400">/{{ $project->slug }}</div>
                        </td>
                        <td class="px-5 py-3 text-slate-600">
                            <div>{{ $project->student_name }}</div>
                            <div class="text-xs text-slate-400">{{ $project->student_nim }} &middot; {{ $project->year }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach($project->tags as $tag)
                                    <span class="px-2 py-0.5 rounded-full bg-cyan-50 text-cyan-800 text-xs">#{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $project->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $project->is_published ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-indigo-600 font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Hapus proyek ini?')">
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
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
