# Product Requirements Document (PRD)
## Portal Resmi Institut Informatika Cerdas Nusantara (IICN)

**Nomor Project:** 14  
**Jenis Institusi:** Institut Informatika  
**Modul Khusus:** Portofolio Proyek Mahasiswa dengan Tag (`student_projects`, `tags`)  
**Mata Kuliah:** Praktik Web (UAS Berbasis Project) — Program Studi Sistem Informasi Kota Cerdas  

---

## 1. Tujuan & Ringkasan Proyek
Membangun portal web resmi untuk **Institut Informatika Cerdas Nusantara (IICN)** yang menyajikan informasi profil institusi, program studi, fasilitas, berita, pengumuman, serta **modul khusus Portofolio Proyek Mahasiswa dengan Tag** sebagai etalase karya mahasiswa di bidang informatika. Portal memiliki halaman publik yang responsif (`360 px` dan `1366 px`) dan panel admin berbasis role (`admin` dan `editor`).

---

## 2. Tech Stack Wajib
- **Backend:** Laravel 13 (PHP)
- **Templating & Interaktivitas:** Blade + Tailwind CSS + Alpine.js
- **Database Lokal:** MySQL
- **Database Produksi:** PostgreSQL (Supabase, dengan **Data API nonaktif**)
- **Penyimpanan Media:** Lokal (`storage/app/public`) saat pengembangan, lalu **Supabase Storage** untuk produksi
- **Deployment Online:** Vercel
- **Testing:** PHPUnit / Laravel Feature Test (`php artisan test`)

---

## 3. Role & Hak Akses

| Role | Hak Akses | Batasan |
|---|---|---|
| **Admin** (`admin`) | Akses penuh ke seluruh modul: Manajemen Pengguna (`users`), Profil/Pengaturan Kampus, Program Studi, Fasilitas, Berita, Pengumuman, Portofolio Proyek Mahasiswa, dan Tag. | — |
| **Editor** (`editor`) | Mengelola konten publikasi: Berita (`news`), Pengumuman (`announcements`), Portofolio Proyek Mahasiswa (`student_projects`), dan Tag (`tags`). | **Ditolak (`403 Forbidden`)** pada Manajemen Pengguna (`users`), Profil/Pengaturan Kampus, Program Studi, dan Fasilitas. |

---

## 4. Fitur Publik
Semua halaman publik dapat diakses tanpa login, mendukung navigasi mobile (`360 px`) dan desktop (`1366 px`), serta menggunakan `slug` unik pada konten detail.

1. **Beranda (`/`)**
   - **Hero Section:** Judul utama, subjudul, tombol CTA (jelajahi portofolio & program studi), dan gambar latar/ilustrasi.
   - **Sambutan Pimpinan (Rektor):** Foto, nama, jabatan, dan pesan sambutan singkat.
   - **Visi & Misi Ringkas:** Tautan ke halaman lengkap profil kampus.
   - **Program Studi Unggulan:** Kartu ringkas program studi bidang informatika.
   - **Portofolio Proyek Mahasiswa Unggulan (Modul Khusus):** Menampilkan proyek terpilih beserta badge **tag** teknologi/bidang.
   - **Berita & Pengumuman Terbaru:** Ringkasan 3 berita dan 3 pengumuman terbaru.
   - **Fasilitas Kampus:** Cuplikan fasilitas unggulan (lab AI, lab jaringan, ruang kolaborasi, dll.).
   - **Footer:** Alamat kampus, kontak, tautan cepat, dan hak cipta.
2. **Profil & Visi-Misi (`/profil`)**
   - Sejarah singkat, sambutan lengkap pimpinan, visi, misi, dan tujuan institusi.
3. **Program Studi (`/program-studi` & `/program-studi/{slug}`)**
   - Daftar seluruh program studi (S1 Informatika, S1 Sistem Informasi Kota Cerdas, S1 Sains Data, dll.) dengan paginasi dan halaman detail (akreditasi, deskripsi, prospek karier).
4. **Fasilitas (`/fasilitas` & `/fasilitas/{slug}`)**
   - Daftar fasilitas kampus dengan paginasi dan halaman detail (kategori, kapasitas, deskripsi, foto).
5. **Berita (`/berita` & `/berita/{slug}`)**
   - Daftar berita dengan paginasi dan pencarian judul, serta halaman detail berita.
6. **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**
   - Daftar pengumuman akademik/kemahasiswaan dengan paginasi dan halaman detail.
7. **Portofolio Proyek Mahasiswa — Modul Khusus (`/portofolio` & `/portofolio/{slug}`)**
   - Daftar portofolio proyek mahasiswa dengan **paginasi**, **filter berdasarkan tag** (misal: `Laravel`, `AI`, `IoT`, `Mobile`, `UI/UX`), dan **pencarian judul/nama mahasiswa**.
   - Halaman detail proyek: judul, nama & NIM mahasiswa, program studi, tahun, daftar tag (dapat diklik untuk filter), deskripsi lengkap, gambar/thumbnail, tautan demo, dan tautan repositori.

---

