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
        $currentMonth = Carbon::now()->format('Y-m');
        $today = Carbon::today()->toDateString();

        // 1. Staff & HR Metrics
        $totalStaff = User::where('is_active', true)->whereHas('staffProfile')->count();
        $todayPunchedIn = StaffAttendance::whereDate('date', $today)->count();
        
        $carbonMonth = Carbon::now();
        $startOfMonth = $carbonMonth->copy()->startOfMonth()->toDateString();
        $endOfMonth = $carbonMonth->copy()->endOfMonth()->toDateString();
        $monthDays = $carbonMonth->daysInMonth;

        $monthAttendances = StaffAttendance::whereBetween('date', [$startOfMonth, $endOfMonth])->get();
        $monthPresent = $monthAttendances->where('status', 'PRESENT')->count() + ($monthAttendances->where('status', 'HALF_DAY')->count() * 0.5);
        $totalPossible = $totalStaff * $monthDays;
        $attendanceRate = $totalPossible > 0 ? round(($monthPresent / $totalPossible) * 100, 1) : 0;

        // 2. Salary / Payroll Metrics
        $monthSalaries = StaffSalary::where('salary_month', $currentMonth)->get();
        $totalPayroll = $monthSalaries->sum('net_salary');
        $paidPayroll = $monthSalaries->where('payment_status', 'PAID')->sum('net_salary');
        $pendingPayroll = $monthSalaries->where('payment_status', '!=', 'PAID')->sum('net_salary');

        // 3. Maintenance Assets & Renewals
        $allAssets = MaintenanceAsset::all();
        $totalAssets = $allAssets->count();
        $now = now();
        $in30Days = now()->addDays(30);
        $expiring30Days = $allAssets->whereBetween('expiry_date', [$now->toDateString(), $in30Days->toDateString()])->count();
        $totalRenewalVolume = $allAssets->sum('renewal_billing_amount');

        // 4. Invoices & Billing Receivables
        $allInvoices = Invoice::all();
        $totalBilled = $allInvoices->sum('total_amount');
        $totalCollected = $allInvoices->sum('paid_amount');
        $totalBalanceReceivable = $allInvoices->sum('pending_balance');

        // 5. Daily Task Work Logs
        $todayWorklogs = TaskWorkLog::whereDate('work_date', $today)->count();
        $pendingWorklogApprovals = TaskWorkLog::whereDoesntHave('approval')->count();

        // 6. Telecalling Metrics
        $totalTelecallingCalls = CallLog::count();
        $connectedTelecallingCalls = CallLog::where(function ($q) {
            $q->where('duration_seconds', '>', 0)
              ->orWhereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'FOLLOW_UP_SCHEDULED', 'CONVERTED']);
        })->count();
        $interestedTelecallingCalls = CallLog::whereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'CONVERTED'])->count();

        return view('admin.reports.index', compact(
            'currentMonth',
            'today',
            'totalStaff',
            'todayPunchedIn',
            'attendanceRate',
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
