<?php

namespace Tests\Feature;

use App\Actions\User\UpdateUserRoleAction;
use App\Enums\AccountType;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsAndUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_site_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard.settings.index'));
        $response->assertStatus(200);
        $response->assertSeeText('Pengaturan Situs');

        $updateResponse = $this->actingAs($admin)->put(route('dashboard.settings.update'), [
            'site_name' => 'Chitra Vidya Digital',
            'publisher_name' => 'Redaksi Jurnalistik & OSIS TJ STAR',
            'school_name' => 'SMK Pariwisata Triatma Jaya Badung',
            'osis_name' => 'OSIS TJ STAR',
            'school_url' => 'https://smktriatmajaya.sch.id',
            'invite_code' => 'BARU2026',
            'contact_email' => 'kontak@chitravidya.sch.id',
            'contact_phone' => '081234567890',
        ]);

        $updateResponse->assertRedirect();
        $this->assertEquals('Chitra Vidya Digital', SiteSetting::get('site_name'));
        $this->assertEquals('BARU2026', SiteSetting::get('invite_code'));
    }

    public function test_non_admin_cannot_access_site_settings(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get(route('dashboard.settings.index'));
        $response->assertStatus(403);

        $putResponse = $this->actingAs($editor)->put(route('dashboard.settings.update'), [
            'site_name' => 'Hacked',
            'publisher_name' => 'Hacked',
            'school_name' => 'Hacked',
            'osis_name' => 'Hacked',
            'invite_code' => 'HACK',
        ]);
        $putResponse->assertStatus(403);
    }

    public function test_admin_can_view_users_list_and_update_role(): void
    {
        $admin = User::factory()->admin()->create();
        $contributor = User::factory()->create(['name' => 'Siswa Kontributor']);

        $response = $this->actingAs($admin)->get(route('dashboard.users.index'));
        $response->assertStatus(200);
        $response->assertSeeText('Siswa Kontributor');

        $roleResponse = $this->actingAs($admin)->patch(route('dashboard.users.update-role', $contributor), [
            'role' => UserRole::Editor->value,
        ]);

        $roleResponse->assertRedirect();
        $contributor->refresh();
        $this->assertEquals(UserRole::Editor, $contributor->role);
    }

    public function test_admin_cannot_demote_last_active_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->expectException(AuthorizationException::class);

        $action = app(UpdateUserRoleAction::class);
        $action->execute($admin, $admin, UserRole::Editor);
    }

    public function test_admin_can_toggle_user_active_status(): void
    {
        $admin = User::factory()->admin()->create();
        $contributor = User::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->post(route('dashboard.users.toggle-active', $contributor));
        $response->assertRedirect();

        $contributor->refresh();
        $this->assertFalse($contributor->is_active);

        // Toggle back to active
        $response = $this->actingAs($admin)->post(route('dashboard.users.toggle-active', $contributor));
        $contributor->refresh();
        $this->assertTrue($contributor->is_active);
    }

    public function test_admin_can_view_audit_logs(): void
    {
        $admin = User::factory()->admin()->create();

        AuditLogger::log('test.action', null, ['foo' => 'bar'], $admin);

        $response = $this->actingAs($admin)->get(route('dashboard.audit-logs.index'));
        $response->assertStatus(200);
        $response->assertSeeText('test.action');
        $response->assertSeeText($admin->name);
    }

    public function test_non_admin_cannot_view_audit_logs(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get(route('dashboard.audit-logs.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_create_user_screen(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard.users.create'));
        $response->assertStatus(200);
        $response->assertSeeText('Buat Akun Pengguna Baru');
    }

    public function test_admin_can_create_new_user(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('dashboard.users.store'), [
            'name' => 'Wayan Baru',
            'email' => 'wayan.baru@chitravidya.sch.id',
            'role' => UserRole::Editor->value,
            'tipe_akun' => AccountType::Siswa->value,
            'kelas_atau_mapel' => 'XI Perhotelan 1',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('dashboard.users.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'name' => 'Wayan Baru',
            'email' => 'wayan.baru@chitravidya.sch.id',
            'role' => UserRole::Editor->value,
            'tipe_akun' => AccountType::Siswa->value,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'user.created',
        ]);
    }

    public function test_non_admin_cannot_create_user(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get(route('dashboard.users.create'));
        $response->assertStatus(403);

        $postResponse = $this->actingAs($editor)->post(route('dashboard.users.store'), [
            'name' => 'Hacked User',
            'email' => 'hack@chitravidya.sch.id',
            'role' => UserRole::Admin->value,
            'tipe_akun' => AccountType::Siswa->value,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $postResponse->assertStatus(403);
    }

    public function test_admin_can_delete_user_without_content(): void
    {
        $admin = User::factory()->admin()->create();
        $userToDelete = User::factory()->create([
            'name' => 'Akun Dihapus',
            'email' => 'dihapus@chitravidya.sch.id',
        ]);

        $response = $this->actingAs($admin)->delete(route('dashboard.users.destroy', $userToDelete));
        $response->assertRedirect(route('dashboard.users.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseMissing('users', [
            'id' => $userToDelete->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'user.deleted',
        ]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->delete(route('dashboard.users.destroy', $admin));
        $response->assertStatus(403);

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
        ]);
    }

    public function test_admin_cannot_delete_user_with_articles(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();

        Article::create([
            'user_id' => $author->id,
            'title' => 'Berita Penulis',
            'slug' => 'berita-penulis',
            'status' => 'draft',
            'publisher' => 'jurnalistik',
        ]);

        $response = $this->actingAs($admin)->delete(route('dashboard.users.destroy', $author));
        $response->assertSessionHasErrors(['user']);

        $this->assertDatabaseHas('users', [
            'id' => $author->id,
        ]);
    }
}
