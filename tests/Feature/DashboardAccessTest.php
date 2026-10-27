<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Magazine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSeeText($user->name);
        $response->assertSeeText('Status Kuota Antrean Kontributor');
        $response->assertSee(route('dashboard.articles.create'));
        $response->assertSee(route('dashboard.magazines.create'));
    }

    public function test_quota_blocks_article_submission_when_limit_reached(): void
    {
        $user = User::factory()->create();

        // Create 3 pending articles
        for ($i = 0; $i < 3; $i++) {
            Article::create([
                'user_id' => $user->id,
                'title' => "Berita Pending {$i}",
                'slug' => "berita-pending-{$i}",
                'status' => ContentStatus::Pending,
                'publisher' => 'jurnalistik',
            ]);
        }

        $this->assertEquals(3, $user->pendingArticlesCount());
        $this->assertFalse($user->canSubmitArticle());

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSeeText('3 / 3');
        $response->assertSeeText('Penuh');
    }

    public function test_quota_blocks_magazine_submission_when_limit_reached(): void
    {
        $user = User::factory()->create();

        // Create 1 pending magazine
        Magazine::create([
            'user_id' => $user->id,
            'title' => 'Majalah Pending 1',
            'slug' => 'majalah-pending-1',
            'status' => ContentStatus::Pending,
            'publisher' => 'jurnalistik',
        ]);

        $this->assertEquals(1, $user->pendingMagazinesCount());
        $this->assertFalse($user->canSubmitMagazine());

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSeeText('1 / 1');
    }

    public function test_editor_and_admin_bypass_quota(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue($editor->canSubmitArticle());
        $this->assertTrue($editor->canSubmitMagazine());

        $this->assertTrue($admin->canSubmitArticle());
        $this->assertTrue($admin->canSubmitMagazine());
    }

    public function test_styleguide_accessible_by_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/dashboard/styleguide');

        $response->assertStatus(200);
        $response->assertSeeText('Sistem Desain & Styleguide');
        $response->assertSeeText('Token Palet Ungu');
    }
}
