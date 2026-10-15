@extends('layouts.admin')

@section('title', 'Staff Salary Maintenance & Payroll')

@section('content')
<div class="animate-fade-in">
    <!-- Page Header -->
    <div class="form-page-header" style="margin-bottom: 20px;">
        <div class="form-header-left">
            <div class="page-title-icon" style="background: #EEF2FF; color: #4F46E5; border-color: #C7D2FE;">
                <i class="fa-solid fa-money-check-dollar"></i>
            </div>
            <div class="form-title-wrap">
                <h1 class="form-main-title">Staff Salary Maintenance &amp; Payroll Register</h1>
                <p style="font-size: 12.5px; color: #64748B; margin: 2px 0 0 0;">
                    Automated attendance-based salary computations, deductions, allowances &amp; payouts.
                </p>
            </div>
        </div>
        <div class="form-header-actions" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <!-- Month Filter -->
            <form method="GET" action="{{ route('admin.salaries.index') }}" id="monthFilterForm" style="display: flex; gap: 6px; align-items: center;">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="department" value="{{ $department }}">
                <input type="hidden" name="team_id" value="{{ $teamId }}">
                <select name="month" class="form-select-custom font-mono" onchange="this.form.submit()" style="height: 38px; padding: 4px 32px 4px 12px; font-weight: 700; color: #0F172A;">
                    @foreach($monthOptions as $mVal => $mLabel)
                        <option value="{{ $mVal }}" {{ $selectedMonth === $mVal ? 'selected' : '' }}>
                            {{ $mLabel }}
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Auto Calculate Month Payroll -->
            <form method="POST" action="{{ route('admin.salaries.generate') }}" style="display: inline;">
                @csrf
                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                <button type="submit" class="btn btn-primary" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; font-weight: 700; background: #4F46E5; border: none; padding: 0 16px; border-radius: 8px; color: #fff;">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Auto-Calculate Payroll
                </button>
            </form>

            <button type="button" class="btn btn-success" onclick="openBulkPayModal()" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; font-weight: 700; background: #10B981; border: none; padding: 0 16px; border-radius: 8px; color: #fff;">
                <i class="fa-solid fa-circle-check"></i> Bulk Disburse
            </button>

            <!-- Mark Attendance Button (Requested Header Location) -->
            <button type="button" class="btn" onclick="openMarkAttendanceModal()" style="height: 38px; display: inline-flex; align-items: center; gap: 7px; font-weight: 700; background: linear-gradient(135deg, #0284C7, #0EA5E9); border: none; padding: 0 16px; border-radius: 8px; color: #fff; box-shadow: 0 2px 8px rgba(14, 165, 233, 0.3); cursor: pointer; transition: all 0.2s ease;">
                <i class="fa-solid fa-user-check"></i> Mark Attendance
            </button>

            <!-- View Monthly Attendance Matrix Link -->
            <a href="{{ route('admin.staff.attendance.report', ['month' => $selectedMonth]) }}" class="btn" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 700; padding: 0 14px; border-radius: 8px; background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; text-decoration: none; transition: all 0.2s ease;">
                <i class="fa-solid fa-calendar-days" style="color: #6366F1;"></i> View Attendance
            </a>

            <button type="button" class="btn btn-dark" onclick="window.print()" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; font-weight: 700; background: #0F172A; border: none; padding: 0 14px; border-radius: 8px; color: #fff;">
                <i class="fa-solid fa-print"></i> Print Register
            </button>
        </div>
    </div>

    <!-- 4 KPI Metrics Grid -->
    <div class="crm-kpi-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 22px;">
        <div class="crm-kpi-card">
            <div class="kpi-avatar-box kpi-avatar-blue">
                <i class="fa-solid fa-sack-dollar"></i>
            </div>
            <div>
                <div class="kpi-info-label">Total Gross Salary</div>
                <div class="kpi-info-value font-mono" style="color: #2563EB;">₹{{ number_format($totalGross, 2) }}</div>
                <div class="kpi-info-sub">Base contractual payroll</div>
            </div>
        </div>

        <div class="crm-kpi-card">
            <div class="kpi-avatar-box kpi-avatar-green">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <div>
                <div class="kpi-info-label">Net Disbursed (Paid)</div>
                <div class="kpi-info-value font-mono" style="color: #10B981;">₹{{ number_format($totalPaid, 2) }}</div>
                <div class="kpi-info-sub">{{ $paidCount }} of {{ $staffCount }} staff paid</div>
            </div>
        </div>

        <div class="crm-kpi-card">
            <div class="kpi-avatar-box kpi-avatar-orange">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <div class="kpi-info-label">Pending Payout Balance</div>
                <div class="kpi-info-value font-mono" style="color: #EF4444;">₹{{ number_format($totalPending, 2) }}</div>
                <div class="kpi-info-sub">{{ $staffCount - $paidCount }} pending payouts</div>
            </div>
        </div>

        <div class="crm-kpi-card">
            <div class="kpi-avatar-box" style="background: #F3E8FF; color: #9333EA;">
                <i class="fa-solid fa-users-gear"></i>
            </div>
            <div>
                <div class="kpi-info-label">Payroll Coverage</div>
                <div class="kpi-info-value" style="color: #9333EA;">{{ $staffCount }} Staff</div>
                <div class="kpi-info-sub">For {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Table Search, Filter & Toolbar (Matching Staff Directory Design) -->
    <form method="GET" action="{{ route('admin.salaries.index') }}" class="doxa-table-toolbar">
        <input type="hidden" name="month" value="{{ $selectedMonth }}">

        <div class="table-toolbar-left">
            <!-- Search -->
            <div class="table-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="salaryLiveSearch" name="search" class="table-search-input" value="{{ $search }}" placeholder="Search by name, email, emp code..." autocomplete="off">
            </div>

            <!-- Status Filter -->
            <select name="status" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="PENDING" {{ $status === 'PENDING' ? 'selected' : '' }}>Pending</option>
                <option value="APPROVED" {{ $status === 'APPROVED' ? 'selected' : '' }}>Approved</option>
                <option value="PAID" {{ $status === 'PAID' ? 'selected' : '' }}>Paid</option>
            </select>

            <!-- Department Filter -->
            <select name="department" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ (isset($department) && $department === $dept) ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>

            <!-- Team Filter -->
            <select name="team_id" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Teams</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}" {{ $teamId == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-table-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if($search || $status || $department || $teamId)
                <a href="{{ route('admin.salaries.index', ['month' => $selectedMonth]) }}" class="btn-table-reset">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </div>

        <div class="table-toolbar-right">
            <span style="background: #EEF2FF; color: #4F46E5; font-size: 11.5px; font-weight: 800; padding: 6px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(79, 70, 229, 0.1);">
                <i class="fa-solid fa-users" style="font-size: 11px;"></i>
                <span>{{ $salaries->total() }} Records</span>
            </span>
        </div>
    </form>

    <!-- Salaries Register Table -->
    <div class="doxa-table-container">
        <div style="padding: 14px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
            <h3 style="font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-file-invoice-dollar" style="color: #4F46E5;"></i>
                <span>Salary Register for {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}</span>
            </h3>
        </div>

        <div class="table-responsive-wrapper" style="overflow-x: auto; width: 100%;">
            <table class="doxa-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 22%;">STAFF MEMBER</th>
                        <th style="width: 14%; text-align: center;">ATTENDANCE</th>
                        <th style="width: 11%; text-align: right;">BASE PAY (₹)</th>
                        <th style="width: 10%; text-align: right;">ALLOWANCE</th>
                        <th style="width: 10%; text-align: right;">DEDUCTION</th>
                        <th style="width: 13%; text-align: right;">NET PAYABLE (₹)</th>
                        <th style="width: 10%; text-align: center;">STATUS</th>
                        <th style="width: 10%; text-align: right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salaries as $sal)
                    @php
                        $profile = $sal->user->staffProfile;
                        $initials = strtoupper(substr($sal->user->name, 0, 2));
                    @endphp
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <a href="{{ route('admin.salaries.payslip', $sal) }}" target="_blank" style="font-weight: 700; color: #0F172A; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.color='#4F46E5'" onmouseout="this.style.color='#0F172A'" title="Click to view salary details & slip">
                                        <span>{{ $sal->user->name }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; color: #6366F1; opacity: 0.7;"></i>
                                    </a>
                                    <div style="font-size: 11.5px; color: #64748B;">
                                        <span class="font-mono">{{ $profile->employee_code ?? 'EMP-' . $sal->user->id }}</span>
                                        @if($profile && $profile->department)
                                            &bull; {{ $profile->department }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td style="text-align: center;">
                            <div style="font-size: 12px; font-weight: 700; color: #0F172A;">
                                <span style="color: #10B981;">{{ $sal->present_days }} P</span> / 
                                <span style="color: #EF4444;">{{ $sal->absent_days }} A</span>
                            </div>
                            <div style="font-size: 11px; color: #64748B;">
                                of {{ $sal->working_days }} Days
                            </div>
                        </td>

                        <td style="text-align: right; font-family: 'JetBrains Mono', monospace; font-weight: 600; color: #334155;">
                            ₹{{ number_format($sal->base_salary, 2) }}
                        </td>

                        <td style="text-align: right; font-family: 'JetBrains Mono', monospace; color: #10B981;">
                            @if(($sal->allowances + $sal->bonus) > 0)
                                +₹{{ number_format($sal->allowances + $sal->bonus, 2) }}
                            @else
                                <span style="color: #94A3B8;">₹0.00</span>
                            @endif
                        </td>

                        <td style="text-align: right; font-family: 'JetBrains Mono', monospace; color: #EF4444;">
                            @if($sal->deductions > 0)
                                -₹{{ number_format($sal->deductions, 2) }}
                            @else
                                <span style="color: #94A3B8;">₹0.00</span>
                            @endif
                        </td>

                        <td style="text-align: right; font-family: 'JetBrains Mono', monospace; font-weight: 800; font-size: 14px; color: #0F172A;">
                            ₹{{ number_format($sal->net_salary, 2) }}
                        </td>

                        <td style="text-align: center;">
                            @if($sal->payment_status === 'PAID')
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0;">
                                    <i class="fa-solid fa-check"></i> PAID
                                </span>
                            @elseif($sal->payment_status === 'APPROVED')
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE;">
                                    <i class="fa-solid fa-thumbs-up"></i> APPROVED
                                </span>
                            @else
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA;">
                                    <i class="fa-solid fa-clock"></i> PENDING
                                </span>
                            @endif
                        </td>

                        <td style="text-align: right;">
                            <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                                <a href="{{ route('admin.salaries.payslip', $sal) }}" target="_blank" class="btn-table-action" title="View Payslip">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                @if($sal->payment_status !== 'PAID')
                                    <button type="button" class="btn-table-action" onclick="openPayModal({{ $sal->id }}, '{{ addslashes($sal->user->name) }}', {{ $sal->net_salary }})" title="Disburse Salary" style="background: #ECFDF5; border-color: #A7F3D0; color: #059669;" onmouseover="this.style.background='#D1FAE5'" onmouseout="this.style.background='#ECFDF5'">
                                        <i class="fa-solid fa-credit-card"></i>
                                    </button>
                                @endif
                                <button type="button" class="btn-table-action" onclick="openEditModal({{ $sal->id }}, '{{ addslashes($sal->user->name) }}', {{ $sal->base_salary }}, {{ $sal->allowances }}, {{ $sal->bonus }}, {{ $sal->deductions }}, '{{ $sal->payment_status }}', '{{ addslashes($sal->notes ?? '') }}')" title="Edit Allowances/Deductions">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.salaries.destroy', $sal) }}" style="display: inline;" onsubmit="return confirm('Delete salary record for {{ addslashes($sal->user->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Salary Record" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 48px 16px;">
                            <div style="font-size: 42px; color: #CBD5E1; margin-bottom: 12px;"><i class="fa-solid fa-calculator"></i></div>
                            <h4 style="font-size: 16px; font-weight: 700; color: #334155; margin-bottom: 6px;">No Salary Records for {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}</h4>
                            <p style="font-size: 13px; color: #64748B; max-width: 440px; margin: 0 auto 16px auto;">
                                Click the button below to automatically generate attendance-based payroll computations for all active staff members.
                            </p>
                            <form method="POST" action="{{ route('admin.salaries.generate') }}">
                                @csrf
                                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                <button type="submit" class="btn btn-primary" style="background: #4F46E5; font-weight: 700; padding: 10px 20px; border-radius: 8px;">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i> Auto-Generate {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }} Payroll
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($salaries->hasPages())
        <div style="padding: 14px 20px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end;">
            {{ $salaries->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal 1: Quick Disburse / Pay Modal -->
<div id="payModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 14px; width: 100%; max-width: 480px; padding: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); border: 1px solid #E2E8F0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 12px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-money-bill-transfer" style="color: #10B981;"></i> Record Salary Disbursement
            </h3>
            <button type="button" onclick="closePayModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" id="payForm" action="">
            @csrf
            <div style="margin-bottom: 14px;">
                <div style="font-size: 12px; color: #64748B;">Staff Recipient:</div>
                <div style="font-size: 15px; font-weight: 700; color: #0F172A;" id="payModalStaffName"></div>
                <div style="font-size: 18px; font-weight: 800; color: #10B981; font-family: 'JetBrains Mono', monospace; margin-top: 2px;" id="payModalAmount"></div>
            </div>

            <div class="form-group-custom" style="margin-bottom: 12px;">
                <label class="form-label-custom">Payment Mode <span style="color: #EF4444;">*</span></label>
                <select name="payment_method" class="form-select-custom" required style="height: 38px;">
                    <option value="BANK_TRANSFER" selected>Bank Direct Transfer (NEFT/IMPS)</option>
                    <option value="UPI">UPI / QR Payment</option>
                    <option value="CASH">Cash in Hand</option>
                    <option value="CHEQUE">Company Cheque</option>
                </select>
            </div>

            <div class="form-group-custom" style="margin-bottom: 12px;">
                <label class="form-label-custom">Payment Date <span style="color: #EF4444;">*</span></label>
                <input type="date" name="payment_date" class="form-control-custom" value="{{ date('Y-m-d') }}" required style="height: 38px;">
            </div>

            <div class="form-group-custom" style="margin-bottom: 12px;">
                <label class="form-label-custom">Transaction / UTR Reference No</label>
                <input type="text" name="transaction_reference" class="form-control-custom font-mono" placeholder="e.g. UTR12984712093" style="height: 38px;">
            </div>

            <div class="form-group-custom" style="margin-bottom: 16px;">
                <label class="form-label-custom">Notes / Remarks</label>
                <textarea name="notes" class="form-textarea-custom" rows="2" placeholder="Optional notes..."></textarea>
            </div>

            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closePayModal()" style="height: 38px;">Cancel</button>
                <button type="submit" class="btn btn-success" style="height: 38px; background: #10B981; color: #fff; font-weight: 700; border: none; border-radius: 8px; padding: 0 18px;">
                    <i class="fa-solid fa-check"></i> Confirm Payment
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Adjust Allowances & Deductions Modal -->
<div id="editModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 14px; width: 100%; max-width: 500px; padding: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); border: 1px solid #E2E8F0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 12px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-sliders" style="color: #4F46E5;"></i> Salary Adjustments (+ / -)
            </h3>
            <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" id="editForm" action="">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 14px;">
                <div style="font-size: 12px; color: #64748B;">Staff:</div>
                <div style="font-size: 15px; font-weight: 700; color: #0F172A;" id="editModalStaffName"></div>
                <div style="font-size: 13px; color: #64748B;">Base Contract Pay: <strong class="font-mono" id="editModalBasePay" style="color: #0F172A;"></strong></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Special Allowances (₹)</label>
                    <input type="number" step="0.01" name="allowances" id="editAllowances" class="form-control-custom font-mono" min="0" style="height: 38px;">
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Performance Bonus (₹)</label>
                    <input type="number" step="0.01" name="bonus" id="editBonus" class="form-control-custom font-mono" min="0" style="height: 38px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Total Deductions (₹)</label>
                    <input type="number" step="0.01" name="deductions" id="editDeductions" class="form-control-custom font-mono" min="0" style="height: 38px;">
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Status</label>
                    <select name="payment_status" id="editStatus" class="form-select-custom" style="height: 38px;">
                        <option value="PENDING">PENDING</option>
                        <option value="APPROVED">APPROVED</option>
                        <option value="PAID">PAID</option>
                    </select>
                </div>
            </div>

            <div class="form-group-custom" style="margin-bottom: 16px;">
                <label class="form-label-custom">Adjustment Notes / Justification</label>
                <textarea name="notes" id="editNotes" class="form-textarea-custom" rows="2" placeholder="Reason for additions/deductions..."></textarea>
            </div>

            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()" style="height: 38px;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="height: 38px; background: #4F46E5; color: #fff; font-weight: 700; border: none; border-radius: 8px; padding: 0 18px;">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Bulk Pay Modal -->
<div id="bulkPayModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 14px; width: 100%; max-width: 460px; padding: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); border: 1px solid #E2E8F0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 12px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-users" style="color: #10B981;"></i> Bulk Disburse Payroll
            </h3>
            <button type="button" onclick="closeBulkPayModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.salaries.bulk-pay') }}">
            @csrf
            <input type="hidden" name="month" value="{{ $selectedMonth }}">

            <p style="font-size: 13px; color: #475569; margin-bottom: 14px;">
                Mark all pending salaries for <strong style="color: #0F172A;">{{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}</strong> as <strong>PAID</strong>.
            </p>

            <div class="form-group-custom" style="margin-bottom: 12px;">
                <label class="form-label-custom">Payment Mode</label>
                <select name="payment_method" class="form-select-custom" style="height: 38px;">
                    <option value="BANK_TRANSFER" selected>Bank Direct Transfer (NEFT/IMPS)</option>
                    <option value="UPI">UPI / Company QR</option>
                    <option value="CASH">Cash in Hand</option>
                </select>
            </div>

            <div class="form-group-custom" style="margin-bottom: 16px;">
                <label class="form-label-custom">Payment Date</label>
                <input type="date" name="payment_date" class="form-control-custom" value="{{ date('Y-m-d') }}" style="height: 38px;">
            </div>

            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closeBulkPayModal()" style="height: 38px;">Cancel</button>
                <button type="submit" class="btn btn-success" style="height: 38px; background: #10B981; color: #fff; font-weight: 700; border: none; border-radius: 8px; padding: 0 18px;">
                    <i class="fa-solid fa-check"></i> Disburse All
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Mark Attendance Modal (Present / Absent / Half Day / Leave) -->
<div id="markAttendanceModal" class="doxa-modal-overlay" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 520px; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); overflow: hidden;">
        <!-- Modal Header -->
        <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #F8FAFC, #FFFFFF);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #E0F2FE; color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Mark Staff Attendance</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Record Present, Absent, Half Day or Leave status</p>
                </div>
            </div>
            <button type="button" onclick="closeMarkAttendanceModal()" style="border: none; background: transparent; font-size: 18px; color: #94A3B8; cursor: pointer; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form method="POST" action="{{ route('admin.staff.attendance.mark') }}" style="padding: 22px 24px;">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">Attendance Date <span style="color: #EF4444;">*</span></label>
                <input type="date" name="date" class="form-control-custom" value="{{ date('Y-m-d') }}" required style="width: 100%; height: 40px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">Select Staff Member <span style="color: #EF4444;">*</span></label>
                <select name="user_id" class="form-select-custom" required style="width: 100%; height: 40px; font-weight: 600;">
                    <option value="all">🌟 All Active Staff (Bulk Mark)</option>
                    <optgroup label="Individual Staff Members">
                        @foreach($staffUsers as $u)
                            <option value="{{ $u->id }}">
                                {{ $u->name }} ({{ $u->staffProfile->employee_code ?? 'EMP-'.$u->id }}) - {{ $u->staffProfile->department ?? 'General' }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 8px;">Attendance Status <span style="color: #EF4444;">*</span></label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <input type="radio" name="status" value="PRESENT" checked style="accent-color: #10B981;">
                        <div>
                            <div style="font-weight: 700; color: #10B981; font-size: 13px;">🟢 Present (P)</div>
                            <div style="font-size: 11px; color: #64748B;">Full Day (8 hrs active)</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <input type="radio" name="status" value="ABSENT" style="accent-color: #EF4444;">
                        <div>
                            <div style="font-weight: 700; color: #EF4444; font-size: 13px;">🔴 Absent (A)</div>
                            <div style="font-size: 11px; color: #64748B;">Loss of Pay deduction</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <input type="radio" name="status" value="HALF_DAY" style="accent-color: #F59E0B;">
                        <div>
                            <div style="font-weight: 700; color: #F59E0B; font-size: 13px;">🟡 Half Day (H)</div>
                            <div style="font-size: 11px; color: #64748B;">0.5 Day (4 hrs active)</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <input type="radio" name="status" value="ON_LEAVE" style="accent-color: #3B82F6;">
                        <div>
                            <div style="font-weight: 700; color: #3B82F6; font-size: 13px;">🔵 On Leave (L)</div>
                            <div style="font-size: 11px; color: #64748B;">Approved Leave</div>
                        </div>
                    </label>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; border-top: 1px solid #F1F5F9; padding-top: 18px;">
                <button type="button" onclick="closeMarkAttendanceModal()" class="btn btn-secondary" style="height: 38px; border-radius: 8px; padding: 0 16px; font-weight: 600;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="height: 38px; border-radius: 8px; padding: 0 20px; font-weight: 700; background: linear-gradient(135deg, #0284C7, #0EA5E9); border: none; color: #fff; box-shadow: 0 2px 8px rgba(14, 165, 233, 0.3); cursor: pointer;">
                    <i class="fa-solid fa-check"></i> Save Attendance
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openMarkAttendanceModal() {
        document.getElementById('markAttendanceModal').style.display = 'flex';
    }

    function closeMarkAttendanceModal() {
        document.getElementById('markAttendanceModal').style.display = 'none';
    }

    function openPayModal(id, name, amount) {
        document.getElementById('payModalStaffName').innerText = name;
        document.getElementById('payModalAmount').innerText = '₹' + parseFloat(amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('payForm').action = '/admin/salaries/' + id + '/pay';
        document.getElementById('payModal').style.display = 'flex';
    }

    function closePayModal() {
        document.getElementById('payModal').style.display = 'none';
    }

    function openEditModal(id, name, base, allowances, bonus, deductions, status, notes) {
        document.getElementById('editModalStaffName').innerText = name;
        document.getElementById('editModalBasePay').innerText = '₹' + parseFloat(base).toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('editAllowances').value = allowances;
        document.getElementById('editBonus').value = bonus;
        document.getElementById('editDeductions').value = deductions;
        document.getElementById('editStatus').value = status;
        document.getElementById('editNotes').value = notes;
        document.getElementById('editForm').action = '/admin/salaries/' + id;
        document.getElementById('editModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    function openBulkPayModal() {
        document.getElementById('bulkPayModal').style.display = 'flex';
    }

    function closeBulkPayModal() {
        document.getElementById('bulkPayModal').style.display = 'none';
    }

    // Instant client-side search across salaries table
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('salaryLiveSearch');
        if (!searchInput) return;

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.doxa-table tbody tr');

            rows.forEach(function(row) {
                if (row.cells.length <= 1) return;
                const staffNameEl = row.querySelector('.font-bold');
                const empCodeEl = row.querySelector('.text-xs');
                const text = ((staffNameEl ? staffNameEl.textContent : '') + ' ' + (empCodeEl ? empCodeEl.textContent : '')).toLowerCase();
                if (!query || text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
