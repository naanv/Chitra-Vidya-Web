# Bukti Pemahaman Sistem (Langkah 0): Chitra Vidya

Dokumen ini disusun sebagai gerbang verifikasi awal (Langkah 0) sesuai **PRD Chitra Vidya Bagian 23**, membuktikan pemahaman menyeluruh terhadap arsitektur, peran, alur kerja, model data, mitigasi risiko, serta jawaban atas 8 pertanyaan uji sebelum penulisan kode dimulai.

---

## 1. Ringkasan Sistem

**Chitra Vidya** adalah platform media digital publikasi sekolah resmi bagi **SMK Pariwisata Triatma Jaya Badung**, yang dikelola secara kolaboratif oleh dua entitas: **Ekstrakurikuler Jurnalistik (Chitra Vidya)** dan **OSIS TJ STAR**.

Sistem ini dirancang berbasis stack monolitik terpadu: **Laravel 12, Blade, Tailwind CSS, Alpine.js, dan MySQL 8 (InnoDB, utf8mb4)**.

Situs terbagi menjadi dua ranah utama:
1. **Ranah Publik (Front-Facing)**:
   - Akses terbuka tanpa autentikasi untuk membaca berita sekolah, melihat arsip edisi majalah digital via flipbook interaktif hemat kuota, dan mengeksplorasi profil sekolah (dewan guru, struktur OSIS aktif/arsip, divisi redaksi jurnalistik, dan 6 pendiri/founder).
   - Bersifat dinamis 100% bersumber dari basis data tanpa konten statis yang di-hardcode.
   - Mengusung identitas visual editorial profesional berbasis palet warna ungu (diambil langsung dari logo Chitra Vidya), putih, dan hitam lembut.
2. **Ranah Pengelolaan (Dashboard Terproteksi)**:
   - Terproteksi login, email verification, dan rate-limiting.
   - Memfasilitasi alur kerja redaksi berlapis (*editorial workflow*): siswa dan guru mengirimkan draf karya, editor memverifikasi serta menyetujui/merevisi, dan admin mengendalikan seluruh konfigurasi sistem, peran akun, serta audit jejak aktivitas.

---

## 2. Hak Tiap Peran

Sistem menerapkan pembatasan hak akses ketat berbasis **Enum PHP `UserRole`** (`kontributor`, `editor`, `admin`) yang diimplementasikan melalui **Laravel Policies & Gates**, tanpa dependensi paket RBAC eksternal. Siswa dan guru berada pada peran yang sama (**Kontributor**), dibedakan hanya melalui atribut `tipe_akun` (`siswa` / `guru`).

| Kemampuan / Aksi | Pengunjung Publik | Kontributor (Siswa & Guru) | Editor Redaksi | Administrator |
|---|:---:|:---:|:---:|:---:|
| Membaca artikel & majalah berstatus `published` | ✅ | ✅ | ✅ | ✅ |
| Melihat profil & struktur di halaman "Tentang" | ✅ | ✅ | ✅ | ✅ |
| Registrasi akun mandiri (wajib kode undangan) | ✅ | ❌ | ❌ | ❌ |
| Membuat & menyimpan draft artikel/majalah | ❌ | ✅ | ✅ | ✅ |
| Mengirim karya ke editor (status `pending`) | ❌ | ✅ (maks 3 artikel, 1 majalah) | ✅ | ✅ |
| Mengedit/menarik draft atau kiriman milik sendiri | ❌ | ✅ (sebelum di-review) | ✅ | ✅ |
| Melihat riwayat review & catatan koreksi kiriman sendiri | ❌ | ✅ | ✅ | ✅ |
| Mengedit atau membatalkan publikasi karya milik orang lain | ❌ | ❌ | ✅ | ✅ |
| Menerbitkan karya langsung tanpa proses review | ❌ | ❌ | ✅ (karya sendiri) | ✅ |
| Menyetujui (`approve`), menolak (`reject`), atau meminta revisi karya | ❌ | ❌ | ✅ | ✅ |
| Mengelola taksonomi kategori berita & majalah | ❌ | ❌ | ✅ | ✅ |
| Mengelola data personil "Tentang" (Guru, OSIS, Jurnalistik, Founder) | ❌ | ❌ | ❌ | ✅ |
| Mengelola akun pengguna, status aktivasi, dan promosi role | ❌ | ❌ | ❌ | ✅ |
| Konfigurasi pengaturan situs (`site_settings`), logo, dan audit log | ❌ | ❌ | ❌ | ✅ |

