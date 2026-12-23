@extends('layouts.public')

@section('title', 'Pengumuman — IICN')

@section('content')
<section class="bg-[#4A1D34] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#F9A8D4]">Informasi Akademik</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Pengumuman Resmi</h1>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-4">
    @foreach($announcements as $item)
        <a href="{{ route('announcements.show', $item->slug) }}" class="block bg-white rounded-2xl border border-[#F5DCE6] p-6 hover:border-[#BE185D] transition">
            <div class="text-xs font-semibold text-[#BE185D] mb-1">{{ optional($item->published_at)->translatedFormat('d F Y') }}</div>
            <h2 class="font-bold text-lg text-[#4A1D34] mb-1.5">{{ $item->title }}</h2>
            <p class="text-sm text-slate-600 line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 160) }}</p>
        </a>
    @endforeach
    <div class="pt-4">{{ $announcements->links() }}</div>
</section>
@endsection
