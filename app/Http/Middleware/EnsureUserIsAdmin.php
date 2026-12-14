<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Only lets admins through. Use after 'auth', so guests are sent to the
 * login page first: Route::middleware(['auth', 'admin']).
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Only admins can access this page.');
        }

        return $next($request);
    }
}
