@extends('layouts.public')

@section('title', 'Portofolio Proyek Mahasiswa — IICN')

@section('content')
<section class="bg-[#4A1D34] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#F9A8D4]">Modul Khusus &middot; Etalase Karya</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Portofolio Proyek Mahasiswa</h1>
        <p class="text-pink-100/90 mt-2 max-w-2xl">Jelajahi karya inovatif mahasiswa Institut Informatika Cerdas Nusantara berdasarkan tag teknologi.</p>

        <form action="{{ route('portfolio.index') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3 max-w-xl">
            @if($activeTag)
                <input type="hidden" name="tag" value="{{ $activeTag }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul proyek atau nama mahasiswa..."
                   class="flex-1 rounded-xl bg-white/10 border border-white/25 px-4 py-2.5 text-sm text-white placeholder-pink-200/70 focus:outline-none focus:ring-2 focus:ring-[#F9A8D4]">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#BE185D] hover:bg-[#9D174D] text-white font-semibold text-sm transition">
                Cari Proyek
            </button>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Tag Filter Pills --}}
    <div class="flex flex-wrap items-center gap-2 mb-8">
        <a href="{{ route('portfolio.index', array_filter(['q' => $search])) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $activeTag === '' ? 'bg-[#4A1D34] text-white' : 'bg-white border border-[#F5DCE6] text-[#4A1D34] hover:bg-[#FCE7F3]' }}">
            Semua Tag
        </a>
        @foreach($tags as $tag)
            <a href="{{ route('portfolio.index', array_filter(['tag' => $tag->slug, 'q' => $search])) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $activeTag === $tag->slug ? 'bg-[#BE185D] text-white' : 'bg-[#FCE7F3] border border-[#F5DCE6] text-[#9D174D] hover:bg-[#F9A8D4]/40' }}">
                #{{ $tag->name }} ({{ $tag->student_projects_count }})
            </a>
        @endforeach
    </div>

    @if($projects->isEmpty())
        <div class="bg-white rounded-2xl border border-[#F5DCE6] p-10 text-center text-slate-500">
            Belum ada proyek mahasiswa yang sesuai dengan filter saat ini.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $projects->links() }}
        </div>
    @endif
</section>
@endsection
