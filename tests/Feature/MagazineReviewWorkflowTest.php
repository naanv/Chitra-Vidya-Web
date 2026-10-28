<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MagazineReviewWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Edisi Khusus',
            'slug' => 'edisi-khusus',
            'type' => CategoryType::Majalah,
            'sort_order' => 1,
        ]);

        Storage::fake('private');
        Storage::fake('public');
    }

    public function test_editor_can_approve_magazine_and_pages_are_published(): void
    {
        $editor = User::factory()->editor()->create();
        $contributor = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Siap Terbit',
            'slug' => 'majalah-siap-terbit',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi majalah siap terbit.',
            'status' => ContentStatus::Pending,
            'pdf_path' => 'magazines/test.pdf',
            'page_count' => 2,
        ]);

        $editor->publishers()->sync([$magazine->publisher_id]);

        // Place stub pages in private storage
        Storage::disk('private')->put("magazines/{$magazine->id}/pages/page-1.webp", 'page1');
        Storage::disk('private')->put("magazines/{$magazine->id}/pages/page-2.webp", 'page2');

        $response = $this->actingAs($editor)->post(route('dashboard.review.magazine.submit', $magazine), [
            'action' => 'approve',
            'note' => 'Layout dan isi sudah sangat baik.',
        ]);

        $response->assertRedirect(route('dashboard.review.index'));

        $fresh = $magazine->fresh();
        $this->assertEquals(ContentStatus::Published, $fresh->status);
        $this->assertNotNull($fresh->published_at);
        $this->assertEquals($editor->id, $fresh->reviewed_by);

        // Verify pages copied to public storage
        Storage::disk('public')->assertExists("magazines/{$magazine->slug}/pages/page-1.webp");
        Storage::disk('public')->assertExists("magazines/{$magazine->slug}/pages/page-2.webp");

        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $magazine->id,
            'reviewable_type' => 'magazine',
            'actor_id' => $editor->id,
            'to_status' => ContentStatus::Published->value,
            'note' => 'Layout dan isi sudah sangat baik.',
        ]);
    }

    public function test_editor_can_request_revision_with_mandatory_note(): void
    {
        $editor = User::factory()->editor()->create();
        $contributor = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Perlu Revisi',
            'slug' => 'majalah-perlu-revisi',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi majalah.',
            'status' => ContentStatus::Pending,
            'pdf_path' => 'magazines/test.pdf',
        ]);

        $editor->publishers()->sync([$magazine->publisher_id]);

        $response = $this->actingAs($editor)->post(route('dashboard.review.magazine.submit', $magazine), [
            'action' => 'revision',
            'note' => 'Mohon tambahkan daftar redaksi dan perbaiki resolusi foto di halaman 4.',
        ]);

        $response->assertRedirect(route('dashboard.review.index'));

        $fresh = $magazine->fresh();
        $this->assertEquals(ContentStatus::RevisionRequested, $fresh->status);

        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $magazine->id,
            'reviewable_type' => 'magazine',
            'actor_id' => $editor->id,
            'to_status' => ContentStatus::RevisionRequested->value,
        ]);
    }

    public function test_revision_fails_if_note_is_missing(): void
    {
        $editor = User::factory()->editor()->create();
        $contributor = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Revisi Tanpa Catatan',
            'slug' => 'majalah-revisi-tanpa-catatan',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi majalah.',
            'status' => ContentStatus::Pending,
            'pdf_path' => 'magazines/test.pdf',
        ]);

        $editor->publishers()->sync([$magazine->publisher_id]);

        $response = $this->actingAs($editor)->post(route('dashboard.review.magazine.submit', $magazine), [
            'action' => 'revision',
            'note' => '',
        ]);

        $response->assertSessionHasErrors(['note']);
    }

    public function test_editor_can_reject_magazine_with_reason(): void
    {
        $editor = User::factory()->editor()->create();
        $contributor = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Ditolak',
            'slug' => 'majalah-ditolak',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi majalah.',
            'status' => ContentStatus::Pending,
            'pdf_path' => 'magazines/test.pdf',
        ]);

        $editor->publishers()->sync([$magazine->publisher_id]);

        $response = $this->actingAs($editor)->post(route('dashboard.review.magazine.submit', $magazine), [
            'action' => 'reject',
            'note' => 'Konten tidak memenuhi standar penerbitan majalah sekolah.',
        ]);

        $response->assertRedirect(route('dashboard.review.index'));
        $this->assertEquals(ContentStatus::Rejected, $magazine->fresh()->status);
    }

    public function test_contributor_cannot_review_magazine(): void
    {
        $contributor = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $contributor->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Peninjauan Ilegal',
            'slug' => 'majalah-peninjauan-ilegal',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi.',
            'status' => ContentStatus::Pending,
            'pdf_path' => 'magazines/test.pdf',
        ]);

        $response = $this->actingAs($contributor)->post(route('dashboard.review.magazine.submit', $magazine), [
            'action' => 'approve',
            'note' => 'Menyetujui karya sendiri secara ilegal.',
        ]);

        $response->assertForbidden();
    }
}
