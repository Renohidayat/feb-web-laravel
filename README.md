# Sistem Informasi Manajemen & Portal Web FEB UNSAP

Proyek ini adalah sistem portal website resmi dan panel administrasi untuk Fakultas Ekonomi dan Bisnis (FEB) Universitas Sebelas April (UNSAP). Sistem ini dirancang menggunakan arsitektur Laravel dengan kombinasi TailwindCSS untuk antarmuka publik (*Frontend*) dan SB Admin 2 (Bootstrap) untuk panel pengelola (*Backend/Admin*).

## Spesifikasi Teknologi

- **Framework:** Laravel 11.x
- **Bahasa Pemrograman:** PHP 8.2+
- **Database:** MySQL / MariaDB
- **Frontend CSS:** TailwindCSS 3.x
- **Backend Admin CSS:** SB Admin 2 (Bootstrap 4/5)
- **Asset Bundler:** Vite

## Fitur Utama

### 1. Manajemen Beranda & Konten (CMS)
- **Hero Slider:** Manajemen *banner slider* dinamis pada halaman utama.
- **Berita & Pengumuman:** Publikasi berita, pengkategorian, dan fitur berita unggulan (*featured news*).
- **Agenda Kegiatan (Events):** Manajemen jadwal acara fakultas yang terintegrasi dengan beranda.

### 2. Akademik & Profil
- **Profil Fakultas:** Sejarah, visi misi, struktur organisasi, dan profil dekanat.
- **Program Studi:** Manajemen informasi khusus tiap prodi (S1 Manajemen, S1 Akuntansi, S2 Magister Manajemen), mencakup akreditasi, sambutan kaprodi, kurikulum, dan fasilitas. Dilengkapi kustomisasi tema warna.
- **Direktori Pegawai:** Basis data untuk Dosen, Pejabat Struktural, dan Staf. Termasuk biodata lengkap, rekam jejak tridharma, dan sertifikasi.
- **Beasiswa:** Informasi program beasiswa yang aktif.

### 3. Panel Admin (Backend)
- Dasbor analitik sederhana.
- Antarmuka berbasis SB Admin 2 yang responsif dan mudah digunakan.
- Fitur manajemen berkas gambar dengan opsi pembatalan/penghapusan gambar.
- Keamanan menggunakan sistem autentikasi bawaan Laravel (Sanctum/Breeze/Jetstream).

---

## Panduan Instalasi (Development Lokal)

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek secara lokal (di komputer Anda):

### Prasyarat
- PHP >= 8.2
- Composer 2.x
- Node.js (v18+) & NPM
- MySQL / MariaDB (bisa menggunakan XAMPP/Laragon)

### Langkah Instalasi

1. **Clone Repositori**
   ```bash
   git clone <url-repo-anda>
   cd public_html
   ```

2. **Instalasi Dependensi PHP & Node**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   - Salin file `.env.example` menjadi `.env`:
     ```bash
     cp .env.example .env
     ```
   - Buka file `.env` dan atur kredensial database Anda:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=nama_database_anda
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Generate Application Key & Symbolic Link Storage**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

5. **Migrasi Database & Seeder**
   *Pastikan database yang didefinisikan di `.env` sudah dibuat di MySQL.*
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Perintah `--seed` akan memasukkan data contoh seperti akun admin pertama, data prodi, dan kategori).*

6. **Kompilasi Aset CSS/JS**
   ```bash
   npm run build
   ```
   *(Atau jalankan `npm run dev` jika Anda ingin melakukan perubahan CSS Tailwind secara *realtime*).*

7. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi sekarang dapat diakses di `http://127.0.0.1:8000`.

---

## Panduan Deployment ke Hosting (cPanel / hPanel)

Karena Anda menggunakan *shared hosting* (seperti Hostinger), berikut adalah tahapan pembaruannya:

1. **Unggah File:**
   - Kompres (ZIP) seluruh folder proyek kecuali folder `/node_modules`.
   - Unggah dan ekstrak file ZIP ke dalam folder `public_html` atau domain yang dituju di File Manager hosting.
   - *Catatan: Jika mengunggah sebagian fitur saja, cukup unggah file yang berubah ke direktori yang sesuai.*

2. **Sinkronisasi Database:**
   - Jalankan migrasi di terminal SSH hosting Anda:
     ```bash
     cd domains/feb.unsap.ac.id/public_html
     php artisan migrate
     ```
   - Ketik `yes` jika ditanya *Application in production*.

3. **Tautkan Storage (Sangat Penting untuk Gambar):**
   - Jalankan perintah ini agar gambar yang di-*upload* dari panel admin bisa diakses publik:
     ```bash
     php artisan storage:link
     ```

4. **Bersihkan Cache:**
   - Setelah *update* besar, selalu bersihkan *cache* aplikasi:
     ```bash
     php artisan optimize:clear
     php artisan view:clear
     php artisan config:clear
     ```

## Struktur Folder Utama

- `/app/Models` & `/app/Http/Controllers`: Inti logika bisnis aplikasi.
- `/resources/views/frontend`: Berisi semua antarmuka (Blade) untuk pengunjung website umum (berbasis TailwindCSS).
- `/resources/views/admin`: Berisi antarmuka untuk panel admin (berbasis Bootstrap 4/SB Admin 2).
- `/routes/frontend.php`: Konfigurasi rute untuk halaman publik.
- `/routes/admin/*.php`: Konfigurasi rute khusus fitur administratif.
- `/public/storage`: Direktori tempat semua *upload* gambar/dokumen disimpan (setelah di-*link*).

---
*Dibuat khusus untuk Fakultas Ekonomi dan Bisnis, Universitas Sebelas April.*
