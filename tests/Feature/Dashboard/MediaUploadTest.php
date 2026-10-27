<?php

namespace Tests\Feature\Dashboard;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_upload_inline_media(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $file = $this->fakeImage('test_inline.png');

        $response = $this->actingAs($user)->postJson(route('dashboard.media.upload'), [
            'file' => $file,
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['location', 'url', 'path', 'id']);

        $location = $response->json('location');
        $this->assertStringStartsWith('/storage/media/', $location);

        $this->assertDatabaseHas('media_files', [
            'user_id' => $user->id,
            'path' => $response->json('path'),
        ]);
    }
}