**Ketentuan Integritas Akses:**
- Kontributor tidak memiliki visibilitas atas kiriman `pending` milik kontributor lain.
- Artikel yang telah berstatus `published` terkunci dari pengubahan oleh kontributor; perbaikan pasca-terbit wajib melalui editor/admin untuk mencegah perubahan sepihak.
- Admin tidak dapat mencabut hak akses atau menonaktifkan dirinya sendiri bila ia adalah admin aktif terakhir.

---

## 3. Alur Status Konten (Editorial Workflow)

Alur status berlaku identik untuk entitas `articles` (berita) dan `magazines` (majalah digital):

```
       [ Autosave / Simpan ]
                │
                ▼
            ┌───────┐         Kirim ke Editor
            │ Draft │ ──────────────────────────────┐
            └───┬───┘                               │
                ▲                                   ▼
                │ Penarikan Mandiri            ┌─────────┐
                └───────────────────────────── │ Pending │
                                               └───┬─────┘
                     ┌─────────────────────────────┼─────────────────────────────┐
                     │ Revisi Diminta              │ Tolak Kiriman               │ Setujui & Terbitkan
                     ▼                             ▼                             ▼
          ┌─────────────────────┐            ┌──────────┐                 ┌───────────┐
          │ Revision Requested  │            │ Rejected │                 │ Published │
          └──────────┬──────────┘            └──────────┘                 └─────┬─────┘
                     │ Perbaikan oleh Penulis                                   │
                     └─────────────────────────────┐                            ▼
                                                   │                       ┌─────────┐
                                                   └─────────────────────► │ Archive │
                                                                           └─────────┘
```

1. **Draft**: Karya tersimpan sementara. Hanya dapat diakses dan dilihat oleh penulisnya.
2. **Pending**: Karya diajukan untuk ditinjau dewan redaksi. Selama antrean review, penulis tidak dapat mengubah isi kecuali menariknya kembali (*pull back*) menjadi draft.
3. **Revision Requested**: Editor mengembalikan draf disertai catatan perbaikan wajib (`note`). Penulis menerima notifikasi, memperbaiki naskah, dan mengirimkannya kembali ke antrean `pending`.
4. **Rejected**: Kiriman ditolak disertai alasan tertulis. Naskah tetap tersimpan di basis data namun tidak dipublikasikan ke publik.
5. **Published**: Karya resmi tayang ke publik pada atau setelah waktu `published_at` (mendukung penjadwalan terbit). Slug dikunci otomatis.
6. **Archived**: Konten yang dinonaktifkan dari peredaran publik tanpa dihapus dari basis data (*soft delete* terpisah).
7. **Jejak Audit Review (`review_logs`)**: Seluruh transisi status dicatat secara atomik: aktor peninjau, status asal, status tujuan, stempel waktu, dan catatan redaksi.

---

## 4. Model Data

Basis data dirancang dengan mesin **MySQL 8 (InnoDB, utf8mb4)** dengan 11 tabel relasional dan polimorfik:

