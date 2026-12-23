@extends('layouts.admin')

@section('page-title', $tag->exists ? 'Edit Tag' : 'Tambah Tag')

@section('content')
<div class="max-w-lg bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <form action="{{ $tag->exists ? route('admin.tags.update', $tag) : route('admin.tags.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($tag->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Tag *</label>
            <input type="text" name="name" value="{{ old('name', $tag->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Slug (opsional)</label>
            <input type="text" name="slug" value="{{ old('slug', $tag->slug) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.tags.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
