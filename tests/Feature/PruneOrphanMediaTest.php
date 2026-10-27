<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PruneOrphanMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_prune_orphan_media_command_deletes_old_unattached_media(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // 1. Orphan > 24 hours old (Should be deleted)
        Storage::disk('public')->put('media/old_orphan.webp', 'image_content');
        $oldOrphan = MediaFile::create([
            'user_id' => $user->id,
            'article_id' => null,
            'path' => 'media/old_orphan.webp',
            'created_at' => now()->subHours(25),
        ]);

        // 2. Orphan < 24 hours old (Should NOT be deleted yet)
        Storage::disk('public')->put('media/fresh_orphan.webp', 'image_content');
        $freshOrphan = MediaFile::create([
            'user_id' => $user->id,
            'article_id' => null,
            'path' => 'media/fresh_orphan.webp',
            'created_at' => now()->subHours(2),
        ]);

        // 3. Attached media > 24 hours old (Should NOT be deleted)
        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Berita Terkait',
            'slug' => 'berita-terkait',
            'publisher' => 'jurnalistik',
        ]);
        Storage::disk('public')->put('media/attached.webp', 'image_content');
        $attached = MediaFile::create([
            'user_id' => $user->id,
            'article_id' => $article->id,
            'path' => 'media/attached.webp',
            'created_at' => now()->subHours(30),
        ]);

        $this->artisan('media:prune-orphans')
            ->expectsOutputToContain('Berhasil membersihkan 1 berkas media yatim')
            ->assertSuccessful();

        $this->assertDatabaseMissing('media_files', ['id' => $oldOrphan->id]);
        Storage::disk('public')->assertMissing('media/old_orphan.webp');

        $this->assertDatabaseHas('media_files', ['id' => $freshOrphan->id]);
        Storage::disk('public')->assertExists('media/fresh_orphan.webp');

        $this->assertDatabaseHas('media_files', ['id' => $attached->id]);
        Storage::disk('public')->assertExists('media/attached.webp');
    }
}
