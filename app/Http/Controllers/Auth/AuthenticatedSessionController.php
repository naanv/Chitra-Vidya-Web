<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        if ($user) {
            AuditLogger::log('auth.login', $user, ['ip' => $request->ip()]);

            if ($user->hasEnabledTwoFactor()) {
                $request->session()->put('auth.2fa_passed', false);

                return redirect()->route('two-factor.challenge');
            }

            if ($user->isAdmin()) {
                $request->session()->put('auth.2fa_passed', false);

                return redirect()->route('two-factor.setup')
                    ->with('warning', 'Sebagai Administrator, Anda wajib mengaktifkan Autentikasi Dua Langkah (2FA TOTP) sebelum melanjutkan.');
            }

            $request->session()->put('auth.2fa_passed', true);
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            AuditLogger::log('auth.logout', $user);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
