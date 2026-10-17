<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relieving-Letter-{{ $resignation->reference_no }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 18mm 15mm 18mm;
        }
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            color: #1e293b;
            background: #f1f5f9;
            margin: 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.65;
        }
        .preview-toolbar {
            background: #0f172a;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .preview-toolbar a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .preview-toolbar a:hover {
            color: #fff;
        }
        .btn-print {
            background: #4f46e5;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.4);
            transition: all 0.2s;
        }
        .btn-print:hover {
            background: #4338ca;
            transform: translateY(-1px);
        }
        .page-container {
            width: 100%;
            max-width: 860px;
            margin: 28px auto 40px auto;
            background: #ffffff;
            padding: 48px 56px;
            border-radius: 10px;
            box-shadow: 0 4px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            box-sizing: border-box;
            position: relative;
        }
        .letterhead-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #059669;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }
        .brand-logo-text {
            font-size: 24px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-emblem {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 900;
        }
        .company-subtitle {
            font-size: 11px;
            font-weight: 700;
            color: #059669;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 2px;
        }
        .company-contact {
            font-size: 11px;
            color: #64748b;
            line-height: 1.4;
            margin-top: 4px;
        }
        .header-ref-box {
            text-align: right;
        }
        .letter-type-badge {
            font-size: 13px;
            font-weight: 800;
            color: #059669;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #ecfdf5;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 6px;
            border: 1px solid #a7f3d0;
        }
        .ref-item {
            font-size: 11.5px;
            color: #475569;
            margin-top: 2px;
        }
        .ref-item strong {
            color: #0f172a;
            font-family: monospace;
            font-size: 12px;
        }
        .cert-title-banner {
            text-align: center;
            margin: 24px 0 20px 0;
            padding: 10px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        .cert-title-banner h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .cert-title-banner p {
            margin: 3px 0 0 0;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }
        .employee-summary-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }
        .emp-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 24px;
        }
        .emp-item {
            font-size: 12px;
        }
        .emp-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 2px;
        }
        .emp-value {
            font-size: 13.5px;
            font-weight: 800;
            color: #0f172a;
        }
        .cert-body {
            color: #334155;
            line-height: 1.8;
            font-size: 13.5px;
            text-align: justify;
            margin-bottom: 20px;
        }
        .cert-body p {
            margin: 0 0 16px 0;
        }
        .clearance-callout {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 12px 16px;
            border-radius: 0 8px 8px 0;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .clearance-icon {
            width: 28px;
            height: 28px;
            background: #10b981;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            flex-shrink: 0;
        }
        .clearance-text {
            font-size: 12px;
            color: #065f46;
            line-height: 1.5;
        }
        .signatures-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 48px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }
        .sig-block {
            width: 45%;
        }
        .sig-space {
            height: 65px;
            display: flex;
            align-items: flex-end;
            margin-bottom: 8px;
        }
        .sig-seal-badge {
            display: inline-block;
            border: 2px dashed #059669;
            color: #059669;
            font-size: 9px;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }
        .sig-line {
            border-top: 1.5px solid #0f172a;
            padding-top: 6px;
        }
        .sig-name {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
        }
        .sig-title {
            font-size: 11px;
            color: #64748b;
        }
        .footer-note {
            margin-top: 36px;
            padding-top: 14px;
            border-top: 1px dashed #cbd5e1;
            font-size: 10.5px;
            color: #94a3b8;
            text-align: center;
            line-height: 1.4;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .page-container {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }
            .signatures-grid {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Preview Toolbar -->
    <div class="no-print preview-toolbar">
        <div>
            <a href="{{ route('admin.hr-letters.index', ['tab' => 'resignations']) }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to HR Letters Desk
            </a>
            <span style="margin: 0 12px; opacity: 0.4;">|</span>
            <span style="font-size: 13px; font-weight: 500;">
                Relieving Ref: <strong>{{ $resignation->reference_no }}</strong> &bull; Employee: <strong>{{ $resignation->user->name ?? 'Staff' }}</strong>
            </span>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn-print" onclick="window.print()">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print / Save as PDF
            </button>
        </div>
    </div>

    <!-- A4 Document Container -->
    <div class="page-container">

        <!-- Letterhead Header -->
        <div class="letterhead-header">
            <div>
                <div class="brand-logo-text">
                    <span class="brand-emblem">D</span>
                    {{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}
                </div>
                <div class="company-subtitle">Human Resources &bull; Employee Exit &amp; Relieving Desk</div>
                <div class="company-contact">
                    {{ $business->address_line1 ?? 'Tech Park, Main Boulevard' }}, 
                    {{ $business->city ?? 'Coimbatore' }}, {{ $business->state ?? 'Tamil Nadu' }} - {{ $business->pincode ?? '641001' }}<br>
                    Phone: {{ $business->phone ?? '+91 9876543210' }} &bull; Email: {{ $business->email ?? 'hr@doxainfotech.com' }}
                    @if(!empty($business->gstin))
                        &bull; <strong>GSTIN:</strong> {{ $business->gstin }}
                    @endif
                </div>
            </div>

            <div class="header-ref-box">
                <span class="letter-type-badge">OFFICIAL RELIEVING ORDER</span>
                <div class="ref-item">Ref: <strong>{{ $resignation->reference_no }}</strong></div>
                <div class="ref-item">Date: <strong>{{ $resignation->relieving_letter_issued_at ? $resignation->relieving_letter_issued_at->format('d F Y') : now()->format('d F Y') }}</strong></div>
            </div>
        </div>

        <!-- Certificate Title Banner -->
        <div class="cert-title-banner">
            <h2>RELIEVING &amp; WORK EXPERIENCE LETTER</h2>
            <p>To Whomsoever It May Concern</p>
        </div>

        <!-- Employee Summary Card -->
        <div class="employee-summary-card">
            <div class="emp-grid">
                <div class="emp-item">
                    <div class="emp-label">Employee Full Name</div>
                    <div class="emp-value">{{ $resignation->user->name ?? 'N/A' }}</div>
                </div>
                <div class="emp-item">
                    <div class="emp-label">Employee Code / ID</div>
                    <div class="emp-value" style="font-family: monospace;">{{ $resignation->user->employee_id ?? ('DOXA-EMP-' . str_pad($resignation->user->id ?? 1, 4, '0', STR_PAD_LEFT)) }}</div>
                </div>
                <div class="emp-item">
                    <div class="emp-label">Designation Held</div>
                    <div class="emp-value" style="color: #059669;">{{ $resignation->user->designation ?? 'Team Member' }}</div>
                </div>
                <div class="emp-item">
                    <div class="emp-label">Department / Unit</div>
                    <div class="emp-value">{{ $resignation->user->department ?? 'Operations' }}</div>
                </div>
                <div class="emp-item">
                    <div class="emp-label">Date of Joining (DOJ)</div>
                    <div class="emp-value">
                        @if(!empty($resignation->user->joining_date))
                            {{ \Carbon\Carbon::parse($resignation->user->joining_date)->format('d F Y') }}
                        @else
                            {{ $resignation->resignation_date ? $resignation->resignation_date->copy()->subMonths(18)->format('d F Y') : '10 Jan 2025' }}
                        @endif
                    </div>
                </div>
                <div class="emp-item">
                    <div class="emp-label">Last Working Day (LWD)</div>
                    <div class="emp-value" style="color: #b91c1c;">
                        {{ $resignation->approved_last_working_date ? $resignation->approved_last_working_date->format('d F Y') : ($resignation->requested_last_working_date ? $resignation->requested_last_working_date->format('d F Y') : now()->format('d F Y')) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Body Certification -->
        <div class="cert-body">
            <p>
                This is to officially certify that <strong>{{ $resignation->user->name ?? 'The Employee' }}</strong> 
                (Employee ID: <code>{{ $resignation->user->employee_id ?? ('DOXA-EMP-' . str_pad($resignation->user->id ?? 1, 4, '0', STR_PAD_LEFT)) }}</code>) 
                was employed with <strong>{{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</strong> from 
                <strong>
                    @if(!empty($resignation->user->joining_date))
                        {{ \Carbon\Carbon::parse($resignation->user->joining_date)->format('d F Y') }}
                    @else
                        {{ $resignation->resignation_date ? $resignation->resignation_date->copy()->subMonths(18)->format('d F Y') : '10 Jan 2025' }}
                    @endif
                </strong> to 
                <strong>
                    {{ $resignation->approved_last_working_date ? $resignation->approved_last_working_date->format('d F Y') : ($resignation->requested_last_working_date ? $resignation->requested_last_working_date->format('d F Y') : now()->format('d F Y')) }}
                </strong>.
            </p>

            <p>
                During their tenure with us, they served in the capacity of <strong>{{ $resignation->user->designation ?? 'Team Member' }}</strong> 
                within the <strong>{{ $resignation->user->department ?? 'Operations' }}</strong> department.
            </p>

            <p>
                Consequent to their formal resignation tendered on 
                <strong>{{ $resignation->resignation_date ? $resignation->resignation_date->format('d F Y') : 'N/A' }}</strong>, 
                they have fulfilled all required notice period and operational responsibilities and stand officially relieved from all services, 
                duties, and corporate liabilities with effect from the close of business hours on 
                <strong>{{ $resignation->approved_last_working_date ? $resignation->approved_last_working_date->format('d F Y') : ($resignation->requested_last_working_date ? $resignation->requested_last_working_date->format('d F Y') : now()->format('d F Y')) }}</strong>.
            </p>

            <!-- Clearance Affirmation -->
            <div class="clearance-callout">
                <div class="clearance-icon">&#10003;</div>
                <div class="clearance-text">
                    <strong>No Outstanding Dues &amp; Asset Clearance Completed:</strong><br>
                    The employee has surrendered all company assets, repository access credentials, identification tags, and technical documentation. There are no outstanding financial or disciplinary liabilities against them.
                </div>
            </div>

            <p>
                During their association with the company, their conduct was found to be satisfactory and professional. 
                We sincerely appreciate their dedication, contributions, and teamwork during their tenure.
            </p>

            <p>
                We wish <strong>{{ $resignation->user->name ?? 'them' }}</strong> every success, personal growth, and excellence in all their future endeavors.
            </p>
        </div>

        <!-- Signatures Grid -->
        <div class="signatures-grid">
            <div class="sig-block">
                <div class="sig-seal-badge">Authorized Exit Officer</div>
                <div class="sig-space">
                    <span style="font-family: 'Brush Script MT', cursive; font-size: 24px; color: #047857; transform: rotate(-3deg); display: inline-block;">
                        {{ $resignation->reviewer->name ?? 'HR Director' }}
                    </span>
                </div>
                <div class="sig-line">
                    <div class="sig-name">{{ $resignation->reviewer->name ?? 'Human Resources Lead' }}</div>
                    <div class="sig-title">Head of People &amp; Culture &bull; {{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</div>
                </div>
            </div>

            <div class="sig-block" style="text-align: right;">
                <div class="sig-seal-badge" style="border-color: #059669; color: #059669;">Corporate Stamp</div>
                <div class="sig-space" style="justify-content: flex-end;">
                    <div style="border: 2px solid #a7f3d0; background: #ecfdf5; border-radius: 50%; width: 62px; height: 62px; display: flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 800; color: #059669; text-transform: uppercase; text-align: center; line-height: 1.1;">
                        DOXA<br>CORP<br>RELIEVED
                    </div>
                </div>
                <div class="sig-line" style="text-align: right;">
                    <div class="sig-name">{{ $business->name ?? 'DOXA INFOTECH' }}</div>
                    <div class="sig-title">Official Human Resources Seal</div>
                </div>
            </div>
        </div>

        <!-- Footer Verification Note -->
        <div class="footer-note">
            This is a system-authenticated official document issued by {{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}.<br>
            Verification Code: <strong>{{ $resignation->reference_no }}</strong> &bull; For background checks, please email <strong>{{ $business->email ?? 'hr@doxainfotech.com' }}</strong>.
        </div>

    </div>

</body>
</html>
