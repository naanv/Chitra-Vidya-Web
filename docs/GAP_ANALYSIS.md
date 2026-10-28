# Dokumen Analisis Kesenjangan (Gap Analysis)
**Proyek**: Chitra Vidya  
**Referensi**: PRD Versi 1.4, ERD Versi 1.4, dan DBML (28 Oktober 2026)  
**Tanggal Dokumen**: 28 Oktober 2026  
**Status Implementasi**: LANGKAH 1 — Analisis Kesenjangan (Belum ada perubahan kode/database)

---

## 1. Ringkasan Eksekutif

Analisis kesenjangan ini membandingkan implementasi aplikasi saat ini (berbasis PRD v1.3) dengan spesifikasi terbaru **PRD v1.4**. 

Perubahan besar di PRD v1.4 berfokus pada:
1. **Entitas Penerbit Dinamis (`publishers`)**: Menggantikan kolom Enum string `publisher` statis dengan tabel entitas mandiri (`publishers`), relasi `publisher_id`, penugasan editor berbasis pivot `publisher_user`, penguncian penerbit saat diajukan, alur pemindahan kiriman antar-penerbit di antrean review, serta halaman publik `/penerbit/{slug}`.
2. **Penyederhanaan & Keamanan Autentikasi**:
   - Menghapus sepenuhnya sistem kode undangan (`invite_code`).
   - Menghapus aplikasi authenticator TOTP (`pragmarx/google2fa-laravel`) dan kolom-kolomnya.
   - Mengganti dengan verifikasi email kode 6 digit (`email_codes`) dengan pembatasan kedaluwarsa 10 menit, hash token, dan limitasi percobaan/kirim ulang.
   - Menerapkan perlindungan perangkat terpercaya (`trusted_devices`) 30 hari untuk Editor & Admin.
   - Menambahkan Cloudflare Turnstile pada pendaftaran dan login.
   - Menambahkan toggle pengaturan situs `registration_open`.

---

## 2. Matriks Analisis Kesenjangan Rinci

### A. Penerbit dan Kategori (PRD Bagian 3, 6, 7)

