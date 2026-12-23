<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-[#F5DCE6]" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#4A1D34] to-[#BE185D] text-white font-extrabold text-sm flex items-center justify-center shadow-sm">
                {{ $siteSetting?->short_name ?? 'IICN' }}
            </span>
            <div class="leading-tight">
                <div class="font-bold text-[#4A1D34] text-sm sm:text-base">{{ $siteSetting?->short_name ?? 'IICN' }}</div>
                <div class="hidden sm:block text-[11px] text-slate-500">Institut Informatika Cerdas Nusantara</div>
            </div>
        </a>

        <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-slate-600">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#BE185D] font-semibold' : 'hover:text-[#4A1D34]' }}">Beranda</a>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'text-[#BE185D] font-semibold' : 'hover:text-[#4A1D34]' }}">Profil</a>
            <a href="{{ route('study-programs.index') }}" class="{{ request()->routeIs('study-programs.*') ? 'text-[#BE185D] font-semibold' : 'hover:text-[#4A1D34]' }}">Program Studi</a>
            <a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'text-[#BE185D] font-semibold' : 'hover:text-[#4A1D34]' }}">Portofolio Proyek</a>
            <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'text-[#BE185D] font-semibold' : 'hover:text-[#4A1D34]' }}">Berita</a>
            <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') ? 'text-[#BE185D] font-semibold' : 'hover:text-[#4A1D34]' }}">Pengumuman</a>
            <a href="{{ route('facilities.index') }}" class="{{ request()->routeIs('facilities.*') ? 'text-[#BE185D] font-semibold' : 'hover:text-[#4A1D34]' }}">Fasilitas</a>
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-lg bg-[#BE185D] text-white text-xs font-semibold hover:bg-[#9D174D] transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-lg border border-[#F5DCE6] text-[#4A1D34] text-xs font-semibold hover:bg-[#FCE7F3] transition">
                    Login Admin
                </a>
            @endauth

            <button @click="open = !open" type="button" class="lg:hidden p-2 rounded-lg border border-[#F5DCE6] text-[#4A1D34] hover:bg-[#FCE7F3]" aria-label="Menu navigasi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu (360px friendly) --}}
    <div x-show="open" x-cloak class="lg:hidden border-t border-[#F5DCE6] bg-white px-4 py-3 space-y-1 text-sm">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-[#FFF7FA] font-medium">Beranda</a>
        <a href="{{ route('profile') }}" class="block px-3 py-2 rounded-lg hover:bg-[#FFF7FA] font-medium">Profil &amp; Visi Misi</a>
        <a href="{{ route('study-programs.index') }}" class="block px-3 py-2 rounded-lg hover:bg-[#FFF7FA] font-medium">Program Studi</a>
        <a href="{{ route('portfolio.index') }}" class="block px-3 py-2 rounded-lg bg-[#FCE7F3] text-[#9D174D] font-semibold">Portofolio Proyek</a>
        <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-lg hover:bg-[#FFF7FA] font-medium">Berita</a>
        <a href="{{ route('announcements.index') }}" class="block px-3 py-2 rounded-lg hover:bg-[#FFF7FA] font-medium">Pengumuman</a>
        <a href="{{ route('facilities.index') }}" class="block px-3 py-2 rounded-lg hover:bg-[#FFF7FA] font-medium">Fasilitas</a>
        <div class="pt-2 border-t border-[#F5DCE6]">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block text-center px-3 py-2 rounded-lg bg-[#BE185D] text-white font-semibold">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" class="block text-center px-3 py-2 rounded-lg border border-[#F5DCE6] text-[#4A1D34] font-semibold">Login Admin</a>
            @endauth
        </div>
    </div>
</header>
