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
        $staffReports = TaskWorkLog::with(['user.staffProfile', 'task.project', 'media', 'approval.reviewer'])
            ->whereDate('work_date', $date)
            ->latest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        $staffRoles = [
            'digital_marketing_staff',
            'telecalling_staff',
            'backend_staff',
            'frontend_staff',
            'accounts_staff',
            'testing_staff',
            'sales_staff',
            'support_staff',
            'developer',
            'telecaller'
        ];
        $allStaff = User::whereIn('role', $staffRoles)->where('is_active', true)->get();

        return view('admin.staff.reports', compact('staffReports', 'date', 'allStaff'));
    }
}
