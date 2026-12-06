<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API: только role=user. Админ с токеном получает 403 Forbidden for you.
 */
class EnsureUserRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'admin') {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        return $next($request);
    }
}
