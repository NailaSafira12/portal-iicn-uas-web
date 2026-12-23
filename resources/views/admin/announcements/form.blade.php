@extends('layouts.admin')

@section('page-title', $announcement->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <form action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
          method="POST" class="space-y-4">
        @csrf
        @if($announcement->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Pengumuman *</label>
            <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Slug (opsional)</label>
            <input type="text" name="slug" value="{{ old('slug', $announcement->slug) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Isi Pengumuman *</label>
            <textarea name="content" rows="6" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $announcement->content) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Tautan Lampiran (opsional)</label>
            <input type="url" name="attachment_url" value="{{ old('attachment_url', $announcement->attachment_url) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published ?? true)) class="rounded text-indigo-600">
            <span>Publikasikan</span>
        </label>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.announcements.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
