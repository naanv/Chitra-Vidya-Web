# Arsitektur Sistem: Chitra Vidya

Dokumen arsitektur teknis yang merangkum alur permintaan (*request lifecycle*), model otorisasi, pipeline pemrosesan berkas, dan mesin status konten sesuai spesifikasi **PRD Chitra Vidya Bagian 18, 19, dan 21**.

---

## 1. Alur Permintaan (Request Lifecycle)

```
[ HTTP Request ]
       │
       ▼
[ Security Middleware ] 
  ├── SecurityHeaders (CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy)
  ├── Rate Limiter (Throttling login, registrasi, unggah)
  └── EnsureTwoFactorAuthenticated (Verifikasi tantangan TOTP 2FA & penegakan admin)
       │
       ▼
[ Route Resolution ] 
  ├── routes/web.php (Portal Publik: Beranda, Berita, Majalah, Tentang, RSS, Sitemap)
  ├── routes/auth.php (Breeze + 2FA TOTP: Setup, Konfirmasi, Tantangan, Recovery Codes)
  └── routes/dashboard.php (Panel Redaksi & Admin: Manajemen Konten, Kategori, Periode, Pengguna, Pengaturan)
       │
       ▼
[ Form Request Validation ] (app/Http/Requests/*, seluruh pesan berbahasa Indonesia)
       │
       ▼
[ Policy Authorization ] (app/Policies/*, pemeriksaan hak akses peran di sisi server)
       │
       ▼
[ Thin Controller ] (app/Http/Controllers/*, delegasi murni tanpa logika bisnis)
       │
       ▼
[ Action Class ] (app/Actions/*, transaksi database terisolasi + pencatatan log)
  ├── AuditLogger::log(...) (Pencatatan jejak audit sensitif pada audit_logs)
  └── ReviewLog::create(...) (Riwayat transisi status editorial pada review_logs)
       │
       ▼
[ Event / Queue Job ] 
  ├── ConvertPdfToWebpJob (Ekstraksi halaman PDF majalah via pdftoppm menjadi WebP)
  ├── ContentStatusChangedNotification (Email & notifikasi database ke penulis)
  └── PendingSubmissionNotification (Email & notifikasi database ke redaksi)
       │
       ▼
[ View / Blade Component ] (resources/views/* berpatokan pada Token Desain & lang/id/*)
       │
       ▼
[ HTTP Response ]
```

---

## 2. Mesin Status Konten (Content Lifecycle & State Machine)

Semua transisi status artikel dan majalah hanya dapat dieksekusi melalui **Action Class** dalam transaksi database atomik:

```mermaid
stateDiagram-v2
    [*] --> Draft: SaveArticleDraftAction / SaveMagazineDraftAction
    Draft --> Pending: SubmitArticleAction / SubmitMagazineAction (Cek Kuota)
    Pending --> Draft: RetractArticleAction / RetractMagazineAction (Oleh Penulis)
    Pending --> RevisionRequested: RequestRevisionAction (Wajib Catatan Redaksi)
    Pending --> Rejected: RejectArticleAction (Wajib Alasan Penolakan)
    Pending --> Published: ApproveArticleAction / ApproveMagazineAction (Publikasi Halaman)
    RevisionRequested --> Pending: SubmitArticleAction (Kirim Ulang Hasil Perbaikan)
    Draft --> Published: PublishDirectlyAction (Khusus Editor & Admin)
    Published --> [*]
```

### Aturan Transisi Status:
1. **Draft**: Hanya dapat dilihat dan disunting oleh pemilik karya. Validasi draft longgar (hanya butuh judul minimal 3 karakter).
2. **Pending**: Terkunci dari penyuntingan langsung oleh kontributor kecuali ditarik kembali (*retract*) ke draft. Berada di antrean redaksi (`/dashboard/review`). Kontributor dibatasi kuota maksimal 3 artikel dan 1 majalah pending secara bersamaan.
3. **Revision Requested**: Memerlukan catatan perbaikan wajib dari editor; penulis mendapatkan notifikasi email dan dasbor.
4. **Rejected**: Memerlukan alasan penolakan wajib; karya tidak ditampilkan ke publik namun tersimpan untuk arsip.
5. **Published**: Tampil secara publik pada `published_at`. Slug URL dikunci permanen. Lembar WebP majalah diterbitkan ke disk publik.

---

## 3. Pipeline Pemrosesan Berkas & Majalah Digital

```
[ Berkas PDF Diunggah ]
       │
       ▼
[ Validasi Keamanan ]
  ├── Ekstensi & MIME check: application/pdf
  ├── Magic Bytes verification: "%PDF-" pada byte awal
  ├── Batasan ukuran: Maksimal 50 MB
  └── Batasan lembar: Maksimal 120 halaman (diperiksa via pdfinfo)
       │
       ▼
[ Penyimpanan Berkas Privat ]
  └── storage/app/private/magazines/{uuid}.pdf (Akses privat di luar document root publik)
       │
       ▼
[ Queue Background Worker ]
  └── ConvertPdfToWebpJob -> pdftoppm -webp -r 150 (Konversi lembar WebP resolusi tajam & kompresi efisien)
       │
       ▼
[ Pembaca Flipbook Interaktif ]
  ├── Frontend: StPageFlip (page-flip) terintegrasi via Vite & Alpine.js
  ├── Navigasi lembar: Mouse drag, sentuhan mobile, navigasi keyboard (Panah Kiri/Kanan), thumbnail drawer
  └── Unduhan PDF Asli: Dilayani via Controller + MagazinePolicy menggunakan Nginx header `X-Accel-Redirect`
```

---


## 4. Lapisan Keamanan & Kebijakan Data

1. **Role Base & Hirarki**:
   - `UserRole`: `kontributor`, `editor`, `admin`.
   - `AccountType`: `siswa`, `guru` (atribut profil kepengurusan/asal akun).
2. **Proteksi Admin Terakhir (Last Active Admin Guard)**:
   - Sistem mencegah admin aktif terakhir dari menurunkan peran (*demotion*), penonaktifan akun (*deactivation*), atau penghapusan (*deletion*).
3. **Autentikasi Dua Langkah (2FA TOTP)**:
   - Diwajibkan permanen untuk seluruh akun Administrator.
   - Menggunakan format standar RFC 6238 via `pragmarx/google2fa-laravel` dengan kode QR SVG inline dan 8 kode pemulihan darurat sekali pakai.
4. **Sanitasi Konten & XSS Prevention**:
   - Output editor Tiptap disaring di server menggunakan pustaka HTMLPurifier dengan skema allowlist tag ketat.
   - Tautan eksternal otomatis disematkan atribut `rel="noopener noreferrer nofollow"`.
5. **Keamanan Header HTTP**:
   - Ditegakkan melalui middleware `SecurityHeaders` mencakup CSP, antispoofing MIME sniffing, frame-ancestors, dan restriksi izin perangkat peramban.
