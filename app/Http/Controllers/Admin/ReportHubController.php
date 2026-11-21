<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallLog;
use App\Models\Invoice;
use App\Models\MaintenanceAsset;
use App\Models\StaffAttendance;
use App\Models\StaffSalary;
use App\Models\TaskWorkLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportHubController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();
        $isTeamHead = $user->isTeamHead();
        $isManager = $isSuperAdmin || $isTeamHead;

        $canViewAttendance = $isManager || $user->hasPermission('staff-tracking.view');
        $canViewSalary = $isSuperAdmin || $user->hasPermission('accounts.view');
        $canViewAssets = $isSuperAdmin || $user->hasPermission('renewal.view');
        $canViewInvoices = $isSuperAdmin || $user->hasPermission('invoice.view');
        $canViewMarketing = $isSuperAdmin || ($user->isTeamHead() && $user->hasPermission('campaign.report'));
        $canViewTelecalling = $isSuperAdmin || $user->hasPermission('telecalling.view');

        $currentMonth = Carbon::now()->format('Y-m');
        $today = Carbon::today()->toDateString();
        $carbonMonth = Carbon::now();
        $startOfMonth = $carbonMonth->copy()->startOfMonth()->toDateString();
        $endOfMonth = $carbonMonth->copy()->endOfMonth()->toDateString();
        $monthDays = $carbonMonth->daysInMonth;

        // 1. Staff Attendance Metrics
        if ($canViewAttendance) {
            $totalStaff = User::where('is_active', true)->whereHas('staffProfile')->count();
            $todayPunchedIn = StaffAttendance::whereDate('date', $today)->count();
            $monthAttendances = StaffAttendance::whereBetween('date', [$startOfMonth, $endOfMonth])->get();
            $monthPresent = $monthAttendances->where('status', 'PRESENT')->count() + ($monthAttendances->where('status', 'HALF_DAY')->count() * 0.5);
            $totalPossible = $totalStaff * $monthDays;
            $attendanceRate = $totalPossible > 0 ? round(($monthPresent / $totalPossible) * 100, 1) : 0;
            $userTodayAttendance = null;
            $userMonthPresentDays = 0;
            $userMonthActiveHours = 0;
        } else {
            $totalStaff = 0;
            $todayPunchedIn = 0;
            $attendanceRate = 0;
            // Scoped Self Attendance for Staff / Intern
            $userTodayAttendance = StaffAttendance::where('user_id', $user->id)->whereDate('date', $today)->first();
            $myAttendances = StaffAttendance::where('user_id', $user->id)->whereBetween('date', [$startOfMonth, $endOfMonth])->get();
            $userMonthPresentDays = $myAttendances->whereIn('status', ['PRESENT', 'HALF_DAY'])->count();
            $userMonthActiveHours = round($myAttendances->sum('total_active_seconds') / 3600, 1);
        }

        // 2. Salary / Payroll Metrics
        if ($canViewSalary) {
            $monthSalaries = StaffSalary::where('salary_month', $currentMonth)->get();
            $totalPayroll = $monthSalaries->sum('net_salary');
            $paidPayroll = $monthSalaries->where('payment_status', 'PAID')->sum('net_salary');
            $pendingPayroll = $monthSalaries->where('payment_status', '!=', 'PAID')->sum('net_salary');
        } else {
            $totalPayroll = 0;
            $paidPayroll = 0;
            $pendingPayroll = 0;
        }

        // 3. Maintenance Assets & Renewals
        if ($canViewAssets) {
            $allAssets = MaintenanceAsset::all();
            $totalAssets = $allAssets->count();
            $now = now();
            $in30Days = now()->addDays(30);
            $expiring30Days = $allAssets->whereBetween('expiry_date', [$now->toDateString(), $in30Days->toDateString()])->count();
            $totalRenewalVolume = $allAssets->sum('renewal_billing_amount');
        } else {
            $totalAssets = 0;
            $expiring30Days = 0;
            $totalRenewalVolume = 0;
        }

        // 4. Invoices & Billing Receivables
        if ($canViewInvoices) {
            $allInvoices = Invoice::all();
            $totalBilled = $allInvoices->sum('total_amount');
            $totalCollected = $allInvoices->sum('paid_amount');
            $totalBalanceReceivable = $allInvoices->sum('pending_balance');
        } else {
            $totalBilled = 0;
            $totalCollected = 0;
            $totalBalanceReceivable = 0;
        }

        // 5. Daily Task Work Logs
        if ($isManager) {
            $todayWorklogs = TaskWorkLog::whereDate('work_date', $today)->count();
            $pendingWorklogApprovals = TaskWorkLog::whereDoesntHave('approval')->count();
        } else {
            $todayWorklogs = TaskWorkLog::where('user_id', $user->id)->whereDate('work_date', $today)->count();
            $pendingWorklogApprovals = TaskWorkLog::where('user_id', $user->id)->whereDoesntHave('approval')->count();
        }

        // 6. Telecalling Metrics
        if ($canViewTelecalling) {
            $teleQuery = CallLog::query();
            if (!$isManager) {
                $teleQuery->where('user_id', $user->id);
            }
            $totalTelecallingCalls = (clone $teleQuery)->count();
            $connectedTelecallingCalls = (clone $teleQuery)->where(function ($q) {
                $q->where('duration_seconds', '>', 0)
                  ->orWhereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'FOLLOW_UP_SCHEDULED', 'CONVERTED']);
            })->count();
            $interestedTelecallingCalls = (clone $teleQuery)->whereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'CONVERTED'])->count();
        } else {
            $totalTelecallingCalls = 0;
            $connectedTelecallingCalls = 0;
            $interestedTelecallingCalls = 0;
        }

        return view('admin.reports.index', compact(
            'currentMonth',
            'today',
            'isManager',
            'canViewAttendance',
            'canViewSalary',
            'canViewAssets',
            'canViewInvoices',
            'canViewMarketing',
            'canViewTelecalling',
            'totalStaff',
            'todayPunchedIn',
            'attendanceRate',
            'userTodayAttendance',
            'userMonthPresentDays',
            'userMonthActiveHours',
            'totalPayroll',
            'paidPayroll',
            'pendingPayroll',
            'totalAssets',
            'expiring30Days',
            'totalRenewalVolume',
            'totalBilled',
            'totalCollected',
            'totalBalanceReceivable',
            'todayWorklogs',
            'pendingWorklogApprovals',
            'totalTelecallingCalls',
            'connectedTelecallingCalls',
            'interestedTelecallingCalls'
        ));
    }
}