| No | Poin Spesifikasi PRD v1.4 | Status Saat Ini | File Terkait / Yang Harus Diubah | Risiko Data & Solusi Migrasi |
|---|---|---|---|---|
| A.1 | **Tabel `publishers`** dengan 3 baris awal: `Chitra Vidya`, `OSIS TJ STAR`, `Umum`. Kolom: `name`, `slug` (UK), `description`, `logo`, `sort_order`, `is_active`. | **Belum Sesuai**<br>(Saat ini menggunakan Enum PHP `App\Enums\Publisher: string` ['jurnalistik', 'osis']) | **Buat Baru:**<br>- `database/migrations/xxxx_create_publishers_table.php`<br>- `app/Models/Publisher.php`<br>- `database/seeders/PublisherSeeder.php`<br>**Ubah:**<br>- `database/seeders/DatabaseSeeder.php`<br>- `database/seeders/ProductionSeeder.php` | **Risiko Rendah**.<br>Tabel baru dibuat. Baris awal diisi lewat seeder/migrasi data: Chitra Vidya (slug `jurnalistik` atau `chitra-vidya`), OSIS TJ STAR (slug `osis`), Umum (slug `umum`). |
| A.2 | **`articles.publisher_id` dan `magazines.publisher_id`**: FK ke `publishers.id` (`onDelete: restrict`), dipilih penulis, bawaan `Umum`, dikunci setelah dikirim (tarik ke draft untuk mengubah). | **Belum Sesuai**<br>(Saat ini kolom `publisher` bertipe varchar/enum dengan nilai `'jurnalistik'` dan `'osis'`, tanpa default `'umum'` dan belum FK) | **Buat Baru:**<br>- Migrasi penambahan `publisher_id`, pemetaan data lama, dan penghapusan kolom lama `publisher`.<br>**Ubah:**<br>- `app/Models/Article.php`<br>- `app/Models/Magazine.php`<br>- `app/Policies/ArticlePolicy.php`<br>- `app/Policies/MagazinePolicy.php`<br>- `app/Http/Requests/Article/StoreArticleRequest.php`<br>- `app/Http/Requests/Article/UpdateArticleRequest.php`<br>- `app/Http/Requests/Magazine/StoreMagazineRequest.php`<br>- `app/Http/Requests/Magazine/UpdateMagazineRequest.php`<br>- `app/Actions/Article/SaveArticleDraftAction.php`<br>- `app/Actions/Magazine/SaveMagazineDraftAction.php`<br>- Hapus/sesuaikan `app/Enums/Publisher.php` | **Risiko Sedang** (Integritas Data Konten).<br>Artikel & majalah lama memiliki data string `'jurnalistik'` atau `'osis'`. Migrasi wajib memetakan record yang ada ke ID penerbit yang sesuai di `publishers`, lalu memberikan foreign key `restrict`. Detail pemetaan ada di Bab 3. |
| A.3 | **Kontributor memilih penerbit tujuan di form**: Opsi `Umum`, `Chitra Vidya`, atau `OSIS TJ STAR`. Memilih Chitra Vidya/OSIS = mengajukan, bukan mengklaim. Bawaan `Umum`. | **Belum Sesuai**<br>(Saat ini form hanya ada 2 pilihan `jurnalistik` dan `osis`, default ke `jurnalistik`) | **Ubah:**<br>- `resources/views/dashboard/articles/_form.blade.php`<br>- `resources/views/dashboard/magazines/_form.blade.php`<br>- `app/Http/Controllers/Dashboard/ArticleController.php`<br>- `app/Http/Controllers/Dashboard/MagazineController.php` | **Tidak Ada Risiko Data**.<br>Hanya penyesuaian dropdown dan penjelasan konteks di form pengiriman. |
| A.4 | **`publisher_user` (Tabel Pivot Editor - Penerbit)**: Penugasan editor per penerbit. Editor hanya melihat, memutuskan, menerbitkan, dan mengedit konten penerbitnya. Penerbit tanpa editor masuk antrean admin. | **Belum Sesuai**<br>(Saat ini belum ada pivot; semua editor memiliki hak melihat dan meninjau seluruh konten di antrean) | **Buat Baru:**<br>- `database/migrations/xxxx_create_publisher_user_table.php`<br>**Ubah:**<br>- `app/Models/User.php` (relasi `publishers()` belongsToMany)<br>- `app/Models/Publisher.php` (relasi `editors()` belongsToMany)<br>- `app/Policies/ArticlePolicy.php`<br>- `app/Policies/MagazinePolicy.php`<br>- `app/Http/Controllers/Dashboard/ReviewController.php`<br>- `resources/views/dashboard/review/index.blade.php` | **Risiko Rendah**.<br>Tabel baru dibuat. Akun editor yang ada bisa ditugaskan ke penerbit via seeder atau default ke Chitra Vidya / OSIS. Admin tetap memiliki akses ke semua kiriman. |
| A.5 | **Pemindahan kiriman antar-penerbit oleh editor atau admin**: dengan catatan wajib, tercatat di `review_logs`, dan kiriman kembali berstatus pending di penerbit baru. | **Belum Sesuai**<br>(Saat ini aksi review hanya approve, reject, revise; belum ada opsi transfer penerbit) | **Buat Baru:**<br>- `app/Actions/Review/TransferPublisherAction.php`<br>**Ubah:**<br>- `app/Http/Controllers/Dashboard/ReviewController.php`<br>- `app/Http/Requests/Review/TransferPublisherRequest.php`<br>- `resources/views/dashboard/review/article.blade.php`<br>- `resources/views/dashboard/review/magazine.blade.php`<br>- `routes/web.php` | **Tidak Ada Risiko Data**.<br>`review_logs` sudah polymorphic (`reviewable_type`, `reviewable_id`, `actor_id`, `from_status`, `to_status`, `note`) dan siap mencatat perubahan ini. |
| A.6 | **Kategori global, tidak terikat penerbit**: Hapus `categories.publisher_id` bila ada. | **Sudah Sesuai**<br>(Skema tabel `categories` saat ini sudah global: `name`, `slug`, `type` [berita/majalah], `sort_order`, tanpa kolom `publisher_id`) | *Tidak ada file yang perlu diubah untuk skema kategori.* | **Tidak Ada Risiko Data**.<br>Struktur kategori sudah memenuhi PRD v1.4. |
| A.7 | **Tampilan Publik Penerbit**: "Ditulis oleh" & "Diterbitkan oleh" (logo untuk Chitra Vidya dan OSIS, teks untuk Umum). Filter penerbit (Semua, Chitra Vidya, OSIS TJ STAR, Umum). Halaman `/penerbit/{slug}`. | **Sebagian**<br>(Publik sudah menampilkan nama penulis dan badge penerbit, tetapi badge masih hardcode Enum 2 pilihan; belum ada filter Umum; route `/penerbit/{slug}` belum ada) | **Buat Baru:**<br>- `app/Http/Controllers/Public/PublisherController.php`<br>- `resources/views/public/publishers/show.blade.php`<br>**Ubah:**<br>- `routes/web.php`<br>- `app/Http/Controllers/Public/ArticleController.php`<br>- `app/Http/Controllers/Public/MagazineController.php`<br>- `resources/views/welcome.blade.php`<br>- `resources/views/public/articles/index.blade.php`<br>- `resources/views/public/articles/show.blade.php`<br>- `resources/views/public/magazines/index.blade.php`<br>- `resources/views/public/magazines/show.blade.php` | **Tidak Ada Risiko Data**.<br>Semua data dibaca relasional dari `publisher`. Fallback teks disediakan jika logo kosong (seperti penerbit Umum). |
| A.8 | **Menu Admin: Penerbit**: Menu dashboard `/dashboard/publishers` untuk mengelola penerbit dan menugaskan editor. | **Belum Sesuai**<br>(Saat ini menu dan controller penerbit belum tersedia) | **Buat Baru:**<br>- `app/Http/Controllers/Dashboard/PublisherController.php`<br>- `resources/views/dashboard/publishers/index.blade.php`<br>- `resources/views/dashboard/publishers/edit.blade.php`<br>**Ubah:**<br>- `routes/web.php`<br>- `resources/views/layouts/dashboard.blade.php` (tambahkan menu samping Penerbit) | **Tidak Ada Risiko Data**.<br>Fitur baru untuk mempermudah penugasan editor oleh admin. |

