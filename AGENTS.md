# AGENTS.md — Panduan Kerja Agen untuk Portal IICN

## Identitas Proyek
- **Nama Institusi:** Institut Informatika Cerdas Nusantara (IICN)
- **Nomor Project:** 14
- **Modul Khusus:** Portofolio Proyek Mahasiswa dengan Tag (`student_projects`, `tags`)
- **Rujukan Utama:** `docs/PRD.md`

## Stack Wajib
- **Framework:** Laravel 13
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database Lokal:** MySQL
- **Database Produksi:** PostgreSQL (Supabase — **Data API harus nonaktif**)
- **Storage Media:** Local public disk (dev) -> Supabase Storage (prod)
- **Deployment:** Vercel

## Aturan Arsitektur & Keamanan
1. **Role & Otorisasi:**
   - Hanya ada dua role: `admin` dan `editor`.
   - `admin` berhak mengakses seluruh modul admin termasuk `/admin/users`, `/admin/settings`, `/admin/study-programs`, dan `/admin/facilities`.
   - `editor` hanya boleh mengakses `/admin`, `/admin/news`, `/admin/announcements`, `/admin/projects`, dan `/admin/tags`.
   - Akses `editor` ke rute khusus `admin` (terutama manajemen pengguna) wajib mengembalikan HTTP `403`.
2. **Validasi & Integritas Data:**
   - Selalu lakukan validasi di sisi server menggunakan Form Request atau `$request->validate(...)`.
   - Semua konten publik berdetail (`news`, `announcements`, `study_programs`, `facilities`, `student_projects`, `tags`) wajib memiliki `slug` unik.
   - Daftar data publik dan admin wajib menggunakan paginasi (`paginate()`).
3. **Kerahasiaan:**
   - **Dilarang keras** mengunggah `.env`, API key, password, atau kredensial Supabase/Stitch ke GitHub. Pastikan `.env` ada di `.gitignore`.
4. **Responsivitas:**
   - Uji dan pastikan tampilan Blade + Tailwind CSS rapi di lebar **360 px** (mobile) dan **1366 px** (desktop) tanpa horizontal overflow.

## Perintah Penting
- Jalankan server lokal: `php artisan serve` dan `npm run dev`
- Jalankan migrasi & seeder: `php artisan migrate --seed`
- Jalankan pengujian (minimal 5 feature test): `php artisan test`

## Checklist Kualitas Kode
- Pisahkan logika otorisasi ke middleware/policy yang jelas.
- Gunakan eager loading (`with('tags', 'studyProgram')`) pada daftar `student_projects` untuk mencegah N+1 query.
- Pastikan komponen Blade reusable (navbar, footer, card proyek, badge tag, pagination) tertata rapi di `resources/views/components/`.
