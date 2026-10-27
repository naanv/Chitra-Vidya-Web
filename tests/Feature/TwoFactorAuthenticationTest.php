<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_redirected_to_2fa_setup_after_login_if_not_enabled(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('two-factor.setup'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_with_2fa_enabled_is_redirected_to_challenge(): void
    {
        /** @var Google2FA $google2fa */
        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey();

        $user = User::factory()->editor()->create([
            'password' => Hash::make('password123'),
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => encrypt(json_encode(['REC-CODE-12345'])),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('two-factor.challenge'));
    }

    public function test_user_can_confirm_2fa_setup_with_valid_code(): void
    {
        $user = User::factory()->create();

        /** @var Google2FA $google2fa */
        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey();
        $user->forceFill(['two_factor_secret' => $secret])->save();

        $code = $google2fa->getCurrentOtp($secret);

        $response = $this->actingAs($user)->post(route('two-factor.confirm'), [
            'code' => $code,
        ]);

        $response->assertRedirect(route('two-factor.recovery-codes'));

        $user->refresh();
        $this->assertTrue($user->hasEnabledTwoFactor());
        $this->assertNotNull($user->two_factor_confirmed_at);
        $this->assertNotEmpty($user->two_factor_recovery_codes);
    }

    public function test_user_cannot_confirm_2fa_with_invalid_code(): void
    {
        $user = User::factory()->create();

        /** @var Google2FA $google2fa */
        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey();
        $user->forceFill(['two_factor_secret' => $secret])->save();

        $response = $this->actingAs($user)->post(route('two-factor.confirm'), [
            'code' => '000000',
        ]);

        $response->assertSessionHasErrors(['code']);
        $user->refresh();
        $this->assertFalse($user->hasEnabledTwoFactor());
    }

    public function test_user_can_verify_challenge_with_valid_totp(): void
    {
        /** @var Google2FA $google2fa */
        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey();

        $user = User::factory()->create([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => encrypt(json_encode(['REC-1'])),
        ]);

        $validOtp = $google2fa->getCurrentOtp($secret);

        $response = $this->actingAs($user)
            ->withSession(['auth.2fa_passed' => false])
            ->post(route('two-factor.challenge.verify'), [
                'code' => $validOtp,
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertTrue(session('auth.2fa_passed'));
    }

    public function test_user_can_verify_challenge_with_recovery_code(): void
    {
        /** @var Google2FA $google2fa */
        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey();

        $user = User::factory()->create([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => encrypt(json_encode(['RECOVERY-CODE-TEST'])),
        ]);

        $response = $this->actingAs($user)
            ->withSession(['auth.2fa_passed' => false])
            ->post(route('two-factor.challenge.verify'), [
                'recovery_code' => 'RECOVERY-CODE-TEST',
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertTrue(session('auth.2fa_passed'));

        // Verify recovery code was consumed
        $user->refresh();
        $remaining = json_decode(decrypt($user->two_factor_recovery_codes), true);
        $this->assertNotContains('RECOVERY-CODE-TEST', $remaining);
    }

    public function test_admin_cannot_disable_2fa(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('password123'),
            'two_factor_secret' => 'SECRETKEY',
            'two_factor_confirmed_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('two-factor.disable'), [
                'current_password' => 'password123',
            ]);

        $response->assertStatus(403);
        $admin->refresh();
        $this->assertTrue($admin->hasEnabledTwoFactor());
    }

    public function test_non_admin_can_disable_2fa(): void
    {
        $user = User::factory()->editor()->create([
            'password' => Hash::make('password123'),
            'two_factor_secret' => 'SECRETKEY',
            'two_factor_confirmed_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->delete(route('two-factor.disable'), [
                'current_password' => 'password123',
            ]);

        $response->assertRedirect(route('profile.edit'));
        $user->refresh();
        $this->assertFalse($user->hasEnabledTwoFactor());
        $this->assertNull($user->two_factor_secret);
    }
}
