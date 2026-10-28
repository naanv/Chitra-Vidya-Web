<?php

namespace Database\Seeders;

use App\Models\Publisher;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = [
            [
                'name' => 'Chitra Vidya',
                'slug' => 'jurnalistik',
                'description' => 'Ekstrakurikuler Jurnalistik SMK Pariwisata Triatma Jaya Badung',
                'logo' => 'brand/logo-chitravidya.png',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'OSIS TJ STAR',
                'slug' => 'osis',
                'description' => 'Organisasi Siswa Intra Sekolah SMK Pariwisata Triatma Jaya Badung',
                'logo' => 'brand/logo-osis.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Umum',
                'slug' => 'umum',
                'description' => 'Karya Siswa dan Guru SMK Pariwisata Triatma Jaya Badung',
                'logo' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($publishers as $data) {
            Publisher::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
