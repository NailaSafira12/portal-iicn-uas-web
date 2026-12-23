@extends('layouts.public')

@section('title', $announcement->title . ' — Pengumuman IICN')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">← Kembali ke Daftar Pengumuman</a>

    <article class="mt-4 bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm">
        <div class="text-xs font-semibold text-cyan-700 mb-2">{{ optional($announcement->published_at)->translatedFormat('d F Y') }}</div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-5">{{ $announcement->title }}</h1>
        <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $announcement->content }}</div>

        @if($announcement->attachment_url)
            <div class="mt-6 pt-5 border-t border-slate-200">
                <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    Buka Lampiran ↗
                </a>
            </div>
        @endif
    </article>
</section>
@endsection
