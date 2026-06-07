# Sistem Pendaftaran Magang Online — Kelurahan Inhoftank

Aplikasi berbasis **Laravel 11 + PHP 8.2 + MySQL** untuk pendaftaran magang di Kelurahan Inhoftank, sesuai alur dokumen yang diberikan.

## Fitur

- Registrasi & Login pendaftar (calon magang)
- Form pendaftaran + upload berkas (CV, surat pengantar, KTP, transkrip) dalam PDF
- Dasbor pendaftar: lihat status (Menunggu / Diterima / Ditolak) + timeline tahapan
- Dasbor admin Kelurahan: verifikasi, terima, atau tolak permohonan
- Role-based access (admin & pendaftar) via tabel `user_roles`
- Penyimpanan berkas via Laravel Storage (`storage/app/public`)

## Persyaratan

- PHP 8.2+
- Composer 2.x
- MySQL 8.0+ / MariaDB 10.6+
- Node.js (opsional, jika ingin build asset Vite — UI sudah memakai Tailwind via CDN agar plug & play)

## Instalasi

```bash
# 1. Extract project
unzip magang-inhoftank.zip && cd magang-inhoftank

# 2. Install dependency
composer install

# 3. Copy env & generate key
cp .env.example .env
php artisan key:generate

# 4. Edit .env — sesuaikan kredensial MySQL Anda
#    DB_DATABASE=magang_inhoftank
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Buat database
mysql -u root -p -e "CREATE DATABASE magang_inhoftank CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Jalankan migration + seeder (membuat user admin default)
php artisan migrate --seed

# 7. Link storage agar berkas bisa diakses publik
php artisan storage:link

# 8. Jalankan server
php artisan serve
```

Buka: <http://localhost:8000>

## Akun Default

| Role      | Email                  | Password |
| --------- | ---------------------- | -------- |
| Admin     | admin@inhoftank.go.id  | admin123 |
| Pendaftar | (daftar sendiri lewat halaman /register) | |

## Struktur Database

- `users` — akun login (Laravel default)
- `user_roles` — pemisahan role (admin / pendaftar) — TIDAK disimpan di tabel users (best practice keamanan)
- `pendaftars` — data pendaftaran magang
- `dokumens` — berkas PDF yang diupload (relasi ke pendaftar)

## Alur Sesuai Dokumen

1. Pendaftar register & login
2. Isi form + upload 4 dokumen PDF (maks 2MB)
3. Status awal: **Menunggu**
4. Admin login → dasbor → verifikasi berkas → ubah status menjadi **Diterima** / **Ditolak**
5. Pendaftar memantau status di halaman `/status`

## Catatan

UI dibuat menggunakan Blade + Tailwind CSS (via CDN) dengan tema biru tua + emas mengikuti desain referensi. Untuk produksi, sebaiknya build Tailwind via Vite.