1. **`users`**: Entitas akun tunggal untuk siswa, guru, editor, dan admin. Memuat `id`, `name`, `email` (UK), `password` (hash), `role` (enum: kontributor, editor, admin), `tipe_akun` (enum: siswa, guru), `kelas_atau_mapel`, `is_active` (boolean, akun tidak dihapus fisik), `email_verified_at`, `last_login_at`, timestamps.
2. **`categories`**: Taksonomi konten. Memuat `id`, `name`, `slug` (UK), `type` (enum: berita, majalah), `sort_order`, timestamps.
3. **`articles`**: Berita dan artikel sekolah. Memuat `id`, `user_id` (FK), `category_id` (FK, nullable pada draft), `reviewed_by` (FK, nullable), `publisher` (enum: jurnalistik, osis), `title`, `slug` (UK, terkunci setelah terbit), `excerpt`, `body` (`MEDIUMTEXT`, HTML tersanitasi), `featured_image`, `featured_alt`, `featured_credit`, `sources`, `correction_note`, `status` (enum `content_status`), `is_pinned`, `originality_confirmed_at`, `published_at`, `reviewed_at`, `view_count`, timestamps, `deleted_at` (*soft delete*). Indeks: `(status, published_at)`, `(category_id)`, `(publisher, status, published_at)`, serta `FULLTEXT(title, excerpt)`.
4. **`magazines`**: Edisi majalah digital. Memuat `id`, `user_id` (FK), `category_id` (FK, nullable), `reviewed_by` (FK, nullable), `publisher` (enum: jurnalistik, osis), `title`, `slug` (UK), `edition`, `description`, `cover_image`, `credit`, `pdf_path` (penyimpanan disk privat), `pdf_size`, `page_count` (ekstraksi otomatis via `pdfinfo`), `conversion_status` (enum: queued, processing, done, failed), `allow_download` (boolean), `status` (enum `content_status`), `correction_note`, `originality_confirmed_at`, `published_at`, `reviewed_at`, timestamps, `deleted_at`. Indeks: `(status, published_at)`, `(publisher, status, published_at)`.
5. **`media_files`**: Registrasi berkas gambar yang diunggah dari inline editor teks (`/dashboard/media/upload`). Memuat `id`, `user_id` (FK), `article_id` (FK nullable hingga artikel disimpan), `path`, `created_at`. Gambar yatim (*orphan*) dibersihkan otomatis via scheduled command `media:prune-orphans` setelah 24 jam.
6. **`review_logs`**: Riwayat audit redaksi secara polimorfik (`morphTo`). Memuat `id`, `actor_id` (FK ke users), `reviewable_type` (`article` / `magazine`), `reviewable_id`, `from_status`, `to_status`, `note`, `created_at`.
7. **`academic_periods`**: Periode kepengurusan OSIS dan tahun ajaran (misal `2026/2027`). Memuat `id`, `name`, `is_active` (boolean penanda periode aktif utama), timestamps.
8. **`member_units`**: Struktur organisasi (bidang OSIS 1–9 dan divisi Jurnalistik 1–3). Memuat `id`, `group` (enum: osis, jurnalistik), `number` (int), `name` (nama unit/bidang), timestamps. Indeks unik: `(group, number)`.
9. **`members`**: Direktori personil terpadu (Guru, Pengurus OSIS, Tim Jurnalistik, dan 6 Pendiri). Memuat `id`, `period_id` (FK nullable untuk guru & founder), `unit_id` (FK nullable), `group` (enum: guru, osis, jurnalistik, founder), `nickname`, `full_name`, `photo`, `subject_or_position`, `role_title`, `founder_batch`, `sort_order`, `is_visible` (boolean sakelar cepat), timestamps. Indeks: `(group, period_id, sort_order)`.
10. **`site_settings`**: Pasangan konfigurasi dinamis berbasis `key` (UK) dan `value`. Menyimpan parameter kunci: nama situs, nama sekolah, nama OSIS, kode undangan registrasi, identitas merek, dan path logo resmi.
11. **`audit_logs`**: Rekaman forensik aktivitas sensitif. Memuat `id`, `user_id` (FK nullable), `action`, `target_type`, `target_id`, `properties` (JSON menyimpan perbandingan nilai lama dan baru), `ip`, `user_agent`, `created_at`.

---

## 5. Sepuluh Risiko Terbesar dan Mitigasinya

1. **Risiko Kebocoran Dokumen PDF Majalah Belum Terbit (`pending`/draft)**:
   - *Mitigasi*: Dokumen PDF disimpan mutlak di disk privat (`storage/app/private/magazines/`), tidak dapat diakses via direct public web path. Penayangan dan unduhan diproteksi oleh Laravel Controller + Policy yang memverifikasi peran dan status, dilayani menggunakan internal header `X-Accel-Redirect` Nginx.
2. **Risiko Beban Server dan Kehabisan Kuota Klien Akibat File PDF Besar (hingga 50 MB)**:
   - *Mitigasi*: Browser klien tidak pernah mengeksekusi atau mengunduh PDF utuh untuk membaca. Server mengonversi tiap lembar PDF menjadi gambar WebP terkompresi melalui antrean latar belakang (`pdftoppm` Poppler). Reader membaca lembaran gambar WebP ringan secara lazy via StPageFlip.
3. **Risiko Serangan XSS (Cross-Site Scripting) Melalui Editor Teks**:
   - *Mitigasi*: Seluruh payload HTML dari Tiptap disaring ketat di server-side sebelum disimpan ke kolom `MEDIUMTEXT` menggunakan pustaka **HTMLPurifier**. Selain itu, Content Security Policy (CSP) ketat diterapkan pada header respons HTTP untuk menolak eksekusi skrip inline ilegal.
4. **Risiko Unggahan Berkas Berbahaya (Malicious File / Remote Code Execution)**:
   - *Mitigasi*: Validasi ketat format berkas berbasis MIME-type riil (bukan sekadar ekstensi nama file). Ekstensi ganda atau ekstensi `.php` yang disamarkan langsung ditolak. File gambar diproses ulang dan distrip metadata EXIF-nya via Intervention Image, lalu diubah ke format WebP murni.
