# Prompt Frontend — Portal Institut Informatika Cerdas Nusantara (IICN)
*(Bukti Tugas 8 — Diturunkan dari `docs/PRD.md`)*

## Prompt yang Digunakan
> Bangun seluruh tampilan halaman publik **Portal Institut Informatika Cerdas Nusantara (IICN)** menggunakan **Laravel Blade, Tailwind CSS, dan Alpine.js** sesuai `docs/PRD.md`:
> 1. Gunakan palet warna Deep Tech Navy (`#0F172A`), Electric Indigo (`#4F46E5`), dan Cyan (`#06B6D4`) pada permukaan bersih putih (`#FFFFFF`) dan slate (`#F8FAFC`).
> 2. Buat komponen Blade reusable di `resources/views/components/` (navbar responsif dengan menu mobile Alpine.js, footer, card proyek mahasiswa, badge tag, card berita, dan paginasi).
> 3. Bangun halaman publik berikut dengan responsivitas rapi pada lebar **360 px** (mobile) dan **1366 px** (desktop) tanpa horizontal overflow:
>    - **Beranda (`/`)**: Hero section, Sambutan Rektor, Visi-Misi ringkas, Program Studi unggulan, **Portofolio Proyek Mahasiswa unggulan dengan tag** (modul khusus), Berita terbaru, Pengumuman terbaru, dan Fasilitas kampus.
>    - **Profil & Visi-Misi (`/profil`)**
>    - **Program Studi (`/program-studi` & `/program-studi/{slug}`)**
>    - **Fasilitas (`/fasilitas` & `/fasilitas/{slug}`)**
>    - **Berita (`/berita` & `/berita/{slug}`)**
>    - **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**
>    - **Portofolio Proyek Mahasiswa (`/portofolio` & `/portofolio/{slug}`)** — Modul Khusus dengan filter tag interaktif, pencarian judul/mahasiswa, paginasi, serta halaman detail lengkap (nama & NIM mahasiswa, prodi, tahun, tag, demo URL, repo URL).
