<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next, string $role = 'admin'): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        $userRole = (string) ($user->role ?? 'user');

        if ($userRole !== $role) {
            abort(403, 'Forbidden: insufficient role.');
        }

        /** @var Response $response */
        $response = $next($request);

        return $response;
    }
}
