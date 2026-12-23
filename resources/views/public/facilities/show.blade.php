@extends('layouts.public')

@section('title', $facility->name . ' — IICN')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('facilities.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">← Kembali ke Daftar Fasilitas</a>

    <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm">
        <span class="text-xs font-semibold text-indigo-600">{{ $facility->category }}</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 mb-3">{{ $facility->name }}</h1>
        @if($facility->capacity)
            <p class="text-sm text-slate-500 mb-4">Kapasitas: <span class="font-semibold text-slate-700">{{ $facility->capacity }}</span></p>
        @endif
        @if($facility->image)
            <img src="{{ $facility->image }}" alt="{{ $facility->name }}" class="w-full max-h-80 object-cover rounded-xl mb-6">
        @endif
        <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $facility->description }}</p>
    </div>
</section>
@endsection
