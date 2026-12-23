@extends('layouts.public')

@section('title', $project->title . ' — Portofolio IICN')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-[#BE185D]">Beranda</a>
        <span>/</span>
        <a href="{{ route('portfolio.index') }}" class="hover:text-[#BE185D]">Portofolio Proyek</a>
        <span>/</span>
        <span class="text-[#4A1D34] font-medium truncate">{{ $project->title }}</span>
    </nav>

    <article class="bg-white rounded-2xl border border-[#F5DCE6] overflow-hidden shadow-sm">
        @if($project->thumbnail)
            <img src="{{ $project->thumbnail }}" alt="{{ $project->title }}" class="w-full max-h-96 object-cover">
        @else
            <div class="w-full h-48 sm:h-64 bg-gradient-to-br from-[#4A1D34] via-[#831843] to-[#BE185D] p-8 flex items-end">
                <span class="px-3 py-1 rounded-lg bg-white/15 text-white text-xs font-semibold">
                    {{ $project->studyProgram?->name ?? 'Institut Informatika Cerdas Nusantara' }} &middot; {{ $project->year }}
                </span>
            </div>
        @endif

        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($project->tags as $tag)
                    <x-tag-badge :tag="$tag" />
                @endforeach
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#4A1D34] leading-tight mb-4">{{ $project->title }}</h1>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-[#FFF7FA] rounded-xl p-4 border border-[#F5DCE6] mb-6 text-sm">
                <div>
                    <div class="text-xs text-slate-500">Mahasiswa</div>
                    <div class="font-semibold text-[#4A1D34]">{{ $project->student_name }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">NIM</div>
                    <div class="font-semibold text-[#4A1D34]">{{ $project->student_nim }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Program Studi &amp; Tahun</div>
                    <div class="font-semibold text-[#4A1D34]">{{ $project->studyProgram?->name ?? '-' }} ({{ $project->year }})</div>
                </div>
            </div>

            <p class="text-base font-medium text-[#4A1D34] mb-4">{{ $project->summary }}</p>
            <div class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $project->description }}</div>

            @if($project->demo_url || $project->repo_url)
                <div class="mt-8 pt-6 border-t border-[#F5DCE6] flex flex-wrap gap-3">
                    @if($project->demo_url)
                        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl bg-[#BE185D] hover:bg-[#9D174D] text-white text-sm font-semibold transition">
                            Lihat Demo Langsung ↗
                        </a>
                    @endif
                    @if($project->repo_url)
                        <a href="{{ $project->repo_url }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl border border-[#F5DCE6] hover:bg-[#FCE7F3] text-[#4A1D34] text-sm font-semibold transition">
                            Repositori Kode ↗
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </article>

    @if($relatedProjects->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-bold text-[#4A1D34] mb-5">Proyek Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedProjects as $related)
                    <x-project-card :project="$related" />
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
