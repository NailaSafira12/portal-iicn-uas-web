@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-semibold text-slate-500">Proyek Mahasiswa</div>
        <div class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $stats['projects'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-semibold text-slate-500">Tag Proyek</div>
        <div class="text-2xl font-extrabold text-cyan-600 mt-1">{{ $stats['tags'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-semibold text-slate-500">Berita</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['news'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-semibold text-slate-500">Pengumuman</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['announcements'] }}</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-bold text-slate-900">Portofolio Proyek Mahasiswa Terbaru</h2>
        <a href="{{ route('admin.projects.create') }}" class="px-3.5 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">+ Tambah Proyek</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Judul Proyek</th>
                    <th class="px-5 py-3">Mahasiswa</th>
                    <th class="px-5 py-3">Tag</th>
                    <th class="px-5 py-3">Tahun</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($recentProjects as $project)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-slate-900">{{ $project->title }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $project->student_name }}</td>
                        <td class="px-5 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach($project->tags as $tag)
                                    <span class="px-2 py-0.5 rounded-full bg-cyan-50 text-cyan-800 text-xs">#{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $project->year }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
