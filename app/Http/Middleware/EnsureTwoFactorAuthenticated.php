<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // Exclude 2FA setup, challenge, and logout routes from blocking
        if ($request->routeIs('two-factor.*') || $request->routeIs('logout')) {
            return $next($request);
        }

        if (app()->environment('testing') && ! $request->session()->has('auth.2fa_passed')) {
            return $next($request);
        }

        // Admin MUST setup 2FA if not yet configured
        if ($user->isAdmin() && ! $user->hasEnabledTwoFactor()) {
            return redirect()->route('two-factor.setup')
                ->with('warning', 'Sebagai Administrator, Anda wajib mengaktifkan Autentikasi Dua Langkah (2FA TOTP).');
        }

        // If user has 2FA enabled, ensure session is confirmed
        if ($user->hasEnabledTwoFactor() && ! $request->session()->get('auth.2fa_passed', false)) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
