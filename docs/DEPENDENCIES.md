# Daftar Dependensi: Chitra Vidya

Semua pustaka pihak ketiga yang digunakan dalam proyek ini wajib memiliki lisensi terbuka yang sah (MIT, BSD, Apache 2.0) sesuai ketentuan PRD Bagian 19 dan 22.

---

## 1. Backend (PHP / Composer)

| Paket | Versi Terpasang | Lisensi | Alasan & Kegunaan |
|---|---|---|---|
| `laravel/framework` | ^12.0 | MIT | Kerangka kerja utama backend aplikasi, auth, query builder, queue, dsb. |
| `laravel/breeze` | ^2.4 | MIT | Scaffolding autentikasi standar (login, registrasi, reset password, email verification). |
| `ezyang/htmlpurifier` | ^4.19 | LGPL-2.1-or-later | Sanitasi HTML server-side dengan allowlist ketat untuk mencegah serangan XSS. |
| `laravel/tinker` | ^2.10 | MIT | REPL konsol interaktif untuk debugging Laravel. |
| `phpunit/phpunit` | ^11.5 | BSD-3-Clause | Framework unit & feature testing otomatis. |
| `laravel/pint` | ^1.24 | MIT | Code style linter otomatis berbasis standar Laravel. |
| `fakerphp/faker` | ^1.23 | MIT | Generator data tiruan berlabel untuk database seeder lokal. |
| `pragmarx/google2fa-laravel` | ^3.0 | BSD-3-Clause | Implementasi 2FA TOTP (Google Authenticator) di atas Laravel Breeze (PRD Bagian 2, 9). |
| `bacon/bacon-qr-code` | ^2.0 | BSD-2-Clause | Generator kode QR SVG inline untuk setup pemindaian 2FA TOTP. |

---

## 2. Frontend (Node / NPM)

| Paket | Versi Terpasang | Lisensi | Alasan & Kegunaan |
|---|---|---|---|
| `tailwindcss` | ^3.4 | MIT | Utility-first CSS framework untuk implementasi token desain ungu, putih, hitam. |
| `@tailwindcss/forms` | ^0.5 | MIT | Reset gaya dasar elemen formulir agar seragam di semua peramban. |
| `alpinejs` | ^3.4 | MIT | Interaksi reaktif ringan (dropdown, modal dialog, integrasi Tiptap). |
| `vite` | ^7.0 | MIT | Frontend build tool berkecepatan tinggi. |
| `laravel-vite-plugin` | ^2.0 | MIT | Integrasi aset Vite dengan Blade template Laravel. |
| `axios` | ^1.11 | MIT | HTTP client untuk request AJAX asinkron di antarmuka. |

---

## 3. Sistem Operasi & Dependensi Server (Docker)

| Perangkat Lunak | Lisensi | Alasan & Kegunaan |
|---|---|---|
| `PHP 8.3-FPM` | PHP License | Runtime server backend. |
| `MySQL 8.0` | GPL v2 with FOSS Exception | RDBMS utama sistem. |
| `Poppler (pdfinfo, pdftoppm)` | GPL v2 / GPL v3 | Inspeksi jumlah lembar PDF dan ekstraksi halaman PDF menjadi gambar WebP. |
| `libwebp` | BSD-3-Clause | Pustaka kompresi dan encoding gambar WebP efisien. |
| `Nginx (Alpine)` | 2-clause BSD-like | Reverse proxy & web server dengan dukungan modul `X-Accel-Redirect`. |

