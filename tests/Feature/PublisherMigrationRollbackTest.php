<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublisherMigrationRollbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_down_maps_umum_to_jurnalistik_safely(): void
    {
        $umum = Publisher::firstOrCreate(
            ['slug' => 'umum'],
            ['name' => 'Umum', 'sort_order' => 3, 'is_active' => true]
        );

        $category = Category::create([
            'name' => 'Karya Umum',
            'slug' => 'karya-umum',
            'type' => 'berita',
        ]);

        $user = User::factory()->create();

        $article = Article::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'publisher_id' => $umum->id,
            'title' => 'Artikel Penerbit Umum',
            'slug' => 'artikel-penerbit-umum',
            'status' => 'draft',
        ]);

        // Run the rollback of the publisher migration
        $migration = require database_path('migrations/2026_10_28_000001_create_publishers_and_update_contents_table.php');
        $migration->down();

        // Verify that the old 'publisher' column exists and 'umum' was mapped to 'jurnalistik'
        $restoredArticle = DB::table('articles')->where('id', $article->id)->first();
        $this->assertNotNull($restoredArticle);
        $this->assertEquals('jurnalistik', $restoredArticle->publisher);

        // Re-run up() so that the test environment leaves the schema in up state
        $migration->up();
    }
}
