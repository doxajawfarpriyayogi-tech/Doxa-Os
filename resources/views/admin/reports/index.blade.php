@extends('layouts.admin')

@section('title', 'Enterprise Reports & Analytics Hub')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="form-page-header" style="margin-bottom: 24px;">
        <div class="form-header-left">
            <div class="page-title-icon" style="background: linear-gradient(135deg, #EEF2FF, #E0E7FF); color: #4F46E5; border-color: #C7D2FE;">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <div class="form-title-wrap">
                <h1 class="form-main-title">Reports &amp; Intelligence Central Hub</h1>
                <p style="font-size: 13px; color: #64748B; margin: 2px 0 0 0;">
                    {{ $isManager ? 'Consolidated executive reporting for Staff Attendance, Payroll Maintenance, Asset Renewals & Invoices.' : 'Personalized productivity metrics, attendance summary & daily work logs.' }}
                </p>
            </div>
        </div>
        <div class="form-header-actions">
            <span style="font-size: 12px; font-weight: 700; color: #475569; background: #F1F5F9; padding: 8px 14px; border-radius: 8px; border: 1px solid #E2E8F0;">
                <i class="fa-regular fa-calendar"></i> Current Cycle: {{ \Carbon\Carbon::now()->format('F Y') }}
            </span>
        </div>
    </div>

    <!-- Executive Report Cards Grid -->
    <div class="reports-executive-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">

        @if($canViewAttendance)
            <!-- 1. Staff Attendance Matrix Report Card (Company-Wide for Super Admin / Team Head) -->
            <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #10B981;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ECFDF5; color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Staff Attendance Report</h3>
                                <div style="font-size: 12px; color: #64748B;">Day-by-day attendance heatmap, active hours &amp; rates</div>
                            </div>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; background: #ECFDF5; color: #059669; padding: 3px 8px; border-radius: 20px; border: 1px solid #A7F3D0;">LIVE</span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Attendance Rate</div>
                            <div style="font-size: 16px; font-weight: 800; color: #10B981;" class="font-mono">{{ $attendanceRate }}%</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Punched In Today</div>
                            <div style="font-size: 16px; font-weight: 800; color: #0F172A;" class="font-mono">{{ $todayPunchedIn }} / {{ $totalStaff }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Total Staff</div>
                            <div style="font-size: 16px; font-weight: 800; color: #6366F1;" class="font-mono">{{ $totalStaff }}</div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.staff.attendance.report') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #10B981; border: none; font-weight: 700; height: 38px;">
                        <i class="fa-solid fa-chart-simple"></i> View Monthly Matrix Report
                    </a>
                    <a href="{{ route('admin.staff.attendance') }}" class="btn btn-secondary" style="height: 38px;">
                        Live Clock
                    </a>
                </div>
            </div>
        @else
            <!-- 1. My Attendance Summary (Self-Scoped for Staff & Interns) -->
            <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #10B981;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ECFDF5; color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">My Attendance Summary</h3>
                                <div style="font-size: 12px; color: #64748B;">Your punch status, working hours &amp; monthly shifts</div>
                            </div>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; background: #ECFDF5; color: #059669; padding: 3px 8px; border-radius: 20px; border: 1px solid #A7F3D0;">MY LOGS</span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Today's Punch</div>
                            <div style="font-size: 14px; font-weight: 800; color: {{ $userTodayAttendance ? '#10B981' : '#F59E0B' }};">
                                {{ $userTodayAttendance ? ($userTodayAttendance->login_time ? \Carbon\Carbon::parse($userTodayAttendance->login_time)->format('h:i A') : 'Punched In') : 'Not Yet' }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Days Present</div>
                            <div style="font-size: 16px; font-weight: 800; color: #0F172A;" class="font-mono">{{ $userMonthPresentDays }} Days</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Active Hours</div>
                            <div style="font-size: 16px; font-weight: 800; color: #6366F1;" class="font-mono">{{ $userMonthActiveHours }} hrs</div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #10B981; border: none; font-weight: 700; height: 38px;">
                        <i class="fa-solid fa-clock"></i> My Work Dashboard &amp; Clock
                    </a>
                </div>
            </div>
        @endif

        @if($canViewSalary)
            <!-- 2. Staff Salary Maintenance & Payroll Card (Confidential to Super Admin / Accounts) -->
            <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #4F46E5;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fa-solid fa-money-check-dollar"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Salary Maintenance &amp; Payroll</h3>
                                <div style="font-size: 12px; color: #64748B;">Monthly payroll register, salary slips &amp; deductions</div>
                            </div>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; background: #EEF2FF; color: #4338CA; padding: 3px 8px; border-radius: 20px; border: 1px solid #C7D2FE;">PAYROLL</span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Monthly Net Payout</div>
                            <div style="font-size: 16px; font-weight: 800; color: #0F172A;" class="font-mono">₹{{ number_format($totalPayroll, 0) }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Disbursed (Paid)</div>
                            <div style="font-size: 16px; font-weight: 800; color: #10B981;" class="font-mono">₹{{ number_format($paidPayroll, 0) }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Pending Balance</div>
                            <div style="font-size: 16px; font-weight: 800; color: #EF4444;" class="font-mono">₹{{ number_format($pendingPayroll, 0) }}</div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.salaries.index') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #4F46E5; border: none; font-weight: 700; height: 38px;">
                        <i class="fa-solid fa-wallet"></i> Open Salary Register &amp; Payouts
                    </a>
                </div>
            </div>
        @endif

        @if($canViewAssets)
            <!-- 3. Maintenance Assets & Renewals Report Card (Confidential to Super Admin / Managers) -->
            <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #F59E0B;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #FEF3C7; color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Maintenance Assets &amp; AMC Report</h3>
                                <div style="font-size: 12px; color: #64748B;">AMC contracts, domain, server &amp; SSL lifecycle</div>
                            </div>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; background: #FEF3C7; color: #B45309; padding: 3px 8px; border-radius: 20px; border: 1px solid #FDE68A;">ASSETS</span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Total Contracts</div>
                            <div style="font-size: 16px; font-weight: 800; color: #0F172A;" class="font-mono">{{ $totalAssets }} Assets</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Renewal Billing</div>
                            <div style="font-size: 16px; font-weight: 800; color: #10B981;" class="font-mono">₹{{ number_format($totalRenewalVolume, 0) }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Expiring Soon</div>
                            <div style="font-size: 16px; font-weight: 800; color: #D97706;" class="font-mono">{{ $expiring30Days }} Assets</div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.renewals.report') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #D97706; border: none; font-weight: 700; height: 38px;">
                        <i class="fa-solid fa-file-contract"></i> View AMC Portfolio Report
                    </a>
                    <a href="{{ route('admin.renewals.index') }}" class="btn btn-secondary" style="height: 38px;">
                        Manage
                    </a>
                </div>
            </div>
        @endif

        @if($canViewInvoices)
            <!-- 4. Tax Invoices & Financial Receivables Card (Confidential to Super Admin / Finance) -->
            <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #0EA5E9;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #E0F2FE; color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Invoices &amp; Revenue Receivables</h3>
                                <div style="font-size: 12px; color: #64748B;">Client billing totals, payment collections &amp; pending balance</div>
                            </div>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; background: #E0F2FE; color: #0369A1; padding: 3px 8px; border-radius: 20px; border: 1px solid #BAE6FD;">FINANCE</span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Total Billed</div>
                            <div style="font-size: 16px; font-weight: 800; color: #0F172A;" class="font-mono">₹{{ number_format($totalBilled, 0) }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Collected</div>
                            <div style="font-size: 16px; font-weight: 800; color: #10B981;" class="font-mono">₹{{ number_format($totalCollected, 0) }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Client Dues</div>
                            <div style="font-size: 16px; font-weight: 800; color: #EF4444;" class="font-mono">₹{{ number_format($totalBalanceReceivable, 0) }}</div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.invoices.index') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #0284C7; border: none; font-weight: 700; height: 38px;">
                        <i class="fa-solid fa-list-ol"></i> View Tax Invoices &amp; Balances
                    </a>
                </div>
            </div>
        @endif

        <!-- 5. Daily Staff Work Submissions Report -->
        <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #8B5CF6;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: #F3E8FF; color: #8B5CF6; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">
                                {{ $isManager ? 'Daily Work Submissions Report' : 'My Daily Work Submissions' }}
                            </h3>
                            <div style="font-size: 12px; color: #64748B;">
                                {{ $isManager ? 'Staff daily checkout work logs, deliverables & approvals' : 'Your daily work logs, task deliverables & review statuses' }}
                            </div>
                        </div>
                    </div>
                    <span style="font-size: 11px; font-weight: 800; background: #F3E8FF; color: #7E22CE; padding: 3px 8px; border-radius: 20px; border: 1px solid #E9D5FF;">TASKS</span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                    <div>
                        <div style="font-size: 11px; color: #64748B;">
                            {{ $isManager ? "Today's Filed Work Logs" : "My Logs Today" }}
                        </div>
                        <div style="font-size: 16px; font-weight: 800; color: #0F172A;" class="font-mono">{{ $todayWorklogs }} Reports</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; color: #64748B;">
                            {{ $isManager ? 'Pending Reviews' : 'Awaiting Approval' }}
                        </div>
                        <div style="font-size: 16px; font-weight: 800; color: #D97706;" class="font-mono">{{ $pendingWorklogApprovals }} Logs</div>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.staff.reports') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #8B5CF6; border: none; font-weight: 700; height: 38px;">
                    <i class="fa-solid fa-list-check"></i> {{ $isManager ? 'Open Daily Work Reports' : 'View My Work Reports' }}
                </a>
            </div>
        </div>

        @if($canViewMarketing)
            <!-- 6. Digital Marketing & Ads Performance (Role Gated) -->
            <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #EC4899;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #FCE7F3; color: #DB2777; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fa-solid fa-bullhorn"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Marketing &amp; Ads Analytics</h3>
                                <div style="font-size: 12px; color: #64748B;">Lead acquisition, Meta ads spend, CPC &amp; conversion ROI</div>
                            </div>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; background: #FCE7F3; color: #BE185D; padding: 3px 8px; border-radius: 20px; border: 1px solid #FBCFE8;">ADS</span>
                    </div>

                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px; font-size: 12.5px; color: #64748B;">
                        Real-time Meta Ads synchronization, campaign CPC/CPL analysis &amp; social channel growth graphs.
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.marketing.reports.index') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #DB2777; border: none; font-weight: 700; height: 38px;">
                        <i class="fa-solid fa-chart-line"></i> View Marketing Analytics
                    </a>
                </div>
            </div>
        @endif

        @if($canViewTelecalling)
            <!-- 7. Telecalling & Web Dialer Reports (Role Gated) -->
            <div class="form-glass-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #0EA5E9;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: #E0F2FE; color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fa-solid fa-headset"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Telecalling Reports</h3>
                                <div style="font-size: 12px; color: #64748B;">Outbound calls, connect rates, talk time &amp; outcome conversion</div>
                            </div>
                        </div>
                        <span style="font-size: 11px; font-weight: 800; background: #E0F2FE; color: #0369A1; padding: 3px 8px; border-radius: 20px; border: 1px solid #BAE6FD;">CALLS</span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Total Calls</div>
                            <div style="font-size: 16px; font-weight: 800; color: #0F172A;" class="font-mono">{{ $totalTelecallingCalls }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Connected</div>
                            <div style="font-size: 16px; font-weight: 800; color: #10B981;" class="font-mono">{{ $connectedTelecallingCalls }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #64748B;">Conversions</div>
                            <div style="font-size: 16px; font-weight: 800; color: #0284C7;" class="font-mono">{{ $interestedTelecallingCalls }}</div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.telecalling.reports.index') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #0284C7; border: none; font-weight: 700; height: 38px;">
                        <i class="fa-solid fa-chart-pie"></i> View Telecalling Reports
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
