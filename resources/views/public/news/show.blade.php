@extends('layouts.public')

@section('title', $article->title . ' — Berita IICN')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('news.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">← Kembali ke Daftar Berita</a>

    <article class="mt-4 bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm">
        <div class="text-xs text-slate-400 mb-2">{{ optional($article->published_at)->translatedFormat('d F Y') }}</div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-5">{{ $article->title }}</h1>
        @if($article->thumbnail)
            <img src="{{ $article->thumbnail }}" alt="{{ $article->title }}" class="w-full max-h-96 object-cover rounded-xl mb-6">
        @endif
        <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $article->content }}</div>
    </article>
</section>
@endsection
