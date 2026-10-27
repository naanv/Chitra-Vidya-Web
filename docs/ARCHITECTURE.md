# Arsitektur Sistem: Chitra Vidya

Dokumen arsitektur tingkat tinggi yang merangkum alur permintaan (*request flow*), otorisasi, dan siklus hidup status konten.

---

## 1. Alur Permintaan (Request Lifecycle)

```
[ HTTP Request ]
       │
       ▼
[ Global Middleware ] (Rate Limiter, Security Headers, TrimStrings, EncryptCookies)
       │
       ▼
[ Route Resolution ] (routes/web.php untuk Publik, routes/dashboard.php untuk Pengelolaan)
       │
       ▼
[ Form Request Validation ] (app/Http/Requests/*, pesan bahasa Indonesia)
       │
       ▼
[ Policy Authorization ] (app/Policies/*, $this->authorize('action', $model))
       │
       ▼
[ Thin Controller ] (app/Http/Controllers/*)
       │
       ▼
[ Action Class ] (app/Actions/*, DB::transaction + AuditLogger)
       │
       ▼
[ Event / Queue Job ] (Konversi PDF pdftoppm, optimasi gambar WebP)
       │
       ▼
[ View / Blade Component ] (resources/views/* + lang/id/*)
       │
       ▼
[ HTTP Response ]
```

---

## 2. Lapisan Keamanan & Otorisasi

1. **Role Base**:
   - `UserRole`: `kontributor`, `editor`, `admin`.
   - `AccountType`: `siswa`, `guru` (atribut profil).
2. **Policy Enforcing**:
   - Kontributor hanya mengelola draft milik sendiri.
   - Kontributor dilarang mengedit karya miliknya yang berstatus `published`.
   - Editor berhak memvalidasi, meminta revisi, dan menyetujui kiriman kontributor.
   - Admin berhak mengelola seluruh data sistem dan akun, namun dilarang menonaktifkan atau mendegradasi dirinya sendiri bila ia adalah admin aktif terakhir.
3. **Penyimpanan Berkas Privat**:
   - File PDF majalah tersimpan di storage privat dan dilayani melalui route berproteksi policy `X-Accel-Redirect`.

---

## 3. Jejak Audit & Log Status

- Setiap mutasi status karya (`articles`, `magazines`) dicatat di tabel polimorfik `review_logs` melalui `app/Actions`.
- Setiap aksi sensitif (perubahan role, pengaturan situs, deaktivasi pengguna) dicatat di tabel `audit_logs` melalui `app/Services/AuditLogger.php`.

