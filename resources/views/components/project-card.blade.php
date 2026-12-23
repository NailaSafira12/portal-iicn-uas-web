@props(['project'])

<article class="bg-white rounded-2xl border border-[#F5DCE6] overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
    <a href="{{ route('portfolio.show', $project->slug) }}" class="block aspect-video bg-gradient-to-br from-[#4A1D34] via-[#831843] to-[#BE185D] relative overflow-hidden">
        @if($project->thumbnail)
            <img src="{{ $project->thumbnail }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full p-5 flex flex-col justify-between text-white">
                <span class="self-start px-2.5 py-1 rounded-md bg-white/15 backdrop-blur text-[11px] font-semibold">
                    {{ $project->studyProgram?->name ?? 'Informatika' }} &middot; {{ $project->year }}
                </span>
                <div class="text-sm font-semibold text-[#F9A8D4] line-clamp-1">{{ $project->student_name }}</div>
            </div>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex flex-wrap gap-1.5 mb-3">
            @foreach($project->tags as $tag)
                <x-tag-badge :tag="$tag" />
            @endforeach
        </div>

        <h3 class="font-bold text-[#4A1D34] text-base leading-snug mb-2">
            <a href="{{ route('portfolio.show', $project->slug) }}" class="hover:text-[#BE185D] transition">
                {{ $project->title }}
            </a>
        </h3>

        <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $project->summary }}</p>

        <div class="pt-3 border-t border-[#F5DCE6] flex items-center justify-between text-xs text-slate-500">
            <span class="font-medium text-[#4A1D34] truncate">{{ $project->student_name }}</span>
            <a href="{{ route('portfolio.show', $project->slug) }}" class="text-[#BE185D] font-semibold shrink-0 hover:underline">
                Detail →
            </a>
        </div>
    </div>
</article>
