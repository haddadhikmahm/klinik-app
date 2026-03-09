<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckPermission Middleware
 * Verifies that the authenticated user has the required permission
 */
class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission = null): Response
    {
        if (!$permission) {
            return $next($request);
        }

        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $permissions = explode('|', $permission);

        foreach ($permissions as $perm) {
            if (auth()->user()->hasPermission($perm)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized. You do not have the required permission.');
    }
}
