# Panduan Push GitHub & Deploy — Kebun Aulya (`251011700187`)

Project ini sudah disiapkan agar siap di-push ke GitHub dan langsung di-deploy ke **Wasmer.io** (sesuai ketentuan soal) maupun platform Docker lain (**Render / Railway / Koyeb**) jika butuh cadangan.

---

## Yang Sudah Disiapkan di Repo
- `wasmer.toml` dan `app.yaml` — konfigurasi untuk deploy ke **Wasmer.io**.
- `Dockerfile`, `.dockerignore`, `docker/entrypoint.sh` — konfigurasi cadangan jika deploy memakai container (Render / Railway / Koyeb), lengkap dengan auto-migrate & auto-seed saat pertama kali jalan.
- `bootstrap/app.php` & `app/Providers/AppServiceProvider.php` — sudah `trustProxies(at: '*')` dan otomatis pakai `https://` di environment `production`.
- `config/database.php` — mendukung `DB_DATABASE` maupun `DB_NAME` (format Wasmer Managed DB) serta opsi SSL MySQL (`MYSQL_ATTR_SSL_CA`, `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT`).
- `.gitignore` — 8 foto tanaman awal (`public/uploads/tanaman/seed-*.jpg`) **ikut ter-upload ke GitHub**, jadi halaman publik tidak akan broken image saat baru deploy.

---

## Langkah 1: Push ke GitHub (Mode PUBLIC)

1. Login ke akun GitHub kamu dan buat **Repository baru** (misalnya `crud_uas_251011700187`), pilih **Public**, jangan centang "Add a README".
2. Jalankan di PowerShell:
   ```powershell
   cd C:\laragon\www\crud_uas_251011700187
   git remote add origin https://github.com/USERNAME_GITHUB/crud_uas_251011700187.git
   git push -u origin master
   ```
   *(Catatan: Tanggal first commit **15 Desember 2026** tetap terbawa otomatis di riwayat git.)*

---

## Langkah 2: Siapkan Database MySQL Online (Gratis)

