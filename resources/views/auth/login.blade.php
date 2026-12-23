@extends('layouts.public')

@section('title', 'Login Admin — IICN')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-[#F5DCE6] shadow-sm p-6 sm:p-8">
        <div class="text-center mb-6">
            <span class="inline-flex w-12 h-12 rounded-2xl bg-[#BE185D] text-white font-extrabold text-lg items-center justify-center mb-3">IICN</span>
            <h1 class="text-2xl font-extrabold text-[#4A1D34]">Masuk Panel Admin</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola konten portal &amp; portofolio mahasiswa</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-[#4A1D34] mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-[#F5DCE6] px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#BE185D]">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-[#4A1D34] mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-xl border border-[#F5DCE6] px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#BE185D]">
            </div>

            <div class="flex items-center gap-2">
                <input id="remember" type="checkbox" name="remember" class="rounded border-[#F5DCE6] text-[#BE185D]">
                <label for="remember" class="text-sm text-slate-600">Ingat saya</label>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#BE185D] hover:bg-[#9D174D] text-white font-semibold text-sm transition">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection
