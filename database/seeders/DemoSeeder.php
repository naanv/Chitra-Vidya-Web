<?php

namespace Database\Seeders;

use App\Enums\AccountType;
use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Category;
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
    }
}
