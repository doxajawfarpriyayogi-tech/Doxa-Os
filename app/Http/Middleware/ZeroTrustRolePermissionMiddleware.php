<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ZeroTrustRolePermissionMiddleware
{
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['account' => 'Your account has been deactivated.']);
        }

        // Super admin bypasses all role checks
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // Check if user role is in allowed list
        if (!empty($allowedRoles) && !in_array($user->role, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'forbidden', 'message' => 'Zero-Trust: Access Denied for your role.'], 403);
            }
            abort(403, 'Unauthorized access: Zero-Trust Security blocks this resource for role [' . $user->role . '].');
        }

        return $next($request);
    }
}
