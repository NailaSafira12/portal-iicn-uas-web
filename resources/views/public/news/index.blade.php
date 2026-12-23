@extends('layouts.public')

@section('title', 'Berita Kampus — IICN')

@section('content')
<section class="bg-[#4A1D34] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#F9A8D4]">Publikasi</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Berita Kampus</h1>

        <form action="{{ route('news.index') }}" method="GET" class="mt-5 flex flex-col sm:flex-row gap-3 max-w-md">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita..."
                   class="flex-1 rounded-xl bg-white/10 border border-white/25 px-4 py-2 text-sm text-white placeholder-pink-200/70 focus:outline-none">
            <button type="submit" class="px-5 py-2 rounded-xl bg-[#BE185D] hover:bg-[#9D174D] text-white text-sm font-semibold">Cari</button>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($news as $item)
            <a href="{{ route('news.show', $item->slug) }}" class="bg-white rounded-2xl border border-[#F5DCE6] overflow-hidden hover:border-[#BE185D] hover:shadow-md transition flex flex-col">
                @if($item->thumbnail)
                    <img src="{{ $item->thumbnail }}" alt="{{ $item->title }}" class="w-full h-44 object-cover">
                @endif
                <div class="p-6 flex-1 flex flex-col">
                    <div class="text-xs text-slate-400 mb-2">{{ optional($item->published_at)->translatedFormat('d M Y') }}</div>
                    <h2 class="font-bold text-[#4A1D34] text-base mb-2">{{ $item->title }}</h2>
                    <p class="text-sm text-slate-600 line-clamp-3 flex-1">{{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 130) }}</p>
                </div>
            </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $news->links() }}</div>
</section>
@endsection
