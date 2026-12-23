@extends('layouts.public')

@section('title', 'Fasilitas Kampus — IICN')

@section('content')
<section class="bg-[#4A1D34] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#F9A8D4]">Sarana &amp; Prasarana</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Fasilitas Kampus</h1>
        <p class="text-pink-100/90 mt-2">Fasilitas penunjang riset, praktikum, dan kolaborasi mahasiswa IICN.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($facilities as $facility)
            <a href="{{ route('facilities.show', $facility->slug) }}" class="bg-white rounded-2xl border border-[#F5DCE6] p-6 hover:border-[#BE185D] hover:shadow-md transition flex flex-col">
                <span class="text-xs font-semibold text-[#BE185D] mb-2">{{ $facility->category }}</span>
                <h2 class="font-bold text-lg text-[#4A1D34] mb-2">{{ $facility->name }}</h2>
                <p class="text-sm text-slate-600 flex-1">{{ $facility->description }}</p>
                @if($facility->capacity)
                    <div class="mt-4 pt-3 border-t border-[#F5DCE6] text-xs text-slate-500">Kapasitas: {{ $facility->capacity }}</div>
                @endif
            </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $facilities->links() }}</div>
</section>
@endsection
