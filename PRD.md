PRD Chitra Vidya: Web Berita dan Majalah Sekolah
Versi 1.4 · 28 Oktober 2026 · Stack: Laravel 12 + MySQL + Tailwind
1. Ringkasan
Chitra Vidya adalah website berita dan majalah digital yang dikelola oleh ekstrakurikuler jurnalistik (Chitra Vidya) dan OSIS TJ STAR dari SMK Pariwisata Triatma Jaya Badung. Pengunjung membaca tanpa login. Siswa dan guru yang sudah login bisa mengirim berita atau majalah. Kiriman masuk status pending, lalu editor memeriksa dan memutuskan terbit atau tidak. Admin mengatur seluruh sistem.
Website punya dua sisi:
• Landing publik: beranda, berita, majalah (flipbook), tentang sekolah (guru, OSIS, jurnalistik, founder).
• Dashboard (dilindungi login): mengelola semua konten dan data. Tidak ada konten yang di-hardcode di HTML.
Tujuan
1. Sekolah punya satu tempat resmi untuk berita dan majalah.
2. Siswa dan guru bisa berkontribusi tanpa harus lewat editor secara manual.
3. Konten yang terbit sudah melalui pemeriksaan editor.
4. Dashboard cukup sederhana untuk dipakai pengurus jurnalistik tanpa pelatihan panjang.
5. Aman untuk lingkungan sekolah, termasuk data dan foto anak di bawah umur.
Bukan tujuan (versi 1)
• Kolom komentar publik. Moderasi komentar butuh tenaga ekstra dan berisiko di lingkungan sekolah.
• Aplikasi mobile native. Situs responsif sudah cukup.
• Toko, iklan, atau pembayaran.
• Login pengunjung umum. Hanya siswa, guru, editor, admin yang punya akun.
2. Keputusan teknis
Satu stack dipilih agar tidak bercabang: Laravel 12 + Blade + Vite + Tailwind CSS. Alasannya: auth, validasi server-side, policy, queue, dan upload file sudah matang bawaan Laravel, dan hosting VPS PHP murah serta umum dipegang sekolah. Next.js tidak dipakai.
Bagian
Pilihan
Backend
Laravel 12, PHP 8.3
Tampilan
Blade + Tailwind CSS + Alpine.js (interaksi kecil: modal, dropdown)
Database
MySQL 8 (Docker Compose untuk lokal)
Auth
Laravel Breeze (login, daftar, reset password) + verifikasi email dengan kode 6 digit (tabel email_codes). Tanpa aplikasi authenticator dan tanpa SMS
Anti-bot
Cloudflare Turnstile (gratis, tanpa teka-teki gambar) di form daftar dan login; kunci disimpan di .env
Role dan izin
Enum PHP UserRole pada kolom users.role + Laravel Policy. Tanpa spatie/laravel-permission: hanya tiga peran tetap, paket itu menambah tabel yang tidak perlu
Editor teks berita
Tiptap (lewat Alpine.js), output disanitasi HTMLPurifier
Gambar
Intervention Image: resize, konversi WebP, buang metadata EXIF
Flipbook
Server mengonversi tiap halaman PDF menjadi gambar WebP lewat queue (pdftoppm dari Poppler). StPageFlip memuat gambar per halaman. PDF.js tidak dipakai, supaya pengunjung tidak mengunduh PDF 50 MB dan tidak mengeksekusi PDF di browser
Paket OS di Dockerfile
poppler-utils (pdfinfo untuk menghitung halaman, pdftoppm untuk konversi), libwebp, dan Imagick atau GD dengan dukungan WebP
Antrean
Laravel Queue (driver database) untuk konversi PDF, pemrosesan gambar, dan email (termasuk kode 6 digit)
Penyimpanan PDF
Disk privat, dilayani lewat Controller + Policy dan X-Accel-Redirect Nginx
Deploy
VPS (Nginx + PHP-FPM + MySQL) dengan HTTPS. Vercel tidak cocok untuk Laravel
3. Peran dan hak akses
Tiga peran akun ditambah pengunjung tanpa login. Siswa dan guru berbagi satu peran Kontributor; perbedaannya hanya atribut profil (tipe_akun: siswa atau guru).
Aksi
Pengunjung
Kontributor
Editor
Admin
Baca berita dan majalah terbit
✅
✅
✅
✅
Lihat halaman Tentang
✅
✅
✅
✅
Kirim berita atau majalah
❌
✅ (masuk pending)
✅
✅
Edit atau hapus kiriman sendiri yang belum terbit
❌
✅
✅
✅
Lihat status kiriman sendiri dan catatan editor
❌
✅
✅
✅
Terbitkan langsung tanpa review
❌
❌
✅
✅
Setujui, tolak, minta revisi kiriman orang lain (editor: hanya penerbit yang ditugaskan)
❌
❌
✅
✅
Edit atau hapus konten siapa pun (editor: hanya penerbitnya)
❌
❌
✅
✅
Kelola kategori
❌
❌
✅
✅
Kelola data Tentang (guru, OSIS, jurnalistik, founder)
❌
❌
❌
✅
Kelola akun dan role pengguna
❌
❌
❌
✅
Pengaturan situs, audit log
❌
❌
❌
✅
Aturan tambahan:
• Kontributor tidak boleh melihat kiriman kontributor lain yang masih pending. Kontributor memilih penerbit tujuan saat mengirim (bawaan Umum); editor penerbit itu yang memutuskan (lihat Penerbit dan kategori di bawah).
• Konten terbit milik kontributor yang sudah published tidak bisa diubah kontributor. Perubahan harus lewat editor, supaya isi terbit tidak diam-diam berubah.
• Editor dan admin menerbitkan tulisan mereka sendiri langsung, tanpa review. Aturan ini sengaja sederhana karena tim kecil; sekolah bisa memperketatnya menjadi persetujuan oleh editor lain.
• Admin tidak boleh menurunkan atau menghapus dirinya sendiri sebagai admin terakhir.
Penerbit dan kategori
Tiga hal yang mudah tercampur dipisahkan sejak awal:
Konsep
Artinya
Siapa yang menentukan
Penulis
Siswa atau guru yang menulis atau mengunggah (Kontributor)
Akun yang sedang login
Penerbit
Lembaga yang menerbitkan: Chitra Vidya (Ekstrakurikuler Jurnalistik), OSIS TJ STAR, atau Umum
Kontributor memilih saat mengirim; bawaannya Umum
Kategori
Topik atau rubrik tulisan
Kontributor memilih satu; tidak terikat penerbit
Ada tiga penerbit tetap:
• Chitra Vidya: terbitan Ekstrakurikuler Jurnalistik.
• OSIS TJ STAR: terbitan OSIS.
• Umum: tulisan siswa dan guru di luar kedua media itu. Ini pilihan bawaan untuk Kontributor.
Aturan, supaya penerbit tidak saling berebut:
• Kontributor memilih penerbit tujuan saat mengirim ("Diajukan ke"), dengan Umum sudah terpilih. Memilih Chitra Vidya atau OSIS berarti mengajukan, bukan mengklaim: label penerbit itu baru berlaku bila editornya menyetujui. Form menjelaskan singkat: Umum untuk tulisan siswa atau guru biasa; pilih Chitra Vidya atau OSIS bila tulisan itu memang untuk media tersebut.
• Editor ditugaskan per penerbit oleh admin, satu atau lebih. Hanya editor penerbit tujuan yang melihat antreannya serta menyetujui, menolak, meminta revisi, dan menerbitkan. Satu kiriman hanya punya satu penerbit pada satu waktu, jadi tidak ada rebutan.
• Editor boleh memindahkan kiriman ke penerbit lain (mis. dari OSIS ke Umum) dengan catatan. Kiriman lalu masuk antrean penerbit baru sebagai pending. Setiap pemindahan tercatat di log. Admin bisa memindahkan ke mana saja.
• Penerbit dikunci setelah dikirim. Kontributor yang ingin mengubahnya menarik kiriman ke draft dulu.
• Editor yang menulis sendiri memakai penerbit yang ditugaskan kepadanya sebagai bawaan dan hanya bisa menerbitkan atas nama penerbit itu. Admin bisa atas nama semua.
• Bila sebuah penerbit belum punya editor, kiriman muncul di antrean admin dan admin diberi tahu.
• Kategori bebas dari penerbit. Satu daftar kategori untuk berita dan satu untuk majalah, dikelola editor dan admin. Kategori yang sudah dipakai tidak dihapus (diarsipkan).
Contoh kategori awal (seeder; sekolah yang menentukan daftar sebenarnya): berita: Berita Sekolah, Prestasi, Kegiatan, Opini dan Edukasi, Pengumuman. Majalah: Edisi Reguler, Edisi Khusus.
Di halaman publik:
• Setiap berita dan majalah menampilkan "Ditulis oleh" (nama penulis) dan "Diterbitkan oleh" (nama penerbit; Chitra Vidya dan OSIS dengan logonya, Umum sebagai teks saja).
• Beranda memuat terbitan terbaru dari semua penerbit dengan label penerbitnya. Setiap penerbit punya halaman sendiri, /penerbit/{slug}, berisi deskripsi singkat, kategori, dan daftar terbitannya.
• Halaman berita dan majalah punya filter penerbit (Semua, Chitra Vidya, OSIS TJ STAR, Umum) dan filter kategori.
4. Alur status konten
Berlaku sama untuk berita dan majalah.
Draft → Pending → Published
                ↘ Revisi diminta → (kontributor edit) → Pending
                ↘ Ditolak