---

### B. Pendaftaran dan Login (PRD Bagian 2, 9)

| No | Poin Spesifikasi PRD v1.4 | Status Saat Ini | File Terkait / Yang Harus Diubah | Risiko Data & Solusi Migrasi |
|---|---|---|---|---|
| B.1 | **Hapus kode undangan (`invite_code`)**: Pendaftaran terbuka untuk siswa & guru tanpa kode undangan. Hapus seluruh kode dan pengaturannya. | **Belum Sesuai**<br>(Saat ini pendaftaran mewajibkan `invite_code`, tervalidasi di FormRequest dan ada di `site_settings`) | **Ubah:**<br>- `app/Http/Requests/Auth/RegisterRequest.php`<br>- `resources/views/auth/register.blade.php`<br>- `app/Http/Controllers/Dashboard/SiteSettingController.php`<br>- `app/Actions/Setting/SaveSiteSettingsAction.php`<br>- `resources/views/dashboard/settings/index.blade.php`<br>- `database/seeders/ProductionSeeder.php`<br>- `tests/Feature/Auth/RegistrationTest.php`<br>- `tests/Feature/SiteSettingsAndUserManagementTest.php` | **Risiko Rendah**.<br>Data setting `invite_code` di `site_settings` dapat dihapus via migrasi pembersihan atau diabaikan tanpa merusak data pengguna lama. |
| B.2 | **Verifikasi email dengan kode 6 digit (`email_codes`)**: Berlaku 10 menit, disimpan sebagai hash, hangus setelah 5 kali salah, kirim ulang tiap 60 detik maksimal 5 kali/jam. Akun belum terverifikasi tidak bisa mengirim konten. | **Belum Sesuai**<br>(Saat ini menggunakan tautan verifikasi email standar Laravel Breeze via `MustVerifyEmail` / URL signed) | **Buat Baru:**<br>- `database/migrations/xxxx_create_email_codes_table.php`<br>- `app/Models/EmailCode.php`<br>- `app/Enums/EmailCodePurpose.php` (`register`, `login`)<br>- `app/Services/EmailVerificationCodeService.php`<br>- `app/Mail/SendSixDigitCodeMail.php`<br>- `resources/views/emails/six-digit-code.blade.php`<br>- `resources/views/auth/verify-code.blade.php`<br>- `app/Console/Commands/PruneExpiredEmailCodesCommand.php`<br>**Ubah:**<br>- `app/Http/Controllers/Auth/RegisteredUserController.php`<br>- `app/Http/Controllers/Auth/VerifyEmailController.php` (diganti logika verifikasi kode)<br>- `app/Policies/ArticlePolicy.php` (cegah buat/kirim jika `!email_verified_at`)<br>- `app/Policies/MagazinePolicy.php` (cegah buat/kirim jika `!email_verified_at`)<br>- `routes/auth.php` | **Risiko Rendah**.<br>Tabel baru dibuat. Kolom `email_verified_at` di tabel `users` tetap dipertahankan; pengguna yang sudah terverifikasi sebelumnya tetap valid. |
| B.3 | **Login Kontributor vs Editor/Admin & Perangkat Terpercaya (`trusted_devices`)**: Kontributor login hanya email + password. Editor/Admin: minta kode 6 digit dari email HANYA di perangkat baru, dipercaya 30 hari via cookie token acak yang di-hash di `trusted_devices`. | **Belum Sesuai**<br>(Saat ini Editor/Admin dipaksa memakai TOTP Authenticator Google2FA) | **Buat Baru:**<br>- `database/migrations/xxxx_create_trusted_devices_table.php`<br>- `app/Models/TrustedDevice.php`<br>- `app/Services/TrustedDeviceService.php`<br>- `resources/views/auth/two-factor-code.blade.php`<br>**Ubah:**<br>- `app/Http/Controllers/Auth/AuthenticatedSessionController.php`<br>- `app/Models/User.php` | **Risiko Rendah**.<br>Tabel baru dibuat. Mekanisme ini jauh lebih ramah pengguna sekolah dibanding QR code authenticator. |
| B.4 | **Hapus Authenticator/TOTP dan paketnya**: Hapus `pragmarx/google2fa-laravel`, kolom `two_factor_*` dari `users`, form challenge TOTP, QR code, dan recovery codes. Tanpa SMS. | **Belum Sesuai**<br>(Saat ini paket terpasang, kolom ada di database, controller `TwoFactorAuthenticationController` dan views masih aktif) | **Hapus / Uninstall:**<br>- Hapus paket via `composer remove pragmarx/google2fa-laravel`<br>- Hapus `config/google2fa.php`<br>- Hapus `app/Http/Controllers/Auth/TwoFactorAuthenticationController.php`<br>- Hapus `resources/views/auth/two-factor-challenge.blade.php`<br>- Hapus `resources/views/profile/partials/two-factor-authentication-form.blade.php`<br>- Hapus `tests/Feature/TwoFactorAuthenticationTest.php`<br>**Ubah:**<br>- Migrasi dropping kolom `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`<br>- `app/Models/User.php`<br>- `resources/views/profile/edit.blade.php`<br>- `resources/views/dashboard/users/index.blade.php` (hapus badge 2FA TOTP)<br>- `routes/auth.php` | **Risiko Rendah**.<br>Data rahasia TOTP lama aman untuk dihapus karena digantikan sepenuhnya oleh mekanisme email code 6 digit + `trusted_devices`. |
| B.5 | **Cloudflare Turnstile di Form Daftar & Login**: Menggunakan script client-side dan validasi server-side. Local dev menggunakan test key Cloudflare. | **Belum Sesuai**<br>(Belum terpasang Cloudflare Turnstile) | **Buat Baru:**<br>- `app/Rules/TurnstileRule.php` atau service validasi Turnstile.<br>- Helper/komponen `<x-turnstile />`<br>**Ubah:**<br>- `config/services.php` (tambah key turnstile)<br>- `.env` & `.env.example`<br>- `resources/views/auth/login.blade.php`<br>- `resources/views/auth/register.blade.php`<br>- `app/Http/Requests/Auth/LoginRequest.php`<br>- `app/Http/Requests/Auth/RegisterRequest.php` | **Tidak Ada Risiko Data**.<br>Kunci uji Cloudflare (`1x00000000000000000000AA` / Secret `1x0000000000000000000000000000000AA`) selalu lulus di lingkungan lokal/testing. |
| B.6 | **Pengaturan `registration_open` di `site_settings`**: Admin dapat menutup pendaftaran sementara jika terjadi serangan bot. | **Belum Sesuai**<br>(Pengaturan ini belum ada di tabel atau form pengaturan) | **Ubah:**<br>- `app/Http/Controllers/Dashboard/SiteSettingController.php`<br>- `app/Actions/Setting/SaveSiteSettingsAction.php`<br>- `resources/views/dashboard/settings/index.blade.php`<br>- `app/Http/Controllers/Auth/RegisteredUserController.php` (tampilkan pesan tertutup jika `registration_open == false`)<br>- `database/seeders/ProductionSeeder.php` | **Tidak Ada Risiko Data**.<br>Nilai default diset `true` (pendaftaran buka). |
| B.7 | **Kuota Pending per Kontributor**: Maksimal 3 berita dan 1 majalah pending. | **Sudah Sesuai**<br>(Sudah diimplementasikan via `pendingArticlesCount()`, `pendingMagazinesCount()`, dan dicek di form/policy/controller) | *Tidak perlu modifikasi inti, hanya pastikan tetap berjalan setelah migrasi.* | **Tidak Ada Risiko Data**. |
| B.8 | **Rate Limit Login, Daftar, Kirim Kode, dan Unggah**: Login 5x/menit per email+IP, kirim kode 1x/60 detik maks 5x/jam, rate limit register & upload. | **Sebagian**<br>(Login throttle standar Breeze sudah ada; kirim kode, pendaftaran, dan unggah perlu rate limiting eksplisit via Laravel RateLimiter) | **Ubah:**<br>- `app/Providers/AppServiceProvider.php` (konfigurasi rate limiters)<br>- `routes/auth.php`<br>- `routes/web.php` (dashboard media upload) | **Tidak Ada Risiko Data**. |

