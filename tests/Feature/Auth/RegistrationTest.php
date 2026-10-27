<?php

namespace Tests\Feature\Auth;

use App\Enums\AccountType;
use App\Enums\UserRole;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::set('invite_code', 'CHITRAVIDYA2026');
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_with_valid_invite_code(): void
    {
        $response = $this->post('/register', [
            'name' => 'Wayan Siswa',
            'email' => 'wayan@example.com',
            'tipe_akun' => 'siswa',
            'kelas_atau_mapel' => 'XI Perhotelan 1',
            'invite_code' => 'CHITRAVIDYA2026',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'wayan@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals(UserRole::Kontributor, $user->role);
        $this->assertEquals(AccountType::Siswa, $user->tipe_akun);
        $this->assertTrue($user->is_active);

        // Verify Audit Log
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'auth.register',
        ]);
    }

    public function test_registration_fails_without_invite_code(): void
    {
        $response = $this->post('/register', [
            'name' => 'Tanpa Kode',
            'email' => 'tanpa@example.com',
            'tipe_akun' => 'siswa',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('invite_code');
        $this->assertGuest();
    }

    public function test_registration_fails_with_invalid_invite_code(): void
    {
        $response = $this->post('/register', [
            'name' => 'Kode Salah',
            'email' => 'kodesalah@example.com',
            'tipe_akun' => 'guru',
            'invite_code' => 'KODESALAH999',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('invite_code');
        $this->assertGuest();
    }
}
