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

class PublicMagazineTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Edisi Tahunan',
            'slug' => 'edisi-tahunan',
            'type' => CategoryType::Majalah,
            'sort_order' => 1,
        ]);

        Storage::fake('private');
        Storage::fake('public');
    }

    public function test_public_user_can_view_published_magazines_list(): void
    {
        $author = User::factory()->create();

        Magazine::create([
            'user_id' => $author->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Edisi Terbit Publik',
            'slug' => 'majalah-edisi-terbit-publik',
            'edition' => 'Vol. 10',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi majalah yang sudah terbit.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'pdf_path' => 'magazines/sample.pdf',
        ]);

        $response = $this->get(route('magazines.index'));

        $response->assertOk();
        $response->assertSeeText('Majalah Edisi Terbit Publik');
        $response->assertSeeText('Vol. 10');
    }

    public function test_guest_cannot_view_unpublished_magazine_flipbook(): void
    {
        $author = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $author->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Masih Pending',
            'slug' => 'majalah-masih-pending',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi.',
            'status' => ContentStatus::Pending,
            'pdf_path' => 'magazines/sample.pdf',
        ]);

        $response = $this->get(route('magazines.show', $magazine->slug));

        $response->assertForbidden();
    }

    public function test_author_can_view_their_own_unpublished_magazine_flipbook(): void
    {
        $author = User::factory()->create();

        $magazine = Magazine::create([
            'user_id' => $author->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Draf Milik Sendiri',
            'slug' => 'majalah-draf-milik-sendiri',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi draf.',
            'status' => ContentStatus::Draft,
            'pdf_path' => 'magazines/sample.pdf',
        ]);

        $response = $this->actingAs($author)->get(route('magazines.show', $magazine->slug));

        $response->assertOk();
        $response->assertSeeText('Majalah Draf Milik Sendiri');
    }

    public function test_guest_cannot_download_pdf_when_allow_download_is_false(): void
    {
        $author = User::factory()->create();

        Storage::disk('private')->put('magazines/no-download.pdf', '%PDF-1.4 sample content');

        $magazine = Magazine::create([
            'user_id' => $author->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Tanpa Izin Unduh',
            'slug' => 'majalah-tanpa-izin-unduh',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'allow_download' => false,
            'pdf_path' => 'magazines/no-download.pdf',
        ]);

        $response = $this->get(route('magazines.download', $magazine->slug));

        $response->assertForbidden();
    }

    public function test_guest_can_download_pdf_when_allow_download_is_true(): void
    {
        $author = User::factory()->create();

        Storage::disk('private')->put('magazines/downloadable.pdf', '%PDF-1.4 valid downloadable pdf content');

        $magazine = Magazine::create([
            'user_id' => $author->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Boleh Diunduh',
            'slug' => 'majalah-boleh-diunduh',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'allow_download' => true,
            'pdf_path' => 'magazines/downloadable.pdf',
        ]);

        $response = $this->get(route('magazines.download', $magazine->slug));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_pending_pdf_download_is_forbidden_for_anonymous_visitor(): void
    {
        $author = User::factory()->create();

        Storage::disk('private')->put('magazines/pending.pdf', '%PDF-1.4 pending pdf');

        $magazine = Magazine::create([
            'user_id' => $author->id,
            'category_id' => $this->category->id,
            'title' => 'Majalah Pending Dilarang Unduh',
            'slug' => 'majalah-pending-dilarang-unduh',
            'edition' => 'Vol. 1',
            'publisher' => 'jurnalistik',
            'description' => 'Deskripsi.',
            'status' => ContentStatus::Pending,
            'allow_download' => true,
            'pdf_path' => 'magazines/pending.pdf',
        ]);

        $response = $this->get(route('magazines.download', $magazine->slug));

        $response->assertForbidden();
    }
}