Published → Arsip (disembunyikan, tidak dihapus)
• Draft: hanya penulis yang melihat.
• Pending: menunggu editor. Penulis tidak bisa mengedit saat pending kecuali menarik kembali ke draft.
• Revisi diminta: editor wajib menulis catatan. Penulis melihat catatan di dashboard.
• Ditolak: editor wajib menulis alasan. Kiriman tetap tersimpan, tidak tampil publik.
• Published: tampil publik pada published_at. Editor bisa menjadwalkan tanggal terbit.
• Setiap perubahan status dicatat: siapa, kapan, catatan. Penarikan dari pending kembali ke draft oleh penulis dan pemindahan kiriman ke penerbit lain oleh editor atau admin juga dicatat.
• Penulis mendapat email dan notifikasi dashboard saat status berubah. Editor mendapat notifikasi saat ada kiriman baru.
5. Fitur sisi publik
5.1 Beranda
• Berita utama (disematkan editor), berita terbaru, berita per kategori.
• Majalah terbaru dengan sampul.
• Pencarian.
• Semua data dari database. Bagian atas beranda menampilkan tiga logo: Chitra Vidya, OSIS, dan sekolah (bagian 25).
5.2 Berita
• Daftar dengan paginasi, filter penerbit (Chitra Vidya, OSIS TJ STAR, atau Umum) dan kategori, pencarian judul dan isi.
• Halaman detail: judul, gambar utama, "Ditulis oleh" (penulis), "Diterbitkan oleh" (logo dan nama penerbit), tanggal terbit, kategori, isi, berita terkait, tombol bagikan (salin tautan, WhatsApp).
• URL berbasis slug: /berita/{slug}. Slug dikunci setelah terbit; hanya admin yang boleh mengubahnya, dan hanya untuk keadaan darurat. Dengan begitu tautan yang sudah dibagikan tidak rusak.
• Jumlah dibaca dihitung sekali per sesi, bukan tiap refresh.
5.3 Majalah
• Daftar majalah dengan sampul, edisi, kategori, penerbit, tanggal terbit.
• Halaman detail berisi pembaca flipbook: balik halaman, zoom, layar penuh, nomor halaman, navigasi keyboard.
• Flipbook memuat gambar WebP per halaman (hasil konversi server, sekitar 100–150 KB per halaman) secara lazy. Pengunjung hanya mengunduh halaman yang dibuka, bukan seluruh PDF, sehingga majalah 50+ halaman tetap ringan di HP murah.
• Tombol unduh PDF bisa dimatikan per majalah. PDF asli hanya dilayani lewat tombol ini.
• Di layar sempit, tampil satu halaman, bukan dua.
5.4 Tentang
Bagian: Sekolah, Guru, OSIS, Ekstrakurikuler Jurnalistik, Founder Jurnalistik.
Setiap orang tampil sebagai kartu (foto, nama panggilan, jabatan singkat). Kartu bisa diklik dan membuka modal detail. Modal bisa ditutup dengan tombol Esc, klik luar, dan tombol tutup, serta terbaca screen reader.
Kelompok
Kartu menampilkan
Modal detail
Guru
Foto, nama panggilan, mapel
Nama panggilan, nama lengkap + gelar, guru mapel apa atau jabatan (mis. Wakil Kepala Sekolah)
OSIS
Foto, nama panggilan, jabatan
Nama panggilan, nama lengkap, bidang (1–9), jabatan
Jurnalistik
Foto, nama panggilan, jabatan
Nama panggilan, nama lengkap, divisi (1–3), jabatan
Founder (6 orang)
Foto, nama panggilan
Nama panggilan, nama lengkap, peran sebagai founder, angkatan
Kebutuhan fleksibilitas:
• Jumlah anggota tidak dibatasi. Daftar guru yang panjang memakai paginasi atau tombol "muat lebih banyak", pencarian nama, dan filter mapel.
• Gambar dimuat lazy dan memakai ukuran thumbnail, bukan foto asli.
• Urutan tampil bisa diatur admin (drag atau kolom urutan).
• OSIS dan jurnalistik berganti pengurus tiap periode. Data disimpan per periode kepengurusan (mis. 2026/2027). Halaman publik default menampilkan periode aktif, dengan pilihan melihat periode lama.
• Nama bidang OSIS (1–9) dan divisi jurnalistik (1–3) bisa diberi nama dan diubah admin (mis. "Bidang 1: Ketakwaan"), tidak hardcode.
• Foto tidak wajib. Tanpa foto, tampil avatar inisial.
6. Fitur dashboard
Prinsip: sederhana. Menu samping dikelompokkan dalam grup (Konten, Tinjauan, Situs), maksimal 5 item per grup, bahasa Indonesia, tombol aksi utama selalu satu per halaman, tabel punya pencarian dan filter status.
Menu per peran
• Kontributor: Ringkasan, Kiriman Saya, Tulis Berita, Unggah Majalah, Profil.
• Editor: semua milik kontributor + Antrean Review, Semua Berita, Semua Majalah, Kategori.
• Admin: semua milik editor + Tentang (Guru, OSIS, Jurnalistik, Founder, Periode, Bidang/Divisi), Pengguna, Penerbit (penugasan editor), Pengaturan Situs, Audit Log.
Halaman penting
• Ringkasan: angka (pending menunggu, terbit bulan ini, total dibaca), daftar kiriman terbaru.
• Antrean Review: daftar pending tertua dulu. Editor hanya melihat antrean penerbit yang ditugaskan; admin melihat semuanya dan bisa memindahkan kiriman. Buka satu item, lihat pratinjau persis seperti tampilan publik, lalu tombol Setujui / Minta Revisi / Tolak / Pindahkan penerbit. Catatan wajib untuk revisi, tolak, dan pemindahan.
• Form berita: judul, slug otomatis (bisa diedit sampai terbit), kategori, penerbit tujuan (Umum, Chitra Vidya, atau OSIS TJ STAR; bawaan Umum), gambar utama + teks alt, ringkasan, isi (editor teks), status. Simpan draft otomatis tiap 30 detik, dengan validasi longgar: draft hanya butuh judul.
• Form majalah: judul, edisi, kategori, penerbit tujuan (bawaan Umum), deskripsi, sampul, file PDF. Setelah unggah, server mengonversi halaman di latar belakang; pratinjau flipbook tampil setelah konversi selesai dan sebelum kiriman dikirim.
• Kelola Tentang: tabel per kelompok + tombol tambah. Form menyesuaikan kelompok (bidang hanya muncul untuk OSIS, dst.). Impor CSV (opsional fase 2) untuk memasukkan ratusan guru sekaligus. Tombol "Salin anggota dari periode sebelumnya" untuk OSIS dan jurnalistik saat pergantian tahun ajaran, supaya admin tidak mengetik ulang.
• Pengguna: daftar, ubah role, nonaktifkan akun, reset password. Akun nonaktif tidak bisa login tetapi kontennya tetap ada.
7. Model data
Semua tabel memakai id, created_at, updated_at. Hapus konten memakai soft delete.
Tabel
Kolom utama
users
name, email (unik), password (hash), role (enum UserRole), tipe_akun (siswa/guru), kelas_atau_mapel, email_verified_at, is_active, last_login_at
publishers
name, slug (unik), description, logo (nullable), sort_order, is_active. Tiga baris awal: Chitra Vidya (Ekstrakurikuler Jurnalistik), OSIS TJ STAR, dan Umum (bawaan untuk kontributor)
publisher_user
publisher_id, user_id (unik berpasangan). Penugasan editor ke penerbit
categories
name, slug (unik), type (berita/majalah), sort_order. Tidak terikat penerbit
articles
user_id, category_id, publisher_id (dipilih penulis, bawaan Umum, dikunci setelah dikirim), title, slug (unik, dikunci setelah terbit), excerpt, body (MEDIUMTEXT, HTML bersih), featured_image, featured_alt, status, is_pinned, published_at, reviewed_by, reviewed_at, view_count, originality_confirmed_at, featured_credit, sources, correction_note
magazines
user_id, category_id, publisher_id, title, slug, edition, description, cover_image, pdf_path (disk privat), pdf_size, page_count, conversion_status (queued/processing/done/failed), allow_download, credit, originality_confirmed_at, correction_note, status, published_at, reviewed_by, reviewed_at
media_files
user_id, article_id (kosong sampai berita disimpan), path, created_at. Mencatat gambar yang diunggah lewat editor teks
review_logs
reviewable_type, reviewable_id, actor_id, from_status, to_status, note. Termasuk penarikan pending ke draft oleh penulis dan pemindahan penerbit oleh editor atau admin
academic_periods
name (mis. 2026/2027), is_active
member_units
group (osis/jurnalistik), number, name
members
group (guru/osis/jurnalistik/founder), period_id (null untuk guru dan founder), nickname, full_name, photo, subject_or_position, unit_id (null jika tidak berlaku), role_title, founder_batch, sort_order, is_visible
site_settings
key, value (nama sekolah, logo, tentang, kontak, media sosial, registration_open, path tiga logo: chitravidya, osis, sekolah)
audit_logs
user_id, action, target_type, target_id, properties (JSON, nilai lama dan baru untuk aksi sensitif seperti ubah role), ip, user_agent
Indeks: articles(status, published_at), articles(category_id), magazines(status, published_at), members(group, period_id, sort_order). Pencarian awal memakai FULLTEXT MySQL pada judul dan ringkasan.
Nomor bidang dan divisi diambil dari member_units, jadi aturan 1–9 dan 1–3 divalidasi dari data tersebut, bukan angka tetap di kode.
Di articles, kolom category_id, excerpt, body, dan featured_image bersifat nullable di level database; di magazines, category_id, cover_image, dan pdf_path. Draft boleh belum lengkap. Kelengkapan baru diwajibkan saat status berubah ke pending atau published (bagian 8).
Dua tabel tambahan mendukung verifikasi kode 6 digit:
Tabel
Kolom utama
email_codes
user_id, purpose (register/login), code_hash, expires_at, attempts, consumed_at, created_at
trusted_devices
user_id, token_hash, user_agent, last_used_at, expires_at. Hanya untuk Editor dan Admin
Kode tidak pernah disimpan polos. Baris kedaluwarsa dibersihkan oleh command terjadwal.
8. Validasi (server-side, pesan Indonesia)
Semua form memakai Form Request. Pesan error menyebut kolom dan cara memperbaikinya. Contoh: "Judul wajib diisi", "Berkas harus berformat PDF dan maksimal 50 MB".
Validasi punya dua tingkat. Simpan draft (termasuk autosave tiap 30 detik) hanya mewajibkan judul minimal 3 karakter; kolom lain boleh kosong. Kirim ke editor atau terbitkan memakai aturan ketat di tabel berikut. Dengan begitu autosave tidak ditolak terus-menerus sebelum tulisan lengkap. Penerbit tujuan bernilai Umum secara bawaan dan harus salah satu penerbit yang aktif.
Input
Aturan
Email
wajib, format valid, unik
Password
minimal 10 karakter, tidak ada di daftar password bocor (Password::min(10)->uncompromised()), konfirmasi cocok
Judul berita
wajib, 10–150 karakter
Slug
unik, huruf kecil, angka, tanda hubung
Isi berita
wajib, minimal 200 karakter teks, di-sanitize sebelum disimpan
Gambar
JPG/PNG/WebP, maksimal 3 MB, dimensi minimal 800×450, diperiksa MIME asli (bukan hanya ekstensi)
PDF majalah
MIME application/pdf + cek magic bytes %PDF-, maksimal 50 MB, maksimal 120 halaman (dihitung dengan pdfinfo dari Poppler, bukan library PHP)
Foto anggota
gambar, maksimal 2 MB, dipotong ke rasio 4:5
Bidang OSIS
harus ada di member_units kelompok OSIS
Divisi jurnalistik
harus ada di member_units kelompok jurnalistik
Founder
maksimal 6 data aktif (peringatan, bisa diubah admin di pengaturan)
Validasi klien (atribut HTML, pesan langsung) hanya pelengkap. Validasi server yang menentukan.
9. Keamanan
Situs ini memuat nama dan foto siswa di bawah umur, jadi keamanan bukan tambahan.
Autentikasi dan sesi
• Password di-hash (bcrypt/argon2 bawaan Laravel). Tidak ada password di log atau .env.example.
• Pendaftaran terbuka untuk siswa dan guru tanpa kode undangan. Isi nama, email, password, tipe akun (siswa/guru), kelas atau mapel. Akun baru otomatis berrole Kontributor; peran Editor dan Admin hanya diberikan admin.
• Verifikasi email dengan kode 6 digit. Setelah daftar, sistem mengirim kode ke email dan pengguna memasukkannya di halaman yang sama (tanpa harus mencari tautan). Kode berlaku 10 menit, disimpan sebagai hash, hangus setelah 5 kali salah, bisa dikirim ulang tiap 60 detik dengan batas 5 kali per jam. Akun yang belum terverifikasi bisa membaca tetapi tidak bisa mengirim konten.
• Tanpa SMS. Nomor telepon tidak dikumpulkan: SMS berbayar, dan nomor siswa di bawah umur adalah data pribadi tambahan yang sengaja dihindari (lihat Data pribadi di bawah).
• Pengganti kode undangan, perlindungan dari bot dan spam: Cloudflare Turnstile di form daftar dan login; rate limit; kuota maksimal 3 berita dan 1 majalah berstatus pending per kontributor; akun belum terverifikasi tidak bisa mengunggah. Admin bisa menutup pendaftaran sementara lewat pengaturan registration_open bila ada serangan, serta menonaktifkan akun dan menghapus kiriman bermasalah.
• Login. Kontributor masuk dengan email dan password saja. Editor dan Admin: setelah password benar, sistem meminta kode 6 digit dari email hanya saat masuk dari perangkat baru; perangkat yang sudah dikonfirmasi dipercaya 30 hari lewat cookie acak (disimpan sebagai hash di trusted_devices). Aturan kodenya sama dengan di atas. Tidak ada aplikasi authenticator.
• Kode lewat email hanya sekuat email penerimanya. Akun Editor dan Admin sebaiknya memakai email yang dijaga baik (mis. email sekolah) dengan password kuat dan unik.
• Rate limit login: 5 percobaan per menit per email + IP, lalu jeda. Rate limit juga untuk daftar, reset password, kirim kode, dan unggah.
• Cookie sesi: HttpOnly, Secure, SameSite=Lax. Sesi diregenerasi saat login.
• Admin pertama dibuat lewat seeder dengan kredensial dari variabel env, bukan hardcode, dan wajib ganti password saat login pertama.
Otorisasi
• Semua rute dashboard dilindungi middleware auth, verified, active, dan pengecekan role.
• Setiap aksi (lihat, ubah, hapus, setujui) lewat Laravel Policy. Cek di server, bukan hanya menyembunyikan tombol.
• Uji eksplisit: kontributor tidak bisa membuka URL edit milik orang lain (harus 403, bukan 404 yang bocor informasi, bukan 200).
Input dan output
• CSRF aktif di semua form. Eloquent / query binding, tanpa SQL mentah dari input.
• Isi berita disanitasi dengan allowlist tag (p, h2–h4, ul, ol, li, strong, em, a, blockquote, img, figure). Script, iframe, atribut on*, dan javascript: dibuang. Tautan luar diberi rel="noopener noreferrer nofollow".
• Output Blade memakai escape default. {!! !!} hanya untuk isi yang sudah disanitasi.
• Header keamanan: Content-Security-Policy, X-Content-Type-Options: nosniff, X-Frame-Options, Referrer-Policy, HSTS.
Unggahan
• Nama file diganti acak (UUID). Nama asli pengguna tidak dipakai di path.
• Foto diproses ulang (resize + WebP) sehingga payload tersembunyi dan EXIF (termasuk lokasi GPS) hilang.
• PDF: validasi MIME dan magic bytes, lalu disimpan di disk privat (storage/app/private/magazines/), bukan di disk publik. File asli hanya dilayani lewat rute /majalah/{slug}/file yang melewati MagazinePolicy (majalah terbit dan unduhan diizinkan, atau pengakses adalah penulis, editor, atau admin), dikirim dengan X-Accel-Redirect Nginx agar tidak membebani PHP-FPM, dengan Content-Type: application/pdf dan X-Content-Type-Options: nosniff.
• Konversi PDF ke gambar WebP berjalan di queue (pdftoppm). Halaman hasil konversi untuk kiriman pending disimpan privat dan dilayani lewat rute berpolicy; saat terbit disalin ke disk publik, saat diarsipkan atau ditarik dihapus dari disk publik. Browser pengunjung tidak pernah mengeksekusi PDF.
• Pindai antivirus (ClamAV) direkomendasikan, dijalankan sebelum konversi. Jika tidak ada, PDF kontributor tetap tidak publik sampai editor membukanya.
• Gambar di dalam isi berita diunggah lewat endpoint /dashboard/media/upload (diproses sama seperti foto lain) dan dicatat di media_files. Editor teks tidak boleh menyimpan gambar Base64 di dalam isi. Command terjadwal media:prune-orphans menghapus gambar yang tidak terikat ke berita setelah 24 jam.
• PDF dari kontributor tidak pernah tampil publik sebelum disetujui.
Data pribadi
• Halaman Tentang hanya menampilkan nama, foto, jabatan. Tidak ada nomor telepon, alamat, NIS/NIP, atau tanggal lahir.
• Admin menyimpan persetujuan foto (siswa di bawah 18 tahun: persetujuan orang tua/wali atau sekolah) di luar sistem. Admin bisa menyembunyikan satu anggota (is_visible = false) seketika.
• Selaraskan dengan UU Pelindungan Data Pribadi (UU PDP): sediakan halaman Kebijakan Privasi dan cara minta penghapusan data.
Operasional
• .env tidak masuk Git. .env.example berisi nama variabel dengan nilai kosong atau contoh aman.
• APP_DEBUG=false di produksi.
• Backup database harian + file unggahan, simpan di lokasi lain, uji restore sedikitnya sekali.
• Audit log untuk login, perubahan role, persetujuan, penghapusan.
• composer audit dan npm audit dijalankan sebelum rilis. Dependensi dikunci dengan lockfile.
• Firewall VPS: hanya port 80, 443, dan SSH (kunci SSH, tanpa login root, tanpa password).
10. SEO, performa, aksesibilitas
• Judul halaman, meta description, Open Graph, dan Twitter card per berita dan majalah (agar pratinjau WhatsApp rapi).
• sitemap.xml otomatis, robots.txt, URL kanonik, data terstruktur NewsArticle.
• Gambar: ukuran responsif (srcset), lazy loading, lebar dan tinggi ditentukan agar tidak terjadi lompatan tata letak.
• Cache halaman publik dan query berat. Target Lighthouse mobile: Performance ≥ 85, Accessibility ≥ 95, SEO ≥ 95.
• Aksesibilitas: kontras warna WCAG AA, fokus keyboard terlihat, teks alt untuk gambar utama, label form jelas, modal tidak menjebak fokus, mendukung prefers-reduced-motion (animasi flipbook dimatikan jika diminta).
• Banyak pengguna membuka dari HP dengan sinyal terbatas. Uji di lebar 360 px.
11. Arah desain
Agar hasilnya tidak terlihat seperti template generik:
• Gaya editorial seperti media berita sungguhan: hierarki tipografi jelas, kolom berita utama besar, kolom samping untuk berita terbaru.
• Pasangan huruf: satu serif untuk judul berita (mis. Source Serif 4 atau Fraunces) dan satu sans untuk teks antarmuka (mis. Inter atau Plus Jakarta Sans). Dimuat lokal (self-host) agar cepat dan tanpa pelacakan pihak ketiga.
• Palet dikunci: ungu, putih, hitam, dengan ungu diturunkan dari logo Chitra Vidya. Hindari gradien dan kartu kaca (glassmorphism) bawaan.
• Tanpa foto stok palsu. Jika data kosong, tampilkan empty state yang jelas, bukan konten tiruan.
• Dashboard: putih, padat, tabel rapi, status memakai lencana berwarna sekaligus teks (tidak hanya warna).
• Mode gelap: opsional, fase 2.
• Teks antarmuka dalam bahasa Indonesia yang langsung ke inti. Tanpa slogan kosong.
12. Struktur repo dan dokumen
Repo GitHub di organisasi sekolah/ekskul. Isi minimum:
• README.md: deskripsi, daftar fitur, stack, cara menjalankan lokal (docker compose up, composer install, npm install, php artisan migrate --seed), akun demo (hanya di lokal), cara deploy, tautan situs hidup, screenshot landing dan dashboard.
• .env.example tanpa kredensial asli.
• docker-compose.yml: PHP-FPM, Nginx, MySQL, (opsional) Mailpit untuk uji email.
• database/seeders: admin awal, tiga penerbit, kategori, periode aktif, contoh data bertanda jelas sebagai contoh untuk demo lokal.
• docs/: PRD ini, panduan admin singkat (1–2 halaman, bergambar), panduan editor.
• .github/workflows: CI yang menjalankan tes dan composer audit.
• Branch main dilindungi; perubahan lewat pull request.
13. Deploy
• VPS (disarankan Ubuntu LTS) dengan Nginx + PHP-FPM + MySQL, HTTPS lewat Let's Encrypt, domain sekolah.
• Database produksi terpisah dari lokal, pengguna MySQL khusus aplikasi dengan hak minimum.
• php artisan config:cache route:cache view:cache pada rilis. Queue worker dijalankan lewat Supervisor atau systemd.
• Email transaksional lewat SMTP yang andal (bukan mail() bawaan server).
• Tautan hidup dicantumkan di README.
14. Kriteria penerimaan
Proyek dianggap selesai bila semua poin ini lulus.
Fungsi
[ ] Pengunjung tanpa login bisa membaca berita dan membuka flipbook majalah.
[ ] Pengunjung yang mengakses dashboard dialihkan ke halaman login.
[ ] Kontributor terverifikasi bisa mengirim berita dan majalah; statusnya pending dan tidak tampil publik.
[ ] Editor bisa menyetujui, meminta revisi, dan menolak dengan catatan; penulis menerima notifikasi.
[ ] Admin bisa mengubah semua data, termasuk role pengguna.
[ ] Landing page mengambil semua data dari database: menambah, mengubah, menghapus di dashboard langsung mengubah tampilan publik.
[ ] Halaman Tentang menampilkan kartu guru, OSIS, jurnalistik, 6 founder; klik kartu membuka modal data sesuai tabel di bagian 5.4.
[ ] Admin bisa menambah 100+ guru tanpa mengubah kode, dan halaman publik tetap cepat.
[ ] Kategori berfungsi untuk berita dan majalah.
[ ] Majalah 50 MB tampil di flipbook tanpa pengunjung mengunduh PDF aslinya.
[ ] Autosave draft berhasil walau baru judul yang terisi.
[ ] Setiap berita dan majalah menampilkan penerbitnya (logo dan nama) dan penulisnya, dan daftar bisa difilter menurut penerbit. Penerbit bawaan kontributor adalah Umum, dan editor hanya bisa meninjau kiriman penerbit yang ditugaskan kepadanya.
Keamanan
[ ] Password tersimpan sebagai hash.
[ ] Tes otomatis: kontributor tidak bisa mengakses/ubah data milik orang lain; kontributor tidak bisa menyetujui; editor tidak bisa membuka menu admin.
[ ] Unggahan berkas palsu (file .php diganti nama .pdf) ditolak.
[ ] Isi berita dengan <script> tidak dieksekusi di halaman publik.
[ ] Percobaan login berulang kena rate limit.
[ ] APP_DEBUG=false; tidak ada rahasia di Git (periksa riwayat commit).
[ ] URL langsung ke PDF atau halaman majalah yang masih pending ditolak untuk pengunjung dan kontributor lain.
[ ] Akun yang belum memasukkan kode 6 digit tidak bisa mengirim konten; kode kedaluwarsa, salah 5 kali, atau dikirim ulang berlebihan ditolak; kontributor tidak bisa punya lebih dari 3 berita dan 1 majalah pending.
Kualitas
[ ] Semua form menampilkan pesan error yang jelas dari validasi server.
[ ] Lighthouse sesuai target di bagian 10.
[ ] README, .env.example, dan screenshot ada di repo.
[ ] Situs hidup dengan HTTPS dan database produksi.
15. Fase pengerjaan
1. Fondasi: setup Laravel, Docker (termasuk poppler-utils dan WebP), auth + verifikasi email kode 6 digit + kode perangkat baru untuk editor/admin, Turnstile, enum role, policy, seeder admin dan penerbit, kuota pending, helper AuditLogger, layout dashboard.
2. Berita: CRUD, kategori, pilihan penerbit tujuan, Tiptap + sanitasi, endpoint unggah media + media:prune-orphans, validasi draft longgar, alur status, antrean review per penerbit, halaman publik.
3. Majalah: unggah PDF ke disk privat, validasi, konversi queue ke gambar WebP, flipbook dari gambar, alur status, halaman publik.
4. Tentang: periode, bidang/divisi, anggota (empat kelompok), salin anggota dari periode lalu, kartu + modal publik.
5. Penguatan: notifikasi email, SEO, performa, aksesibilitas, header keamanan.
6. Rilis: tes, deploy VPS, backup, README + screenshot, panduan admin.
Fase 2 (setelah rilis): impor CSV guru, mode gelap, statistik pembaca, buletin email.
16. Pertanyaan terbuka
Hal ini perlu diputuskan sekolah sebelum rilis. Asumsi bawaan tertulis di sampingnya.
1. Email pengirim kode 6 digit. Asumsi: sekolah menyediakan akun SMTP yang andal. Kode yang masuk ke folder spam membuat pendaftaran gagal, jadi pengirimnya perlu dipantau.
2. Pendaftaran dibatasi lebih jauh? Asumsi: tidak, siapa pun dengan email aktif bisa daftar; spam ditahan Turnstile, kuota, dan tombol tutup pendaftaran. Lebih ketat: hanya email sekolah, atau admin menyetujui tiap akun baru.
3. Hosting? Asumsi: VPS milik sekolah/ekskul. Perlu ada yang bertanggung jawab atas pembaruan server dan backup.
4. Persetujuan foto siswa dikelola oleh siapa dan bagaimana.
5. Ukuran PDF dan disk. Batas 50 MB bisa terlalu kecil untuk majalah penuh gambar. Tiap majalah juga menyimpan PDF asli plus gambar hasil konversi (perkiraan sampai 120 halaman × 150 KB ≈ 18 MB), jadi sediakan disk yang cukup.
6. Bahasa: hanya Indonesia, atau perlu Inggris juga.
7. Siapa pemegang akun admin dan siapa penggantinya saat angkatan lulus. Siapkan serah terima, supaya akses tidak hilang bersama anggota yang lulus.
8. Editor menerbitkan tulisan sendiri: langsung (asumsi saat ini) atau wajib disetujui editor lain.
9. Siapa editor tiap penerbit? Asumsi: admin menugaskan satu atau dua orang pengurus Jurnalistik untuk Chitra Vidya dan satu atau dua orang pengurus atau pembina OSIS untuk OSIS TJ STAR. Editor Chitra Vidya juga ditugaskan ke penerbit Umum, tempat kiriman siswa dan guru biasanya masuk.
17. Prompt untuk AI coding assistant
Salin blok ini ke AI (Claude Code, Cursor, dst.) bersama PRD di atas. Kerjakan per fase, bukan sekaligus.
Kamu developer Laravel senior. Bangun website berita dan majalah sekolah
"Chitra Vidya", media ekstrakurikuler jurnalistik dan OSIS TJ STAR dari SMK Pariwisata Triatma Jaya Badung, sesuai PRD terlampir. Stack tetap: Laravel 12, Blade, Vite,
Tailwind, Alpine.js, MySQL 8, Docker Compose. Jangan ganti stack.

