<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access this section.');
        }

        $user = Auth::user();

        // If no specific roles passed, allow authenticated user
        if (empty($roles)) {
            return $next($request);
        }

        // Check if user's role matches any of the required roles
        if (!in_array($user->role, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized action. Required role: ' . implode(' or ', $roles),
                ], 403);
            }

            abort(403, 'Unauthorized access. Your role (' . strtoupper($user->role) . ') does not have permission to access this resource.');
        }

        return $next($request);
    }
}