## 5. Fitur Admin (`/admin`)
Dilindungi middleware autentikasi (`auth`) dan pengecekan role (`role:admin` / `role:admin,editor`).

1. **Autentikasi (`/login`, `/logout`)**
   - Login berbasis email & password dengan validasi server.
2. **Dashboard Admin (`/admin`)**
   - Ringkasan jumlah berita, pengumuman, program studi, fasilitas, proyek mahasiswa, dan tag.
3. **Manajemen Berita (`/admin/news`)** — *Admin & Editor*
   - CRUD lengkap dengan validasi server, auto-generate/validasi slug unik, upload gambar thumbnail, status publikasi, dan paginasi.
4. **Manajemen Pengumuman (`/admin/announcements`)** — *Admin & Editor*
   - CRUD lengkap dengan validasi server, slug unik, status publikasi, dan paginasi.
5. **Manajemen Portofolio Proyek Mahasiswa (`/admin/projects`)** — *Admin & Editor (Modul Khusus)*
   - CRUD proyek mahasiswa (`student_projects`) dengan pemilihan multi-tag (`tags`), upload thumbnail, validasi URL demo/repo, slug unik, status unggulan (`is_featured`), status publikasi, dan paginasi.
6. **Manajemen Tag (`/admin/tags`)** — *Admin & Editor (Modul Khusus)*
   - CRUD tag (`tags`) dengan validasi nama & slug unik serta paginasi.
7. **Manajemen Program Studi (`/admin/study-programs`)** — *Khusus Admin*
   - CRUD program studi dengan validasi server, slug unik, upload gambar, dan paginasi.
8. **Manajemen Fasilitas (`/admin/facilities`)** — *Khusus Admin*
   - CRUD fasilitas dengan validasi server, slug unik, upload gambar, dan paginasi.
9. **Pengaturan Profil Kampus (`/admin/settings`)** — *Khusus Admin*
   - Edit konten Hero, Sambutan Rektor, Visi, dan Misi.
10. **Manajemen Pengguna (`/admin/users`)** — *Khusus Admin*
    - CRUD akun pengguna beserta penetapan role (`admin` atau `editor`). Akses `editor` ke rute ini **wajib ditolak dengan HTTP `403`**.

---

## 6. Desain Data (Database Schema)
Minimal 4 tabel utama selain `users`, mencakup tabel modul khusus `student_projects` dan `tags`:

1. **`users`**
   - `id`, `name`, `email` (unique), `password`, `role` (`admin` | `editor`, default `editor`), `timestamps`
2. **`site_settings`**
   - `id`, `institution_name`, `tagline`, `hero_title`, `hero_subtitle`, `hero_image`, `rector_name`, `rector_title`, `rector_photo`, `welcome_message`, `vision`, `mission`, `address`, `email`, `phone`, `timestamps`
3. **`study_programs`**
   - `id`, `name`, `slug` (unique), `degree_level`, `accreditation`, `description`, `career_prospects`, `image`, `timestamps`
4. **`facilities`**
   - `id`, `name`, `slug` (unique), `category`, `capacity`, `description`, `image`, `timestamps`
5. **`news`**
   - `id`, `title`, `slug` (unique), `excerpt`, `content`, `thumbnail`, `is_published`, `published_at`, `user_id` (FK -> `users.id`), `timestamps`
6. **`announcements`**
   - `id`, `title`, `slug` (unique), `content`, `attachment_url`, `is_published`, `published_at`, `user_id` (FK -> `users.id`), `timestamps`
7. **`student_projects`** *(Modul Khusus)*
   - `id`, `title`, `slug` (unique), `student_name`, `student_nim`, `study_program_id` (nullable FK -> `study_programs.id`), `summary`, `description`, `thumbnail`, `demo_url`, `repo_url`, `year`, `is_featured`, `is_published`, `user_id` (FK -> `users.id`), `timestamps`
8. **`tags`** *(Modul Khusus)*
   - `id`, `name`, `slug` (unique), `timestamps`
9. **`student_project_tag`** *(Pivot Modul Khusus)*
   - `student_project_id` (FK -> `student_projects.id`, cascade delete), `tag_id` (FK -> `tags.id`, cascade delete), primary key gabungan.

---

## 7. Kriteria Selesai (Definition of Done)
- Seluruh halaman publik (termasuk modul khusus Portofolio Proyek Mahasiswa dengan filter tag) tampil rapi dan responsif pada lebar **360 px** dan **1366 px**.
- Seluruh CRUD admin dan otorisasi role (`admin` vs `editor`) berfungsi dengan validasi server, paginasi, dan slug unik.
- Minimal **5 feature test** lulus melalui `php artisan test`, termasuk pengujian bahwa user ber-role `editor` mendapatkan respons **`403`** saat mengakses `/admin/users`.
- Database produksi berjalan di **PostgreSQL Supabase** dengan **Data API nonaktif**, dan unggahan gambar tersimpan di **Supabase Storage**.
- Aplikasi berhasil di-deploy ke **Vercel**, dapat diakses publik tanpa login, dan fitur publik maupun admin berfungsi normal.
- Tidak ada `.env`, API key, atau kredensial rahasia yang terunggah ke GitHub.