LANGKAH 0 (wajib, sebelum menulis kode apa pun):
Baca seluruh PRD (bagian 1-25). Tulis docs/UNDERSTANDING.md: ringkasan
sistem dengan kata-katamu sendiri (maks. 1 halaman), hak tiap peran, alur
status, model data, 10 risiko terbesar, asumsi, dan pertanyaan. Jawab 10
pertanyaan uji di bagian 23. Lalu BERHENTI dan tunggu konfirmasi saya.
Jangan mulai Fase 1 sebelum saya bilang jawabanmu benar.

Keputusan teknis yang sudah dikunci (jangan diubah atau diperdebatkan):
- Role: enum PHP UserRole di kolom users.role + Laravel Policy. Jangan
  pakai spatie/laravel-permission.
- Auth: Laravel Breeze + verifikasi email kode 6 digit (tabel email_codes). Tanpa authenticator/TOTP dan tanpa SMS. Editor/admin: kode dari email di perangkat baru (trusted_devices, 30 hari). Turnstile di daftar dan login.
- Editor teks: Tiptap lewat Alpine.js. Sanitasi dengan HTMLPurifier.
- Flipbook: PDF dikonversi di server ke gambar WebP lewat queue (pdftoppm),
  StPageFlip memuat gambar. Jangan pakai PDF.js.
