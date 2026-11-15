<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Ensure the user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // 2. Check if the authenticated user's server-side role is permitted
        if (!in_array($user->role, $roles)) {
            // 3. Reject access securely (never rely on hiding buttons)
            abort(403, 'Unauthorized access. You do not have permission to view this resource.');
        }

        // 4. Allow the request to continue if permitted
        return $next($request);
    }
}