---

### C. Pengujian (PRD Bagian 18–25)

| No | Poin Pengujian PRD v1.4 | Status Saat Ini | File Pengujian Terkait / Yang Harus Dibuat |
|---|---|---|---|
| C.1 | **Matriks Hak Akses Peran × Aksi × Penerbit**: Memastikan editor hanya dapat meninjau kiriman penerbitnya, admin dapat meninjau semua, kontributor hanya bisa mengirim dengan default Umum atau mengajukan ke CV/OSIS. | **Belum Sesuai**<br>(Uji yang ada saat ini menguji editor secara umum tanpa isolasi penerbit) | **Buat Baru / Ubah:**<br>- `tests/Feature/PublisherAccessMatrixTest.php`<br>- `tests/Feature/ReviewWorkflowTest.php` |
| C.2 | **Alur Konten Penerbit**: Pindah penerbit dengan catatan di `review_logs`, penerbit terkunci setelah kirim (harus ditarik ke draft untuk ubah), bawaan Umum, penerbit tanpa editor otomatis masuk antrean admin. | **Belum Sesuai** | **Buat Baru / Ubah:**<br>- `tests/Feature/PublisherTransferWorkflowTest.php`<br>- `tests/Feature/ArticleCrudTest.php`<br>- `tests/Feature/MagazineCrudTest.php` |
| C.3 | **Kode 6 Digit & Keamanan Auth**: Kedaluwarsa 10 menit, hangus setelah 5 kali salah input, cooldown kirim ulang 60 detik (maks 5x/jam), cookie perangkat dipercaya 30 hari untuk editor/admin, Turnstile bypass di testing. | **Belum Sesuai**<br>(Saat ini masih menguji TOTP Google2FA dan tautan Breeze) | **Buat Baru:**<br>- `tests/Feature/Auth/EmailCodeVerificationTest.php`<br>- `tests/Feature/Auth/TrustedDeviceTest.php`<br>- `tests/Feature/Auth/TurnstileTest.php`<br>**Hapus:**<br>- `tests/Feature/TwoFactorAuthenticationTest.php` |

