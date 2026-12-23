# Panduan Lengkap: Supabase, GitHub, & Deploy ke Vercel
*(Untuk Tugas 10, 11, dan 12 — Portal IICN Project No. 14)*

Ikuti langkah-langkah ini secara berurutan. Setiap bagian menandai **tangkapan layar (screenshot)** apa saja yang perlu Anda simpan untuk laporan PDF.

---

## Bagian 1: Setup Supabase (Tugas 10)

### 1.1 Buat Proyek Baru
1. Buka [https://supabase.com/dashboard](https://supabase.com/dashboard) dan login.
2. Klik **New Project**.
3. Pilih Organization Anda, isi:
   - **Name:** `iicn-portal`
   - **Database Password:** buat password yang kuat dan **catat baik-baik** (nanti dipakai di `.env` dan Vercel).
   - **Region:** pilih `Southeast Asia (Singapore)` agar cepat dari Indonesia.
4. Klik **Create new project** dan tunggu 1–2 menit sampai statusnya **Active**.

### 1.2 Nonaktifkan Data API (Wajib sesuai aturan soal!)
1. Di menu sebelah kiri Supabase, klik ikon **Settings** (roda gigi paling bawah) → pilih **Data API**.
2. Pada bagian **Enable Data API**, geser tombolnya menjadi **OFF / Nonaktif**, lalu klik **Save**.
3. 📸 **Ambil Screenshot #1:** Halaman *Data API* yang menunjukkan statusnya sudah **nonaktif** (untuk bukti Tugas 10).

### 1.3 Buat Bucket Storage untuk Gambar (Tugas 11)
1. Di menu sebelah kiri Supabase, klik **Storage**.
2. Klik **New bucket**:
   - **Name of bucket:** `portal-media`
   - Centang **Public bucket** (agar gambar berita/proyek bisa tampil di halaman publik).
   - Klik **Create bucket**.
3. Untuk mendapatkan kunci akses Storage (`SUPABASE_URL` & `SUPABASE_SERVICE_ROLE_KEY`):
   - Masuk ke **Project Settings → API** (atau **API Keys**).
   - Salin **Project URL** (`https://xxxx.supabase.co`) → ini untuk `SUPABASE_URL`.
   - Salin **`service_role` secret key** → ini untuk `SUPABASE_SERVICE_ROLE_KEY` *(jangan pernah disebar atau di-push ke GitHub!)*.

---

## Bagian 2: Migrasi Database ke PostgreSQL Supabase (Tugas 11)

1. Di dashboard Supabase proyek Anda, klik tombol **Connect** di bagian atas halaman (atau *Project Settings → Database*).
2. Pada tab **Connection String / ORMs**, pilih metode **Session pooler** (port `5432`, kompatibel dengan IPv4, Laravel, dan Vercel).
3. Catat nilai-nilai berikut:
   - `Host`: contoh `aws-0-ap-southeast-1.pooler.supabase.com`
   - `Port`: `5432`
   - `Database`: `postgres`
   - `User`: contoh `postgres.abcdefghijkl`
   - `Password`: password database yang Anda buat di langkah 1.1.
4. Buka file `.env` di komputer lokal Anda (jangan di-commit ke Git!), lalu ubah bagian database menjadi:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.abcdefghijkl
   DB_PASSWORD=PASSWORD_DATABASE_ANDA
   ```
5. Jalankan perintah berikut di terminal folder proyek `PROJECT UAS PBW`:
   ```bash
   php artisan migrate --seed
   ```
   📸 **Ambil Screenshot #2:** Hasil terminal `php artisan migrate --seed` yang sukses.
6. Kembali ke dashboard Supabase → klik menu **Table Editor** di sebelah kiri. Pastikan 9 tabel (`users`, `site_settings`, `study_programs`, `facilities`, `news`, `announcements`, `student_projects`, `tags`, `student_project_tag`) beserta datanya sudah muncul.
   📸 **Ambil Screenshot #3:** Halaman **Table Editor** Supabase yang menampilkan tabel dan data terisi.

---

## Bagian 3: Push Kode ke GitHub (Tugas 12)

1. Buat repositori baru di [https://github.com/new](https://github.com/new) (misal nama: `portal-iicn-uas-web`, pilih Public atau Private). **Jangan** centang README/gitignore karena proyek kita sudah punya.
2. Sebelum push, **pastikan `.env` tidak ikut terunggah**! Jalankan di terminal:
   ```bash
   git status
   ```
   Pastikan nama file `.env` **tidak ada** di daftar (yang boleh ada hanya `.env.example`).
3. Jalankan perintah berikut di terminal (ganti `<URL_REPO_ANDA>` dengan URL repo GitHub Anda):
   ```bash
   git add .
   git commit -m "Portal IICN Project 14 - Laravel"
   git branch -M main
   git remote add origin <URL_REPO_ANDA>
   git push -u origin main
   ```
4. Cek halaman GitHub Anda di browser dan pastikan file `.env` tidak ada di repositori.

---

## Bagian 4: Deploy ke Vercel (Tugas 12)

1. Buka [https://vercel.com/new](https://vercel.com/new) dan login menggunakan akun GitHub Anda.
2. Klik **Import** pada repositori `portal-iicn-uas-web`.
3. Pada bagian **Build & Output Settings**:
   - **Framework Preset:** biarkan `Other` (sudah diatur oleh `vercel.json`).
   - **Build Command:** `npm run build`
4. Buka bagian **Environment Variables**, lalu tambahkan satu per satu:
   - `APP_KEY` → salin nilai `base64:...` dari file `.env` lokal Anda
   - `APP_URL` → isi sementara `https://portal-iicn-uas-web.vercel.app` (atau sesuaikan setelah domain Vercel muncul)
   - `DB_CONNECTION` → `pgsql`
   - `DB_HOST` → host Session Pooler Supabase Anda
   - `DB_PORT` → `5432`
   - `DB_DATABASE` → `postgres`
   - `DB_USERNAME` → user Session Pooler Supabase Anda
   - `DB_PASSWORD` → password database Supabase Anda
   - `SUPABASE_URL` → Project URL Supabase Anda
   - `SUPABASE_SERVICE_ROLE_KEY` → `service_role` key Supabase Anda
   - `SUPABASE_STORAGE_BUCKET` → `portal-media`
5. Klik **Deploy** dan tunggu hingga proses selesai.
6. Setelah muncul link online (`https://...vercel.app`), uji di browser:
   - Buka halaman `/` dan `/portofolio` (cek filter `#tag` bekerja).
   - Buka `/login`, masuk sebagai admin (`admin@iicn.ac.id` / `password`), lalu coba tambah 1 proyek mahasiswa atau berita beserta gambar untuk memastikan upload ke **Supabase Storage** berjalan.
   - *(Demi keamanan, ganti password admin uji setelah selesai atau buat akun admin uji khusus).*
7. 📸 **Ambil Screenshot #4:** Tampilan web online di URL Vercel, lalu catat **URL Vercel** dan **Link GitHub** ke laporan Anda.