- PDF disimpan di disk privat, dilayani lewat Controller + Policy dan
  X-Accel-Redirect.
- Slug dikunci setelah terbit. Tidak ada tabel redirect.
- Editor dan admin menerbitkan tulisan sendiri langsung.
- Pendaftaran terbuka tanpa kode undangan (admin bisa menutupnya lewat registration_open). Kuota pending per
  kontributor: 3 berita, 1 majalah.
- articles.body bertipe MEDIUMTEXT. Gambar di isi berita lewat
  /dashboard/media/upload, bukan Base64.
- Validasi dua tingkat: draft hanya butuh judul; kirim/terbit ketat.
- Audit log: bangun helper AuditLogger di fase 1 dan pakai di semua fase.
- Penerbit adalah tabel publishers (Chitra Vidya, OSIS TJ STAR, Umum); kontributor memilih penerbit tujuan, bawaan Umum; kategori bebas dari penerbit; editor ditugaskan per penerbit lewat publisher_user dan hanya meninjau kiriman penerbitnya (Policy + tes). Penerbit tampil sebagai logo, nama, dan filter.

Aturan kerja:
1. Kerjakan satu fase per sesi sesuai bagian 15 PRD. Di akhir tiap fase
   jalankan semua gerbang di bagian 23 dan laporkan perintah beserta
   hasilnya. Jangan menyatakan "aman" atau "selesai" tanpa bukti tes.
