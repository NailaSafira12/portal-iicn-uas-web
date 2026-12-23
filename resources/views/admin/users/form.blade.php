@extends('layouts.admin')

@section('page-title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="max-w-lg bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($user->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Role *</label>
            <select name="role" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi {{ $user->exists ? '(kosongkan jika tidak diubah)' : '*' }}</label>
            <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
