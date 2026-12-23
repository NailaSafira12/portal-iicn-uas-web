@extends('layouts.admin')

@section('page-title', $article->exists ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <form action="{{ $article->exists ? route('admin.news.update', $article) : route('admin.news.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($article->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Berita *</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Slug (opsional)</label>
            <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan</label>
            <textarea name="excerpt" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('excerpt', $article->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Isi Berita *</label>
            <textarea name="content" rows="6" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $article->content) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Thumbnail (opsional)</label>
            <input type="file" name="thumbnail" accept="image/*" class="text-sm text-slate-600">
        </div>

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published ?? true)) class="rounded text-indigo-600">
            <span>Publikasikan</span>
        </label>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.news.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