5. **Risiko Spam dan Penumpukan Antrean Review Kontributor**:
   - *Mitigasi*: Pembatasan kuota kiriman aktif per kontributor (maksimal 3 artikel berstatus `pending` dan 1 majalah berstatus `pending`). Pendaftaran akun kontributor baru wajib menyertakan kode undangan rahasia yang sah (`invite_code`).
6. **Risiko Kegagalan Autosave Saat Penulis Sedang Menyusun Naskah**:
   - *Mitigasi*: Penerapan validasi dua tingkat (*two-tier validation*). Pada status `draft`, validasi hanya mewajibkan judul minimal 3 karakter; field lainnya opsional/nullable di database. Validasi kelengkapan ketat hanya dipicu saat pengguna mengeklik "Kirim ke Editor" (`pending`).
7. **Risiko Perubahan Ilegal Konten yang Sudah Tayang Publik**:
   - *Mitigasi*: Kebijakan otorisasi (Policy) membekukan hak edit kontributor segera setelah status berubah menjadi `published`. Perbaikan kesalahan wajib diajukan melalui editor atau admin. Slug artikel otomatis dikunci untuk mencegah tautan rusak (*broken permalinks*).
8. **Risiko Kehilangan Hak Akses Administrator Terakhir**:
   - *Mitigasi*: Proteksi bawaan pada User Policy dan Service Layer yang memvalidasi bahwa seorang admin tidak dapat menurunkan peran (*demote*) atau menonaktifkan akunnya sendiri jika jumlah akun admin aktif di sistem tersisa satu orang.
9. **Risiko Pelanggaran Privasi dan Keamanan Data Siswa di Bawah Umur**:
   - *Mitigasi*: Skema database tidak mencatat NIS, NIP, alamat tempat tinggal, nomor telepon pribadi, atau tanggal lahir. Foto siswa pada struktur OSIS dan Jurnalistik mewajibkan konfirmasi persetujuan; bila belum ada, sistem menampilkan inisial avatar netral.
10. **Risiko Kegagalan Layanan Konversi PDF / Worker Queue Macet**:
    - *Mitigasi*: Pelacakan status granular pada kolom `conversion_status` (`queued`, `processing`, `done`, `failed`). Queue worker berjalan terisolasi dengan timeout yang terukur, dilengkapi mekanisme retry serta laporan kegagalan yang dapat dipantau oleh admin dari dashboard.

---

## 6. Asumsi Proyek

1. **Identitas Merek dan Palet Warna Ungu**:
   - Tiga logo resmi telah ditempatkan di `resources/brand/`: `logo-chitravidya.png`, `logo-sekolah.jpg`, dan `logo-osis.jpg`.
   - Warna dasar ungu diambil dari logo Chitra Vidya pada rentang gradient transisi burung (skala dominan `#7c1fa0` / `#6b21a8`) dan diturunkan menjadi 9 tingkat warna token CSS yang memenuhi rasio kontras WCAG 2.2 AA (minimal 4.5:1 terhadap latar putih/gelap).
2. **Kode Undangan Registrasi (`invite_code`)**:
   - Kode undangan disimpan pada tabel `site_settings` dan disemai (*seeded*) pada inisialisasi awal, dapat diganti secara berkala oleh admin sekolah.
3. **Penerbit Konten (`publisher`)**:
   - Nilai default adalah `jurnalistik`, dengan opsi alternatif `osis`.
4. **Pustaka 2FA**:
   - Menggunakan paket `pragmarx/google2fa-laravel` atau implementasi TOTP murni yang kompatibel penuh dengan Laravel 12.
5. **Hak Cipta dan Izin Logo**:
   - Logo SMK Pariwisata Triatma Jaya Badung dan Logo OSIS TJ STAR digunakan atas mandat penugasan resmi sekolah untuk media sekolah.

---

## 7. Pertanyaan Terbuka untuk Sekolah

1. Apakah daftar nama guru akan diinput manual terlebih dahulu pada Fase 4 atau disiapkan berkas Excel/CSV untuk diimpor?
2. Siapakah pembina atau perwakilan pihak sekolah yang memegang wewenang akun Admin Tingkat Pertama (*Root Admin*) saat serah terima sistem?
3. Apakah fitur unduh file PDF asli majalah ingin diaktifkan secara bawaan (`allow_download = true`) untuk publik, atau dibatasi hanya baca di flipbook?