2. Semua data di halaman publik dari database. Tidak ada konten hardcode.
3. Otorisasi lewat Laravel Policy untuk setiap aksi, bukan hanya
   menyembunyikan tombol. Tulis tes untuk tiap aturan di tabel peran.
4. Semua form pakai Form Request dengan pesan error bahasa Indonesia.
   Teks antarmuka di lang/id, bukan di Blade.
5. Sanitasi isi berita (allowlist). Proses ulang gambar (resize, WebP,
   buang EXIF). Validasi PDF lewat MIME asli dan magic bytes.
6. Jangan menaruh kredensial, kunci, atau password asli di repo. Sediakan
   .env.example.
7. Desain: ikuti bagian 11 dan 18. Pakai token dan komponen Blade; jangan
   menulis gaya baru per halaman. Bangun /styleguide dan perbarui tiap fase.
   Palet dikunci: ungu, putih, hitam. Logo dan penempatannya ikuti bagian 25; logo dikirim pengguna, jangan menggambar atau meniru logo. Hindari gaya template generik (gradien, kartu kaca, emoji).
8. Kode: ikuti bagian 19 (controller tipis, logika di Action, status hanya
   berubah lewat Action, tanpa abstraksi yang belum dibutuhkan). Tulis
   AGENTS.md, docs/ARCHITECTURE.md, docs/DEPENDENCIES.md.
9. Performa dan aksesibilitas: penuhi anggaran di bagian 20 dan ukur
   dengan Lighthouse dan axe.
10. Database: ikuti bagian 21 (foreign key, transaksi, dua pengguna DB,
    migrasi maju saja, uji di MySQL).
11. Orisinalitas: ikuti bagian 22. Jangan menyalin kode, teks, aset, atau
    tata letak situs lain. Jangan menulis berita, mengarang nama, kutipan,
    atau statistik. Data contoh berlabel jelas. Pakai hanya pustaka dan
    font berlisensi terbuka, catat lisensinya.
12. Jika PRD ambigu, pilih asumsi paling aman, tulis di
    docs/ASSUMPTIONS.md, lalu lanjut. Berhenti dan tanya hanya bila
    menyangkut keamanan atau data pribadi.

