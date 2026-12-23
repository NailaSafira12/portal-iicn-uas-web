@extends('layouts.admin')

@section('page-title', 'Pengaturan Profil Kampus')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Institusi *</label>
                <input type="text" name="institution_name" value="{{ old('institution_name', $setting->institution_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Singkatan *</label>
                <input type="text" name="short_name" value="{{ old('short_name', $setting->short_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Tagline</label>
            <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Hero *</label>
            <input type="text" name="hero_title" value="{{ old('hero_title', $setting->hero_title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Subjudul Hero</label>
            <textarea name="hero_subtitle" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Rektor *</label>
                <input type="text" name="rector_name" value="{{ old('rector_name', $setting->rector_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Jabatan Rektor *</label>
                <input type="text" name="rector_title" value="{{ old('rector_title', $setting->rector_title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Sambutan Rektor *</label>
            <textarea name="welcome_message" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('welcome_message', $setting->welcome_message) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Visi *</label>
            <textarea name="vision" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('vision', $setting->vision) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Misi *</label>
            <textarea name="mission" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('mission', $setting->mission) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-3">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Kampus</label>
                <input type="text" name="address" value="{{ old('address', $setting->address) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
