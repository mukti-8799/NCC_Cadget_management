<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Ensure the authenticated user has the required role.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (! $user) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Authentication required.'], 401);
            }

            return redirect()->route('login')
                ->with('error', 'Please sign in to continue.');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }

            $redirectRoute = $user->isAdmin() ? 'cadets.index' : 'user.portal';

            return redirect()->route($redirectRoute)
                ->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }
}
