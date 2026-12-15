<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // 404, not 403: don't advertise that /admin exists to people who aren't admins.
        abort_unless($user && $user->role === $role, 404);

        return $next($request);
    }
}
