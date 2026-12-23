@extends('layouts.public')

@section('title', ($setting?->institution_name ?? 'IICN') . ' — Portal Resmi')

@section('content')
{{-- Hero Section --}}
<section class="bg-gradient-to-br from-[#4A1D34] via-[#6D284B] to-[#831843] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-5">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#F9A8D4]/20 border border-[#F9A8D4]/40 text-[#FCE7F3] text-xs font-semibold">
                Institut Informatika &amp; Inovasi Kota Cerdas
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                {{ $setting?->hero_title ?? 'Membangun Masa Depan Digital & Inovasi Kota Cerdas Nusantara' }}
            </h1>
            <p class="text-pink-100/90 text-base sm:text-lg leading-relaxed max-w-2xl">
                {{ $setting?->hero_subtitle ?? 'Institut Informatika Cerdas Nusantara (IICN) memadukan riset kecerdasan buatan, rekayasa perangkat lunak, dan teknologi kota cerdas.' }}
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('portfolio.index') }}" class="px-5 py-3 rounded-xl bg-[#BE185D] hover:bg-[#9D174D] text-white font-semibold text-sm shadow-sm transition">
                    Jelajahi Portofolio Mahasiswa
                </a>
                <a href="{{ route('study-programs.index') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                    Lihat Program Studi
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-2xl bg-white/10 border border-[#F9A8D4]/25 p-6 backdrop-blur space-y-4">
                @if($setting?->hero_image)
                    <img src="{{ $setting->hero_image }}" alt="Kampus IICN" class="w-full h-56 object-cover rounded-xl">
                @else
                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="rounded-xl bg-white/10 p-4 border border-white/10">
                            <div class="text-2xl font-extrabold text-[#F9A8D4]">{{ $studyPrograms->count() }}+</div>
                            <div class="text-xs text-pink-100 mt-1">Program Studi</div>
                        </div>
                        <div class="rounded-xl bg-white/10 p-4 border border-white/10">
                            <div class="text-2xl font-extrabold text-[#FCE7F3]">{{ $featuredProjects->count() }}+</div>
                            <div class="text-xs text-pink-100 mt-1">Karya Mahasiswa</div>
                        </div>
                        <div class="rounded-xl bg-white/10 p-4 border border-white/10">
                            <div class="text-2xl font-extrabold text-[#F9A8D4]">{{ $facilities->count() }}</div>
                            <div class="text-xs text-pink-100 mt-1">Fasilitas Modern</div>
                        </div>
                        <div class="rounded-xl bg-white/10 p-4 border border-white/10">
                            <div class="text-2xl font-extrabold text-[#FCE7F3]">100%</div>
                            <div class="text-xs text-pink-100 mt-1">Berbasis Proyek</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Sambutan Rektor & Visi Misi --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-[#F5DCE6] p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row gap-6 items-start">
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-[#BE185D] to-[#F9A8D4] text-white font-extrabold text-2xl flex items-center justify-center shrink-0 overflow-hidden">
            @if($setting?->rector_photo)
                <img src="{{ $setting->rector_photo }}" alt="{{ $setting->rector_name }}" class="w-full h-full object-cover">
            @else
                {{ mb_substr($setting?->rector_name ?? 'R', 0, 1) }}
            @endif
        </div>
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-[#BE185D]">Sambutan Pimpinan</span>
            <h2 class="text-xl font-bold text-[#4A1D34] mt-1">{{ $setting?->rector_name ?? 'Prof. Dr. Ir. Bagus Pratama, M.Kom.' }}</h2>
            <p class="text-xs text-slate-500 mb-3">{{ $setting?->rector_title ?? 'Rektor IICN' }}</p>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $setting?->welcome_message }}</p>
        </div>
    </div>

    <div class="lg:col-span-5 bg-[#4A1D34] text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-[#F9A8D4]">Visi &amp; Misi</span>
            <h2 class="text-xl font-bold mt-1 mb-3">Arah Pengembangan Kampus</h2>
            <p class="text-sm text-pink-100/90 leading-relaxed">{{ $setting?->vision }}</p>
        </div>
        <div class="pt-5">
            <a href="{{ route('profile') }}" class="inline-flex items-center text-sm font-semibold text-[#F9A8D4] hover:text-white">
                Baca Profil &amp; Misi Lengkap →
            </a>
        </div>
    </div>
</section>

{{-- Modul Khusus: Portofolio Proyek Mahasiswa --}}
<section class="bg-white border-y border-[#F5DCE6] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#BE185D]">Etalase Karya</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A1D34] mt-1">Portofolio Proyek Mahasiswa</h2>
                <p class="text-sm text-slate-600 mt-1">Inovasi teknologi web, AI, IoT, dan kota cerdas hasil karya mahasiswa IICN.</p>
            </div>
            <a href="{{ route('portfolio.index') }}" class="text-sm font-semibold text-[#BE185D] hover:underline shrink-0">
                Lihat Semua Portofolio →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProjects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    </div>
</section>

{{-- Program Studi --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-[#BE185D]">Akademik</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A1D34] mt-1">Program Studi Unggulan</h2>
        </div>
        <a href="{{ route('study-programs.index') }}" class="text-sm font-semibold text-[#BE185D] hover:underline">Semua Program Studi →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($studyPrograms as $program)
            <a href="{{ route('study-programs.show', $program->slug) }}" class="bg-white rounded-2xl border border-[#F5DCE6] p-6 hover:border-[#BE185D] hover:shadow-md transition flex flex-col">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="px-2.5 py-1 rounded-md bg-[#FCE7F3] text-[#9D174D] text-xs font-bold">{{ $program->degree_level }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
                </div>
                <h3 class="font-bold text-lg text-[#4A1D34] mb-2">{{ $program->name }}</h3>
                <p class="text-sm text-slate-600 line-clamp-3 flex-1">{{ $program->description }}</p>
                <span class="mt-4 text-xs font-semibold text-[#BE185D]">Pelajari Kurikulum →</span>
            </a>
        @endforeach
    </div>
</section>

{{-- Berita & Pengumuman --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-7">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#4A1D34]">Berita Terbaru</h2>
            <a href="{{ route('news.index') }}" class="text-sm font-semibold text-[#BE185D] hover:underline">Semua Berita →</a>
        </div>
        <div class="space-y-4">
            @foreach($latestNews as $item)
                <a href="{{ route('news.show', $item->slug) }}" class="block bg-white rounded-2xl border border-[#F5DCE6] p-5 hover:border-[#BE185D] transition">
                    <div class="text-xs text-slate-400 mb-1">{{ optional($item->published_at)->translatedFormat('d M Y') }}</div>
                    <h3 class="font-bold text-[#4A1D34] text-base mb-1.5">{{ $item->title }}</h3>
                    <p class="text-sm text-slate-600 line-clamp-2">{{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 120) }}</p>
                </a>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#4A1D34]">Pengumuman</h2>
            <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-[#BE185D] hover:underline">Semua →</a>
        </div>
        <div class="bg-white rounded-2xl border border-[#F5DCE6] divide-y divide-[#F5DCE6]">
            @foreach($latestAnnouncements as $ann)
                <a href="{{ route('announcements.show', $ann->slug) }}" class="block p-5 hover:bg-[#FFF7FA] transition">
                    <div class="text-xs font-semibold text-[#BE185D] mb-1">{{ optional($ann->published_at)->translatedFormat('d M Y') }}</div>
                    <h3 class="font-bold text-[#4A1D34] text-sm leading-snug">{{ $ann->title }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Fasilitas Kampus --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl sm:text-2xl font-extrabold text-[#4A1D34]">Fasilitas Kampus</h2>
        <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-[#BE185D] hover:underline">Semua Fasilitas →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($facilities as $facility)
            <a href="{{ route('facilities.show', $facility->slug) }}" class="bg-white rounded-2xl border border-[#F5DCE6] p-5 hover:border-[#BE185D] transition">
                <span class="text-xs font-semibold text-[#BE185D]">{{ $facility->category }}</span>
                <h3 class="font-bold text-[#4A1D34] text-base mt-1 mb-2">{{ $facility->name }}</h3>
                <p class="text-xs text-slate-600 line-clamp-2">{{ $facility->description }}</p>
            </a>
        @endforeach
    </div>
</section>
@endsection
