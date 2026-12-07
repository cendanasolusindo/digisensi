# Digisensi

Sistem informasi absensi sekolah berbasis web (PHP native + MySQL) untuk mengelola kehadiran siswa dan pegawai, portal wali murid, serta administrasi sekolah.

## Fitur

- Absensi siswa dan pegawai (QR Code + selfie)
- Monitoring absensi (layar absensi siswa/pegawai)
- Portal siswa, pegawai, dan wali murid
- Rekap dan cetak laporan (absensi, izin, kartu nama, E-KBM)
- Manajemen data siswa, pegawai, wali murid, dan admin
- Notifikasi WhatsApp
- Login Google OAuth
- Manajemen konten (artikel, slider)

## Teknologi

- PHP native
- MySQL / MariaDB
- Apache + `mod_rewrite`
- Bootstrap, jQuery
- Library: PhpSpreadsheet, PHPMailer, FPDF, phpqrcode, Google API Client

## Kebutuhan Server

- PHP 7.4 atau lebih baru (disarankan 8.x) dengan ekstensi `mysqli`, `gd`, `zip`, `mbstring`, `openssl`, `curl`
- MySQL 5.7+ / MariaDB 10.3+
- Apache dengan `mod_rewrite` dan `AllowOverride All`
- HTTPS (disarankan, karena akses kamera & lokasi membutuhkan secure context)

## Instalasi

1. Clone repository ke document root web server.

   ```bash
   git clone https://github.com/cendanasolusindo/digisensi.git
   ```

2. Salin contoh konfigurasi database, lalu sesuaikan nilainya.

   ```bash
   cp sw-library/sw-config.example.php sw-library/sw-config.php
   ```

3. Siapkan database MySQL/MariaDB dan import skema/data yang ada
   (dump database tidak disertakan di repository ini).

4. Pastikan folder `sw-content/` dan `uploads/` dapat ditulis oleh web server.

   ```bash
   chown -R www-data:www-data sw-content uploads
   find sw-content uploads -type d -exec chmod 755 {} \;
   ```

5. Arahkan DocumentRoot Apache ke folder project dan aktifkan `mod_rewrite`.

6. Buka domain di browser, lalu login melalui halaman admin.

## Konfigurasi

- `sw-library/sw-config.php` — koneksi database (lokal, tidak di-commit).
- `google/google-config.php` — inisialisasi Google OAuth; kredensial dibaca dari tabel `setting`.
- Pengaturan situs (URL, WhatsApp, Google OAuth, email) tersedia di menu **Pengaturan** pada panel admin.

## Struktur Folder

```text
.
├── index.php                  # Entry point
├── .htaccess                  # Rewrite rules
├── api/                       # Endpoint API
├── absensi-siswa-screen/      # Layar monitoring absensi siswa
├── absensi-pegawai-screen/    # Layar monitoring absensi pegawai
├── google/                    # Google OAuth callback
├── pegawai/                   # Portal pegawai
├── siswa/                     # Portal siswa
├── wali-murid/                # Portal wali murid
├── web/                       # Halaman publik (home, registrasi, forgot)
├── sw-admin/                  # Panel admin
├── sw-library/                # Konfigurasi & library inti
├── sw-content/                # File upload/data user (sebagian di-ignore)
├── template/                  # Tema & aset frontend
└── uploads/                   # Upload sementara
```

## Catatan Keamanan

- Jangan commit `sw-library/sw-config.php` karena berisi kredensial database.
- Ganti password default akun baru (`123456`) setelah login pertama.
- Gunakan HTTPS pada environment produksi.
- Folder `sw-content/` berisi data pribadi (foto absensi, avatar, QR) dan sudah di-ignore oleh Git.

## Lisensi

Hak cipta © Cendana Solusindo. Hubungi pemilik repository untuk informasi lisensi.
