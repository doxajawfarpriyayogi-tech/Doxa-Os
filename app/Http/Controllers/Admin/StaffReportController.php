<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaskWorkLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StaffReportController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        $roleFilter = $request->get('role'); // 'head', 'staff', 'intern'
        $userId = $request->get('user_id');
        $search = $request->get('search');

        $query = TaskWorkLog::with(['user.staffProfile', 'task.project', 'media', 'approval.reviewer'])
            ->whereDate('work_date', $date);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($roleFilter === 'head') {
            $query->whereHas('user', function ($u) {
                $u->where('role', 'like', '%_head%');
            });
        } elseif ($roleFilter === 'staff') {
            $query->whereHas('user', function ($u) {
                $u->where('role', 'like', '%_staff%')->orWhereIn('role', ['developer', 'telecaller']);
            });
        } elseif ($roleFilter === 'intern') {
            $query->whereHas('user', function ($u) {
                $u->where('role', 'intern');
            });
        }

        if ($search) {
            $trimmed = trim($search);
            $query->where(function ($q) use ($trimmed) {
                $q->whereHas('user', function ($u) use ($trimmed) {
                    $u->where('name', 'like', "%{$trimmed}%")
                      ->orWhere('email', 'like', "%{$trimmed}%");
                })->orWhereHas('task', function ($t) use ($trimmed) {
                    $t->where('title', 'like', "%{$trimmed}%");
                });
            });
        }

        $staffReports = $query->latest('submitted_at')
            ->paginate(15)
            ->withQueryString();

        $allStaff = User::where('is_active', true)
            ->where(function ($q) {
                $q->where('role', 'like', '%_head%')
                  ->orWhere('role', 'like', '%_staff%')
                  ->orWhere('role', 'intern')
                  ->orWhereHas('staffProfile');
            })
            ->orderBy('name')
            ->get();

        return view('admin.staff.reports', compact(
            'staffReports',
            'date',
            'allStaff',
            'roleFilter',
            'userId',
            'search'
        ));
    }
}
