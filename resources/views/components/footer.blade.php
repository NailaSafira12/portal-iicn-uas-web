<footer class="bg-[#4A1D34] text-pink-100 mt-16 border-t border-[#6D284B]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <div class="flex items-center gap-2.5 text-white font-bold text-lg mb-3">
                <span class="w-8 h-8 rounded-lg bg-[#BE185D] flex items-center justify-center text-xs font-extrabold">
                    {{ $siteSetting?->short_name ?? 'IICN' }}
                </span>
                <span>{{ $siteSetting?->institution_name ?? 'Institut Informatika Cerdas Nusantara' }}</span>
            </div>
            <p class="text-sm text-pink-200/80 leading-relaxed">
                {{ $siteSetting?->tagline ?? 'Mencetak Talenta Digital & Inovator Kota Cerdas' }}
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Tautan Cepat</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('profile') }}" class="hover:text-[#F9A8D4] transition">Profil &amp; Visi Misi</a></li>
                <li><a href="{{ route('study-programs.index') }}" class="hover:text-[#F9A8D4] transition">Program Studi</a></li>
                <li><a href="{{ route('portfolio.index') }}" class="hover:text-[#F9A8D4] transition">Portofolio Proyek Mahasiswa</a></li>
                <li><a href="{{ route('facilities.index') }}" class="hover:text-[#F9A8D4] transition">Fasilitas Kampus</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Kontak Kampus</h3>
            <ul class="space-y-2 text-sm text-pink-200/80">
                <li>{{ $siteSetting?->address ?? 'Jl. Teknologi Cerdas No. 14, Nusantara' }}</li>
                <li>Email: {{ $siteSetting?->email ?? 'humas@iicn.ac.id' }}</li>
                <li>Telepon: {{ $siteSetting?->phone ?? '(0511) 7788-9900' }}</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 py-5 text-center text-xs text-pink-200/70 px-4">
        &copy; {{ date('Y') }} {{ $siteSetting?->institution_name ?? 'Institut Informatika Cerdas Nusantara' }}. Seluruh hak cipta dilindungi.
    </div>
</footer>
