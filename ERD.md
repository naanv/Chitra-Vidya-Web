# ERD Chitra Vidya

Database: MySQL 8, InnoDB, `utf8mb4`. Skema ini mengikuti PRD Chitra Vidya bagian 7 dan 18–25.
Diagram memakai Mermaid, sehingga tampil otomatis di GitHub, GitLab, dan editor Markdown yang mendukungnya.
Versi DBML untuk dbdiagram.io ada di `chitra-vidya.dbml`.

Semua tabel punya `created_at` dan `updated_at`. Tabel konten (`articles`, `magazines`) juga punya `deleted_at` (soft delete). Kolom ini tidak digambar agar diagram tidak penuh.

## Diagram

```mermaid
erDiagram
  PUBLISHERS ||--o{ ARTICLES : menerbitkan
  PUBLISHERS ||--o{ MAGAZINES : menerbitkan
  PUBLISHERS ||--o{ PUBLISHER_USER : menugaskan
  USERS ||--o{ PUBLISHER_USER : ditugaskan
  USERS ||--o{ EMAIL_CODES : menerima
  USERS ||--o{ TRUSTED_DEVICES : memiliki
  USERS ||--o{ ARTICLES : menulis
  USERS ||--o{ MAGAZINES : mengunggah
  USERS |o--o{ ARTICLES : mereview
  USERS |o--o{ MAGAZINES : mereview
  USERS ||--o{ MEDIA_FILES : mengunggah
  USERS ||--o{ REVIEW_LOGS : mencatat
  USERS |o--o{ AUDIT_LOGS : melakukan
  CATEGORIES |o--o{ ARTICLES : mengelompokkan
  CATEGORIES |o--o{ MAGAZINES : mengelompokkan
  ARTICLES |o--o{ MEDIA_FILES : memuat
  ARTICLES ||--o{ REVIEW_LOGS : riwayat
  MAGAZINES ||--o{ REVIEW_LOGS : riwayat
  ACADEMIC_PERIODS |o--o{ MEMBERS : periode
  MEMBER_UNITS |o--o{ MEMBERS : bidang_divisi

  USERS {
    bigint id PK
    string name
    string email UK
    string password
    enum role
    enum tipe_akun
    string kelas_atau_mapel
    boolean is_active
    timestamp email_verified_at
    timestamp last_login_at
  }
  PUBLISHERS {
    bigint id PK
    string name
    string slug UK
    text description
    string logo
    int sort_order
    boolean is_active
  }
  PUBLISHER_USER {
    bigint id PK
    bigint publisher_id FK
    bigint user_id FK
  }
  EMAIL_CODES {
    bigint id PK
    bigint user_id FK
    enum purpose
    string code_hash
    timestamp expires_at
    int attempts
    timestamp consumed_at
  }
  TRUSTED_DEVICES {
    bigint id PK
    bigint user_id FK
    string token_hash UK
    string user_agent
    timestamp last_used_at
    timestamp expires_at
  }
  CATEGORIES {
    bigint id PK
    string name
    string slug UK
    enum type
    int sort_order
  }
  ARTICLES {
    bigint id PK
    bigint user_id FK
    bigint category_id FK
    bigint reviewed_by FK
    bigint publisher_id FK
    string title
    string slug UK
    text excerpt
    mediumtext body
    string featured_image
    string featured_alt
    string featured_credit
    text sources
    text correction_note
    enum status
    boolean is_pinned
    timestamp originality_confirmed_at
    timestamp published_at
    timestamp reviewed_at
    int view_count
  }
  MAGAZINES {
    bigint id PK
    bigint user_id FK
    bigint category_id FK
    bigint reviewed_by FK
    bigint publisher_id FK
    string title
    string slug UK
    string edition
    text description
    string cover_image
    string credit
    string pdf_path
    bigint pdf_size
    int page_count
    enum conversion_status
    boolean allow_download
    enum status
    text correction_note
    timestamp originality_confirmed_at
    timestamp published_at
    timestamp reviewed_at
  }
  MEDIA_FILES {
    bigint id PK
    bigint user_id FK
    bigint article_id FK
    string path
    timestamp created_at
  }
  REVIEW_LOGS {
    bigint id PK
    bigint actor_id FK
    string reviewable_type
    bigint reviewable_id
    enum from_status
    enum to_status
    text note
  }
  ACADEMIC_PERIODS {
    bigint id PK
    string name
    boolean is_active
  }
  MEMBER_UNITS {
    bigint id PK
    enum group
    int number
    string name
  }
  MEMBERS {
    bigint id PK
    bigint period_id FK
    bigint unit_id FK
    enum group
    string nickname
    string full_name
    string photo
    string subject_or_position
    string role_title
    string founder_batch
    int sort_order
    boolean is_visible
  }
  AUDIT_LOGS {
    bigint id PK
    bigint user_id FK
    string action
    string target_type
    bigint target_id
    json properties
    string ip
    string user_agent
  }
  SITE_SETTINGS {
    bigint id PK
    string key UK
    text value
  }
```

