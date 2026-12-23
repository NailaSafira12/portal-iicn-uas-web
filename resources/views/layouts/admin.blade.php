<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') — {{ $siteSetting?->short_name ?? 'IICN' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF7FA] text-[#4A1D34] font-sans antialiased overflow-x-hidden" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-[#4A1D34] text-pink-50 transition-transform duration-200 flex flex-col lg:static lg:shrink-0">
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-bold tracking-tight text-white">
                    <span class="w-8 h-8 rounded-lg bg-[#BE185D] flex items-center justify-center text-sm font-extrabold">II</span>
                    <span>Panel {{ $siteSetting?->short_name ?? 'IICN' }}</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-pink-200 hover:text-white p-1">✕</button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Dashboard
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Modul Khusus</div>
                <a href="{{ route('admin.projects.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.projects.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Portofolio Proyek
                </a>
                <a href="{{ route('admin.tags.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.tags.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Tag Proyek
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Konten Publikasi</div>
                <a href="{{ route('admin.news.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.news.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Berita
                </a>
                <a href="{{ route('admin.announcements.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.announcements.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Pengumuman
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Khusus Admin</div>
                    <a href="{{ route('admin.study-programs.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.study-programs.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Program Studi
                    </a>
                    <a href="{{ route('admin.facilities.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.facilities.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Fasilitas
                    </a>
                    <a href="{{ route('admin.settings.edit') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Pengaturan Kampus
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Manajemen Pengguna
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs text-slate-400 space-y-2">
                <a href="{{ route('home') }}" target="_blank" class="block text-cyan-400 hover:underline">Lihat Portal Publik ↗</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left text-rose-400 hover:text-rose-300 font-medium">Keluar</button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Buka menu">
                        ☰
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="hidden sm:inline text-sm text-slate-600">{{ auth()->user()->name }}</span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase {{ auth()->user()->isAdmin() ? 'bg-indigo-100 text-indigo-700' : 'bg-cyan-100 text-cyan-800' }}">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if(session('success'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
