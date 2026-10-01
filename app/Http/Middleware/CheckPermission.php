<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$permissions
     */
    public function handle(Request $request, Closure $next, ...$permissions): Response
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
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Your account has been deactivated.'], 403);
            }
            return redirect()->route('login')->withErrors(['account' => 'Your account has been deactivated.']);
        }

        // Super Admin bypasses all granular permission checks
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        if (!empty($permissions)) {
            // Check if user has any of the required permissions
            if (!$user->hasAnyPermission($permissions)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'forbidden',
                        'message' => 'Zero-Trust RBAC: You do not possess the required permission [' . implode(', ', $permissions) . '].'
                    ], 403);
                }

                $previousUrl = url()->previous();
                $currentUrl = url()->current();
                $redirectUrl = ($previousUrl && $previousUrl !== $currentUrl) ? $previousUrl : route('admin.dashboard');

                return redirect($redirectUrl)->with('error', 'Zero-Trust RBAC: Access Denied. Required permission: ' . implode(', ', $permissions));
            }
        }

        return $next($request);
    }
}
