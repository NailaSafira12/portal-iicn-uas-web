# Prompt Backend — Portal Institut Informatika Cerdas Nusantara (IICN)
*(Bukti Tugas 9 — Diturunkan dari `docs/PRD.md`)*

## Prompt yang Digunakan
> Bangun seluruh backend **Portal Institut Informatika Cerdas Nusantara (IICN)** menggunakan **Laravel** sesuai `docs/PRD.md` dan `AGENTS.md`:
> 1. Buat migrasi untuk `users` (dengan kolom `role` bernilai `admin` atau `editor`), `site_settings`, `study_programs`, `facilities`, `news`, `announcements`, serta tabel modul khusus `student_projects`, `tags`, dan pivot `student_project_tag`. Semua konten publik berdetail memiliki `slug` unik.
> 2. Buat Model Eloquent beserta relasi dan eager loading (`with('tags', 'studyProgram')` pada `student_projects` untuk mencegah N+1 query).
> 3. Buat Seeder data realistis untuk IICN (akun `admin` dan `editor`, pengaturan kampus, 3 program studi, 4 fasilitas, 6 berita, 5 pengumuman, 8 tag, dan 8 portofolio proyek mahasiswa).
> 4. Implementasikan autentikasi (`/login`, `/logout`) dan middleware role (`EnsureUserHasRole`):
>    - `admin` dapat mengakses seluruh modul `/admin/*`.
>    - `editor` hanya dapat mengakses `/admin`, `/admin/news`, `/admin/announcements`, `/admin/projects`, dan `/admin/tags`.
>    - Akses `editor` ke `/admin/users`, `/admin/settings`, `/admin/study-programs`, atau `/admin/facilities` wajib ditolak dengan HTTP **403**.
> 5. Bangun CRUD Admin dengan validasi sisi server, paginasi, slug unik otomatis, dan abstraksi upload media (`MediaStorageService`) yang mendukung disk `public` lokal maupun **Supabase Storage** untuk produksi.
> 6. Buat minimal 5 Feature Test di `tests/Feature/`, termasuk pengujian otorisasi `editor` mendapat `403` pada `/admin/users`, filter tag portofolio publik, CRUD proyek mahasiswa dengan tag, dan validasi slug unik.