Karena database Laragon di laptop tidak bisa diakses dari internet, kamu perlu 1 database MySQL online gratis. Pilihan paling gampang:
- **TiDB Cloud** (https://tidbcloud.com — pilih Serverless / Starter gratis, kompatibel MySQL, tidak perlu kartu kredit), atau
- **Aiven** (https://aiven.io — free MySQL), atau
- **Wasmer Managed DB** (kalau mengaktifkan database langsung di dashboard Wasmer).

Catat 5 info koneksi dari provider database kamu:
- `DB_HOST`
- `DB_PORT` (biasanya `4000` di TiDB Cloud, atau `3306`)
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

### Isi Tabel & Data Awal ke Database Online (dari laptop)
Kalau hosting yang dipakai tidak punya terminal SSH (seperti Wasmer Edge), jalankan migrasi + seeder langsung dari laptop ke database online tersebut:
```powershell
cd C:\laragon\www\crud_uas_251011700187
$env:DB_CONNECTION="mysql"
$env:DB_HOST="HOST_DB_ONLINE"
$env:DB_PORT="4000"
$env:DB_DATABASE="db_uas_251011700187"
$env:DB_USERNAME="USER_DB_ONLINE"
$env:DB_PASSWORD="PASSWORD_DB_ONLINE"
$env:MYSQL_ATTR_SSL_CA="C:\laragon\etc\ssl\cacert.pem"

C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64\php.exe artisan migrate --seed --force
```
*(Khusus TiDB Cloud, wajib pakai `MYSQL_ATTR_SSL_CA` karena TiDB mewajibkan koneksi TLS/SSL. Di container Linux/Docker nanti, isinya `/etc/ssl/certs/ca-certificates.crt`. Setelah selesai, cek bahwa akun `aulya` dan 8 data tanaman sudah masuk ke database online.)*

---

## Langkah 3A: Deploy ke Wasmer.io (Utama)

### Cara lewat Dashboard Wasmer (via GitHub):
1. Buka https://wasmer.io → login (bisa pakai akun GitHub).
2. Buka `app.yaml` di repo ini, ubah `GANTI_USERNAME_WASMER` menjadi username Wasmer kamu, lalu commit & push:
   ```powershell
   git add app.yaml
   git commit -m "Set Wasmer owner"
   git push
   ```
3. Di Wasmer Dashboard, buat App baru → hubungkan dengan repository GitHub `crud_uas_251011700187` (branch `master`).
4. Masuk ke menu **Environment Variables / Secrets** di aplikasi Wasmer, lalu tambahkan:
   - `APP_KEY` → ambil nilai `APP_KEY` yang baru dengan menjalankan `php artisan key:generate --show` di laptop
   - `APP_URL` → URL Wasmer aplikasi kamu (misal `https://kebun-aulya-251011700187.wasmer.app`)
   - `DB_CONNECTION` = `mysql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (dari Langkah 2)
   - `MYSQL_ATTR_SSL_CA` = `/app/storage/certs/cacert.pem` (file sertifikat CA sudah disertakan di dalam repo; khusus TiDB Cloud, `config/database.php` juga otomatis memakai file ini jika tidak diisi)
5. Trigger deploy dan buka URL hasilnya.

### Cara lewat Wasmer CLI (kalau pakai CLI):
```powershell
wasmer login
wasmer app secrets create APP_KEY "base64:ISI_DARI_KEY_GENERATE"
wasmer app secrets create APP_URL "https://kebun-aulya-251011700187.wasmer.app"
wasmer app secrets create DB_CONNECTION "mysql"
wasmer app secrets create DB_HOST "HOST_DB_ONLINE"
wasmer app secrets create DB_PORT "PORT_DB_ONLINE"
wasmer app secrets create DB_DATABASE "NAMA_DB_ONLINE"
wasmer app secrets create DB_USERNAME "USER_DB_ONLINE"
wasmer app secrets create DB_PASSWORD "PASSWORD_DB_ONLINE"
wasmer app secrets create MYSQL_ATTR_SSL_VERIFY_SERVER_CERT "false"
wasmer deploy
```

---

## Langkah 3B: Alternatif Cadangan (Render / Railway / Koyeb via Docker)

Jika Wasmer Edge terkendala koneksi database atau upload file di WASI, repo ini sudah punya `Dockerfile`:
1. Buat Web Service baru di **Render** / **Railway** / **Koyeb** dan hubungkan ke repo GitHub kamu (pilih runtime **Docker**).
2. Isi Environment Variables:
   - `APP_NAME` = `Kebun Aulya`
   - `APP_ENV` = `production`
   - `APP_DEBUG` = `false`
   - `APP_KEY` = *(hasil `php artisan key:generate --show`)*
   - `APP_URL` = *(URL deploy https://...)*
   - `SESSION_DRIVER` = `database`
   - `DB_CONNECTION` = `mysql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
3. Saat container start, `docker/entrypoint.sh` otomatis menjalankan `migrate` dan mengisi data awal (`UserSeeder` + `TanamanSeeder`) jika tabel `users` masih kosong.

---

## Langkah 4: Cek Hasil Deploy & Kumpulkan ke Mentari

1. Buka link deploy di browser (mode Incognito):
   - Halaman depan `/` tampil lengkap dengan 8 foto tanaman.
   - Klik **Lihat Detail** pada salah satu tanaman.
   - Buka `/login`, masuk dengan username `aulya` dan password `aulya187`.
   - Cek **Data Tanaman**, coba **Export PDF**, lalu **Keluar**.
2. Isi link GitHub (Public), link Deploy, Nama, NIM, Kelas, dan akun login di `Laporan_UAS_RekayasaWeb_251011700187.docx`.
3. Save/Export Word ke **1 file PDF**, lalu upload ke **Mentari** sebelum **16 Desember 2026 jam 23:59 WIB**.
