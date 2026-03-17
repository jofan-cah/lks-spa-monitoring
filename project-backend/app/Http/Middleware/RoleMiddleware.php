<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        if (!in_array($user->role->name, $roles)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized. Required role: ' . implode(', ', $roles)], 403);
        }

        return $next($request);
    }
}
