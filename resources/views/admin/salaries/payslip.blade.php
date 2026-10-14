<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Slip - {{ $salary->user->name }} - {{ $salary->formatted_salary_month }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #F1F5F9;
            color: #0F172A;
            margin: 0;
            padding: 30px 16px;
        }
        .payslip-container {
            max-width: 800px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            position: relative;
        }
        .payslip-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0F172A;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }
        .payslip-brand h1 {
            margin: 0 0 4px 0;
            font-size: 22px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.02em;
        }
        .payslip-brand div {
            font-size: 12px;
            color: #64748B;
            line-height: 1.4;
        }
        .payslip-title-box {
            text-align: right;
        }
        .payslip-badge {
            display: inline-block;
            background: #EEF2FF;
            color: #4338CA;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 4px;
            letter-spacing: 0.08em;
            margin-bottom: 6px;
        }
        .payslip-month {
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
            margin: 0;
        }
        .employee-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 24px;
            font-size: 13px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dashed #E2E8F0;
        }
        .info-label {
            color: #64748B;
        }
        .info-val {
            font-weight: 700;
            color: #0F172A;
        }
        .salary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .salary-table th {
            background: #0F172A;
            color: #FFFFFF;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 10px 14px;
            text-align: left;
        }
        .salary-table td {
            padding: 10px 14px;
            font-size: 13px;
            border-bottom: 1px solid #E2E8F0;
        }
        .net-salary-banner {
            background: #F0FDF4;
            border: 1px solid #86EFAC;
            border-radius: 8px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .net-salary-title {
            font-size: 14px;
            font-weight: 700;
            color: #166534;
        }
        .net-salary-val {
            font-size: 24px;
            font-weight: 900;
            color: #15803D;
            font-family: monospace;
        }
        .signatory-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #CBD5E1;
        }
        .action-bar-top {
            max-width: 800px;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-print {
            background: #0F172A;
            color: #FFFFFF;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back {
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .payslip-container { border: none; box-shadow: none; padding: 20px 0; }
            .action-bar-top { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="action-bar-top">
        <a href="javascript:window.history.back()" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        <button onclick="window.print()" class="btn-print">
            <i class="fa-solid fa-print"></i> Print Salary Slip
        </button>
    </div>

    <div class="payslip-container">
        <!-- Header -->
        <div class="payslip-header">
            <div class="payslip-brand">
                <h1>{{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</h1>
                <div>{{ $business->address_line1 ?? 'Software & Cloud Solutions' }}, {{ $business->city ?? 'Chennai' }}, {{ $business->state ?? 'Tamil Nadu' }}</div>
                <div>Email: {{ $business->email ?? 'hr@doxainfotech.com' }} | Phone: {{ $business->phone ?? '+91 9876543210' }}</div>
                @if(isset($business->gstin) && $business->gstin)
                    <div style="font-weight: 700; margin-top: 2px;">GSTIN: {{ $business->gstin }}</div>
                @endif
            </div>

            <div class="payslip-title-box">
                <span class="payslip-badge">Official Pay Slip</span>
                <h2 class="payslip-month">{{ $salary->formatted_salary_month }}</h2>
                <div style="font-size: 11px; color: #64748B; margin-top: 3px;">Generated: {{ date('d M Y') }}</div>
            </div>
        </div>

        @php
            $profile = $salary->user->staffProfile;
            $teams = $salary->user->teams->pluck('name')->implode(', ');
        @endphp

        <!-- Employee Info Grid -->
        <div class="employee-info-grid">
            <div>
                <div class="info-row">
                    <span class="info-label">Employee Name:</span>
                    <span class="info-val">{{ $salary->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Employee Code:</span>
                    <span class="info-val" style="font-family: monospace;">{{ $profile->employee_code ?? 'EMP-' . $salary->user->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Department:</span>
                    <span class="info-val">{{ $profile->department ?? ($teams ?: 'Engineering') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Designation:</span>
                    <span class="info-val">{{ $profile->designation ?? ucwords(str_replace('_', ' ', $salary->user->role)) }}</span>
                </div>
            </div>

            <div>
                <div class="info-row">
                    <span class="info-label">Total Days in Month:</span>
                    <span class="info-val">{{ $salary->working_days }} Days</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Days Present:</span>
                    <span class="info-val" style="color: #16A34A;">{{ $salary->present_days }} Days</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Days Absent / Leave:</span>
                    <span class="info-val" style="color: #DC2626;">{{ $salary->absent_days }} Days</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Status:</span>
                    <span class="info-val" style="color: {{ $salary->payment_status === 'PAID' ? '#16A34A' : '#D97706' }};">
                        {{ $salary->payment_status }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Earnings & Deductions Split Table -->
        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Earnings Description</th>
                    <th style="width: 25%; text-align: right;">Amount (₹)</th>
                    <th style="width: 25%; text-align: right;">Deductions (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Base Contractual Salary</strong></td>
                    <td style="text-align: right; font-family: monospace;">₹{{ number_format($salary->base_salary, 2) }}</td>
                    <td style="text-align: right; font-family: monospace; color: #94A3B8;">-</td>
                </tr>

                @if($salary->allowances > 0)
                <tr>
                    <td>Special Allowances / HRA / Medical</td>
                    <td style="text-align: right; font-family: monospace; color: #16A34A;">+₹{{ number_format($salary->allowances, 2) }}</td>
                    <td style="text-align: right; font-family: monospace; color: #94A3B8;">-</td>
                </tr>
                @endif

                @if($salary->bonus > 0)
                <tr>
                    <td>Performance Incentive / Bonus</td>
                    <td style="text-align: right; font-family: monospace; color: #16A34A;">+₹{{ number_format($salary->bonus, 2) }}</td>
                    <td style="text-align: right; font-family: monospace; color: #94A3B8;">-</td>
                </tr>
                @endif

                <tr>
                    <td>Attendance / Absenteeism Cut ({{ $salary->absent_days }} days)</td>
                    <td style="text-align: right; font-family: monospace; color: #94A3B8;">-</td>
                    <td style="text-align: right; font-family: monospace; color: #DC2626;">₹{{ number_format($salary->deductions, 2) }}</td>
                </tr>

                <tr style="background: #F8FAFC; font-weight: 700;">
                    <td>Total Gross</td>
                    <td style="text-align: right; font-family: monospace;">₹{{ number_format($salary->base_salary + $salary->allowances + $salary->bonus, 2) }}</td>
                    <td style="text-align: right; font-family: monospace; color: #DC2626;">₹{{ number_format($salary->deductions, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Net Salary Highlight Banner -->
        <div class="net-salary-banner">
            <div>
                <div class="net-salary-title">NET TAKE HOME PAY</div>
                <div style="font-size: 12px; color: #15803D;">Disbursed via {{ $salary->payment_method ?? 'Direct Bank Transfer' }}</div>
            </div>
            <div class="net-salary-val">
                ₹{{ number_format($salary->net_salary, 2) }}
            </div>
        </div>

        @if($salary->payment_status === 'PAID')
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; font-size: 12px;">
            <div style="font-weight: 700; color: #0F172A; margin-bottom: 4px;">Settlement Audit Record:</div>
            <div>Disbursed On: <strong>{{ $salary->payment_date ? \Carbon\Carbon::parse($salary->payment_date)->format('d M Y') : 'Settled' }}</strong> | Mode: <strong>{{ $salary->payment_method ?? 'BANK_TRANSFER' }}</strong></div>
            @if($salary->transaction_reference)
                <div>Transaction / UTR Reference: <strong style="font-family: monospace;">{{ $salary->transaction_reference }}</strong></div>
            @endif
        </div>
        @endif

        @if($salary->notes)
        <div style="font-size: 12px; color: #64748B; margin-bottom: 24px; padding: 10px 14px; background: #FFFBEB; border-left: 3px solid #F59E0B; border-radius: 4px;">
            <strong>HR Notes:</strong> {{ $salary->notes }}
        </div>
        @endif

        <!-- Signatory Section -->
        <div class="signatory-section">
            <div style="font-size: 11px; color: #94A3B8;">
                This is a computer-generated salary slip and requires no physical seal.<br>
                Generated via DoxaOS Enterprise HR &amp; Payroll Engine.
            </div>

            <div style="text-align: center;">
                <div style="margin-bottom: 40px; font-size: 12px; color: #64748B;">For <strong>{{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</strong></div>
                <div style="font-size: 12.5px; font-weight: 800; color: #0F172A; border-top: 1px dashed #CBD5E1; padding-top: 4px;">
                    Authorized HR Signatory
                </div>
            </div>
        </div>
    </div>

</body>
</html>