---

## 3. Rencana Keamanan & Migrasi Data Lama (Zero Data Loss)

Saat ini pada database pengujian/lokal, data `articles` dan `magazines` memiliki kolom `publisher` bertipe varchar/enum dengan nilai `'jurnalistik'` dan `'osis'`.

### Aturan Pemetaan Data (Mapping Rule)
1. Buat tabel `publishers` dan seed dengan 3 baris:
   - ID 1: `name` = "Chitra Vidya", `slug` = "jurnalistik", `description` = "Ekstrakurikuler Jurnalistik SMK Pariwisata Triatma Jaya Badung", `logo` = "brand/logo-chitravidya.png", `sort_order` = 1, `is_active` = 1
   - ID 2: `name` = "OSIS TJ STAR", `slug` = "osis", `description` = "Organisasi Siswa Intra Sekolah SMK Pariwisata Triatma Jaya Badung", `logo` = "brand/logo-osis.jpg", `sort_order` = 2, `is_active` = 1
   - ID 3: `name` = "Umum", `slug` = "umum", `description` = "Karya Siswa dan Guru SMK Pariwisata Triatma Jaya Badung", `logo` = null, `sort_order` = 3, `is_active` = 1
2. Tambahkan kolom nullable `publisher_id` pada tabel `articles` dan `magazines`.
3. Jalankan pemetaan SQL otomatis dalam migrasi:
   - Record dengan `publisher = 'jurnalistik'` -> `publisher_id` diarahkan ke ID Chitra Vidya.
   - Record dengan `publisher = 'osis'` -> `publisher_id` diarahkan ke ID OSIS TJ STAR.
   - Record dengan `publisher` null, kosong, atau selain keduanya -> `publisher_id` diarahkan ke ID Umum.
