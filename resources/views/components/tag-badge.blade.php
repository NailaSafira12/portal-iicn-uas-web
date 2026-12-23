@props(['tag', 'active' => false])

<a href="{{ route('portfolio.index', ['tag' => $tag->slug]) }}"
   class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium transition {{ $active ? 'bg-[#BE185D] text-white' : 'bg-[#FCE7F3] text-[#9D174D] border border-[#F5DCE6] hover:bg-[#F9A8D4]/40' }}">
    #{{ $tag->name }}
</a>
