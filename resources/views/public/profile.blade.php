@extends('layouts.public')

@section('title', 'Profil & Visi Misi — ' . ($setting?->short_name ?? 'IICN'))

@section('content')
<section class="bg-[#4A1D34] text-white py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#F9A8D4]">Tentang Institusi</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">{{ $setting?->institution_name ?? 'Institut Informatika Cerdas Nusantara' }}</h1>
        <p class="text-pink-100/90 mt-2">{{ $setting?->tagline }}</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="bg-white rounded-2xl border border-[#F5DCE6] p-6 sm:p-8 shadow-sm">
        <h2 class="text-xl font-bold text-[#4A1D34] mb-3">Sambutan Rektor</h2>
        <p class="text-sm font-semibold text-[#BE185D] mb-3">{{ $setting?->rector_name }} — {{ $setting?->rector_title }}</p>
        <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $setting?->welcome_message }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#F5DCE6] p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl font-bold text-[#4A1D34] mb-3">Visi</h2>
            <p class="text-slate-600 leading-relaxed">{{ $setting?->vision }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#F5DCE6] p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl font-bold text-[#4A1D34] mb-3">Misi</h2>
            <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $setting?->mission }}</p>
        </div>
    </div>
</section>
@endsection
