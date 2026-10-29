<?php

namespace Database\Seeders;

use App\Enums\AccountType;
use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Seeder data contoh untuk pengujian lokal.
     */
    public function run(): void
    {
        // 1. Pastikan 3 Penerbit Resmi Tersedia
        $chitraVidya = Publisher::firstOrCreate(
            ['slug' => 'jurnalistik'],
            [
                'name' => 'Chitra Vidya',
                'description' => 'Ekstrakurikuler Jurnalistik SMK Pariwisata Triatma Jaya Badung',
                'logo' => 'brand/logo-chitravidya.png',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $osis = Publisher::firstOrCreate(
            ['slug' => 'osis'],
            [
                'name' => 'OSIS TJ STAR',
                'description' => 'Organisasi Siswa Intra Sekolah SMK Pariwisata Triatma Jaya Badung',
                'logo' => 'brand/logo-osis.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $umum = Publisher::firstOrCreate(
            ['slug' => 'umum'],
            [
                'name' => 'Umum',
                'description' => 'Karya Siswa dan Guru SMK Pariwisata Triatma Jaya Badung',
                'logo' => null,
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        // 2. Buat Pengguna Sesuai Spesifikasi:
        // - 1 Editor Chitra Vidya (juga ditugaskan ke Umum)
        $editorCv = User::updateOrCreate(
            ['email' => 'editor@chitravidya.sch.id'],
            [
                'name' => 'Ni Kadek Ayu Lestari (Editor CV & Umum)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Editor,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XI Kuliner 2',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $editorCv->publishers()->sync([$chitraVidya->id, $umum->id]);

        // - 1 Editor OSIS TJ STAR
        $editorOsis = User::updateOrCreate(
            ['email' => 'editor.osis@chitravidya.sch.id'],
            [
                'name' => 'I Putu Gede Pratama (Editor OSIS)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Editor,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XII Perhotelan 2',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $editorOsis->publishers()->sync([$osis->id]);

        // - 1 Kontributor Siswa
        $kontributorSiswa = User::updateOrCreate(
            ['email' => 'siswa@chitravidya.sch.id'],
            [
                'name' => 'Made Arta Wijaya (Kontributor Siswa)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Kontributor,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XII Perhotelan 1',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // - 1 Kontributor Guru
        $kontributorGuru = User::updateOrCreate(
            ['email' => 'guru@chitravidya.sch.id'],
            [
                'name' => 'Drs. I Wayan Sudarsana, M.Pd. (Kontributor Guru)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Kontributor,
                'tipe_akun' => AccountType::Guru,
                'kelas_atau_mapel' => 'Bahasa Indonesia',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Akun Tambahan Pengguna (Sesuai Akun yang Pernah Dibuat Pengguna):
        // 1. Akun Admin Pribadi: Nanda
        $adminNanda = User::updateOrCreate(
            ['email' => 'nandaputrawigunaex144@gmail.com'],
            [
                'name' => 'Nanda',
                'password' => Hash::make('password123'),
                'role' => UserRole::Admin,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XII PPLG',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $adminNanda->publishers()->sync([$chitraVidya->id, $osis->id, $umum->id]);

        // 2. Akun Editor: Dega
        $editorDega = User::updateOrCreate(
            ['email' => 'agusdega@gmail.com'],
            [
                'name' => 'Dega',
                'password' => Hash::make('password123'),
                'role' => UserRole::Editor,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XI PPLG',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $editorDega->publishers()->sync([$osis->id]);

        // 3. Akun Kontributor: silva handila
        $kontributorSilva = User::updateOrCreate(
            ['email' => 'silvahandika@gmail.com'],
            [
                'name' => 'silva handila',
                'password' => Hash::make('password123'),
                'role' => UserRole::Kontributor,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XII PPLG',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 3. Buat Kategori Contoh bila belum ada
        $catBerita = Category::firstOrCreate(
            ['slug' => 'kegiatan-sekolah'],
            ['name' => 'Kegiatan Sekolah', 'type' => 'berita', 'sort_order' => 1]
        );
        $catMajalah = Category::firstOrCreate(
            ['slug' => 'edisi-reguler'],
            ['name' => 'Edisi Reguler', 'type' => 'majalah', 'sort_order' => 1]
        );

        // 4. Buat Kiriman Pending Contoh untuk masing-masing penerbit
        // Pending Chitra Vidya (hanya terlihat oleh editor CV & Admin)
        Article::firstOrCreate(
            ['slug' => 'contoh-liputan-ekskul-jurnalistik'],
            [
                'user_id' => $kontributorSiswa->id,
                'category_id' => $catBerita->id,
                'publisher_id' => $chitraVidya->id,
                'title' => '[Contoh] Liputan Khusus Diklat Jurnalistik Chitra Vidya',
                'excerpt' => 'Pelatihan penulisan berita dan fotografi siswa angkatan baru.',
                'body' => '<p>Pelatihan jurnalistik tingkat dasar diselenggarakan di aula SMK Pariwisata Triatma Jaya Badung dengan penuh antusiasme siswa.</p>',
                'status' => ContentStatus::Pending,
                'originality_confirmed_at' => now(),
            ]
        );

        // Pending OSIS (hanya terlihat oleh editor OSIS & Admin)
        Article::firstOrCreate(
            ['slug' => 'contoh-proposal-kegiatan-osis-star'],
            [
                'user_id' => $kontributorSiswa->id,
                'category_id' => $catBerita->id,
                'publisher_id' => $osis->id,
                'title' => '[Contoh] Agenda Bulan Bahasa dan Porsenijar OSIS TJ STAR',
                'excerpt' => 'Persiapan rangkaian lomba peringatan Bulan Bahasa dan ajang olahraga seni tahunan.',
                'body' => '<p>Pengurus OSIS TJ STAR mulai mematangkan susunan kepanitiaan dan juklak lomba untuk seluruh siswa.</p>',
                'status' => ContentStatus::Pending,
                'originality_confirmed_at' => now(),
            ]
        );

        // Pending Umum (terlihat oleh editor CV karena ditugaskan ke Umum & Admin)
        Article::firstOrCreate(
            ['slug' => 'contoh-opini-guru-bahasa-indonesia'],
            [
                'user_id' => $kontributorGuru->id,
                'category_id' => $catBerita->id,
                'publisher_id' => $umum->id,
                'title' => '[Contoh] Opini Guru: Membangun Budaya Literasi Digital Sehat',
                'excerpt' => 'Pentingnya verifikasi informasi dan etika digital bagi peserta didik di era media sosial.',
                'body' => '<p>Literasi digital bukan sekadar kemampuan mengoperasikan gawai pintar, melainkan kecakapan berpikir kritis dalam memilah kebenaran informasi.</p>',
                'status' => ContentStatus::Pending,
                'originality_confirmed_at' => now(),
            ]
        );
        // 5. Terbitkan Majalah Contoh & Majalah yang Diunggah Pengguna
        Magazine::firstOrCreate(
            ['slug' => 'majalah-cv-edisi-i'],
            [
                'user_id' => $adminNanda->id,
                'category_id' => $catMajalah->id,
                'publisher_id' => $chitraVidya->id,
                'title' => 'MAJALAH CV EDISI I',
                'edition' => 'EDISI I',
                'description' => 'Majalah digital edisi perdana Ekstrakurikuler Jurnalistik Chitra Vidya SMK Pariwisata Triatma Jaya Badung.',
                'cover_image' => 'magazines/covers/v9NkFOTxSfdGBgWAkH8ypLLcaRQRmTtc.png',
                'credit' => 'TIM REDAKSI CHITRA VIDYA',
                'pdf_path' => 'magazines/5e08b689-de80-4fd8-8a7b-2f5eec0afb56.pdf',
                'pdf_size' => 7179511,
                'page_count' => 16,
                'conversion_status' => 'done',
                'allow_download' => true,
                'status' => ContentStatus::Published,
                'originality_confirmed_at' => now(),
                'published_at' => now()->subDay(),
            ]
        );

        Magazine::firstOrCreate(
            ['slug' => 'test-2'],
            [
                'user_id' => $adminNanda->id,
                'category_id' => $catMajalah->id,
                'publisher_id' => $chitraVidya->id,
                'title' => 'TEst 2',
                'edition' => 'EDISI I',
                'description' => 'Majalah digital edisi kedua dengan flipbook 3D interaktif.',
                'cover_image' => 'magazines/covers/XdDsh2BJkPJr7m5qadXYWgVrSBNneZLm.png',
                'credit' => 'TIM REDAKSI CHITRA VIDYA',
                'pdf_path' => 'magazines/d5e62cd4-3159-43f7-b4c7-b4655dc3a592.pdf',
                'pdf_size' => 7465413,
                'page_count' => 32,
                'conversion_status' => 'done',
                'allow_download' => true,
                'status' => ContentStatus::Published,
                'originality_confirmed_at' => now(),
                'published_at' => now(),
            ]
        );
    }
}
