<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Enums\Publisher;
use App\Jobs\ConvertPdfToWebpJob;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MagazineCrudTest extends TestCase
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

    public function test_contributor_can_save_magazine_draft_with_only_title(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.magazines.store'), [
            'action' => 'draft',
            'title' => 'Draf Majalah Awal',
        ]);

        $magazine = Magazine::where('title', 'Draf Majalah Awal')->first();
        $this->assertNotNull($magazine);
        $this->assertEquals(ContentStatus::Draft, $magazine->status);
        $this->assertEquals($contributor->id, $magazine->user_id);

        $response->assertRedirect(route('dashboard.magazines.edit', $magazine));
    }

    public function test_draft_validation_fails_if_title_is_too_short(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.magazines.store'), [
            'action' => 'draft',
            'title' => 'ab',
        ]);

        $response->assertSessionHasErrors(['title']);
    }

    public function test_submission_requires_all_mandatory_fields(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.magazines.store'), [
            'action' => 'submit',
            'title' => 'Majalah Tidak Lengkap',
        ]);

        $response->assertSessionHasErrors([
            'edition',
            'category_id',
            'publisher',
            'description',
            'originality_confirmed',
            'pdf_file',
        ]);
    }

    public function test_reject_fake_pdf_file_disguised_as_pdf(): void
    {
        $contributor = User::factory()->create();

        // Create a PHP script disguised with a .pdf extension
        $fakePdf = UploadedFile::fake()->createWithContent('exploit.pdf', '<?php echo "evil script"; ?>');

        $response = $this->actingAs($contributor)->post(route('dashboard.magazines.store'), [
            'action' => 'submit',
            'title' => 'Majalah Eksploitasi PHP',
            'edition' => 'Vol. 1',
            'category_id' => $this->category->id,
            'publisher' => Publisher::Jurnalistik->value,
            'description' => 'Deskripsi majalah yang mencoba mengunggah payload php berbahaya.',
            'originality_confirmed' => '1',
            'pdf_file' => $fakePdf,
        ]);

        // Form validation rejects fake MIME
        $response->assertSessionHasErrors(['pdf_file']);
    }

    public function test_contributor_can_submit_valid_magazine_and_job_is_dispatched(): void
    {
        Queue::fake();

        $contributor = User::factory()->create();
        $pdf = $this->fakePdf('majalah_edisi_1.pdf', 5);

        $response = $this->actingAs($contributor)->post(route('dashboard.magazines.store'), [
            'action' => 'submit',
            'title' => 'Majalah Chitra Vidya Edisi Pertama',
            'edition' => 'Edisi 01 / 2026',
            'category_id' => $this->category->id,
            'publisher' => Publisher::Jurnalistik->value,
            'description' => 'Deskripsi lengkap edisi perdana majalah sekolah SMK Pariwisata Triatma Jaya.',
            'credit' => 'Tim Jurnalistik Chitra Vidya',
            'allow_download' => '1',
            'originality_confirmed' => '1',
            'pdf_file' => $pdf,
        ]);

        $response->assertRedirect(route('dashboard.magazines.index'));

        $magazine = Magazine::where('title', 'Majalah Chitra Vidya Edisi Pertama')->first();
        $this->assertNotNull($magazine);
        $this->assertEquals(ContentStatus::Pending, $magazine->status);
        $this->assertNotNull($magazine->pdf_path);
        Storage::disk('private')->assertExists($magazine->pdf_path);

        // Verify conversion job was queued
        Queue::assertPushed(ConvertPdfToWebpJob::class);

        // Verify review log
        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $magazine->id,
            'reviewable_type' => 'magazine',
            'to_status' => ContentStatus::Pending->value,
            'actor_id' => $contributor->id,
        ]);
    }

    public function test_contributor_cannot_exceed_pending_quota_of_one(): void
    {
        $contributor = User::factory()->create();

        // Create 1 pending magazine
        Magazine::create([
            'user_id' => $contributor->id,
            'title' => 'Majalah Pending Pertama',
            'slug' => 'majalah-pending-pertama',
            'edition' => 'Vol. 1',
            'status' => ContentStatus::Pending,
            'publisher' => 'jurnalistik',
            'pdf_path' => 'magazines/dummy.pdf',
        ]);

        $this->assertEquals(1, $contributor->pendingMagazinesCount());

        $pdf = $this->fakePdf('kedua.pdf', 3);
        $response = $this->actingAs($contributor)->post(route('dashboard.magazines.store'), [
            'action' => 'submit',
            'title' => 'Majalah Kedua Yang Ditolak Kuota',
            'edition' => 'Vol. 2',
            'category_id' => $this->category->id,
            'publisher' => Publisher::Jurnalistik->value,
            'description' => 'Deskripsi majalah kedua yang melebihi batas kuota 1.',
            'originality_confirmed' => '1',
            'pdf_file' => $pdf,
        ]);

        $response->assertSessionHasErrors(['title']);
        $this->assertDatabaseMissing('magazines', ['title' => 'Majalah Kedua Yang Ditolak Kuota']);
    }

    public function test_contributor_can_retract_pending_magazine_to_draft(): void
    {
        $contributor = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $contributor->id,
            'title' => 'Majalah Mau Ditarik',
            'slug' => 'majalah-mau-ditarik',
            'edition' => 'Vol. 1',
            'status' => ContentStatus::Pending,
            'publisher' => 'jurnalistik',
            'pdf_path' => 'magazines/dummy.pdf',
        ]);

        $response = $this->actingAs($contributor)->post(route('dashboard.magazines.retract', $magazine));

        $response->assertRedirect(route('dashboard.magazines.index'));
        $this->assertEquals(ContentStatus::Draft, $magazine->fresh()->status);

        $this->assertDatabaseHas('review_logs', [
            'reviewable_id' => $magazine->id,
            'reviewable_type' => 'magazine',
            'to_status' => ContentStatus::Draft->value,
            'actor_id' => $contributor->id,
        ]);
    }
}
