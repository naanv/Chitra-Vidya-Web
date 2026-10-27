<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_create_category(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->post(route('dashboard.categories.store'), [
            'name' => 'Kategori Baru',
            'type' => CategoryType::Berita->value,
            'sort_order' => 10,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => 'Kategori Baru',
            'slug' => 'kategori-baru',
            'type' => CategoryType::Berita->value,
        ]);
    }

    public function test_editor_can_delete_category(): void
    {
        $editor = User::factory()->editor()->create();
        $category = Category::create([
            'name' => 'Kategori Lama',
            'slug' => 'kategori-lama',
            'type' => CategoryType::Berita->value,
        ]);

        $response = $this->actingAs($editor)->delete(route('dashboard.categories.destroy', $category));

        $response->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_contributor_cannot_manage_categories(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.categories.store'), [
            'name' => 'Ilegal Kategori',
            'type' => 'berita',
        ]);

        $response->assertStatus(403);
    }
}