4. Ubah kolom `publisher_id` menjadi `NOT NULL`, beri default ID Umum, dan pasang Foreign Key constraint:
   `$table->foreign('publisher_id')->references('id')->on('publishers')->restrictOnDelete();`
5. Kolom lama `publisher` di-drop setelah seluruh data terpetakan dengan aman.

### Prosedur Rollback Aman
Jika migrasi perlu di-rollback (`down()`):
1. Tambahkan kembali kolom `publisher` string nullable pada `articles` dan `magazines`.
2. Kembalikan nilainya dari relasi `publishers.slug`:
   - Jika `publishers.slug` == `'jurnalistik'` -> set `'jurnalistik'`.
   - Jika `publishers.slug` == `'osis'` -> set `'osis'`.
   - Selain itu -> set `'jurnalistik'` (fallback default lama).
3. Hapus Foreign Key constraint dan drop kolom `publisher_id`.
4. Drop tabel `publisher_user` dan `publishers`.

---

## 4. Rencana Kerja Tiga Batch (Langkah 2)

Setelah analisis kesenjangan ini disetujui:

### Batch 1: Penerbit dan Kategori
- Migrasi tabel `publishers`, `publisher_user`, dan penambahan `publisher_id` pada `articles` & `magazines`.
- Model & Relasi: `Publisher`, `User->publishers()`, `Article->publisher()`, `Magazine->publisher()`.
- Policy: Isolasi akses review editor per penerbit; fallback antrean admin untuk penerbit tanpa editor; penguncian penerbit setelah dikirim.
- Action: `TransferPublisherAction` dan pencatatan riwayat di `review_logs`.
- Controller & UI Dashboard: Form input berita/majalah dengan default Umum, halaman review dengan fitur transfer penerbit, menu Admin Penerbit (`/dashboard/publishers`).
- Controller & UI Publik: Tampilan "Ditulis oleh" dan "Diterbitkan oleh", filter penerbit (Semua, Chitra Vidya, OSIS TJ STAR, Umum), dan route `/penerbit/{slug}`.
- Verifikasi: `php artisan test`, `./vendor/bin/pint --test`, Larastan. Commit Batch 1.

