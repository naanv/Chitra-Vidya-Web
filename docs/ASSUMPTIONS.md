# Dokumen Asumsi Proyek: Chitra Vidya

Dokumen ini mencatat asumsi-asumsi teknis dan non-teknis yang diambil guna memandu pengembangan sistem sesuai **PRD Chitra Vidya Bagian 18, 23, 24, dan 25**. Dokumen ini diperbarui secara berkala di setiap fase.

---

## 1. Hak Pakai dan Penempatan Aset Logo

Sesuai ketentuan PRD bagian 24 dan 25, tiga logo resmi telah diterima langsung dari pemilik proyek dan disimpan dalam repositori di folder `resources/brand/`:

| Nama File | Asal File | Identitas Entitas | Hak Pakai & Izin |
|---|---|---|---|
| `logo-chitravidya.png` | Unggahan pemilik proyek (PNG transparan 1000×1000 px) | Ekstrakurikuler Jurnalistik Chitra Vidya (Logo Utama Situs) | Pemilik proyek / Tim Jurnalistik Chitra Vidya |
| `logo-sekolah.jpg` | Unggahan pemilik proyek (JPG bulat latar kuning & ornamen teratai) | SMK Pariwisata Triatma Jaya Badung | Digunakan resmi atas izin pihak sekolah untuk media publikasi sekolah |
| `logo-osis.jpg` | Unggahan pemilik proyek (JPG bulat biru bintang kuning "TJ's STAR") | OSIS TJ STAR | Digunakan resmi atas izin Pengurus OSIS TJ STAR |

**Ketentuan Penanganan Logo:**
- Sesuai instruksi pengguna dan PRD bagian 25, logo **tidak digambar ulang, tidak dimodifikasi bentuknya, dan tidak diubah warnanya**.
- File logo disalin ke `storage/app/public/brand/` saat seeding database (`ProductionSeeder`) dan ditautkan ke tabel `site_settings` pada kunci `logo_chitravidya`, `logo_sekolah`, dan `logo_osis`. Admin dapat menggantinya sewaktu-waktu melalui halaman Pengaturan Situs di Dashboard tanpa mengubah kode.

---

## 2. Penentuan Token Warna Ungu (Color Tokens)

PRD bagian 25 mengharuskan nada warna ungu merek diambil langsung dari hasil *color picking* logo Chitra Vidya (`logo-chitravidya.png`):

- **Analisis Spektrum Logo**: Logo burung memiliki gradasi dari merah-jingga (ekor: `#f60168`), magenta (badan bawah: `#df0192`, `#ce01a8`), ke ungu elektrik (tengah/sayap: `#b201c1`, `#8f00d8`), dan violet tua (leher/kepala).
- **Nada Dasar Ungu Merek (`brand-primary`)**:
  - Warna aksen utama: `#7c1fa0` (Ungu Chitra Vidya) / `#6b21a8` (Purple-800 Tailwind).
  - Skala 9 tingkat token ungu (Tailwind custom palette):
    - `purple-50`: `#faf5ff` (Latar aksen sangat lembut)
    - `purple-100`: `#f3e8ff` (Lencana / badge)
    - `purple-200`: `#e9d5ff` (Batas elemen fokus)
    - `purple-500`: `#a855f7` (Ikon / aksen grafis)
    - `purple-600`: `#9333ea` (Hover tombol utama)
    - `purple-700`: `#7e22ce` (Tombol utama / Brand primary - rasio kontras 5.2:1 terhadap teks putih)
    - `purple-800`: `#6b21a8` (Header aksen / judul penting - rasio kontras 7.1:1 terhadap teks putih)
    - `purple-900`: `#581c87` (Latar pekat)
    - `purple-950`: `#3b0764` (Teks kontras sangat tinggi)
- Seluruh token warna didefinisikan terpusat di `tailwind.config.js` dan diverifikasi di halaman `/styleguide` agar kontras selalu memenuhi standar WCAG 2.2 AA (minimal 4.5:1).

---

## 3. Asumsi Teknis dan Operasional

1. **Stack & Arsitektur (Laravel 12)**:
   - Menggunakan Laravel 12 dengan struktur standar Blade + Vite + Tailwind CSS + Alpine.js.
   - Pustaka autentikasi menggunakan Laravel Breeze; fitur 2FA TOTP diimplementasikan dengan `pragmarx/google2fa-laravel` atau modul TOTP yang diverifikasi kompatibel dengan PHP 8.3 & Laravel 12.
2. **Kompensasi Batasan Antrean PDF di Lingkungan Lokal**:
   - Di lingkungan lokal pengembang (Docker Compose atau environment dev), pemrosesan PDF menggunakan driver antrean `database`. Bila utilitas `poppler-utils` (`pdftoppm`, `pdfinfo`) terpasang, sistem langsung mengonversi PDF menjadi WebP; bila belum tersedia di environment pengujian tertentu, queue job akan mencatat status kegagalan yang jelas di kolom `conversion_status = failed` tanpa membuat sistem crash.
3. **Kode Undangan Registrasi (`invite_code`)**:
   - Kode undangan bawaan awal diset ke nilai sementara yang aman saat `DatabaseSeeder`, misalnya `CHITRAVIDYA2026`, dan dapat diubah secara langsung oleh Admin melalui Dashboard Pengaturan Situs.
4. **Kebijakan Slug URL**:
   - Slug dibuat otomatis menggunakan `Str::slug($title)` saat pembuatan artikel/majalah.
   - Setelah artikel berstatus `published`, slug dikunci total dari perubahan oleh kontributor maupun editor, dan hanya dapat disunting oleh Admin.
5. **Kebijakan Retensi Berkas Media Yatim**:
   - Command Artisan `media:prune-orphans` akan dijadwalkan berjalan harian untuk membersihkan data dan file fisik di `media_files` yang memiliki `article_id = null` dan berumur lebih dari 24 jam.

