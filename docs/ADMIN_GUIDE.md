# Panduan Administrator: Chitra Vidya

Dokumen operasional resmi bagi Administrator portal **Chitra Vidya** (Ekstrakurikuler Jurnalistik dan OSIS TJ STAR, SMK Pariwisata Triatma Jaya Badung).

---

## 1. Peran & Tanggung Jawab Administrator

Administrator memegang kewenangan tertinggi pada sistem Chitra Vidya, meliputi:
1. Menjaga integritas data dan keamanan portal sekolah.
2. Mengelola hak akses akun pengguna (Kontributor, Editor, Administrator).
3. Melakukan rotasi kode undangan pendaftaran (`invite_code`) secara berkala.
4. Mengelola periode kepengurusan OSIS dan Ekstrakurikuler serta struktur anggota organisasi.
5. Memantau catatan jejak audit (*audit logs*) atas aktivitas sensitif.
6. Memastikan proses pencadangan data (*backup*) berjalan rutin.

---

## 2. Pengamanan Akun & Autentikasi Dua Langkah (2FA TOTP)

Sesuai ketentuan keamanan sistem:
- **Admin wajib mengaktifkan 2FA (TOTP)** secara permanen.
- Saat pertama kali login, Admin akan langsung diarahkan ke layar konfigurasi 2FA:
  1. Buka aplikasi autentikator di ponsel Anda (mis. **Google Authenticator** atau **Microsoft Authenticator**).
  2. Pindai kode QR yang tampil di layar atau masukkan kunci rahasia manual.
  3. Masukkan 6-digit kode OTP dari aplikasi untuk konfirmasi.
  4. **PENTING**: Simpan 8 kode pemulihan (*recovery codes*) di tempat yang aman (mis. brankas kata sandi atau catatan fisik terkunci). Kode pemulihan dapat digunakan untuk masuk apabila ponsel Anda hilang atau rusak.
- Sistem melarang penonaktifan 2FA untuk peran Administrator demi melindungi portal dari pengambilalihan akun secara ilegal.

---

## 3. Manajemen Pengguna & Hak Akses

Menu: **Dashboard > Administrator > Pengguna** (`/dashboard/users`)

### A. Memberikan Peran (*Role*)
- Setiap pendaftar baru otomatis berstatus **Kontributor**.
- Untuk mengangkat siswa/guru menjadi **Editor** atau sesama **Administrator**:
  1. Cari nama atau email pengguna pada bilah pencarian.
  2. Pada kolom **Peran Saat Ini**, pilih peran baru dari dropdown.
  3. Peran akan langsung diperbarui seketika dan tercatat di Audit Log.

### B. Proteksi Admin Aktif Terakhir (*Last Active Admin Protection*)
Sistem dilengkapi pengaman bawaan: **Admin aktif terakhir tidak dapat diturunkan perannya, dinonaktifkan, atau dihapus**. Tindakan tersebut akan ditolak oleh sistem untuk mencegah sekolah terkunci dari akses sistem portalnya sendiri.

---

## 4. Rotasi Kode Undangan Pendaftaran (`invite_code`)

Menu: **Dashboard > Administrator > Pengaturan Situs** (`/dashboard/settings`)

Pendaftaran akun kontributor diwajibkan menyertakan kode undangan resmi:
- Kode bawaan awal: `CHITRAVIDYA2026`.
- **Kapan kode harus diganti?**
  1. Setiap awal tahun ajaran baru.
  2. Saat pergantian pengurus OSIS / redaksi jurnalistik.
  3. Apabila terindikasi kode bocor ke pihak luar sekolah yang tidak berhak.
- **Cara Mengubah**: Masukkan kode undangan baru pada kolom **Kode Undangan Pendaftaran Akun** lalu klik tombol **Simpan Pengaturan**. Bagikan kode baru hanya kepada siswa dan guru SMK Pariwisata Triatma Jaya Badung melalui pembina atau wali kelas.

---

## 5. Manajemen Kepengurusan & Periode Baru

Menu:
- **Periode Kepengurusan** (`/dashboard/periods`)
- **Bidang & Divisi** (`/dashboard/units`)
- **Kelola Tentang & Pengurus** (`/dashboard/members`)

### A. Membuat Tahun Periode Baru
1. Buka menu **Periode Kepengurusan**.
2. Masukkan nama periode, contoh: `2027/2028`.
3. Centang opsi **Jadikan Periode Aktif** jika masa bakti pengurus baru telah resmi dimulai.

### B. Menyalin Anggota dari Periode Sebelumnya (*Copy Tool*)
Untuk menghemat waktu penginputan pengurus lama yang masih menjabat:
1. Pada menu **Periode Kepengurusan**, gunakan formulir **Salin Anggota Antar Periode**.
2. Pilih periode asal (sumber) dan periode tujuan.
3. Klik tombol **Salin Seluruh Anggota**. Seluruh data anggota dan penugasan bidang/divisinya akan digandakan ke periode baru secara otomatis.

### C. Batasan Kelompok Anggota
- **Founder (Pendiri Ekskul)**: Maksimal 6 orang aktif sesuai sejarah pendirian Chitra Vidya.
- **Guru**: Wajib mencantumkan mata pelajaran atau jabatan.
- **OSIS & Jurnalistik**: Wajib ditautkan ke periode kepengurusan dan bidang/divisi terkait.

---

## 6. Protokol Serah Terima Kepengurusan (Setiap Tahun Ajaran)

Saat masa kepengurusan OSIS & Jurnalistik berganti:
1. **Admin lama membuat akun Admin baru**:
   - Pastikan pengurus baru telah mendaftar akun kontributor.
   - Admin lama mengubah peran akun pengurus baru menjadi **Administrator**.
   - Pengurus baru login dan mengaktifkan 2FA dengan ponsel miliknya.
2. **Deaktivasi Akun Lama**:
   - Setelah Admin baru berhasil login dan memverifikasi aksesnya, Admin lama menonaktifkan akun miliknya sendiri dari menu Pengguna.
3. **Ganti Kode Undangan**:
   - Admin baru mengubah `invite_code` di Pengaturan Situs.
4. **Serah Terima Akses Server & Arsip**:
   - Pembina ekstrakurikuler memegang salinan kunci akses hosting VPS, domain DNS, kredensial SMTP, dan salinan backup terakhir. Akses tidak boleh hanya dipegang satu siswa.

---

## 7. Pemantauan Audit Log

Menu: **Dashboard > Administrator > Audit Log** (`/dashboard/audit-logs`)

Audit log mencatat secara otomatis:
- Waktu kejadian (dalam WITA).
- Aktor yang melakukan aksi (nama, email, IP address, user agent).
- Jenis aksi: `auth.login`, `user.role_updated`, `settings.updated`, `article.approved`, dsb.
- Properti lama vs baru dalam format JSON transparan.
Gunakan fitur filter dan pencarian untuk menginvestigasi aktivitas mencurigakan.

