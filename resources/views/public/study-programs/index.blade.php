@extends('layouts.public')

@section('title', 'Program Studi — IICN')

@section('content')
<section class="bg-[#4A1D34] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#F9A8D4]">Akademik</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Program Studi</h1>
        <p class="text-pink-100/90 mt-2">Pilihan program studi unggulan di Institut Informatika Cerdas Nusantara.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($studyPrograms as $program)
            <a href="{{ route('study-programs.show', $program->slug) }}" class="bg-white rounded-2xl border border-[#F5DCE6] p-6 hover:border-[#BE185D] hover:shadow-md transition flex flex-col">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="px-2.5 py-1 rounded-md bg-[#FCE7F3] text-[#9D174D] text-xs font-bold">{{ $program->degree_level }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
                </div>
                <h2 class="font-bold text-lg text-[#4A1D34] mb-2">{{ $program->name }}</h2>
                <p class="text-sm text-slate-600 flex-1">{{ $program->description }}</p>
                <span class="mt-4 text-xs font-semibold text-[#BE185D]">Lihat Detail →</span>
            </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $studyPrograms->links() }}</div>
</section>
@endsection
