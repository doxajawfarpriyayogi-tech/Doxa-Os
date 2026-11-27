<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);

        $middleware->validateCsrfTokens(except: [
            'admin/staff/attendance/tab-close',
        ]);

        $middleware->redirectTo(
            guests: '/login',
            users: '/admin/dashboard'
        );

        $middleware->alias([
            'business.scope' => \App\Http\Middleware\BelongsToBusinessScopeMiddleware::class,
            'zero.trust' => \App\Http\Middleware\ZeroTrustRolePermissionMiddleware::class,
            'staff.heartbeat' => \App\Http\Middleware\StaffActivityHeartbeatMiddleware::class,
            'logout.report.gate' => \App\Http\Middleware\LogoutReportGateMiddleware::class,
            'audit.trail' => \App\Http\Middleware\AuditTrailMiddleware::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function ($response, $e, $request) {
            if ($response->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Your session has expired. Please refresh the page and try again.',
                    ], 419);
                }

                return redirect()->route('login')->with('warning', '⚠️ Your session expired. Please sign in again.');
            }

            return $response;
        });
    })->create();
