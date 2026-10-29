<?php

namespace Database\Seeders;

use App\Enums\AccountType;
use App\Enums\CategoryType;
use App\Enums\UnitGroup;
use App\Enums\UserRole;
use App\Models\AcademicPeriod;
use App\Models\Category;
use App\Models\MemberUnit;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PublisherSeeder::class);

        // 1. Initial Site Settings
        $settings = [
            'site_name' => 'Chitra Vidya',
            'publisher_name' => 'Ekstrakurikuler Jurnalistik (Chitra Vidya) dan OSIS TJ STAR',
            'school_name' => 'SMK Pariwisata Triatma Jaya Badung',
            'osis_name' => 'OSIS TJ STAR',
            'school_url' => 'https://smktriatmajaya.sch.id',
            'invite_code' => 'CHITRAVIDYA2026',
            'logo_chitravidya' => 'brand/logo-chitravidya.png',
            'logo_sekolah' => 'brand/logo-sekolah.jpg',
            'logo_osis' => 'brand/logo-osis.jpg',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $val]);
        }

        // Copy brand logos to public storage if source exists
        $brandDir = resource_path('brand');
        if (File::isDirectory($brandDir)) {
            Storage::disk('public')->makeDirectory('brand');
            foreach (['logo-chitravidya.png', 'logo-sekolah.jpg', 'logo-osis.jpg'] as $file) {
                $src = $brandDir.DIRECTORY_SEPARATOR.$file;
                if (File::exists($src)) {
                    Storage::disk('public')->put('brand/'.$file, File::get($src));
                }
            }
        }

        // 2. Initial Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@chitravidya.sch.id'],
            [
                'name' => 'Administrator Chitra Vidya',
                'password' => Hash::make('password123'),
                'role' => UserRole::Admin,
                'tipe_akun' => AccountType::Guru,
                'kelas_atau_mapel' => 'Teknologi Informasi & Pembina',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        // Ensure password is password123 even if already exists
        $admin->update(['password' => Hash::make('password123')]);

        AuditLogger::log('system.seeded_production', $admin, ['message' => 'Production seeds generated'], $admin);

        // 3. Default Categories
        $newsCategories = ['Berita Sekolah', 'Prestasi Siswa', 'Kegiatan OSIS & Ekskul', 'Karya Siswa', 'Opini & Edukasi'];
        foreach ($newsCategories as $idx => $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'type' => CategoryType::Berita, 'sort_order' => $idx + 1]
            );
        }

        $magCategories = ['Edisi Reguler', 'Edisi Khusus Lustrum'];
        foreach ($magCategories as $idx => $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'type' => CategoryType::Majalah, 'sort_order' => $idx + 1]
            );
        }

        // 4. Default Academic Period
        AcademicPeriod::firstOrCreate(
            ['name' => '2026/2027'],
            ['is_active' => true]
        );

        // 5. Member Units: OSIS Bidang 1-9 & Jurnalistik Divisi 1-3
        $osisUnits = [
            1 => 'Bidang 1: Ketaqwaan Terhadap Tuhan Yang Maha Esa',
            2 => 'Bidang 2: Budi Pekerti Luhur dan Karakter',
            3 => 'Bidang 3: Kepribadian Unggul, Wawasan Kebangsaan, dan Bela Negara',
            4 => 'Bidang 4: Prestasi Akademik, Seni, dan Olahraga',
            5 => 'Bidang 5: Demokrasi, HAM, dan Pendidikan Politik',
            6 => 'Bidang 6: Kreativitas, Keterampilan, dan Kewirausahaan',
            7 => 'Bidang 7: Kualitas Jasmani, Kesehatan, dan Gizi',
            8 => 'Bidang 8: Sastra dan Budaya',
            9 => 'Bidang 9: Teknologi Informasi dan Komunikasi (TIK)',
        ];

        foreach ($osisUnits as $num => $unitName) {
            MemberUnit::firstOrCreate(
                ['group' => UnitGroup::Osis, 'number' => $num],
                ['name' => $unitName]
            );
        }

        $jurnalistikUnits = [
            1 => 'Divisi Redaksi & Penulisan Berita',
            2 => 'Divisi Fotografi, Media & Desain Tata Letak',
            3 => 'Divisi Liputan & Dokumentasi Lapangan',
        ];

        foreach ($jurnalistikUnits as $num => $unitName) {
            MemberUnit::firstOrCreate(
                ['group' => UnitGroup::Jurnalistik, 'number' => $num],
                ['name' => $unitName]
            );
        }
    }
}
