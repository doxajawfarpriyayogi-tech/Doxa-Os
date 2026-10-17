<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate-{{ $certificate->certificate_no }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            color: #0f172a;
            background: #f1f5f9;
            margin: 0;
            padding: 0;
            font-size: 13px;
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
            background: #d97706;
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
            box-shadow: 0 2px 6px rgba(217, 119, 6, 0.4);
            transition: all 0.2s;
        }
        .btn-print:hover {
            background: #b45309;
            transform: translateY(-1px);
        }
        .cert-outer-wrapper {
            max-width: 1040px;
            margin: 24px auto 40px auto;
            background: #ffffff;
            padding: 18px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.12);
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .cert-frame {
            border: 4px solid #b45309;
            padding: 6px;
            background: #fffdfa;
            position: relative;
        }
        .cert-inner-border {
            border: 1.5px solid #d97706;
            padding: 34px 44px;
            position: relative;
            background: radial-gradient(circle at center, #ffffff 60%, #fffcf5 100%);
            text-align: center;
        }
        /* Decorative corner ornaments */
        .corner {
            position: absolute;
            width: 22px;
            height: 22px;
            border: 3px solid #b45309;
        }
        .corner-tl { top: 6px; left: 6px; border-right: none; border-bottom: none; }
        .corner-tr { top: 6px; right: 6px; border-left: none; border-bottom: none; }
        .corner-bl { bottom: 6px; left: 6px; border-right: none; border-top: none; }
        .corner-br { bottom: 6px; right: 6px; border-left: none; border-top: none; }

        .cert-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            border-bottom: 1px solid #fde68a;
            padding-bottom: 12px;
        }
        .org-name {
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            text-align: left;
        }
        .org-tagline {
            font-size: 10.5px;
            color: #b45309;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            text-align: left;
        }
        .cert-ref-block {
            text-align: right;
            font-size: 11px;
            color: #64748b;
        }
        .cert-ref-block strong {
            color: #0f172a;
            font-family: monospace;
            font-size: 12px;
        }
        .cert-medal {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            margin: 0 auto 12px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.35);
            border: 3px solid #fef3c7;
        }
        .cert-medal svg {
            width: 34px;
            height: 34px;
        }
        .cert-main-title {
            font-size: 26px;
            font-weight: 900;
            color: #78350f;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin: 0 0 6px 0;
            font-family: 'Times New Roman', Times, serif;
        }
        .cert-subtitle {
            font-size: 12.5px;
            color: #b45309;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .cert-presented-to {
            font-size: 13px;
            color: #64748b;
            font-style: italic;
            margin-bottom: 8px;
        }
        .intern-name {
            font-size: 30px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: 0.02em;
            margin: 0 0 8px 0;
            padding-bottom: 6px;
            border-bottom: 2px solid #b45309;
            display: inline-block;
            min-width: 380px;
            font-family: 'Georgia', serif;
        }
        .cert-narrative {
            max-width: 820px;
            margin: 16px auto 20px auto;
            font-size: 13.5px;
            color: #334155;
            line-height: 1.8;
            text-align: center;
        }
        .track-highlight {
            font-weight: 800;
            color: #1e3a8a;
            font-size: 14.5px;
        }
        .project-highlight {
            font-weight: 700;
            color: #0f172a;
        }
        .cert-pills-row {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin: 16px 0 24px 0;
        }
        .cert-pill {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 20px;
            padding: 6px 18px;
            font-size: 11.5px;
            color: #92400e;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .grade-badge {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }
        .cert-signatures {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid #fde68a;
        }
        .sig-col {
            width: 28%;
            text-align: center;
        }
        .sig-line {
            border-top: 1.5px solid #0f172a;
            padding-top: 6px;
        }
        .sig-hand {
            font-family: 'Brush Script MT', cursive;
            font-size: 26px;
            color: #92400e;
            margin-bottom: 4px;
            height: 38px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }
        .sig-role {
            font-size: 12px;
            font-weight: 800;
            color: #0f172a;
        }
        .sig-sub {
            font-size: 10.5px;
            color: #64748b;
        }
        .gold-seal {
            width: 82px;
            height: 82px;
            border: 3px double #d97706;
            border-radius: 50%;
            background: radial-gradient(circle, #fef3c7 20%, #fde68a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #78350f;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.2);
            margin: 0 auto;
        }
        .gold-seal-text {
            font-size: 8px;
            font-weight: 900;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-align: center;
            line-height: 1.1;
        }
        .cert-verification-bottom {
            margin-top: 16px;
            font-size: 10px;
            color: #94a3b8;
            letter-spacing: 0.05em;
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
            .cert-outer-wrapper {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }
            .cert-frame {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Preview Toolbar -->
    <div class="no-print preview-toolbar">
        <div>
            <a href="{{ route('admin.hr-letters.index', ['tab' => 'certificates']) }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Intern Certificates Desk
            </a>
            <span style="margin: 0 12px; opacity: 0.4;">|</span>
            <span style="font-size: 13px; font-weight: 500;">
                Certificate ID: <strong>{{ $certificate->certificate_no }}</strong> &bull; Intern: <strong>{{ $certificate->intern_name }}</strong>
            </span>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn-print" onclick="window.print()">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print / Save Certificate PDF
            </button>
        </div>
    </div>

    <!-- Certificate Document Wrapper -->
    <div class="cert-outer-wrapper">
        <div class="cert-frame">
            <div class="cert-inner-border">
                
                <!-- Corner Accents -->
                <div class="corner corner-tl"></div>
                <div class="corner corner-tr"></div>
                <div class="corner corner-bl"></div>
                <div class="corner corner-br"></div>

                <!-- Header Banner -->
                <div class="cert-header">
                    <div>
                        <div class="org-name">{{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</div>
                        <div class="org-tagline">Center for Software Engineering &amp; Industrial Learning</div>
                    </div>
                    <div class="cert-ref-block">
                        <div>Certificate ID: <strong>{{ $certificate->certificate_no }}</strong></div>
                        <div>Date of Issue: <strong>{{ $certificate->issued_at ? $certificate->issued_at->format('d M, Y') : now()->format('d M, Y') }}</strong></div>
                    </div>
                </div>

                <!-- Medal / Crest Emblem -->
                <div class="cert-medal">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>

                <!-- Main Titles -->
                <h1 class="cert-main-title">Certificate of Course Completion</h1>
                <div class="cert-subtitle">&amp; Professional Internship Program</div>

                <div class="cert-presented-to">This certificate is proudly awarded to</div>
                <div class="intern-name">{{ $certificate->intern_name }}</div>

                <!-- Certificate Narrative -->
                <div class="cert-narrative">
                    for successfully completing <strong>{{ $certificate->duration_weeks ?? 12 }} Weeks</strong> of intensive practical training and industrial internship in 
                    <span class="track-highlight">{{ $certificate->course_or_track }}</span> 
                    from <strong>{{ $certificate->start_date ? $certificate->start_date->format('d F Y') : 'Start Date' }}</strong> to 
                    <strong>{{ $certificate->end_date ? $certificate->end_date->format('d F Y') : 'End Date' }}</strong>.
                    <br>
                    @if(!empty($certificate->project_title))
                        During the internship tenure, the candidate developed and successfully deployed the capstone project:
                        <br>
                        <span class="project-highlight">&ldquo;{{ $certificate->project_title }}&rdquo;</span>.
                    @endif
                    @if(!empty($certificate->remarks))
                        <br>
                        <em>{{ $certificate->remarks }}</em>
                    @endif
                </div>

                <!-- Pills / Badges -->
                <div class="cert-pills-row">
                    <div class="cert-pill">
                        <span>Duration:</span>
                        <strong>{{ $certificate->duration_weeks ?? 12 }} Weeks</strong>
                    </div>
                    <div class="cert-pill grade-badge">
                        <span>Grade / Evaluation:</span>
                        <strong>{{ $certificate->performance_grade ?? 'A (Distinction)' }}</strong>
                    </div>
                    <div class="cert-pill">
                        <span>Track:</span>
                        <strong>{{ $certificate->course_or_track }}</strong>
                    </div>
                </div>

                <!-- Signatures Row -->
                <div class="cert-signatures">
                    <!-- Left: Technical Lead / Mentor -->
                    <div class="sig-col">
                        <div class="sig-hand">Technical Lead</div>
                        <div class="sig-line">
                            <div class="sig-role">Program Director / Mentor</div>
                            <div class="sig-sub">Department of Technical Training</div>
                        </div>
                    </div>

                    <!-- Center: Gold Seal -->
                    <div class="sig-col" style="width: 24%;">
                        <div class="gold-seal">
                            <span style="font-size: 16px;">★</span>
                            <div class="gold-seal-text">
                                DOXA<br>ACADEMY<br>SEAL
                            </div>
                            <span style="font-size: 8px; font-weight: 800; margin-top: 1px;">AUTHENTIC</span>
                        </div>
                    </div>

                    <!-- Right: HR Head / Issuer -->
                    <div class="sig-col">
                        <div class="sig-hand">{{ $certificate->issuer->name ?? 'HR Lead' }}</div>
                        <div class="sig-line">
                            <div class="sig-role">{{ $certificate->issuer->name ?? 'Head of Human Resources' }}</div>
                            <div class="sig-sub">{{ $business->name ?? 'DOXA INFOTECH PVT LTD' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Verification Text at Bottom -->
                <div class="cert-verification-bottom">
                    Verified Digital Certificate &bull; Authentication ID: <strong>{{ $certificate->certificate_no }}</strong> &bull; {{ $business->city ?? 'Coimbatore' }}, India
                </div>

            </div>
        </div>
    </div>

</body>
</html>
