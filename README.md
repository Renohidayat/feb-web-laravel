# Portal Web FEB UNSAP

Aplikasi web resmi Fakultas Ekonomi dan Bisnis, Universitas Sebelas April (FEB UNSAP), Sumedang. Dibangun menggunakan Laravel 12 untuk mengelola informasi akademik, profil fakultas, layanan pengajuan surat mahasiswa, dan publikasi konten melalui panel admin.

## Teknologi yang Digunakan

| Komponen | Paket / Versi |
| --- | --- |
| Backend | PHP ^8.2, Laravel ^12.0 |
| Autentikasi & Keamanan | Laravel Breeze ^2.3, Laravel Socialite ^5.23 (Google OAuth), Spatie Laravel CSP ^3.25, Mews Purifier ^3.4 |
| Pengolahan Dokumen & Media | PHPOffice PHPWord ^1.4, Maatwebsite Excel ^3.1, Intervention Image ^3.11 |
| Analitik | Spatie Laravel Analytics ^5.6 |
| Frontend | Vite ^7.0.7, Tailwind CSS, Alpine.js ^3.4.2, Axios ^1.11.0 |
| Pengujian & Linter | Pest ^3.8, Laravel Pint ^1.24 |

## Fitur Utama

### Halaman Publik
- Profil fakultas: sejarah, sambutan dekan, visi dan misi, keunggulan kompetitif, struktur organisasi, sarana prasarana, serta informasi kemahasiswaan.
- Akademik: daftar program studi, data akreditasi (institusi, program studi, riwayat, dan unduh sertifikat), direktori dosen, kalender akademik, jadwal perkuliahan, dan jurnal.
- Publikasi dan media: berita beserta kategori dan arsip, agenda kegiatan dengan tampilan kalender, informasi beasiswa, serta galeri foto dan media.
- Arsip dokumen: pengunduhan dokumen umum dan dokumen terstruktur berdasarkan kategori serta folder (mendukung pratinjau dan unduh).
- Pencarian global (`/pencarian`) dan halaman kontak.

### Portal Mahasiswa & Layanan Surat
- Autentikasi mahasiswa melalui halaman login khusus maupun Google OAuth.
- Dashboard mahasiswa (`/student/dashboard`).
- Pengajuan surat online (`/letters`) berdasarkan template surat yang tersedia, lengkap dengan pelacakan status, pembatalan pengajuan, serta pengunduhan surat dan lampiran.

### Panel Admin (`/admin`)
- Pengelolaan konten: berita, kategori, agenda, galeri/album, hero slider, dan statistik.
- Pengelolaan akademik dan institusi: program studi, akreditasi, dosen, mahasiswa (termasuk impor data Excel), fasilitas, struktur organisasi, profil, beasiswa, jurnal, dan file akademik.
- Pengelolaan dokumen dan persuratan: dokumen folder, template surat, dan pemrosesan pengajuan surat mahasiswa.
- Manajemen pengguna dan pengaturan situs.

## Prasyarat

- PHP >= 8.2 dengan ekstensi standar Laravel (`bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `gd`/`imagick`, `zip`)
- Composer
- Node.js dan npm
- Database (SQLite, MySQL, atau PostgreSQL)

## Instalasi Lokal

1. Clone repository dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/Renohidayat/feb-web-laravel.git
   cd feb-web-laravel
   ```

2. Pasang dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```

3. Salin file konfigurasi environment dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Sesuaikan konfigurasi database pada file `.env` (default `.env.example` menggunakan `sqlite`). Jika menggunakan MySQL, ubah `DB_CONNECTION` beserta kredensial host, nama database, username, dan password.

5. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```

6. Buat symbolic link untuk penyimpanan publik:
   ```bash
   php artisan storage:link
   ```

7. Jalankan server pengembangan:
   ```bash
   composer run dev
   ```
   Perintah `composer run dev` menjalankan `php artisan serve`, `queue:listen`, `pail`, dan `npm run dev` secara bersamaan. Jika ingin menjalankan secara terpisah, gunakan `php artisan serve` dan `npm run dev`.

## Perintah Lainnya

- Build aset produksi:
  ```bash
  npm run build
  ```
- Menjalankan pengujian:
  ```bash
  composer test
  ```
- Formatting kode dengan Laravel Pint:
  ```bash
  ./vendor/bin/pint
  ```

## Struktur Route Utama

- `routes/frontend.php`: Halaman publik, profil, berita, agenda, akreditasi, galeri, dan dokumen.
- `routes/student.php` & `routes/student-auth.php`: Autentikasi mahasiswa dan layanan pengajuan surat.
- `routes/admin.php` & `routes/admin/*.php`: Seluruh endpoint panel administrasi (dilindungi middleware `auth` dan `admin`).
- `routes/web.php`: Route autentikasi Google OAuth, pencarian global, dan penggabungan file route utama.

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
