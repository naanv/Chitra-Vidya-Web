# Chitra Vidya — Portal Berita & Majalah Sekolah Digital

Portal media berita dan majalah sekolah digital resmi yang diterbitkan secara kolaboratif oleh **Ekstrakurikuler Jurnalistik (Chitra Vidya)** dan **OSIS TJ STAR** dari **SMK Pariwisata Triatma Jaya Badung**.

---

## 1. Identitas Sistem & Domain

- **Nama Portal**: Chitra Vidya
- **Sekolah Naungan**: SMK Pariwisata Triatma Jaya Badung
- **Entitas Redaksi**: Ekstrakurikuler Jurnalistik Chitra Vidya & OSIS TJ STAR
- **Palet Warna Merek**: Ungu (#7c1fa0 / skala 9 tingkat Tailwind), Putih, dan Hitam Lembut (kontras terverifikasi WCAG 2.2 AA).
- **Aset Logo Asli**: Tersimpan di `resources/brand/` (`logo-chitravidya.png`, `logo-sekolah.jpg`, `logo-osis.jpg`).

---

## 2. Stack Teknis

- **Framework**: Laravel 12 (PHP 8.3)
- **Tampilan Antarmuka**: Blade Templates + Tailwind CSS + Alpine.js
- **Basis Data**: MySQL 8.0 (InnoDB, `utf8mb4`) di Docker / Produksi; SQLite in-memory pada test suite
- **Autentikasi & Keamanan**:
  - Laravel Breeze + `pragmarx/google2fa-laravel` & `bacon/bacon-qr-code` (2FA TOTP wajib untuk Admin).
  - Otorisasi berbasis PHP Backed Enum `UserRole` (`kontributor`, `editor`, `admin`) dan Laravel Policies teruji.
  - Rate limiting, HTTP Security Headers (CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy).
- **Editor Konten Berita**: Tiptap Editor (lewat Alpine.js) dengan pembersihan sanitasi server-side HTMLPurifier (mencegah serangan XSS).
- **Pembaca Majalah Digital (Flipbook)**:
  - Antrean konversi berkas PDF server-side ke lembar gambar WebP via Poppler (`pdftoppm`).
  - Pembaca flipbook interaktif berbasis StPageFlip (`page-flip` library) dengan kendali keyboard, zoom, dan drawer thumbnail.
  - Penyimpanan PDF di disk privat (`storage/app/private/magazines/`) dan dilayani aman melalui Controller + `MagazinePolicy` + Nginx `X-Accel-Redirect`.
- **Audit Logging & Transisi Status**:
  - Transisi status editorial (`draft` ➔ `pending` ➔ `published` / `revision_requested` / `rejected`) terisolasi di Action Class.
  - Pencatatan otomatis ke `review_logs` dan `audit_logs`.

---

## 3. Fitur Utama

1. **Portal Publik Editorial**:
   - Beranda editorial elegan dengan tata letak berita utama, kolom samping berita terkini, dan etalase majalah digital.
   - Indeks Berita dengan filter kategori, pencarian kata kunci, dan filter penerbit (Jurnalistik / OSIS).
   - Indeks Majalah dengan kartu edisi dan pembaca lembar flipbook responsif (ramah perangkat ponsel 360 px).
   - Halaman **Tentang Kami** (`/tentang`) menampilkan 3 logo resmi, sejarah & visi misi sekolah, kartu interaktif 4 kelompok pengurus (Guru & Pembina, Pengurus OSIS, Tim Jurnalistik, dan 6 Pendiri Ekskul), pemilih periode kepengurusan aktif/arsip, serta pencarian instan nama guru.
   - Peta Situs dinamis (`/sitemap.xml`) dan Umpan Sindikasi (`/rss.xml` & `/feed`).
2. **Panel Pengelolaan (Dashboard)**:
   - Antrean peninjauan redaksi (*Review Queue*) dengan opsi persetujuan terjadwal, permintaan revisi berpesan wajib, atau penolakan bernota.
   - Kuota kiriman pending kontributor (maksimal 3 artikel dan 1 majalah pending secara bersamaan).
   - Penerbitan mandiri langsung bagi Editor & Admin.
   - Pengaturan Situs terpusat (penggantian kode undangan `invite_code`, nama sekolah, email kontak).
   - Manajemen Struktur Kepengurusan (penambahan periode baru & alat salin anggota antar periode).
   - Manajemen Pengguna dengan proteksi admin aktif terakhir (*last active admin guard*).
   - Penampil catatan audit sistem (*Audit Log Viewer*) dengan inspeksi data JSON.

---

## 4. Panduan Menjalankan di Lingkungan Lokal (Pengembangan)

### Prasyarat
- PHP 8.3 CLI & Composer
- Node.js 20+ & NPM
- Docker & Docker Compose (atau MySQL lokal + Poppler `pdftoppm`)

### Langkah Instalasi Cepat:

1. **Kloning Repositori**:
   ```bash
   git clone https://github.com/organization/chitravidya.git
   cd chitravidya
   ```

2. **Pasang Dependensi Backend & Frontend**:
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Berkas Lingkungan (`.env`)**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan Kontainer Docker (MySQL, Nginx, App & Mailpit)**:
   ```bash
   docker compose up -d
   ```

5. **Migrasi Basis Data & Pembenihan Data Demo**:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

6. **Kompilasi Aset Frontend**:
   ```bash
   npm run build
   # Atau untuk mode hot-reload: npm run dev
   ```

7. **Buka Aplikasi di Peramban**:
   - Portal Publik & Dashboard: `http://localhost:8000` (atau via `php artisan serve` di `http://127.0.0.1:8000`)
   - Webmail Pengujian (Mailpit): `http://localhost:8025`
   - Sistem Desain & Styleguide: `http://localhost:8000/dashboard/styleguide` (khusus Admin)

---

## 5. Kredensial Demo Lokal

Setelah menjalankan `php artisan db:seed`, akun demo berikut tersedia untuk pengujian:

| Peran Akun | Alamat Email | Kata Sandi | Keterangan |
|---|---|---|---|
| **Administrator** | `admin@chitravidya.sch.id` | `AdminSecure2026!` | Hak akses penuh, pengaturan, periode, audit log |
| **Editor** | `editor@chitravidya.sch.id` | `EditorSecure2026!` | Hak antrean review, persetujuan, revisi, kategori |
| **Kontributor (Siswa)** | `kontributor@chitravidya.sch.id` | `password` | Pengiriman draft artikel & majalah dengan batasan kuota |

> **Catatan Registrasi Akun Baru**: Siswa dan guru dapat mendaftar mandiri melalui `/register` menggunakan kode undangan bawaan: `CHITRAVIDYA2026`.

---

## 6. Pengujian Otomatis & Standar Kualitas

Proyek ini dilengkapi cakupan pengujian otomatis komprehensif:

```bash
# Menjalankan seluruh pengujian (116 assertions)
php artisan test

# Memeriksa kepatuhan gaya kode (Laravel Pint)
./vendor/bin/pint --test

# Memformat gaya kode secara otomatis
./vendor/bin/pint

# Memeriksa kerentanan paket dependensi
composer audit
npm audit
```

---

## 7. Panduan Deployment VPS Produksi

1. **Konfigurasi Lingkungan Produksi**:
   - Pastikan variabel `.env`:
     ```env
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://chitravidya.sch.id
     SESSION_ENCRYPT=true
     ```
2. **Optimasi Cache Laravel**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. **Konfigurasi Supervisor Queue Worker**:
   Jalankan background worker untuk menangani konversi PDF dan notifikasi email:
   ```ini
   [program:chitravidya-worker]
   process_name=%(program_name)s_%(process_num)02d
   command=php /var/www/chitravidya/artisan queue:work --sleep=3 --tries=3 --max-time=3600
   autostart=true
   autorestart=true
   user=www-data
   numprocs=2
   redirect_stderr=true
   stdout_logfile=/var/log/chitravidya-worker.log
   ```
4. **Nginx Konfigurasi `X-Accel-Redirect` untuk PDF Privat**:
   Pastikan konfigurasi virtualhost Nginx memuat blok internal:
   ```nginx
   location /private_magazines/ {
       internal;
       alias /var/www/chitravidya/storage/app/private/magazines/;
   }
   ```
5. **Jadwal Cron Maintenance**:
   Tambahkan ke crontab server:
   ```cron
   * * * * * cd /var/www/chitravidya && php artisan schedule:run >> /dev/null 2>&1
   0 2 * * * /var/www/chitravidya/scripts/backup.sh >> /var/log/chitravidya-backup.log 2>&1
   ```

---

## 8. Dokumentasi Lanjutan

- [Dokumen Pemahaman Sistem (UNDERSTANDING.md)](docs/UNDERSTANDING.md)
- [Arsitektur Teknis & State Machine (ARCHITECTURE.md)](docs/ARCHITECTURE.md)
- [Panduan Administrator (ADMIN_GUIDE.md)](docs/ADMIN_GUIDE.md)
- [Panduan Editor Redaksi (EDITOR_GUIDE.md)](docs/EDITOR_GUIDE.md)
- [Catatan Asumsi Teknis (ASSUMPTIONS.md)](docs/ASSUMPTIONS.md)
- [Daftar Dependensi & Lisensi Terbuka (DEPENDENCIES.md)](docs/DEPENDENCIES.md)

---

## 9. Lisensi

Seluruh kode sumber portal Chitra Vidya dilisensikan di bawah lisensi terbuka [MIT](LICENSE). Seluruh logo dan konten editorial adalah hak milik SMK Pariwisata Triatma Jaya Badung, Ekstrakurikuler Jurnalistik Chitra Vidya, dan OSIS TJ STAR.
