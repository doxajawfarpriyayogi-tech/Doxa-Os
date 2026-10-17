<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offer-Letter-{{ $offer->reference_no }}</title>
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
            line-height: 1.6;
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
            border-bottom: 2px solid #4f46e5;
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
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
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
            color: #6366f1;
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
            color: #4f46e5;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #eef2ff;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 6px;
            border: 1px solid #c7d2fe;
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
        .recipient-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        .recipient-to {
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.05em;
            margin-bottom: 3px;
        }
        .recipient-name {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }
        .recipient-meta {
            font-size: 11.5px;
            color: #475569;
            margin-top: 2px;
        }
        .subject-line {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            border-left: 4px solid #4f46e5;
            padding: 4px 12px;
            margin: 20px 0 16px 0;
            background: #f8fafc;
            border-radius: 0 6px 6px 0;
        }
        .letter-text {
            color: #334155;
            line-height: 1.7;
            margin-bottom: 16px;
            text-align: justify;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0 22px 0;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        .details-table th, .details-table td {
            padding: 10px 14px;
            font-size: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .details-table th {
            background: #f1f5f9;
            color: #475569;
            font-weight: 700;
            width: 32%;
            text-align: left;
            border-right: 1px solid #e2e8f0;
        }
        .details-table td {
            background: #ffffff;
            color: #0f172a;
            font-weight: 600;
        }
        .highlight-val {
            color: #059669 !important;
            font-weight: 800 !important;
            font-size: 13.5px !important;
        }
        .terms-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 18px;
            margin: 18px 0;
        }
        .terms-box h4 {
            margin: 0 0 8px 0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0f172a;
            font-weight: 800;
        }
        .terms-list {
            margin: 0;
            padding-left: 18px;
            color: #475569;
            font-size: 11.5px;
            line-height: 1.6;
        }
        .terms-list li {
            margin-bottom: 6px;
        }
        .signatures-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 36px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        .sig-block {
            width: 45%;
        }
        .sig-space {
            height: 60px;
            display: flex;
            align-items: flex-end;
            margin-bottom: 8px;
        }
        .sig-seal-badge {
            display: inline-block;
            border: 2px dashed #4f46e5;
            color: #4f46e5;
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
        .acceptance-box {
            background: #eff6ff;
            border: 1px dashed #3b82f6;
            border-radius: 8px;
            padding: 14px 18px;
            margin-top: 24px;
        }
        .acceptance-box h4 {
            margin: 0 0 6px 0;
            font-size: 12px;
            text-transform: uppercase;
            color: #1e40af;
            font-weight: 800;
        }
        .acceptance-text {
            font-size: 11.5px;
            color: #1e3a8a;
            margin-bottom: 12px;
        }
        .acceptance-fields {
            display: flex;
            justify-content: space-between;
            font-size: 11.5px;
            color: #334155;
            padding-top: 10px;
            border-top: 1px solid #bfdbfe;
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
            .acceptance-box {
                page-break-inside: avoid;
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
            <a href="{{ route('admin.hr-letters.index', ['tab' => 'offers']) }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to HR Letters Desk
            </a>
            <span style="margin: 0 12px; opacity: 0.4;">|</span>
            <span style="font-size: 13px; font-weight: 500;">
                Offer Ref: <strong>{{ $offer->reference_no }}</strong> &bull; Candidate: <strong>{{ $offer->candidate_name }}</strong>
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
                <div class="company-subtitle">Human Resources &amp; Talent Acquisition Department</div>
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
                <span class="letter-type-badge">
                    {{ $offer->candidate_type === 'INTERN' ? 'INTERNSHIP APPOINTMENT' : 'OFFER OF EMPLOYMENT' }}
                </span>
                <div class="ref-item">Ref: <strong>{{ $offer->reference_no }}</strong></div>
                <div class="ref-item">Date: <strong>{{ $offer->created_at ? $offer->created_at->format('d F Y') : now()->format('d F Y') }}</strong></div>
                <div class="ref-item">Status: <strong style="color: #4f46e5;">{{ $offer->status }}</strong></div>
            </div>
        </div>

        <!-- Recipient Card -->
        <div class="recipient-card">
            <div>
                <div class="recipient-to">Offered Candidate Details:</div>
                <div class="recipient-name">{{ $offer->candidate_name }}</div>
                <div class="recipient-meta">
                    @if($offer->candidate_email) Email: <strong>{{ $offer->candidate_email }}</strong> &bull; @endif
                    @if($offer->candidate_phone) Contact: <strong>{{ $offer->candidate_phone }}</strong> @endif
                </div>
            </div>
            <div style="text-align: right;">
                <div class="recipient-to">Designation Offered:</div>
                <div style="font-size: 15px; font-weight: 800; color: #4f46e5;">{{ $offer->designation }}</div>
                <div class="recipient-meta">Dept: <strong>{{ $offer->department }}</strong> &bull; Location: <strong>{{ $offer->work_location ?? 'Coimbatore (HQ)' }}</strong></div>
            </div>
        </div>

        <!-- Subject Line -->
        <div class="subject-line">
            Subject: Official Offer Letter for the position of {{ $offer->designation }}
        </div>

        <!-- Salutation & Welcome Text -->
        <div class="letter-text">
            <strong>Dear {{ $offer->candidate_name }},</strong><br>
            We are pleased to offer you an appointment with <strong>{{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</strong> as 
            <strong>{{ $offer->designation }}</strong> in our <strong>{{ $offer->department }}</strong> division. 
            Following your evaluation and interviews, we are confident that your technical skills, mindset, and passion align with our mission.
        </div>

        <div class="letter-text">
            Your primary terms of employment, compensation breakdown, and joining formalities are summarized below:
        </div>

        <!-- Employment & Compensation Terms Table -->
        <table class="details-table">
            <tr>
                <th>Job Title / Designation</th>
                <td>{{ $offer->designation }}</td>
            </tr>
            <tr>
                <th>Department / Unit</th>
                <td>{{ $offer->department }}</td>
            </tr>
            <tr>
                <th>Candidate Category</th>
                <td>
                    <span style="background: {{ $offer->candidate_type === 'INTERN' ? '#e0e7ff' : '#ecfdf5' }}; color: {{ $offer->candidate_type === 'INTERN' ? '#3730a3' : '#065f46' }}; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 11px;">
                        {{ $offer->candidate_type === 'INTERN' ? 'Graduate Trainee / Intern' : 'Permanent Staff' }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Date of Joining</th>
                <td style="color: #1e40af; font-weight: 800;">
                    {{ $offer->joining_date ? $offer->joining_date->format('l, d F Y') : 'To Be Mutually Agreed' }}
                </td>
            </tr>
            <tr>
                <th>Remuneration / CTC</th>
                <td class="highlight-val">
                    ₹{{ number_format($offer->salary_or_stipend, 2) }}
                    <span style="font-size: 11px; color: #64748b; font-weight: 600;">({{ $offer->salary_period ?? 'MONTHLY' }})</span>
                    @if(strtoupper($offer->salary_period ?? '') === 'MONTHLY')
                        <span style="font-size: 11px; color: #0284c7; margin-left: 8px;">(Equivalent Annual CTC: ₹{{ number_format($offer->salary_or_stipend * 12, 2) }})</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Probation / Evaluation Period</th>
                <td>{{ $offer->probation_period_months ?? 3 }} Month(s) from joining date</td>
            </tr>
            <tr>
                <th>Work Location &amp; Mode</th>
                <td>{{ $offer->work_location ?? 'Coimbatore Campus / Hybrid as agreed' }}</td>
            </tr>
        </table>

        <!-- Terms and Conditions Box -->
        <div class="terms-box">
            <h4>Terms and Conditions of Employment</h4>
            <ol class="terms-list">
                @if(!empty($offer->terms_conditions))
                    <li>{{ $offer->terms_conditions }}</li>
                @endif
                <li><strong>Hours of Work &amp; Discipline:</strong> Normal office working hours are from 9:30 AM to 6:30 PM (Monday through Friday/Saturday per company calendar). Diligence and adherence to professional standards are expected.</li>
                <li><strong>Confidentiality &amp; NDA:</strong> You agree not to disclose, divulge, or make accessible any proprietary information, client data, source code, or intellectual property of the company during or after your tenure.</li>
                <li><strong>Notice Period:</strong> During the probation period, either party may terminate this agreement with 15 days notice. Post confirmation, a standard 30-day written notice period applies.</li>
                <li><strong>Verification:</strong> This offer is conditional upon satisfactory verification of your educational records, identity documents, and previous employer credentials.</li>
            </ol>
        </div>

        <div class="letter-text" style="margin-top: 16px;">
            Please sign and return the duplicate copy of this letter or confirm your acceptance electronically by 
            <strong>{{ $offer->joining_date ? $offer->joining_date->subDays(2)->format('d M, Y') : now()->addDays(7)->format('d M, Y') }}</strong> to confirm your acceptance.
            We look forward to welcoming you to the Doxa family and wishing you an enriching and successful career with us.
        </div>

        <!-- Signatures Grid -->
        <div class="signatures-grid">
            <div class="sig-block">
                <div class="sig-seal-badge">Authorized Corporate Signatory</div>
                <div class="sig-space">
                    <span style="font-family: 'Brush Script MT', cursive; font-size: 24px; color: #4338ca; transform: rotate(-3deg); display: inline-block;">
                        {{ $offer->issuer->name ?? 'Talent Acquisition Team' }}
                    </span>
                </div>
                <div class="sig-line">
                    <div class="sig-name">{{ $offer->issuer->name ?? 'HR Manager / Talent Head' }}</div>
                    <div class="sig-title">Head of Human Resources &bull; {{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</div>
                </div>
            </div>

            <div class="sig-block" style="text-align: right;">
                <div class="sig-seal-badge" style="border-color: #059669; color: #059669;">Corporate Seal &amp; Verification</div>
                <div class="sig-space" style="justify-content: flex-end;">
                    <div style="border: 2px solid #cbd5e1; border-radius: 50%; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; text-align: center; line-height: 1.1;">
                        OFFICIAL<br>SEAL
                    </div>
                </div>
                <div class="sig-line" style="text-align: right;">
                    <div class="sig-name">{{ $business->name ?? 'DOXA INFOTECH' }}</div>
                    <div class="sig-title">HR Operations &amp; Governance</div>
                </div>
            </div>
        </div>

        <!-- Candidate Acceptance Section -->
        <div class="acceptance-box">
            <h4>Candidate Acceptance &amp; Acknowledgement</h4>
            <div class="acceptance-text">
                I, <strong>{{ $offer->candidate_name }}</strong>, hereby acknowledge receipt of this offer letter and confirm my acceptance of the position of 
                <strong>{{ $offer->designation }}</strong> under the terms and conditions outlined above. I confirm my date of joining will be 
                <strong>{{ $offer->joining_date ? $offer->joining_date->format('d F Y') : 'as agreed' }}</strong>.
            </div>
            <div class="acceptance-fields">
                <div>Candidate Signature: _______________________</div>
                <div>Date of Signing: _________________</div>
                <div>Place: ___________________________</div>
            </div>
        </div>

    </div>

</body>
</html>
