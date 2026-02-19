<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $userRole = $request->user()?->role;

        foreach ($roles as $role) {
            if ($userRole === UserRole::from($role)) {
                return $next($request);
            }
        }

        abort(403);
    }
}