## Nilai enum

| Enum | Kolom | Nilai |
|---|---|---|
| `UserRole` | `users.role` | `kontributor`, `editor`, `admin` |
| tipe akun | `users.tipe_akun` | `siswa`, `guru` |
| `ContentStatus` | `articles.status`, `magazines.status`, `review_logs.from_status/to_status` | `draft`, `pending`, `revision_requested`, `rejected`, `published`, `archived` |
| tujuan kode | `email_codes.purpose` | `register`, `login` |
| tipe kategori | `categories.type` | `berita`, `majalah` |
| status konversi | `magazines.conversion_status` | `queued`, `processing`, `done`, `failed` |
| `MemberGroup` | `members.group` | `guru`, `osis`, `jurnalistik`, `founder` |
| kelompok unit | `member_units.group` | `osis` (bidang 1–9), `jurnalistik` (divisi 1–3) |

## Relasi dan aturan hapus

| Dari | Ke | Kardinalitas | `onDelete` | Catatan |
|---|---|---|---|---|
| `articles.publisher_id` | `publishers` | banyak ke satu | `restrict` | Dipilih penulis, bawaan Umum; dikunci setelah dikirim |
| `magazines.publisher_id` | `publishers` | banyak ke satu | `restrict` | Sama seperti berita |
| `publisher_user.publisher_id` | `publishers` | banyak ke satu | `cascade` | Penugasan editor |
| `publisher_user.user_id` | `users` | banyak ke satu | `cascade` | Penugasan editor |
| `email_codes.user_id` | `users` | banyak ke satu | `cascade` | Kode 6 digit |
| `trusted_devices.user_id` | `users` | banyak ke satu | `cascade` | Hanya editor dan admin |
| `articles.user_id` | `users` | banyak ke satu | `restrict` | Akun yang punya konten dinonaktifkan, tidak dihapus |
| `articles.reviewed_by` | `users` | banyak ke satu, opsional | `set null` | Kosong selama belum direview |
| `articles.category_id` | `categories` | banyak ke satu, opsional | `restrict` | Draft boleh belum berkategori; kategori yang dipakai tidak bisa dihapus |
| `magazines.user_id` | `users` | banyak ke satu | `restrict` | |
| `magazines.reviewed_by` | `users` | banyak ke satu, opsional | `set null` | |
| `magazines.category_id` | `categories` | banyak ke satu, opsional | `restrict` | |
| `media_files.user_id` | `users` | banyak ke satu | `restrict` | |
| `media_files.article_id` | `articles` | banyak ke satu, opsional | `set null` | Kosong sampai berita disimpan |
| `review_logs.actor_id` | `users` | banyak ke satu | `restrict` | |
| `review_logs.reviewable_*` | `articles` atau `magazines` | polimorfik | tanpa FK | Lihat catatan di bawah |
| `members.period_id` | `academic_periods` | banyak ke satu, opsional | `restrict` | Kosong untuk guru dan founder |
| `members.unit_id` | `member_units` | banyak ke satu, opsional | `restrict` | Hanya OSIS (bidang) dan jurnalistik (divisi) |
| `audit_logs.user_id` | `users` | banyak ke satu, opsional | `set null` | |

## Indeks

| Tabel | Indeks |
|---|---|
| `users` | unik `email` |
| `publishers` | unik `slug` |
| `publisher_user` | unik `(publisher_id, user_id)` |
| `categories` | unik `slug` |
| `email_codes` | `(user_id, purpose)` |
| `trusted_devices` | unik `token_hash` |
| `articles` | unik `slug`; `(status, published_at)`; `(category_id)`; `(publisher_id, status, published_at)`; `FULLTEXT (title, excerpt)` |
| `magazines` | unik `slug`; `(status, published_at)`; `(publisher_id, status, published_at)` |
| `review_logs` | `(reviewable_type, reviewable_id)` |
| `member_units` | unik `(group, number)` |
| `members` | `(group, period_id, sort_order)` |
| `site_settings` | unik `key` |
| `audit_logs` | `(user_id)`; `(action)` |

