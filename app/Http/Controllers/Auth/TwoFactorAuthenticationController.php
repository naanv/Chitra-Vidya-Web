<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthenticationController extends Controller
{
    /**
     * Show the 2FA setup screen with QR code and secret.
     */
    public function setup(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasEnabledTwoFactor()) {
            return redirect()->route('profile.edit')
                ->with('status', '2fa-already-enabled');
        }

        /** @var Google2FA $google2fa */
        $google2fa = app(Google2FA::class);

        if (empty($user->two_factor_secret)) {
            $user->forceFill([
                'two_factor_secret' => $google2fa->generateSecretKey(),
            ])->save();
        }

        $qrCodeSvg = \Google2FA::getQRCodeInline(
            config('app.name', 'Chitra Vidya'),
            $user->email,
            $user->two_factor_secret
        );

        return view('auth.two-factor-setup', [
            'user' => $user,
            'qrCodeSvg' => $qrCodeSvg,
            'secret' => $user->two_factor_secret,
        ]);
    }

    /**
     * Confirm 2FA setup by validating a submitted OTP code.
     */
    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => 'Kode autentikasi 6 digit wajib diisi.',
            'code.size' => 'Kode autentikasi harus terdiri dari 6 digit.',
        ]);

        $user = $request->user();

        /** @var Google2FA $google2fa */
        $google2fa = app(Google2FA::class);

        $valid = $google2fa->verifyKey($user->two_factor_secret, $request->input('code'));

        if (! $valid) {
            throw ValidationException::withMessages([
                'code' => 'Kode autentikasi tidak valid atau sudah kedaluwarsa. Silakan coba lagi.',
            ]);
        }

        $recoveryCodes = Collection::times(8, function () {
            return Str::random(10).'-'.Str::random(10);
        })->all();

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ])->save();

        $request->session()->put('auth.2fa_passed', true);

        AuditLogger::log('auth.2fa_enabled', $user, [], $user);

        return redirect()->route('two-factor.recovery-codes')
            ->with('status', '2fa-enabled-successfully')
            ->with('raw_recovery_codes', $recoveryCodes);
    }

    /**
     * Display the recovery codes screen.
     */
    public function showRecoveryCodes(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasEnabledTwoFactor()) {
            return redirect()->route('profile.edit');
        }

        $rawCodes = $request->session()->get('raw_recovery_codes');
        if (! $rawCodes && ! empty($user->two_factor_recovery_codes)) {
            try {
                $rawCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);
            } catch (\Throwable $e) {
                $rawCodes = [];
            }
        }

        return view('auth.two-factor-recovery-codes', [
            'recoveryCodes' => $rawCodes ?: [],
        ]);
    }

    /**
     * Regenerate new recovery codes.
     */
    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasEnabledTwoFactor()) {
            return redirect()->route('profile.edit');
        }

        $recoveryCodes = Collection::times(8, function () {
            return Str::random(10).'-'.Str::random(10);
        })->all();

        $user->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ])->save();

        AuditLogger::log('auth.2fa_recovery_codes_regenerated', $user, [], $user);

        return redirect()->route('two-factor.recovery-codes')
            ->with('status', 'recovery-codes-regenerated')
            ->with('raw_recovery_codes', $recoveryCodes);
    }

    /**
     * Disable 2FA (Only allowed for non-admin users, admin is strictly mandatory).
     */
    public function disable(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            abort(403, 'Administrator wajib menggunakan Autentikasi Dua Langkah (2FA) dan tidak dapat menonaktifkannya.');
        }

        $request->validate([
            'current_password' => ['required', 'string'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk menonaktifkan 2FA.',
        ]);

        if (! Hash::check($request->input('current_password'), $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Kata sandi yang Anda masukkan salah.',
            ]);
        }

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_recovery_codes' => null,
        ])->save();

        AuditLogger::log('auth.2fa_disabled', $user, [], $user);

        return redirect()->route('profile.edit')
            ->with('status', '2fa-disabled');
    }

    /**
     * Show the 2FA login challenge form.
     */
    public function showChallenge(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasEnabledTwoFactor() || $request->session()->get('auth.2fa_passed', false)) {
            return redirect()->route('dashboard');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify the 2FA challenge via code or recovery code.
     */
    public function verifyChallenge(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasEnabledTwoFactor()) {
            return redirect()->route('dashboard');
        }

        $code = $request->input('code');
        $recoveryCode = $request->input('recovery_code');

        if (! empty($code)) {
            /** @var Google2FA $google2fa */
            $google2fa = app(Google2FA::class);

            if ($google2fa->verifyKey($user->two_factor_secret, $code)) {
                $request->session()->put('auth.2fa_passed', true);
                AuditLogger::log('auth.2fa_challenge_passed', $user, ['method' => 'totp'], $user);

                return redirect()->intended(route('dashboard'));
            }

            throw ValidationException::withMessages([
                'code' => 'Kode autentikasi tidak valid atau telah kedaluwarsa.',
            ]);
        }

        if (! empty($recoveryCode)) {
            try {
                $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true) ?: [];
            } catch (\Throwable $e) {
                $recoveryCodes = [];
            }

            $trimmedCode = trim($recoveryCode);
            if (in_array($trimmedCode, $recoveryCodes, true)) {
                // Remove the used recovery code
                $recoveryCodes = array_values(array_filter($recoveryCodes, fn ($c) => $c !== $trimmedCode));
                $user->forceFill([
                    'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
                ])->save();

                $request->session()->put('auth.2fa_passed', true);
                AuditLogger::log('auth.2fa_challenge_passed', $user, ['method' => 'recovery_code'], $user);

                return redirect()->intended(route('dashboard'));
            }

            throw ValidationException::withMessages([
                'recovery_code' => 'Kode pemulihan yang Anda masukkan tidak valid atau sudah pernah digunakan.',
            ]);
        }

        throw ValidationException::withMessages([
            'code' => 'Harap masukkan kode autentikasi atau kode pemulihan.',
        ]);
    }
}
