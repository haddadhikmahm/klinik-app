<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RequireTwoFactor Middleware
 * Ensures that users with 2FA enabled must complete it before accessing protected routes
 */
class RequireTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // If user has 2FA enabled but hasn't completed 2FA verification in this session
        if ($user->isTwoFactorEnabled() && !session('2fa_verified')) {
            return redirect()->route('two-factor.verify');
        }

        return $next($request);
    }
}
