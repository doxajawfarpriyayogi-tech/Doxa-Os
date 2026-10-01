<?php

namespace App\Services\Reporting;

use App\Models\Invoice;
use App\Models\Lead;
use App\Models\MaintenanceAsset;
use App\Models\Payment;
use App\Models\PettyCashEntry;
use App\Models\Project;
use App\Models\StaffAttendance;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardAnalyticsService
{
    public function get360Metrics(int $businessId): array
    {
        $today = Carbon::today()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        // 1. Collections & Revenue
        $todayCollection = (float)Payment::whereDate('payment_date', $today)->sum('amount');
        $monthlyTurnover = (float)Payment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])->sum('amount');
        $totalPendingBalance = (float)Invoice::whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])->sum('pending_balance');

        // 2. Petty Cash & Net Profit
        $monthlyExpenses = (float)PettyCashEntry::whereBetween('entry_date', [$startOfMonth, $endOfMonth])->sum('amount');
        $netProfit = $monthlyTurnover - $monthlyExpenses;
        $profitMargin = $monthlyTurnover > 0 ? round(($netProfit / $monthlyTurnover) * 100, 1) : 0;

        // 3. Omnichannel Pipeline
        $leadsToday = Lead::whereDate('created_at', $today)->count();
        $totalActiveLeads = Lead::whereNotIn('stage', ['CONVERTED_WON', 'LOST'])->count();
        $convertedThisMonth = Lead::where('stage', 'CONVERTED_WON')
            ->whereBetween('updated_at', [$startOfMonth, $endOfMonth])
            ->count();

        // 4. Projects & Tasks
        $activeProjects = Project::whereIn('status', ['PLANNING', 'IN_PROGRESS', 'TESTING'])->count();
        $pendingApprovals = Task::where('status', 'REVIEW')->count();

        // 5. Staff Attendance & Heartbeat Right Now
        $staffPresentToday = StaffAttendance::whereDate('date', $today)->where('status', 'PRESENT')->count();
        $activeRightNow = User::where('last_heartbeat_at', '>=', now()->subMinutes(3))->count();

        // 6. Renewals at Risk (< 15 days)
        $renewalsAtRisk = MaintenanceAsset::whereIn('status', ['ACTIVE', 'EXPIRING_SOON'])
            ->where('expiry_date', '<=', Carbon::now()->addDays(15)->toDateString())
            ->count();

        return [
            'today_collection' => $todayCollection,
            'monthly_turnover' => $monthlyTurnover,
            'total_pending_balance' => $totalPendingBalance,
            'monthly_expenses' => $monthlyExpenses,
            'net_profit' => $netProfit,
            'profit_margin' => $profitMargin,
            'leads_today' => $leadsToday,
            'active_leads' => $totalActiveLeads,
            'converted_this_month' => $convertedThisMonth,
            'active_projects' => $activeProjects,
            'pending_approvals' => $pendingApprovals,
            'staff_present_today' => $staffPresentToday,
            'active_right_now' => $activeRightNow,
            'renewals_at_risk' => $renewalsAtRisk,
        ];
    }
}