## Catatan desain

- **`review_logs` polimorfik.** Satu tabel mencatat riwayat review berita dan majalah lewat `reviewable_type` dan `reviewable_id`. Karena itu tidak ada foreign key database ke `articles` atau `magazines`; relasi dijaga di Laravel (`morphTo`). Garis di diagram hanya menunjukkan hubungan logis. Penarikan dari `pending` ke `draft` oleh penulis juga dicatat di sini.
- **Draft boleh belum lengkap.** `articles.category_id`, `excerpt`, `body`, `featured_image` dan `magazines.category_id`, `cover_image`, `pdf_path` nullable di database. Kelengkapan baru diwajibkan saat status berubah ke `pending` atau `published` (validasi dua tingkat, PRD bagian 8).
- **`articles.body` bertipe `MEDIUMTEXT`.** `TEXT` biasa hanya muat 64 KB. Gambar di dalam isi tidak disimpan sebagai Base64, melainkan diunggah lewat `/dashboard/media/upload` dan dicatat di `media_files`. Command `media:prune-orphans` menghapus gambar yang tidak terikat ke berita setelah 24 jam.
- **Slug dikunci setelah terbit.** Hanya admin yang boleh mengubahnya, untuk keadaan darurat. Tidak ada tabel pengalihan slug.
- **PDF majalah di disk privat.** `pdf_path` menunjuk ke penyimpanan privat dan hanya dilayani lewat Controller + Policy dan `X-Accel-Redirect`. Flipbook memakai gambar WebP hasil konversi queue; `conversion_status` melacak prosesnya, dan `page_count` dihitung dengan `pdfinfo` (Poppler).
- **`members` satu tabel untuk empat kelompok.** `period_id` kosong untuk guru dan founder. `unit_id` dan nomor bidang/divisi diambil dari `member_units`, sehingga aturan 1–9 dan 1–3 dan nama bidangnya bisa diubah admin tanpa mengubah kode. `is_visible = false` menyembunyikan satu anggota seketika.
- **Penulis, penerbit, dan kategori adalah tiga hal berbeda.** Penulis = akun kontributor (`user_id`). Penerbit = Chitra Vidya, OSIS TJ STAR, atau Umum (`publishers`). Kategori = topik, bebas dari penerbit.
- **Umum adalah penerbit bawaan kontributor.** Kontributor memilih penerbit tujuan saat mengirim (`publisher_id`, bawaan Umum). Memilih Chitra Vidya atau OSIS berarti mengajukan, bukan mengklaim: label baru berlaku bila editor penerbit itu menyetujui. Penerbit dikunci setelah dikirim.
- **Tidak ada rebutan antar penerbit.** Editor ditugaskan per penerbit lewat `publisher_user`. Policy memastikan editor hanya melihat, memutuskan, dan menerbitkan konten penerbit yang ditugaskan. Editor atau admin bisa memindahkan kiriman ke penerbit lain; pemindahan tercatat di `review_logs`. Penerbit tanpa editor: kiriman masuk antrean admin.
- **`categories` dipakai bersama** oleh berita dan majalah, dibedakan kolom `type`, dan tidak terikat penerbit. Kategori yang sudah dipakai tidak dihapus (diarsipkan).
- **Verifikasi kode 6 digit.** `email_codes` menyimpan hash kode (berlaku 10 menit, hangus setelah 5 kali salah). `trusted_devices` hanya untuk editor dan admin: perangkat yang sudah dikonfirmasi dipercaya 30 hari. Tidak ada authenticator dan tidak ada SMS.
- **`site_settings` pasangan kunci dan nilai.** Kunci yang dipakai antara lain `site_name`, `school_name`, `osis_name`, `school_url`, `logo_chitravidya`, `logo_osis`, `logo_sekolah`, dan `registration_open` (admin bisa menutup pendaftaran sementara).
- **`audit_logs.properties`** menyimpan `{"old": ..., "new": ...}` untuk aksi sensitif seperti perubahan peran atau pengaturan situs.
- **Data pribadi.** Tidak ada kolom NIS, NIP, alamat, telepon, atau tanggal lahir.
