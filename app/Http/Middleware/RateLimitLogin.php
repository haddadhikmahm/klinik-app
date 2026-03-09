<?php

namespace App\Http\Middleware;

use App\Models\LoginAttempt;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RateLimitLogin Middleware
 * Prevents brute force attacks by rate limiting login attempts
 */
class RateLimitLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $ipAddress = $request->ip();

        if (LoginAttempt::isIpRateLimited($ipAddress, maxAttempts: 5, minutes: 15)) {
            return response()->json([
                'message' => 'Too many login attempts. Please try again in 15 minutes.',
            ], 429);
        }

        return $next($request);
    }
}
