# Kebun Aulya — Aplikasi Pengelolaan Data Tanaman Kebun

Project Ujian Akhir Semester (UAS) Mata Kuliah **Rekayasa Web** — Universitas Pamulang.

- **Nama:** Aulya Arsyifatiha Rahman
- **NIM:** 251011700187
- **Kategori Data (Digit terakhir NIM 7):** Data Tanaman Kebun (`id_tanaman`, `gambar`, `nama_tanaman`, `jenis`, `umur`, `lokasi_penanaman`, `jenis_perawatan`)

## Persyaratan Sistem
- PHP >= 8.3 (ekstensi `gd`, `fileinfo`, `mbstring`, `pdo_mysql`, `dom`, `zip`)
- Composer
- MySQL / MariaDB (Laragon / XAMPP)
- Laravel 12 ke atas

## Cara Menjalankan di Lokal
1. Masuk ke folder project:
   ```bash
   cd C:\laragon\www\crud_uas_251011700187
   ```
2. Install dependensi PHP (jika baru clone dari GitHub):
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env` (jika belum ada) dan generate app key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `db_uas_251011700187`, lalu sesuaikan konfigurasi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011700187
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan migrasi dan seeder (membuat akun demo dan 8 data tanaman awal beserta gambarnya):
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Buka browser ke `http://127.0.0.1:8000`.

## Akun Demo Login Pengelola
- **URL Login:** `/login`
- **Username:** `aulya`
- **Email:** `aulya@kebunaulya.test`
- **Password:** `aulya187`

## Fitur Aplikasi
- **Halaman Depan Publik (`/`, `/koleksi/{id}`):** Menampilkan koleksi tanaman kebun secara responsif, lengkap dengan pencarian nama/lokasi, filter kategori jenis tanaman, dan halaman detail tanaman tanpa perlu login.
- **Autentikasi Manual (`/login`, `/admin/logout`):** Login manual berbasis `username` dan `password` menggunakan tabel `users` tanpa starter kit (Breeze/Jetstream/Filament/Livewire).
- **Dashboard & CRUD Tanaman (`/admin`, `/admin/tanaman`):** Tambah, lihat (dengan DataTables berbahasa Indonesia), ubah, dan hapus data tanaman beserta unggah & hapus file gambar (`public/uploads/tanaman`).
- **Validasi Server:** Validasi input lengkap dengan pesan error berbahasa Indonesia di setiap field.
- **Export Laporan PDF (`/admin/tanaman/export-pdf`):** Cetak laporan tabel seluruh data tanaman lengkap dengan gambar thumbnail dalam format PDF lanskap.
"# uas_rekweb_aulyaarsyifatiharahman_251011700187"  git init git add README.md git commit -m "first commit" git branch -M main git remote add origin https://github.com/rahmanaulyaarsyifatiha-source/uas_rekweb_aulyaarsyifatiharahman_251011700187.git git push -u origin main
"# uas_rekweb_aulyaarsyifatiharahman_251011700187" 