### Batch 2: Pendaftaran dan Login
- Hapus ketergantungan `pragmarx/google2fa-laravel` dan kolom 2FA TOTP via migrasi.
- Hapus seluruh penggunaan `invite_code` dari form pendaftaran, request, controller, dan tampilan pengaturan.
- Migrasi tabel `email_codes` dan `trusted_devices`.
- Implementasi sistem verifikasi kode 6 digit via email (kedaluwarsa 10 menit, maksimal 5 salah, cooldown 60 detik maks 5x/jam) & scheduled prune command.
- Implementasi flow login editor/admin: deteksi perangkat baru -> kirim kode 6 digit -> simpan hash cookie token 30 hari di `trusted_devices`.
- Implementasi Cloudflare Turnstile pada login & pendaftaran (dengan test keys di `.env`).
- Penambahan toggle `registration_open` di Pengaturan Situs.
- Rate limiting pada login, registrasi, kirim kode, dan upload media.
- Verifikasi: `php artisan test`, `./vendor/bin/pint --test`, Larastan. Commit Batch 2.

### Batch 3: Tes dan Dokumen
- Penulisan unit & feature test komprehensif:
  - Matriks hak akses peran x aksi x penerbit.
  - Alur pindah penerbit, kuncian penerbit pending/published, default Umum, fallback admin.
  - Kode 6 digit (kedaluwarsa, salah 5x, limit kirim ulang, token tepercaya 30 hari).
  - Pendaftaran tertutup (`registration_open = false`) dan proteksi unggahan akun belum verifikasi.
- Pembaruan dokumen proyek:
  - `AGENTS.md` (menghapus instruksi google2fa/invite_code, mencatat penerbit dinamis & email code).
  - `docs/ARCHITECTURE.md` (memperbarui arsitektur auth & penerbit).
  - `docs/ASSUMPTIONS.md`.
- Verifikasi final: `php artisan test`, `./vendor/bin/pint --test`, Larastan. Commit Batch 3.

---

## 5. Kesimpulan & Status Langkah

Langkah 1 (Analisis Kesenjangan) telah selesai dirumuskan. **Tidak ada kode maupun skema database yang diubah pada langkah ini.**

Sesuai instruksi, pengerjaan dihentikan di sini untuk menunggu konfirmasi dan persetujuan dari pengguna sebelum melangkah ke **Langkah 2: Batch 1 (Penerbit dan Kategori)**.

