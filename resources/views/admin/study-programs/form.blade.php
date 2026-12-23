@extends('layouts.admin')

@section('page-title', $program->exists ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <form action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($program->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Program Studi *</label>
                <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Slug (opsional)</label>
                <input type="text" name="slug" value="{{ old('slug', $program->slug) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Jenjang *</label>
                <input type="text" name="degree_level" value="{{ old('degree_level', $program->degree_level) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Akreditasi *</label>
                <input type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi *</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $program->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Prospek Karier</label>
            <textarea name="career_prospects" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('career_prospects', $program->career_prospects) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Gambar (opsional)</label>
            <input type="file" name="image" accept="image/*" class="text-sm text-slate-600">
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.study-programs.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
