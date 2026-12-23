@extends('layouts.admin')

@section('page-title', $project->exists ? 'Edit Proyek Mahasiswa' : 'Tambah Proyek Mahasiswa')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($project->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Proyek *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Slug (opsional, otomatis jika kosong)</label>
                <input type="text" name="slug" value="{{ old('slug', $project->slug) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Mahasiswa *</label>
                <input type="text" name="student_name" value="{{ old('student_name', $project->student_name) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">NIM *</label>
                <input type="text" name="student_nim" value="{{ old('student_nim', $project->student_nim) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun *</label>
                <input type="number" name="year" value="{{ old('year', $project->year ?? date('Y')) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Program Studi</label>
            <select name="study_program_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">— Pilih Program Studi —</option>
                @foreach($studyPrograms as $program)
                    <option value="{{ $program->id }}" @selected(old('study_program_id', $project->study_program_id) == $program->id)>
                        {{ $program->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Tag Teknologi</label>
            @php($selectedTags = old('tags', $project->tags->pluck('id')->all()))
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $tag)
                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-slate-300 text-xs font-medium cursor-pointer hover:bg-slate-50">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags)) class="rounded text-indigo-600">
                        <span>#{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan Singkat *</label>
            <textarea name="summary" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('summary', $project->summary) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Lengkap *</label>
            <textarea name="description" rows="5" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">URL Demo</label>
                <input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" placeholder="https://..."
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">URL Repositori GitHub</label>
                <input type="url" name="repo_url" value="{{ old('repo_url', $project->repo_url) }}" placeholder="https://github.com/..."
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Thumbnail Proyek (opsional, maks 2MB)</label>
            <input type="file" name="thumbnail" accept="image/*" class="text-sm text-slate-600">
        </div>

        <div class="flex flex-wrap gap-5">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) class="rounded text-indigo-600">
                <span>Tampilkan sebagai Unggulan</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published ?? true)) class="rounded text-indigo-600">
                <span>Publikasikan</span>
            </label>
        </div>

        <div class="pt-3 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Simpan Proyek</button>
            <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