Setelah Langkah 0 disetujui, mulai Fase 1. Tunjukkan rencana file dan
migrasi sebelum menulis kode.
18. Sistem desain dan konsistensi
Semua halaman dibangun dari satu sistem desain, bukan ditata satu per satu. Tampilan yang "generik" biasanya muncul karena AI memilih gaya baru di tiap halaman; sistem desain mencegah itu.
Token (satu sumber kebenaran)
Token ditulis sekali di tailwind.config.js dan variabel CSS. Halaman tidak boleh memakai warna, ukuran huruf, atau jarak di luar token.
Token
Aturan
Warna
Palet dikunci tiga warna: ungu (merek), putih (latar), hitam (teks). Ungu punya skala 9 tingkat dari satu nada yang diambil dari logo Chitra Vidya. Hitam memakai hitam pekat lembut untuk teks, ditambah skala abu netral 9 tingkat untuk garis dan latar sekunder. Tidak ada warna merek lain. Empat warna status (sukses, peringatan, bahaya, info) hanya untuk umpan balik, bukan dekorasi. Teks putih hanya di atas ungu tingkat gelap; ungu muda hanya untuk latar halus, bukan teks. Setiap pasangan teks/latar lolos kontras 4,5:1
Huruf
2 keluarga: serif untuk judul berita dan sans untuk antarmuka. Skala 8 ukuran (xs sampai 4xl), tinggi baris tetap per ukuran. Dimuat lokal
Jarak
Kelipatan 4 px, dipakai lewat skala Tailwind saja
Bentuk
3 nilai radius, 3 tingkat bayangan, 1 gaya garis tepi
Grid
Kontainer maksimal 1200 px, 12 kolom di desktop, 4 kolom di HP
Breakpoint
360, 768, 1024, 1280 px. Dirancang mulai dari 360 px ke atas
Komponen Blade wajib
Halaman hanya menyusun komponen, tidak menulis ulang kelas Tailwind panjang. Komponen yang harus ada: x-button, x-badge-status, x-card-berita, x-card-majalah, x-card-orang, x-modal, x-field (label, input, bantuan, error), x-pagination, x-empty-state, x-alert, x-table, x-page-header, x-flipbook.
Pola yang sama di semua halaman
• Dua layout saja: publik dan dashboard. Header, footer, dan navigasi tidak diubah per halaman.
• Halaman daftar selalu berurutan: judul halaman, filter/pencarian, hasil, paginasi. Setiap daftar punya tiga keadaan yang dirancang: memuat, kosong, dan gagal.
• Form selalu: label di atas, bantuan di bawah label, error di bawah kolom, satu tombol utama. Teks tombol baku: "Simpan draft", "Kirim ke editor", "Terbitkan", "Hapus".
• Status konten selalu tampil sebagai lencana dengan teks dan warna yang sama di seluruh dashboard.
Identitas visual
• Tampil seperti media editorial sungguhan: judul serif besar, hierarki jelas, ruang putih cukup, satu gambar unggulan per berita.
• Ungu dipakai di elemen penting (tombol utama, tautan, lencana, garis aksen), putih jadi latar utama, hitam untuk teks. Jangan mengecat seluruh halaman dengan ungu penuh agar tetap terbaca. Logo dan penempatannya diatur di bagian 25. Sekolah perlu memastikan arti nama "Chitra Vidya" sebelum dipakai sebagai motif.
• Tanpa foto stok dan tanpa konten tiruan. Bila data kosong, tampilkan empty state yang jelas.
• Dilarang: gradien (ungu dipakai solid), kartu kaca (glassmorphism), ikon emoji sebagai dekorasi, bayangan berlapis, animasi yang tidak membantu pembaca.
Bukti konsistensi
AI wajib membuat halaman /styleguide (hanya di lokal dan untuk admin) yang menampilkan semua token dan komponen dalam semua keadaannya (normal, fokus, nonaktif, error, kosong). Setiap komponen baru ditambahkan ke sana. Halaman ini juga dipakai untuk memeriksa aksesibilitas sekali jalan.
Yang harus disediakan sekolah
Tiga logo (Chitra Vidya, OSIS, sekolah; lihat bagian 25), nama dan teks resmi halaman Sekolah, foto asli guru dan pengurus. Tanpa ini AI hanya memakai placeholder yang jelas bertanda.
19. Standar kode dan arsitektur
Tujuannya satu: orang yang mengambil alih pengurus berikutnya bisa menambah fitur tanpa membongkar yang lama. Aturan di sini berlaku untuk semua fase.
Struktur folder
Folder
Isi
app/Enums
UserRole, ContentStatus, MemberGroup. Aturan perpindahan status (draft ke pending, dst.) ditulis di sini, satu tempat. Penerbit disimpan di tabel publishers, bukan enum, supaya penugasan editor dan logo bisa diatur
app/Actions
Satu kelas per aksi bisnis: SubmitArticle, ApproveArticle, RequestRevision, PublishMagazine. Memakai transaksi database dan mencatat review_logs serta audit_logs
app/Http/Requests
Satu Form Request per form, dengan pesan Indonesia
app/Policies
Satu Policy per model, diuji lewat tes
app/Services
Pembungkus hal teknis: PdfConverter, ImageProcessor, HtmlSanitizer
app/Jobs
Konversi PDF, pemrosesan gambar, email
app/View/Components + resources/views/components
Komponen dari bagian 18
routes/web.php, routes/dashboard.php
Rute publik dan rute dashboard dipisah
lang/id
Semua teks antarmuka. Tidak ada kalimat antarmuka yang ditulis langsung di Blade
Aturan
• Controller tipis: validasi lewat Form Request, otorisasi lewat Policy, kerja lewat Action, lalu kembalikan tampilan. Tidak ada logika bisnis di Controller atau Blade.
• Alur status hanya berubah lewat Action. Tidak ada $article->status = ... di tempat lain.
• Nama kode dalam bahasa Inggris, teks yang dilihat pengguna dalam bahasa Indonesia.
• Query publik memakai scope (published(), inCategory()) dan eager loading. Model::preventLazyLoading() aktif di lokal dan tes agar N+1 langsung gagal.
• Tidak ada pola atau paket yang belum dibutuhkan (mis. Repository, event sourcing). Setiap dependensi baru dicatat beserta alasannya di docs/DEPENDENCIES.md.
• Komentar menjelaskan alasan, bukan mengulang kode.
• Menambah fitur = menambah Action, Policy, Request, dan tes. Tidak mengubah kelas lama kecuali perlu.
Alat kualitas (jalan otomatis di CI)
• Laravel Pint (gaya kode), Larastan level 6 atau lebih (analisis statis), Pest (tes).
• Tes wajib: matriks hak akses (peran × aksi × penerbit), alur status, validasi, unggahan file palsu, sanitasi XSS, rate limit.
• composer audit dan npm audit gagal bila ada kerentanan tinggi.
• Commit memakai format konvensional (feat:, fix:, docs:). Branch main dilindungi; perubahan lewat pull request.
Dokumen yang ikut ditulis AI
• AGENTS.md (atau CLAUDE.md) di akar repo: ringkasan keputusan teknis yang dikunci, perintah menjalankan tes, dan aturan di bagian ini. Dibaca AI di setiap sesi baru supaya konsisten antar sesi.
• docs/ARCHITECTURE.md: satu halaman, alur permintaan dan alur status.
• docs/DEPENDENCIES.md: paket, versi, lisensi, alasan.
• docs/ASSUMPTIONS.md: hal yang diasumsikan karena PRD belum jelas.
20. Anggaran performa dan aksesibilitas yang bisa diukur
"Cepat" dan "mudah diakses" hanya berarti jika ada angka dan alat ukur. Target di bawah ini menggantikan target umum di bagian 10 dan menjadi syarat lulus tiap fase.
Anggaran performa (halaman publik, HP kelas menengah, 4G lambat)
Metrik
Target
Cara mengukur
Largest Contentful Paint
≤ 2,5 detik
Lighthouse mobile dengan throttling
Cumulative Layout Shift
≤ 0,1
Lighthouse
Interaction to Next Paint
≤ 200 ms
Lighthouse / Chrome DevTools
Waktu respons server (halaman di-cache)
≤ 600 ms
curl -w atau log Nginx
JavaScript halaman berita
≤ 100 KB (gzip)
Laporan build Vite
CSS seluruh situs
≤ 50 KB (gzip)
Laporan build Vite
Gambar unggulan
≤ 150 KB per ukuran tampil, WebP
Pemeriksaan di pemrosesan gambar
Halaman flipbook
Dua halaman pertama ≤ 400 KB. Kode flipbook dimuat hanya di halaman majalah
Tab Network
Query database per halaman publik
≤ 15, tanpa N+1
preventLazyLoading + tes
Teknik wajib: cache halaman dan query publik, gambar srcset dengan lebar dan tinggi tetap, loading="lazy" kecuali gambar paling atas, font dimuat lokal dengan font-display: swap dan hanya subset yang dipakai, Vite membagi kode per halaman, kompresi Brotli/gzip dan header cache untuk aset ber-hash.
Aksesibilitas (WCAG 2.2 level AA)
• Satu h1 per halaman, urutan judul tidak melompat, landmark (header, nav, main, footer), tautan "lewati ke konten" di paling atas, lang="id".
• Semua fungsi bisa dipakai hanya dengan keyboard. Fokus selalu terlihat jelas. Modal menjebak fokus, menutup dengan Esc, dan mengembalikan fokus ke kartu yang diklik.
• Kontras teks 4,5:1, kontras komponen 3:1. Status tidak disampaikan hanya lewat warna.
• Target sentuh minimal 44 × 44 px. Halaman tetap terbaca pada zoom 200% tanpa gulir samping.
• Setiap gambar punya teks alt yang bermakna (foto dekoratif memakai alt=""). Foto anggota beralt nama.
• Form: label terhubung ke kolom, pesan error terhubung lewat aria-describedby, ringkasan error di atas form, fokus pindah ke ringkasan saat gagal.
• Flipbook: bisa dioperasikan dengan panah keyboard, punya tombol berlabel (sebelumnya, berikutnya, layar penuh), mengumumkan nomor halaman ke pembaca layar, dan menyediakan alternatif: daftar halaman dan tombol unduh PDF.
• Hormati prefers-reduced-motion: animasi balik halaman dimatikan.
Cara memeriksa
• Lighthouse CI di pipeline: gagal bila Performance < 85 atau Accessibility < 95.
• axe-core lewat tes browser (Playwright) di halaman utama, daftar, detail berita, detail majalah, Tentang, login, dan satu halaman dashboard.
• Uji manual sebelum rilis: seluruh alur hanya dengan keyboard, dan satu kali baca dengan pembaca layar (NVDA di Windows atau VoiceOver di iPhone).
• Screenshot di lebar 360 px dan 1280 px untuk setiap halaman, dilampirkan di laporan fase.
21. Database: integritas, hak akses, migrasi, backup
Database menyimpan nama dan foto siswa, jadi dianggap aset yang harus dilindungi dan bisa dipulihkan.
Integritas data
• MySQL 8, mesin InnoDB, set karakter utf8mb4. Zona waktu aplikasi diatur di konfigurasi sesuai lokasi sekolah (WIB, WITA, atau WIT); database menyimpan UTC.
• Setiap relasi punya foreign key dengan onDelete yang ditulis sengaja: restrict untuk penulis ke berita (akun dengan konten tidak bisa dihapus, hanya dinonaktifkan), set null untuk reviewed_by, cascade hanya untuk data turunan murni.
• Kolom unik (email, slug, key) dan indeks sesuai bagian 7 dibuat di migrasi, bukan hanya divalidasi di kode.
• Perubahan status, review_logs, dan audit_logs ditulis dalam satu transaksi, supaya tidak ada status berubah tanpa catatan.
• Hapus konten memakai soft delete. Penghapusan permanen hanya lewat admin dan tercatat di audit log.
Migrasi dan seeder
• Migrasi hanya maju. Migrasi yang sudah dipakai di produksi tidak diedit; perubahan = migrasi baru. Setiap migrasi punya down() yang benar.
• Seeder dipisah: ProductionSeeder (admin awal dari env, tiga penerbit, kategori dasar, periode aktif) dan DemoSeeder (data contoh berlabel, hanya lokal).
• CI menjalankan migrate:fresh --seed di MySQL sungguhan, bukan SQLite, supaya perilaku sama dengan produksi.
Hak akses dan jaringan
• Dua pengguna database: satu untuk aplikasi (hanya SELECT, INSERT, UPDATE, DELETE pada skema aplikasi) dan satu untuk migrasi (hak DDL, hanya dipakai saat rilis).
• MySQL hanya mendengarkan di 127.0.0.1 atau jaringan privat, tidak pernah terbuka ke internet. Port 3306 tertutup di firewall.
• Password database acak dan panjang, hanya di .env server, tidak di Git. Akun root MySQL tidak dipakai aplikasi.
• Aplikasi hanya memakai query terparameter (Eloquent / query builder). Tidak ada SQL mentah dari input pengguna.
Backup dan pemulihan
• mysqldump (atau mysqlsh) harian ke lokasi di luar VPS, dienkripsi. Simpan 14 backup harian dan 3 backup bulanan. Folder unggahan (PDF, gambar) ikut dicadangkan.
• Uji pemulihan di mesin lain sekali sebelum rilis, lalu tiap 3 bulan. Backup yang belum pernah diuji dianggap belum ada.
• Prosedur pemulihan ditulis di docs/RUNBOOK.md dalam langkah yang bisa diikuti pengurus baru.
Data pribadi
• Simpan hanya yang dipakai: tidak ada NIS, NIP, alamat, telepon, atau tanggal lahir.
• Saat akun dihapus atas permintaan, tulisan yang sudah terbit dianonimkan (nama penulis diganti "Kontributor") atau dihapus sesuai kebijakan sekolah; data akun dihapus permanen.
• Log aplikasi tidak memuat password, token, atau isi form.
22. Orisinalitas, hak cipta, dan akurasi konten
Melihat situs lain sebagai referensi boleh. Menyalinnya tidak. Aturan ini berlaku untuk AI yang membangun situs dan untuk konten yang dikirim pengguna.
Untuk desain dan kode
• Boleh dipelajari: pola umum seperti susunan navigasi, hierarki berita utama, cara kartu berita ditata.
• Tidak boleh disalin: kode sumber, teks, gambar, ikon, logo, nama media, atau tata letak yang meniru satu situs secara hampir persis. Tidak ada kloning situs berita mana pun.
• Kode ditulis sendiri untuk proyek ini. Pustaka hanya yang berlisensi MIT, BSD, atau Apache 2.0. Daftar lisensi masuk docs/DEPENDENCIES.md dan diperiksa dengan composer licenses.
• Font hanya yang berlisensi terbuka (SIL OFL) dan dimuat lokal. Ikon dari set berlisensi MIT (mis. Lucide atau Heroicons). Foto stok tidak dipakai kecuali lisensinya jelas dan dicatat.
Untuk isi situs
• AI tidak menulis berita, tidak mengarang nama, kutipan, tanggal, atau statistik, dan tidak membuat foto orang. Teks yang harus dari sekolah (profil sekolah, visi misi) diisi penanda TODO: diisi sekolah.
• Data contoh di seeder diberi label "Contoh, bukan berita sungguhan", memakai nama fiktif jelas, dan tidak menyerupai orang atau peristiwa nyata.
Untuk konten kiriman pengguna
Karena siswa dan guru mengirim tulisan, perlu ada mekanisme, bukan hanya himbauan.
• Pernyataan orisinalitas wajib dicentang saat mengirim: tulisan karya sendiri atau sumbernya dikutip; foto milik sendiri atau berizin; orang di foto sudah setuju. Waktu pernyataan disimpan (originality_confirmed_at).
• Kredit dan sumber: berita punya kolom kredit foto (featured_credit) dan kolom sumber/rujukan. Majalah punya kolom kredit. Keduanya tampil di halaman publik.
• Daftar periksa editor di layar review sebelum tombol Setujui aktif: orisinal (cari beberapa kalimat di mesin pencari), fakta benar (nama, jabatan, tanggal, angka diperiksa), kutipan memuat sumber, foto berizin dan tidak membuka data pribadi siswa.
• Koreksi: bila berita yang terbit salah, editor mengisi catatan koreksi (correction_note). Catatan tampil di akhir berita bersama tanggal pembaruan. Isi lama tidak diam-diam diganti.
• Laporan hak cipta: halaman Kebijakan Konten menjelaskan cara melapor. Admin bisa menurunkan konten seketika (status Arsip) dan hal itu tercatat di audit log.
Perubahan skema yang menyertai
articles dan magazines mendapat originality_confirmed_at, featured_credit (di majalah: credit), dan correction_note (nullable). articles juga mendapat sources (teks, nullable).
23. Protokol kerja AI: uji pemahaman dan gerbang verifikasi
Tidak ada PRD yang bisa menjamin hasil. Yang bisa dilakukan: memaksa AI membuktikan ia paham sebelum menulis kode, lalu memeriksa setiap fase dengan bukti yang bisa Anda lihat sendiri.
Langkah 0: bukti pemahaman (sebelum kode apa pun)
AI membaca seluruh PRD, lalu menulis docs/UNDERSTANDING.md berisi: ringkasan sistem dengan kata-katanya sendiri (maksimal satu halaman), hak tiap peran, alur status, model data, sepuluh risiko terbesar, asumsi, dan pertanyaan. AI juga menjawab sepuluh pertanyaan uji di bawah. Anda memeriksa jawabannya; AI tidak boleh mulai Fase 1 sebelum Anda menyatakan jawabannya benar.
Pertanyaan uji
Jawaban yang benar menurut PRD
Siapa yang boleh mengubah berita terbit milik kontributor?
Editor dan admin. Kontributor tidak bisa
Apa yang terjadi saat autosave dan baru judul yang terisi?
Draft tersimpan; validasi draft hanya mewajibkan judul minimal 3 karakter
Di mana PDF majalah pending disimpan dan siapa yang bisa membukanya?
Disk privat; hanya penulis, editor, dan admin, lewat rute berpolicy
Bagaimana pengunjung membaca majalah 50 MB di HP murah?
Flipbook memuat gambar WebP per halaman hasil konversi server, bukan PDF asli
Apa yang terjadi bila slug berita terbit diubah?
Slug dikunci setelah terbit; hanya admin dalam keadaan darurat
Apa yang tampil di kartu guru dan apa di modalnya?
Kartu: foto, nama panggilan, mapel. Modal: nama panggilan, nama lengkap + gelar, mapel atau jabatan
Siapa yang bisa mendaftar dan batasannya?
Siswa dan guru tanpa kode undangan, dengan verifikasi kode 6 digit ke email dan Turnstile; maksimal 3 berita dan 1 majalah pending per kontributor
Bagaimana OSIS tahun lalu dan tahun ini ditampilkan?
Data per periode kepengurusan; halaman publik menampilkan periode aktif, periode lama bisa dipilih
Siapa yang menentukan penerbit sebuah berita, dan siapa yang boleh memutuskannya?
Kontributor memilih penerbit tujuan saat mengirim (bawaan Umum). Hanya editor yang ditugaskan ke penerbit itu, dan admin, yang memutuskan. Memilih Chitra Vidya atau OSIS berarti mengajukan, bukan mengklaim
Bagaimana kontributor dan editor login?
Kontributor: email dan password. Editor dan admin: juga kode 6 digit dari email saat masuk dari perangkat baru (dipercaya 30 hari). Tanpa authenticator dan tanpa SMS
Gerbang di akhir tiap fase
AI tidak boleh menyatakan fase selesai sebelum semua poin ini terpenuhi dan dilaporkan dengan perintah yang dijalankan dan hasilnya (bukan hanya klaim):
[ ] Tes Pest lulus semua, termasuk matriks hak akses, unggahan file palsu, XSS, dan rate limit.
[ ] Pint dan Larastan bersih. composer audit dan npm audit tanpa kerentanan tinggi.
[ ] migrate:fresh --seed berjalan di MySQL.
[ ] Lighthouse dan axe memenuhi target bagian 20 untuk halaman yang baru.
[ ] Screenshot di 360 px dan 1280 px untuk setiap halaman baru.
[ ] Komponen baru sudah masuk /styleguide; tidak ada gaya di luar token.
[ ] Tidak ada TODO keamanan, kredensial, atau data nyata di repo.
[ ] docs/ dan README diperbarui. Laporan fase memuat: selesai, belum selesai, asumsi baru.
Pemeriksaan manual oleh Anda (atau guru TI)
Setelah fase 2 dan 3, dan lagi sebelum rilis, cobalah sendiri: membuka URL edit milik akun lain, mengunggah file .php yang diganti nama .pdf, menempel <script> ke isi berita, membuka URL PDF majalah yang masih pending tanpa login, dan login salah berulang kali. Semuanya harus ditolak.
Sebelum rilis, minta satu orang yang paham keamanan web (guru TI atau alumni) meninjau konfigurasi server, backup, dan hak akses database.
Setiap pemeriksaan manual di atas juga ditulis sebagai tes otomatis, sehingga diulang pada setiap perubahan dan tidak bergantung pada ingatan satu orang. Pemeriksaan manual hanya mengonfirmasi dan menangkap hal yang terlewat tes.
Pemeriksaan
Otomatis (CI)
Manual
Kapan
Akses data milik akun lain
Tes Pest: matriks peran × aksi × penerbit harus 403
Coba satu kali di browser dengan dua akun
Tiap fase, dan sebelum rilis
File .php diganti nama .pdf
Tes unggah harus ditolak
Coba unggah lewat form
Fase 3
<script> di isi berita
Tes sanitasi + tes header CSP
Lihat halaman publik di browser
Fase 2
PDF pending tanpa login
Tes rute: 403 atau 404
Buka URL langsung dari jendela privat
Fase 3
Login salah berulang
Tes rate limit: respons 429
Tidak perlu
Fase 1
Header keamanan
Tes header respons
Pindai situs hidup dengan alat pemeriksa header
Rilis
Aksesibilitas
axe + Lighthouse CI
Keyboard saja + NVDA atau VoiceOver
Tiap fase
Port database tertutup
Tidak bisa diuji di CI
Pindai dari luar jaringan (nmap): 3306 harus tertutup
Rilis
Pemulihan backup
Skrip pemulihan di lingkungan uji
Jalankan sekali dari backup nyata
Sebelum rilis, lalu tiap 3 bulan
Bila sekolah tidak punya orang teknis, minta bantuan guru TI, alumni, atau komunitas pengembang lokal. Minimal tinjau konfigurasi server dan hak akses database sebelum situs dibuka ke publik.
Menjaga konsistensi antar sesi
Setiap sesi baru dengan AI dimulai dengan membaca PRD, AGENTS.md, docs/UNDERSTANDING.md, dan docs/ASSUMPTIONS.md. Satu fase per sesi. Keputusan baru ditulis ke docs/ASSUMPTIONS.md supaya sesi berikutnya tidak membuat keputusan yang bertentangan.
24. Bahan dari sekolah dan serah terima
AI bisa membangun sistemnya, tetapi tidak boleh mengarang isinya. Bahan di bawah ini harus disiapkan sekolah. Sampai bahan tersedia, AI memakai placeholder yang jelas bertanda (TODO: diisi sekolah) dan tidak mengisi dengan data karangan.
Bahan
Dipakai untuk
Dibutuhkan sebelum
Jika belum ada
Tiga logo: Chitra Vidya, OSIS, sekolah (SVG, atau PNG transparan minimal 1000 px), dikirim langsung ke AI agent
Header, favicon, warna merek
Fase 1
Teks nama saja, tanpa logo tiruan
Pedoman penggunaan logo (bila ada). Warna sudah ditetapkan: ungu, putih, hitam
Token warna (bagian 18)
Fase 1
Nada ungu sementara, diganti dengan nada dari logo setelah diterima
Nama lengkap sekolah, arti nama "Chitra Vidya", profil, visi, misi
Halaman Tentang, footer, meta SEO
Fase 4
Penanda TODO
Kebijakan Privasi dan Kebijakan Konten
Halaman hukum, tautan footer
Rilis
Kerangka kosong; wajib diisi sebelum situs dibuka
Formulir persetujuan foto siswa (orang tua/wali)
Foto OSIS dan jurnalistik
Fase 4
Foto siswa tidak ditampilkan; avatar inisial
Data anggota dalam spreadsheet (format di bawah)
Halaman Tentang
Fase 4
Data kosong, bukan karangan
Foto guru, OSIS, jurnalistik, founder
Kartu anggota
Fase 4
Avatar inisial
Daftar kategori berita dan majalah
Filter, navigasi
Fase 2
Kategori dasar dari seeder, bisa diubah admin
Satu atau dua PDF majalah nyata
Uji konversi dan flipbook
Fase 3
Hanya PDF uji buatan tim, tidak terbit
Dua atau tiga berita nyata
Uji tampilan dan alur
Fase 2
Data contoh berlabel, tidak terbit
Domain dan akses DNS
Rilis
Fase 6
Alamat uji sementara
VPS dan akses SSH (kunci)
Rilis
Fase 6
Hanya lokal
Akun SMTP pengirim email
Kode 6 digit, notifikasi. Kunci Cloudflare Turnstile (gratis) juga disiapkan sekolah
Fase 1 (lokal: Mailpit); SMTP asli sebelum Rilis
Mailpit di lokal
Admin pertama, admin cadangan, dan pembina penanggung jawab
Akun admin, serah terima
Rilis
Rilis ditunda
Format data anggota
Satu spreadsheet, satu lembar per kelompok. Format ini juga menjadi dasar impor CSV di fase 2.
Kelompok
Kolom
Guru
nama_panggilan, nama_lengkap_dengan_gelar, mapel_atau_jabatan, nama_file_foto
OSIS
nama_panggilan, nama_lengkap, bidang (1–9), jabatan, periode, nama_file_foto
Jurnalistik
nama_panggilan, nama_lengkap, divisi (1–3), jabatan, periode, nama_file_foto
Founder (6 orang)
nama_panggilan, nama_lengkap, peran, angkatan, nama_file_foto
Foto: potret, minimal 800 × 1000 px, latar polos, wajah terlihat jelas, nama file sama dengan kolom nama_file_foto.
Serah terima setiap pergantian pengurus
• Admin lama membuat akun admin baru, memberi peran, lalu menonaktifkan akun miliknya. Akun admin terakhir tidak boleh dihapus.
• Kunci Turnstile dan akses SMTP dipindahkan ke pengurus baru.
• Pembina memegang salinan akses domain, VPS, dan backup. Akses tidak hanya dimiliki satu siswa.
• Pengurus baru membaca docs/RUNBOOK.md dan docs/ARCHITECTURE.md, lalu menjalankan pemulihan backup sekali sebagai latihan.
25. Palet warna dan logo
Situs memakai tiga warna dasar: ungu, putih, dan hitam. Tiga logo ditampilkan di beranda: Chitra Vidya (logo situs), OSIS, dan sekolah. File logo dikirim langsung oleh pemilik proyek ke AI agent.
Identitas resmi
Nama-nama ini ditulis persis seperti di bawah, dipakai di judul halaman, footer, teks alt logo, dan meta SEO, dan disimpan di site_settings (bukan di kode).
Hal
Isi
Nama situs
Chitra Vidya
Pengelola situs
Ekstrakurikuler Jurnalistik (Chitra Vidya) dan OSIS TJ STAR
Sekolah
SMK Pariwisata Triatma Jaya Badung
OSIS
OSIS TJ STAR
Format judul halaman
Judul halaman – Chitra Vidya
Keterangan di footer dan beranda
Chitra Vidya, media Ekstrakurikuler Jurnalistik dan OSIS TJ STAR, SMK Pariwisata Triatma Jaya Badung
Keterangan panjang tidak dipasang di header supaya tidak penuh di HP; cukup logo dan nama situs. Penulisan huruf besar-kecil nama sekolah mengikuti kebiasaan resmi sekolah (di dokumen ini memakai huruf kapital di awal tiap kata). Pemilik proyek perlu memastikan ejaan nama sekolah dan "OSIS TJ STAR" sebelum rilis.
Palet
Warna
Peran
Aturan
Ungu
Merek: tombol utama, tautan, lencana, garis aksen, latar bagian khusus
Satu nada dasar diambil dari logo Chitra Vidya (pipet warna dari file, bukan ditebak), lalu diturunkan jadi skala 9 tingkat. Hanya ungu tingkat gelap yang boleh jadi latar teks putih
Putih
Latar utama halaman, kartu, form
Memberi ruang bernapas dan menjaga kontras
Hitam
Teks utama, judul
Dipakai hitam pekat lembut, bukan #000 mutlak, supaya nyaman dibaca lama
Selain tiga warna ini hanya ada abu netral (garis, latar sekunder) dan empat warna status untuk umpan balik. Semua dituliskan sebagai token (bagian 18). Sebelum logo diterima, AI memakai nada ungu sementara yang ditandai jelas, lalu menggantinya di satu tempat (token), bukan di banyak file.
Tiga logo dan tempatnya
Tempat
Logo yang tampil
Aturan tampil
Header semua halaman
Chitra Vidya
Di kiri, tautan ke beranda, tinggi tetap
Beranda, bagian atas
Chitra Vidya, OSIS, sekolah, sejajar
Chitra Vidya paling besar; OSIS dan sekolah lebih kecil dengan ukuran sama; nama tiap pemilik logo di bawahnya. Di HP: Chitra Vidya di atas, dua lainnya berdampingan di bawahnya
Footer semua halaman
Ketiganya, versi kecil
Disertai nama sekolah dan OSIS
Tentang, bagian Sekolah dan OSIS
Logo sekolah dan OSIS
Di judul bagian masing-masing
Favicon dan gambar pratinjau (Open Graph)
Chitra Vidya
Dibuat dari file asli, bukan digambar ulang
Aturan penanganan logo
• Logo dikirim pemilik proyek. AI tidak boleh menggambar, meniru, atau memperbaiki logo. Proporsi, warna, dan bentuk tidak diubah.
• Ruang kosong di sekeliling logo minimal 25% tingginya. Tinggi tampil minimal 32 px.
• Bila sebuah logo tidak terbaca di latar ungu, tempatkan di panel putih, atau minta versi terang. Jangan mewarnai ulang logo.
• Setiap logo punya alt bermakna: "Logo Chitra Vidya", "Logo OSIS TJ STAR", "Logo SMK Pariwisata Triatma Jaya Badung". Bila logo hanya dekorasi di sebelah nama teks, alt boleh kosong.
• Belum ada file: tampilkan kotak penanda "Logo Chitra Vidya (menunggu file)". Jangan membuat logo pengganti.
Penyimpanan dan pengelolaan
• File asli disimpan di resources/brand/. ProductionSeeder menyalinnya ke site_settings (logo_chitravidya, logo_osis, logo_sekolah), dan admin bisa menggantinya dari Pengaturan Situs tanpa mengubah kode. Pengaturan juga menyimpan nama sekolah, nama OSIS, dan tautan situs resmi sekolah (opsional).
• Keamanan SVG: SVG bisa membawa skrip. SVG hanya diterima dari admin dan disanitasi dulu (buang <script>, atribut on*, dan referensi luar). Bila ragu, terima PNG atau WebP saja.
• Performa: SVG dioptimalkan (SVGO). PNG dikonversi ke WebP dengan versi 1× dan 2×. Lebar dan tinggi ditentukan agar tidak terjadi lompatan tata letak. Logo di header dimuat langsung (tidak lazy); logo lain di bawah lipatan boleh lazy.
• Hak pakai: logo sekolah dan OSIS dipakai dengan izin pemiliknya. Cantumkan siapa yang mengizinkan di docs/ASSUMPTIONS.md.
Daftar periksa logo dan warna
[ ] Tiga logo tampil di beranda, header (Chitra Vidya), dan footer, di 360 px dan 1280 px tanpa terpotong atau gepeng.
[ ] Kontras teks pada semua latar ungu minimal 4,5:1 (diperiksa di /styleguide).
[ ] Mengganti satu logo di Pengaturan Situs langsung mengubah semua tempat tampilnya.
[ ] Tidak ada warna di luar token.