---

## 8. Jawaban atas Delapan Pertanyaan Uji (PRD Bagian 23)

Sesuai ketentuan protokol PRD bagian 23, berikut adalah jawaban tegas dan tepat berdasarkan spesifikasi PRD:

### 1. Siapa yang boleh mengubah berita terbit milik kontributor?
**Jawaban**:
**Editor dan Admin**. Kontributor **tidak bisa** mengubah beritanya sendiri setelah berstatus `published`. Hal ini bertujuan agar naskah yang telah diverifikasi dan tayang di ranah publik tidak dapat dimanipulasi atau diubah isinya secara diam-diam tanpa persetujuan ulang redaksi.

### 2. Apa yang terjadi saat autosave dan baru judul yang terisi?
**Jawaban**:
**Draft berhasil tersimpan**. Sistem menerapkan validasi dua tingkat; pada penyimpanan draft (termasuk mekanisme autosave berkala tiap 30 detik), validasi hanya mewajibkan judul terisi minimal 3 karakter, sementara kategori, cuplikan (*excerpt*), isi (*body*), dan gambar unggulan boleh kosong (*nullable* di database).

### 3. Di mana PDF majalah pending disimpan dan siapa yang bisa membukanya?
**Jawaban**:
Disimpan di **disk privat** (`storage/app/private/` atau disk private yang tidak memiliki symbolic link ke publik). Berkas ini hanya bisa dibuka oleh **penulis pemilik majalah tersebut, editor, dan admin**, dilayani secara aman melalui Controller berproteksi Policy dan mekanisme `X-Accel-Redirect` web server. Pengunjung publik dan kontributor lain yang mengakses langsung akan mendapatkan respons 403 (*Forbidden*) atau 404 (*Not Found*).

### 4. Bagaimana pengunjung membaca majalah 50 MB di HP murah?
**Jawaban**:
Pengunjung **tidak mengunduh file PDF asli sebesar 50 MB**. Server mengonversi setiap halaman PDF menjadi gambar WebP terkompresi secara asinkron di antrean (*queue*) menggunakan `pdftoppm` (Poppler). Di peramban pengunjung, antarmuka flipbook (StPageFlip) memuat berkas gambar WebP tersebut per halaman secara bertahap (*lazy load*), sehingga ringan, hemat memori, dan hemat kuota di gawai berspesifikasi rendah.

### 5. Apa yang terjadi bila slug berita terbit diubah?
**Jawaban**:
**Slug dikunci secara permanen setelah artikel terbit (`published`)**. Pengubahan slug pasca-terbit hanya diizinkan untuk peran **Admin dalam keadaan darurat teknis**. Sistem sengaja tidak menyediakan tabel redirection dinamis demi kesederhanaan dan kestabilan performa basis data.

### 6. Apa yang tampil di kartu guru dan apa di modalnya?
**Jawaban**:
- **Pada Kartu Guru**: Foto guru, nama panggilan (*nickname*), dan mata pelajaran atau jabatan (*subject_or_position*).
- **Pada Modal Detail Guru** (saat kartu diklik): Foto ukuran penuh, nama panggilan, **nama lengkap beserta gelar** (*full_name*), dan mata pelajaran atau rincian jabatan.

### 7. Siapa yang bisa mendaftar dan batasannya?
**Jawaban**:
Hanya **siswa dan guru SMK Pariwisata Triatma Jaya Badung yang memiliki kode undangan pendaftaran resmi (`invite_code`)**. Batasannya: setiap akun kontributor dibatasi memiliki maksimal **3 berita pending** dan **1 majalah pending** secara bersamaan untuk mencegah kebanjiran antrean review (*spam protection*).

### 8. Bagaimana OSIS tahun lalu dan tahun ini ditampilkan?
**Jawaban**:
Data pengurus OSIS disimpan terikat dengan **periode kepengurusan (`academic_periods`)**. Halaman publik secara otomatis menampilkan kepengurusan pada **periode yang berstatus aktif (`is_active = true`)**, sedangkan arsip kepengurusan tahun-tahun sebelumnya dapat diakses oleh publik melalui opsi pemilihan periode (dropdown filter).

---

> [!IMPORTANT]
> **Status**: Langkah 0 (Bukti Pemahaman) telah tuntas disusun. Seluruh kode sumber, skema migrasi, dan implementasi Laravel 12 belum disentuh sesuai protokol Bagian 23. Saya menunggu konfirmasi dan persetujuan Pengguna sebelum melangkah ke **Fase 1**.

