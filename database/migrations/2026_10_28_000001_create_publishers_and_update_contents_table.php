<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create publishers table
        Schema::create('publishers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('logo', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed initial publishers
        $now = now();
        DB::table('publishers')->insert([
            [
                'name' => 'Chitra Vidya',
                'slug' => 'jurnalistik',
                'description' => 'Ekstrakurikuler Jurnalistik SMK Pariwisata Triatma Jaya Badung',
                'logo' => 'brand/logo-chitravidya.png',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'OSIS TJ STAR',
                'slug' => 'osis',
                'description' => 'Organisasi Siswa Intra Sekolah SMK Pariwisata Triatma Jaya Badung',
                'logo' => 'brand/logo-osis.jpg',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Umum',
                'slug' => 'umum',
                'description' => 'Karya Siswa dan Guru SMK Pariwisata Triatma Jaya Badung',
                'logo' => null,
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $jurnalistikId = DB::table('publishers')->where('slug', 'jurnalistik')->value('id');
        $osisId = DB::table('publishers')->where('slug', 'osis')->value('id');
        $umumId = DB::table('publishers')->where('slug', 'umum')->value('id');

        // 2. Create publisher_user pivot table
        Schema::create('publisher_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publisher_id')->constrained('publishers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['publisher_id', 'user_id']);
        });

        // 3. Update articles table: add publisher_id, map existing data, add FK, drop publisher
        Schema::table('articles', function (Blueprint $table) use ($umumId) {
            $table->unsignedBigInteger('publisher_id')->default($umumId)->after('reviewed_by');
        });

        // Map existing articles
        if (Schema::hasColumn('articles', 'publisher')) {
            DB::table('articles')->where('publisher', 'jurnalistik')->update(['publisher_id' => $jurnalistikId]);
            DB::table('articles')->where('publisher', 'osis')->update(['publisher_id' => $osisId]);
            DB::table('articles')->whereNull('publisher_id')->update(['publisher_id' => $umumId]);
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex(['publisher', 'status', 'published_at']);
            $table->foreign('publisher_id')->references('id')->on('publishers')->restrictOnDelete();
            $table->index(['publisher_id', 'status', 'published_at'], 'articles_pub_status_pubat_idx');
            if (Schema::hasColumn('articles', 'publisher')) {
                $table->dropColumn('publisher');
            }
        });

        // 4. Update magazines table: add publisher_id, map existing data, add FK, drop publisher
        Schema::table('magazines', function (Blueprint $table) use ($umumId) {
            $table->unsignedBigInteger('publisher_id')->default($umumId)->after('reviewed_by');
        });

        // Map existing magazines
        if (Schema::hasColumn('magazines', 'publisher')) {
            DB::table('magazines')->where('publisher', 'jurnalistik')->update(['publisher_id' => $jurnalistikId]);
            DB::table('magazines')->where('publisher', 'osis')->update(['publisher_id' => $osisId]);
            DB::table('magazines')->whereNull('publisher_id')->update(['publisher_id' => $umumId]);
        }

        Schema::table('magazines', function (Blueprint $table) {
            $table->dropIndex(['publisher', 'status', 'published_at']);
            $table->foreign('publisher_id')->references('id')->on('publishers')->restrictOnDelete();
            $table->index(['publisher_id', 'status', 'published_at'], 'magazines_pub_status_pubat_idx');
            if (Schema::hasColumn('magazines', 'publisher')) {
                $table->dropColumn('publisher');
            }
        });
    }

    public function down(): void
    {
        // 1. Revert articles
        Schema::table('articles', function (Blueprint $table) {
            $table->string('publisher', 30)->default('jurnalistik')->after('reviewed_by');
        });

        // Restore articles.publisher from publishers.slug
        // Note: 'umum' has no match in old enum, so map 'umum' to 'jurnalistik' per assumptions
        $publishers = DB::table('publishers')->pluck('slug', 'id');
        $articles = DB::table('articles')->select('id', 'publisher_id')->get();
        foreach ($articles as $article) {
            $slug = $publishers[$article->publisher_id] ?? 'jurnalistik';
            $oldValue = in_array($slug, ['jurnalistik', 'osis'], true) ? $slug : 'jurnalistik';
            DB::table('articles')->where('id', $article->id)->update(['publisher' => $oldValue]);
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['publisher_id']);
            $table->dropIndex('articles_pub_status_pubat_idx');
            $table->dropColumn('publisher_id');
            $table->index(['publisher', 'status', 'published_at']);
        });

        // 2. Revert magazines
        Schema::table('magazines', function (Blueprint $table) {
            $table->string('publisher', 30)->default('jurnalistik')->after('reviewed_by');
        });

        $magazines = DB::table('magazines')->select('id', 'publisher_id')->get();
        foreach ($magazines as $mag) {
            $slug = $publishers[$mag->publisher_id] ?? 'jurnalistik';
            $oldValue = in_array($slug, ['jurnalistik', 'osis'], true) ? $slug : 'jurnalistik';
            DB::table('magazines')->where('id', $mag->id)->update(['publisher' => $oldValue]);
        }

        Schema::table('magazines', function (Blueprint $table) {
            $table->dropForeign(['publisher_id']);
            $table->dropIndex('magazines_pub_status_pubat_idx');
            $table->dropColumn('publisher_id');
            $table->index(['publisher', 'status', 'published_at']);
        });

        // 3. Drop pivot and publishers
        Schema::dropIfExists('publisher_user');
        Schema::dropIfExists('publishers');
    }
};
