<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\StaffAttendance;
use App\Models\StaffSalary;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class StaffSalaryController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->get('month', Carbon::now()->format('Y-m'));
        $status = $request->get('status');
        $search = $request->get('search');
        $department = $request->get('department');
        $teamId = $request->get('team_id');

        $query = StaffSalary::with(['user.staffProfile', 'user.teams', 'processor'])
            ->where('salary_month', $selectedMonth);

        if ($status && in_array($status, ['PENDING', 'APPROVED', 'PAID'])) {
            $query->where('payment_status', $status);
        }

        if ($department) {
            $query->whereHas('user.staffProfile', function ($sp) use ($department) {
                $sp->where('department', $department);
            });
        }

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('staffProfile', function ($sp) use ($search) {
                      $sp->where('employee_code', 'like', "%{$search}%")
                         ->orWhere('department', 'like', "%{$search}%");
                  });
            });
        }

        if ($teamId) {
            $query->whereHas('user.teams', function ($q) use ($teamId) {
                $q->where('teams.id', $teamId);
            });
        }

        $salaries = $query->orderBy('payment_status', 'asc')
            ->orderBy('net_salary', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Calculate KPI Metrics for this month
        $allMonthSalaries = StaffSalary::where('salary_month', $selectedMonth)->get();
        $totalGross = $allMonthSalaries->sum('base_salary');
        $totalNet = $allMonthSalaries->sum('net_salary');
        $totalPaid = $allMonthSalaries->where('payment_status', 'PAID')->sum('net_salary');
        $totalPending = $allMonthSalaries->where('payment_status', '!=', 'PAID')->sum('net_salary');
        $staffCount = $allMonthSalaries->count();
        $paidCount = $allMonthSalaries->where('payment_status', 'PAID')->count();

        $teams = Team::where('status', 'active')->get();
        $dbTeams = Team::where('status', 'active')->pluck('name')->toArray();
        $profDepts = \App\Models\StaffProfile::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->pluck('department')
            ->toArray();
        $departments = collect(array_values(array_unique(array_merge($dbTeams, $profDepts))))->sort()->values();

        $staffUsers = User::where('is_active', true)
            ->whereHas('staffProfile')
            ->with('staffProfile')
            ->orderBy('name', 'asc')
            ->get();

        // Month options for dropdown (last 12 months)
        $monthOptions = [];
        for ($i = 0; $i < 12; $i++) {
            $m = Carbon::now()->subMonths($i);
            $monthOptions[$m->format('Y-m')] = $m->format('F Y');
        }

        return view('admin.salaries.index', compact(
            'salaries',
            'selectedMonth',
            'status',
            'search',
            'department',
            'departments',
            'teamId',
            'totalGross',
            'totalNet',
            'totalPaid',
            'totalPending',
            'staffCount',
            'paidCount',
            'teams',
            'monthOptions',
            'staffUsers'
        ));
    }

    public function generate(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $month = $request->input('month', Carbon::now()->format('Y-m'));

        $carbonMonth = Carbon::createFromFormat('Y-m', $month);
        if ($carbonMonth->isFuture()) {
            return back()->withErrors(['month' => 'Payroll cannot be generated for future months.']);
        }

        $isCurrentMonth = $carbonMonth->isCurrentMonth();
        $startDate = $carbonMonth->copy()->startOfMonth()->toDateString();
        $endDate = $isCurrentMonth
            ? Carbon::today()->toDateString()
            : $carbonMonth->copy()->endOfMonth()->toDateString();
        $workingDays = (int) ($request->input('working_days') ?: $carbonMonth->daysInMonth);
        $elapsedDays = $isCurrentMonth ? min($workingDays, (int)Carbon::today()->day) : $workingDays;

        // Fetch all active staff users with their staff profiles
        $users = User::where('is_active', true)
            ->whereHas('staffProfile')
            ->with('staffProfile')
            ->get();

        $generatedCount = 0;

        foreach ($users as $user) {
            $baseSalary = (float)($user->staffProfile->base_salary ?? 0);
            if ($baseSalary <= 0) {
                // If not set, give a reasonable default based on role
                $baseSalary = str_contains((string)$user->role, 'intern') ? 12000.00 : 35000.00;
            }

            // Check existing attendance in this month
            $attendanceRecords = StaffAttendance::where('user_id', $user->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get();

            $hasAttendanceData = $attendanceRecords->isNotEmpty();

            if ($hasAttendanceData) {
                $presentCount = $attendanceRecords->where('status', 'PRESENT')->count();
                $halfDayCount = $attendanceRecords->where('status', 'HALF_DAY')->count();
                $leaveCount = $attendanceRecords->where('status', 'ON_LEAVE')->count();

                $presentDays = (float)($presentCount + ($halfDayCount * 0.5));
                $absentDays = max(0, $elapsedDays - ($presentDays + $leaveCount));
            } else {
                // Default full working attendance if not tracked yet
                $presentDays = (float)$elapsedDays;
                $halfDayCount = 0;
                $absentDays = 0.0;
            }

            $dailyRate = $workingDays > 0 ? ($baseSalary / $workingDays) : 0;
            $absentDeduction = round($absentDays * $dailyRate, 2);
            $netSalary = max(0, round($baseSalary - $absentDeduction, 2));

            StaffSalary::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'salary_month' => $month,
                ],
                [
                    'business_id' => $businessId,
                    'base_salary' => $baseSalary,
                    'working_days' => $workingDays,
                    'present_days' => $presentDays,
                    'half_days' => $halfDayCount,
                    'absent_days' => $absentDays,
                    'deductions' => $absentDeduction,
                    'net_salary' => $netSalary,
                    'payment_status' => 'PENDING',
                    'processed_by' => Auth::id(),
                ]
            );

            $generatedCount++;
        }

        $formattedMonth = $carbonMonth->format('F Y');
        return redirect()->route('admin.salaries.index', ['month' => $month])
            ->with('success', "Payroll generated successfully for {$generatedCount} staff members for {$formattedMonth}.");
    }

    public function update(Request $request, StaffSalary $salary)
    {
        $validated = $request->validate([
            'allowances' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:PENDING,APPROVED,PAID',
            'notes' => 'nullable|string|max:500',
        ]);

        $allowances = (float)($validated['allowances'] ?? $salary->allowances);
        $bonus = (float)($validated['bonus'] ?? $salary->bonus);
        $deductions = (float)($validated['deductions'] ?? $salary->deductions);

        $netSalary = max(0, round($salary->base_salary + $allowances + $bonus - $deductions, 2));

        $salary->update([
            'allowances' => $allowances,
            'bonus' => $bonus,
            'deductions' => $deductions,
            'net_salary' => $netSalary,
            'payment_status' => $validated['payment_status'],
            'notes' => $validated['notes'] ?? $salary->notes,
            'processed_by' => Auth::id(),
        ]);

        return back()->with('success', "Salary record for {$salary->user->name} updated successfully.");
    }

    public function pay(Request $request, StaffSalary $salary)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:BANK_TRANSFER,UPI,CASH,CHEQUE',
            'transaction_reference' => 'nullable|string|max:100',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $salary->update([
            'payment_status' => 'PAID',
            'payment_method' => $validated['payment_method'],
            'transaction_reference' => $validated['transaction_reference'] ?? null,
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'] ?? $salary->notes,
            'processed_by' => Auth::id(),
        ]);

        return back()->with('success', "Salary of ₹" . number_format($salary->net_salary, 2) . " marked as PAID for {$salary->user->name}.");
    }

    public function bulkPay(Request $request)
    {
        $month = $request->input('month', Carbon::now()->format('Y-m'));
        $paymentMethod = $request->input('payment_method', 'BANK_TRANSFER');
        $paymentDate = $request->input('payment_date', Carbon::today()->toDateString());

        $affected = StaffSalary::where('salary_month', $month)
            ->where('payment_status', '!=', 'PAID')
            ->update([
                'payment_status' => 'PAID',
                'payment_method' => $paymentMethod,
                'payment_date' => $paymentDate,
                'processed_by' => Auth::id(),
            ]);

        return back()->with('success', "Bulk payout completed: {$affected} salary records marked as PAID for {$month}.");
    }

    public function payslip(StaffSalary $salary)
    {
        $salary->load(['user.staffProfile', 'user.teams', 'business', 'processor']);
        $business = Business::find($salary->business_id) ?? Business::first();

        return view('admin.salaries.payslip', compact('salary', 'business'));
    }

    public function destroy(StaffSalary $salary)
    {
        abort_unless(auth()->user()->hasPermission('accounts.delete') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        $staffName = $salary->user->name ?? 'Staff';
        $month = $salary->salary_month;
        $salary->delete();

        return back()->with('success', "Salary record for {$staffName} ({$month}) has been deleted.");
    }
}


