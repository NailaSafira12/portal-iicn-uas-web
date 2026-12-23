@extends('layouts.public')

@section('title', $program->name . ' — IICN')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('study-programs.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">← Kembali ke Daftar Program Studi</a>

    <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm">
        <div class="flex flex-wrap items-center gap-2 mb-3">
            <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 text-xs font-bold">{{ $program->degree_level }}</span>
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-4">{{ $program->name }}</h1>
        <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $program->description }}</p>

        @if($program->career_prospects)
            <div class="mt-6 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <h2 class="text-sm font-bold text-slate-900 mb-1">Prospek Karier Lulusan</h2>
                <p class="text-sm text-slate-600">{{ $program->career_prospects }}</p>
            </div>
        @endif
    </div>

    @if($projects->isNotEmpty())
        <div class="mt-10">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Karya Mahasiswa {{ $program->name }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
