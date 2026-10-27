# Panduan AI Coding Assistant: Chitra Vidya

Dokumen ini adalah acuan instruksi yang dikunci untuk setiap sesi AI. Dokumen ini wajib dibaca di setiap sesi sebelum mengerjakan tugas.

---

## 1. Identitas Sistem & Domain
- **Nama Proyek**: Chitra Vidya
- **Deskripsi**: Website berita dan majalah sekolah digital resmi diterbitkan oleh Ekstrakurikuler Jurnalistik (Chitra Vidya) dan OSIS TJ STAR dari SMK Pariwisata Triatma Jaya Badung.
- **Entitas Terkait**:
  - Ekstrakurikuler Jurnalistik Chitra Vidya (Media Redaksi & Situs)
  - OSIS TJ STAR (Organisasi Siswa Intra Sekolah)
  - SMK Pariwisata Triatma Jaya Badung (Sekolah Naungan)

---

## 2. Stack Teknis (Dikunci, Jangan Diubah)
- **Framework**: Laravel 12 (PHP 8.3)
- **Tampilan**: Blade + Tailwind CSS + Alpine.js
- **Database**: MySQL 8 (InnoDB, `utf8mb4`) di produksi/Docker; SQLite di in-memory test.
- **Autentikasi & Otorisasi**:
  - Laravel Breeze + `pragmarx/google2fa-laravel` (untuk 2FA TOTP).
  - Role: PHP Backed Enum `UserRole` (`kontributor`, `editor`, `admin`) di kolom `users.role` + Laravel Policies.
  - **Dilarang memakai spatie/laravel-permission**.
- **Editor Konten Berita**: Tiptap (lewat Alpine.js), output disanitasi HTMLPurifier di server-side.
- **Flipbook Majalah**:
  - Konversi server-side PDF ke WebP via Laravel Queue (`pdftoppm` Poppler).
  - Pembaca flipbook berbasis StPageFlip memuat lembar gambar WebP.
  - **Dilarang memakai PDF.js**.
- **Penyimpanan Berkas**:
  - PDF majalah disimpan di **disk privat** (`storage/app/private/magazines/`), dilayani via Controller + Policy + `X-Accel-Redirect`.
  - Berkas publik (gambar artikel) di disk `public`.
- **Audit Logging**: Helper `AuditLogger` mencatat setiap aksi sensitif dan transisi status (`review_logs`, `audit_logs`).

---

## 3. Aturan Kerja & Standar Kode (PRD Bagian 18, 19, 21, 22)
1. **Pengerjaan Per Fase**: Kerjakan tepat satu fase per sesi. Di akhir fase, jalankan semua tes/gerbang verifikasi dan laporkan hasilnya.
2. **Tidak Ada Konten Statis / Hardcoded**: Semua data halaman publik diambil dari database via model/scope/query.
3. **Controller Tipis**:
   - Validasi melalui Form Request (pesan berbahasa Indonesia).
   - Otorisasi melalui Policy.
   - Eksekusi logika bisnis dan transisi status HANYA melalui Action class (`app/Actions`).
   - Tidak ada penetapan status manual seperti `$article->status = ...` di luar Action.
4. **Bahasa**:
   - Nama kode (variabel, kelas, method, kolom database) dalam bahasa Inggris.
   - Seluruh teks yang tampil di UI pengguna dalam bahasa Indonesia, disimpan di `lang/id/`.
5. **Keamanan**:
   - Cegah XSS (HTMLPurifier allowlist).
   - Cegah unggahan berbahaya (validasi magic bytes/MIME asli).
   - Proteksi slug: slug artikel dikunci permanen setelah terbit (`published`).
   - Proteksi admin terakhir: admin aktif terakhir tidak boleh menurunkan peran atau menonaktifkan dirinya sendiri.
   - Pendaftaran akun kontributor wajib menyertakan kode undangan (`invite_code`) dari `site_settings`.
   - Kuota kiriman pending: maksimal 3 artikel dan 1 majalah pending per kontributor.
6. **Desain & Identitas Visual**:
   - Palet warna: Ungu (#7c1fa0 / skala 9 tingkat Tailwind), putih, dan hitam lembut.
   - Logo asli disimpan di `resources/brand/` (`logo-chitravidya.png`, `logo-sekolah.jpg`, `logo-osis.jpg`). Jangan menggambar atau mengubah logo.
   - Komponen Blade terpusat; dilarang menulis gaya CSS baru per halaman di luar token.
   - Halaman `/styleguide` tersedia untuk audit komponen dan kontras WCAG 2.2 AA.

---

## 4. Perintah Penting (Testing & Verifikasi)
```bash
# Menjalankan pengujian otomatis
php artisan test

# Menjalankan linter gaya kode
./vendor/bin/pint --test

# Migrasi fresh & seeder
php artisan migrate:fresh --seed

# Build frontend
npm run build
```

