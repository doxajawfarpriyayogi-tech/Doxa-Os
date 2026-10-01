<?php

namespace App\Http\Middleware;

use App\Models\TaskWorkLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogoutReportGateMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Roles exempt from daily developer work reports
        if (in_array($user->role, ['super_admin', 'client', 'digital_partner', 'sub_admin_accounts', 'accountant'], true)) {
            return $next($request);
        }

        $today = Carbon::today()->toDateString();
        $hasReport = TaskWorkLog::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->exists();

        if (!$hasReport) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'locked',
                    'message' => 'Logout Locked: You must submit today\'s Daily Work Report before signing out.'
                ], 423);
            }

            return redirect()->route('admin.staff.worklog.create')
                ->with('warning', '⚠️ Logout Locked: You cannot sign out without submitting today\'s work report.');
        }

        return $next($request);
    }
}
