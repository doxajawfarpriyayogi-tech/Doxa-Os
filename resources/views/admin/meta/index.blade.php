@extends('layouts.admin')

@section('title', 'Meta Lead Ads Auto-Import Center')

@section('content')
<style>
/* Page-Specific Animations & Modern Micro-Interactions */
@keyframes ping-slow {
    0% { transform: scale(1); opacity: 0.8; }
    50% { transform: scale(1.6); opacity: 0; }
    100% { transform: scale(1); opacity: 0; }
}

.meta-status-pulse {
    position: relative;
    display: inline-flex;
    width: 9px;
    height: 9px;
}
.meta-status-pulse::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    border-radius: 50%;
    background: #10B981;
    animation: ping-slow 2s cubic-bezier(0, 0, 0.2, 1) infinite;
}
.meta-status-pulse::after {
    content: '';
    position: relative;
    display: inline-block;
    width: 9px; height: 9px;
    border-radius: 50%;
    background: #10B981;
}

.meta-action-btn {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 700;
    border-radius: 10px;
    padding: 9px 16px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    cursor: pointer;
    line-height: 1.2;
}
.meta-action-btn:hover {
    transform: translateY(-1px);
}
.meta-action-btn-primary {
    background: linear-gradient(135deg, #0081FB, #0064E0);
    color: #FFFFFF !important;
    border: none;
    box-shadow: 0 4px 14px rgba(0, 129, 251, 0.28);
}
.meta-action-btn-primary:hover {
    box-shadow: 0 6px 18px rgba(0, 129, 251, 0.38);
    background: linear-gradient(135deg, #0073e6, #0056bf);
}
.meta-action-btn-secondary {
    background: #FFFFFF;
    color: #334155 !important;
    border: 1px solid #E2E8F0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
}
.meta-action-btn-secondary:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A !important;
}

.meta-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
@media (max-width: 1024px) {
    .meta-kpi-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 640px) {
    .meta-kpi-grid {
        grid-template-columns: 1fr;
    }
}

.meta-kpi-card {
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.9);
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.meta-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}

.meta-twin-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 26px;
    align-items: stretch;
}
@media (max-width: 900px) {
    .meta-twin-grid {
        grid-template-columns: 1fr;
    }
}

.meta-config-card {
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.9);
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.meta-input-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.meta-code-input {
    width: 100%;
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    padding: 9px 12px;
    font-size: 12.5px;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    color: #0F172A;
    transition: border-color 0.2s ease;
}
.meta-code-input:focus {
    outline: none;
    border-color: #0081FB;
    background: #FFFFFF;
}

.meta-copy-btn {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    padding: 9px 14px;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.meta-copy-btn:hover {
    background: #F1F5F9;
    border-color: #94A3B8;
    color: #0F172A;
}

.meta-segmented-nav {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #F1F5F9;
    padding: 4px;
    border-radius: 10px;
    margin-bottom: 20px;
    width: fit-content;
}
.meta-segmented-btn {
    border: none;
    background: transparent;
    color: #64748B;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 12.5px;
    font-weight: 700;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all 0.2s ease;
}
.meta-segmented-btn.active {
    background: #FFFFFF;
    color: #0081FB;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
}
.meta-segmented-btn:not(.active):hover {
    color: #1E293B;
}
</style>

<!-- ============================================================ -->
<!-- 1. PAGE HEADER                                              -->
<!-- ============================================================ -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0081FB, #0064E0); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 14px rgba(0, 129, 251, 0.25);">
            <i class="fa-brands fa-meta"></i>
        </div>
        <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
            Meta Lead Ads Integration Hub
        </h1>
    </div>
</div>

<!-- ============================================================ -->
<!-- 2. TOP KPI OVERVIEW METRICS                                 -->
<!-- ============================================================ -->
<div class="meta-kpi-grid">
    <!-- Metric 1: Total Leads -->
    <div class="meta-kpi-card">
        <div class="kpi-avatar-box" style="background: rgba(0, 129, 251, 0.1); color: #0081FB; border: 1px solid rgba(0, 129, 251, 0.15);">
            <i class="fa-brands fa-meta"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Meta Leads Ingested</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #0F172A; line-height: 1.1; margin: 2px 0;">
                {{ number_format($totalMetaLeads) }}
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Total FB &amp; IG enquiries</div>
        </div>
    </div>

    <!-- Metric 2: Today's Inbound -->
    <div class="meta-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-calendar-day"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Today's Inbound</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #10B981; line-height: 1.1; margin: 2px 0;">
                {{ number_format($todayMetaLeads) }}
            </div>
            <div style="font-size: 11.5px; color: #10B981; font-weight: 600;">Ingested today</div>
        </div>
    </div>

    <!-- Metric 3: Auto-Assigned Staff -->
    <div class="meta-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-purple">
            <i class="fa-solid fa-arrows-spin"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Auto-Assigned Staff</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #6366F1; line-height: 1.1; margin: 2px 0;">
                {{ number_format($assignedMetaLeads) }}
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Round-robin distributed</div>
        </div>
    </div>

    <!-- Metric 4: Webhook Gateway -->
    <div class="meta-kpi-card">
        <div class="kpi-avatar-box" style="background: rgba(16, 185, 129, 0.1); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.15);">
            <i class="fa-solid fa-tower-broadcast"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Webhook Gateway</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 800; color: #059669; line-height: 1.2; margin: 2px 0; display: flex; align-items: center; gap: 8px;">
                <span class="meta-status-pulse"></span>
                <span>Active &amp; Ready</span>
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Listening on port 80/443</div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- 3. TWIN CONNECTION CARDS: WEBHOOK CONFIG + API CREDENTIALS  -->
<!-- ============================================================ -->
<div class="meta-twin-grid">

    <!-- Left Card: Meta Webhook Configuration -->
    <div class="meta-config-card">
        <div>
            <!-- Header -->
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 11px;">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(0, 129, 251, 0.1); color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-satellite-dish"></i>
                    </div>
                    <div>
                        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                            Webhook Endpoint Setup
                        </h3>
                        <span style="font-size: 12px; color: #64748B;">Copy endpoints to your Meta Developer App</span>
                    </div>
                </div>
                <span class="badge-pill badge-pill-blue" style="font-size: 10px; font-weight: 700;">Step 1: Webhook</span>
            </div>

            <!-- Guide Instruction Box -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 11px 14px; margin-bottom: 18px; font-size: 12px; color: #475569; line-height: 1.5; display: flex; align-items: flex-start; gap: 8px;">
                <i class="fa-solid fa-circle-info" style="color: #0081FB; font-size: 14px; margin-top: 2px;"></i>
                <div>
                    In <strong>Meta Developers</strong> &rarr; <strong>Webhooks</strong> &rarr; Select <strong>Page</strong> &rarr; Click <strong>Edit Subscription</strong>.
                </div>
            </div>

            <!-- Field 1: Callback URL -->
            <div style="margin-bottom: 16px;">
                <label class="meta-input-label" for="webhookUrlInput">
                    Webhook Callback URL
                </label>
                <div style="display: flex; gap: 8px;">
                    <input type="text" id="webhookUrlInput" value="{{ $webhookUrl }}" readonly class="meta-code-input">
                    <button type="button" onclick="copyToClipboard('webhookUrlInput', this)" class="meta-copy-btn">
                        <i class="fa-regular fa-copy"></i> Copy URL
                    </button>
                </div>
            </div>

            <!-- Field 2: Verify Token -->
            <div style="margin-bottom: 18px;">
                <label class="meta-input-label" for="verifyTokenInput">
                    Verify Token (<code style="font-family: 'JetBrains Mono', monospace; text-transform: none; color: #0081FB;">hub.verify_token</code>)
                </label>
                <div style="display: flex; gap: 8px;">
                    <input type="text" id="verifyTokenInput" value="{{ $verifyToken }}" readonly class="meta-code-input">
                    <button type="button" onclick="copyToClipboard('verifyTokenInput', this)" class="meta-copy-btn">
                        <i class="fa-regular fa-copy"></i> Copy Token
                    </button>
                </div>
            </div>
        </div>

        <!-- Required Field Callout Footer -->
        <div style="background: rgba(0, 129, 251, 0.04); border: 1px dashed rgba(0, 129, 251, 0.35); border-radius: 12px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-check" style="color: #0081FB; font-size: 16px;"></i>
                <div>
                    <div style="font-size: 12px; font-weight: 700; color: #0F172A;">Required Webhook Field</div>
                    <div style="font-size: 11.5px; color: #64748B;">Under Page subscription fields, check the box next to <strong>leadgen</strong>.</div>
                </div>
            </div>
            <span class="badge-pill badge-pill-blue" style="font-size: 11px; font-family: 'JetBrains Mono', monospace; font-weight: 700;">leadgen</span>
        </div>
    </div>

    <!-- Right Card: Meta Graph API Token Form -->
    <div class="meta-config-card">
        <form method="POST" action="{{ route('admin.meta-integration.credentials') }}" style="display: flex; flex-direction: column; height: 100%; justify-content: space-between;">
            @csrf
            
            <div>
                <!-- Header -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                    <div style="display: flex; align-items: center; gap: 11px;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(99, 102, 241, 0.1); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="fa-solid fa-key"></i>
                        </div>
                        <div>
                            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                                Meta Graph API Credentials
                            </h3>
                            <span style="font-size: 12px; color: #64748B;">Fetch customer questions, answers &amp; form data</span>
                        </div>
                    </div>
                    <span class="badge-pill badge-pill-purple" style="font-size: 10px; font-weight: 700;">Step 2: Auth</span>
                </div>

                <!-- Page Access Token Field -->
                <div style="margin-bottom: 14px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <label class="meta-input-label" style="margin-bottom: 0;">
                            Page Access Token (EAAG...)
                        </label>
                        <div style="display: flex; gap: 4px;">
                            <span class="badge-pill badge-pill-slate" style="font-size: 9.5px; padding: 2px 6px;">leads_retrieval</span>
                            <span class="badge-pill badge-pill-slate" style="font-size: 9.5px; padding: 2px 6px;">pages_manage_ads</span>
                        </div>
                    </div>
                    <div style="position: relative;">
                        <input type="password" id="pageAccessTokenInput" name="page_access_token" value="{{ $pageAccessToken }}" placeholder="Paste your Long-Lived Meta Page Access Token" class="meta-code-input" style="padding-right: 38px;">
                        <button type="button" onclick="togglePasswordVisibility('pageAccessTokenInput', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94A3B8; cursor: pointer; padding: 0;" title="Toggle Visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- App Secret Field -->
                <div style="margin-bottom: 14px;">
                    <label class="meta-input-label">
                        App Secret <span style="font-weight: 500; color: #94A3B8; text-transform: none;">(Optional for SHA256 appsecret_proof)</span>
                    </label>
                    <input type="password" name="app_secret" value="{{ $appSecret }}" placeholder="Facebook App Secret" class="meta-code-input">
                </div>

                <!-- Verify Token & Graph Version Row -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 18px;">
                    <div>
                        <label class="meta-input-label">Verify Token Sync</label>
                        <input type="text" name="verify_token" value="{{ $verifyToken }}" required class="meta-code-input">
                    </div>
                    <div>
                        <label class="meta-input-label">Graph API Version</label>
                        <input type="text" name="graph_version" value="{{ $graphVersion }}" required class="meta-code-input">
                    </div>
                </div>
            </div>

            <!-- Save Credentials Button -->
            <button type="submit" style="width: 100%; padding: 11px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 800; border-radius: 10px; cursor: pointer; background: #4F46E5; color: #FFFFFF; border: none; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.28); transition: all 0.2s ease;">
                <i class="fa-solid fa-floppy-disk"></i> Save &amp; Sync Meta Credentials
            </button>
        </form>
    </div>
</div>

<!-- ============================================================ -->
<!-- 4. FACEBOOK / META ADS LEAD IMPORTER (CSV & GRAPH API)       -->
<!-- ============================================================ -->
<div id="importSection" style="background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9); border-radius: 16px; margin-bottom: 24px; box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03); overflow: hidden;">
    <!-- Panel Header with Toggle -->
    <div onclick="toggleImportSection()" style="padding: 16px 22px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; background: #FFFFFF; border-bottom: 1px solid #F1F5F9; user-select: none;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, #0081FB, #0064E0); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 16px; box-shadow: 0 3px 10px rgba(0, 129, 251, 0.25);">
                <i class="fa-solid fa-cloud-arrow-up"></i>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                        Meta Lead Importer (CSV / Batch &amp; Direct API)
                    </h3>
                    <span class="badge-pill badge-pill-blue" style="font-size: 10.5px;">
                        <i class="fa-solid fa-bolt"></i> Instant Ingestion
                    </span>
                </div>
                <span style="font-size: 12px; color: #64748B;">
                    Upload exported leads from Meta Ads Manager / Business Suite Lead Center into DoxaOS CRM
                </span>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 12px;">
            <span class="badge-pill badge-pill-green" style="font-size: 11px;">
                <i class="fa-solid fa-check"></i> Round-Robin Ready
            </span>
            <span id="importToggleText" style="font-size: 12.5px; font-weight: 700; color: #0081FB; display: flex; align-items: center; gap: 5px;">
                <span>Close Panel</span> <i id="importChevron" class="fa-solid fa-chevron-up" style="font-size: 11px;"></i>
            </span>
        </div>
    </div>

    <!-- Panel Body -->
    <div id="importBody" style="padding: 22px 24px; display: block;">
        <!-- Segmented Tab Navigation -->
        <div class="meta-segmented-nav">
            <button type="button" onclick="switchImportTab('upload')" id="tabBtnUpload" class="meta-segmented-btn active">
                <i class="fa-solid fa-file-arrow-up"></i> Upload Meta Lead CSV File
            </button>
            <button type="button" onclick="switchImportTab('paste')" id="tabBtnPaste" class="meta-segmented-btn">
                <i class="fa-solid fa-clipboard-list"></i> Paste CSV Rows Directly
            </button>
            <button type="button" onclick="switchImportTab('sync')" id="tabBtnSync" class="meta-segmented-btn">
                <i class="fa-solid fa-arrows-rotate"></i> Live Graph API Sync (Form ID)
            </button>
        </div>

        <!-- MAIN CSV IMPORT FORM (Handles File & Paste) -->
        <form id="metaImportForm" method="POST" action="{{ route('admin.meta-integration.import') }}" enctype="multipart/form-data">
            @csrf

            <!-- TAB 1: File Upload Box -->
            <div id="tabContentUpload" style="margin-bottom: 20px;">
                <div id="dropZone" style="border: 2px dashed #CBD5E1; border-radius: 12px; padding: 28px 20px; text-align: center; background: #F8FAFC; cursor: pointer; transition: all 0.2s ease;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(0, 129, 251, 0.08); color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 20px; margin: 0 auto 10px auto;">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <div style="font-size: 14px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">
                        Drop your Facebook Ads Manager CSV export here, or <span style="color: #0081FB; text-decoration: underline;">Browse File</span>
                    </div>
                    <p style="font-size: 12px; color: #64748B; margin: 0 0 10px 0;">
                        Supports standard Meta Lead Center exports (.csv or .txt, UTF-8) up to 10MB
                    </p>
                    <input type="file" id="csvFileInput" name="csv_file" accept=".csv,.txt" style="display: none;" onchange="handleFileSelected(this)">
                    
                    <div id="fileSelectedDisplay" style="display: none; margin-top: 10px;">
                        <span style="display: inline-flex; align-items: center; gap: 8px; background: #ECFDF5; border: 1px solid #10B981; color: #065F46; padding: 6px 14px; border-radius: 20px; font-size: 12.5px; font-weight: 700;">
                            <i class="fa-solid fa-circle-check" style="color: #10B981;"></i>
                            <span id="fileNameText">filename.csv</span>
                            <i class="fa-solid fa-xmark" onclick="clearSelectedFile(event)" style="cursor: pointer; margin-left: 6px;" title="Remove file"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- TAB 2: Quick Paste Box -->
            <div id="tabContentPaste" style="display: none; margin-bottom: 20px;">
                <label class="meta-input-label">
                    Paste CSV Data (Include Header Row):
                </label>
                <textarea name="csv_text" rows="6" placeholder="full_name,phone_number,email,city,campaign_name,service_required,budget&#10;Arun Prakash,+919840123456,arun@gmail.com,Chennai,DoxaOS FB Ads,Cloud ERP,100000&#10;Divya Bharathi,+919789012345,divya@gmail.com,Coimbatore,DoxaOS FB Ads,Billing Software,50000" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 12px; font-size: 12px; font-family: 'JetBrains Mono', monospace; color: #0F172A; resize: vertical; line-height: 1.5; background: #F8FAFC;"></textarea>
                <span style="font-size: 11.5px; color: #64748B; display: block; margin-top: 5px;">
                    💡 Tip: You can paste rows directly from Google Sheets, Microsoft Excel, or Facebook Ads Lead Center.
                </span>
            </div>

            <!-- INGESTION SETTINGS GRID -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 18px; margin-bottom: 20px;">
                <div style="font-size: 11.5px; font-weight: 800; color: #334155; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 12px; display: flex; align-items: center; gap: 7px;">
                    <i class="fa-solid fa-sliders" style="color: #0081FB;"></i> Lead Ingestion &amp; Telecaller Allocation Rules
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                    <!-- Target Campaign -->
                    <div>
                        <label class="meta-input-label">Meta Ad Campaign</label>
                        <select name="campaign_id" id="campaignSelect" onchange="toggleNewCampaignInput(this)" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600; color: #0F172A;">
                            <option value="">-- Auto-detect from CSV 'campaign_name' --</option>
                            <option value="__new__">➕ Type New Campaign Name...</option>
                            @foreach($campaigns as $camp)
                                <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                            @endforeach
                        </select>
                        <div id="newCampaignWrapper" style="display: none; margin-top: 6px;">
                            <input type="text" name="new_campaign_name" placeholder="Enter new Meta Campaign name..." style="width: 100%; border: 1px solid #0081FB; border-radius: 8px; padding: 7px 10px; font-size: 12px; background: #FFFFFF;">
                        </div>
                    </div>

                    <!-- Telecaller Allocation -->
                    <div>
                        <label class="meta-input-label">Telecaller Assignment</label>
                        <select name="assigned_to" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600; color: #0F172A;">
                            <option value="round_robin">⚡ Auto-Assign: Round-Robin (Active Telecallers)</option>
                            <option value="unassigned">Leave Unassigned</option>
                            <optgroup label="Direct Staff Member:">
                                @foreach($staffMembers as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }} ({{ ucwords(str_replace('_', ' ', $staff->role)) }})</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <!-- Duplicate Handling -->
                    <div>
                        <label class="meta-input-label">Duplicate Prevention</label>
                        <select name="duplicate_action" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600; color: #0F172A;">
                            <option value="skip">Skip duplicates (Recommended)</option>
                            <option value="update">Update existing lead records</option>
                            <option value="create">Import anyway &amp; mark duplicate</option>
                        </select>
                    </div>

                    <!-- Lead Temperature -->
                    <div>
                        <label class="meta-input-label">Initial Lead Temperature</label>
                        <select name="temperature" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600; color: #0F172A;">
                            <option value="HOT" selected>🔥 HOT (Immediate call required)</option>
                            <option value="WARM">☀️ WARM (Standard follow-up)</option>
                            <option value="COLD">❄️ COLD (Nurture)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SUBMIT ACTION BAR -->
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; border-top: 1px solid #F1F5F9; padding-top: 16px;">
                <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #64748B;">
                    <i class="fa-solid fa-shield-check" style="color: #10B981; font-size: 15px;"></i>
                    <span>All custom Facebook form questions and answers are parsed into Lead Details automatically.</span>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <a href="{{ route('admin.meta-integration.sample-csv') }}" class="meta-action-btn meta-action-btn-secondary" style="font-size: 12.5px; padding: 8px 14px;">
                        <i class="fa-solid fa-download"></i> Sample CSV
                    </a>

                    <button type="submit" id="submitImportBtn" class="meta-action-btn meta-action-btn-primary" style="padding: 9px 20px;">
                        <i class="fa-solid fa-cloud-arrow-up"></i> <span>Import Leads Into CRM</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- TAB 3: Direct Meta Graph API Pull (Form ID) -->
        <div id="tabContentSync" style="display: none; padding-top: 6px;">
            <div style="background: rgba(0, 129, 251, 0.04); border: 1px solid rgba(0, 129, 251, 0.2); border-radius: 12px; padding: 18px; margin-bottom: 12px;">
                <div style="font-weight: 800; color: #0081FB; font-size: 13.5px; margin-bottom: 4px; display: flex; align-items: center; gap: 7px;">
                    <i class="fa-solid fa-bolt"></i> Direct Live Fetch from Meta Graph API
                </div>
                <p style="font-size: 12px; color: #475569; margin: 0 0 14px 0;">
                    Fetch recent lead inquiries directly from your active Meta Instant Form using your configured Page Access Token.
                </p>

                <form method="POST" action="{{ route('admin.meta-integration.sync-api') }}">
                    @csrf
                    <div style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 12px; align-items: end;">
                        <div>
                            <label class="meta-input-label">
                                Meta Lead Form ID (form_id) <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="meta_form_id" placeholder="e.g. 102938475619283" required class="meta-code-input">
                        </div>

                        <div>
                            <label class="meta-input-label">Max Leads to Pull</label>
                            <input type="number" name="lead_limit" value="50" min="1" max="200" class="meta-code-input">
                        </div>

                        <div>
                            <button type="submit" class="meta-action-btn meta-action-btn-primary" style="padding: 10px 20px;">
                                <i class="fa-solid fa-arrows-rotate"></i> Pull Live Leads
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- 5. INTERACTIVE TEST SIMULATOR SECTION                        -->
<!-- ============================================================ -->
<div id="testSimulationSection" style="background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9); border-radius: 16px; margin-bottom: 24px; box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03); overflow: hidden;">
    <div onclick="toggleSimulator()" style="padding: 16px 22px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; background: #FFFFFF; border-bottom: 1px solid #F1F5F9; user-select: none;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(245, 158, 11, 0.12); color: #F59E0B; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                <i class="fa-solid fa-flask-vial"></i>
            </div>
            <div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                    Live Meta Lead Simulator &amp; Ingestion Test
                </h3>
                <span style="font-size: 12px; color: #64748B;">Test the automated ingestion pipeline directly in your browser with zero Facebook ad spend</span>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span class="badge-pill badge-pill-amber" style="font-size: 10.5px;">
                <i class="fa-solid fa-bolt"></i> Test Engine
            </span>
            <span id="simToggleText" style="font-size: 12px; font-weight: 700; color: #64748B; display: flex; align-items: center; gap: 5px;">
                <span>Open Form</span> <i id="simChevron" class="fa-solid fa-chevron-down" style="font-size: 11px;"></i>
            </span>
        </div>
    </div>

    <div id="simulatorBody" style="padding: 22px 24px; display: none; background: #FAFAFA;">
        <form method="POST" action="{{ route('admin.meta-integration.test') }}">
            @csrf
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-bottom: 14px;">
                <div>
                    <label class="meta-input-label">Lead Prospect Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" placeholder="e.g. Vignesh Sundaram" value="Vignesh Sundaram" required class="meta-code-input" style="font-family: inherit;">
                </div>

                <div>
                    <label class="meta-input-label">Mobile Phone <span style="color: #ef4444;">*</span></label>
                    <input type="tel" name="phone" placeholder="e.g. +91 98401 55678" value="+91 98401 {{ rand(10000, 99999) }}" required class="meta-code-input">
                </div>

                <div>
                    <label class="meta-input-label">Email Address</label>
                    <input type="email" name="email" placeholder="e.g. vignesh.leads@gmail.com" value="vignesh.{{ rand(10, 99) }}@example.com" class="meta-code-input">
                </div>

                <div>
                    <label class="meta-input-label">City / State</label>
                    <input type="text" name="city" placeholder="e.g. Chennai, Tamil Nadu" value="Chennai, Tamil Nadu" class="meta-code-input" style="font-family: inherit;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                <div>
                    <label class="meta-input-label">Meta Ad Campaign Name</label>
                    <input type="text" name="campaign_name" placeholder="e.g. DoxaOS Software Ads - Tamil Nadu" value="DoxaOS Software Ads - Tamil Nadu" class="meta-code-input" style="font-family: inherit;">
                </div>

                <div>
                    <label class="meta-input-label">Custom Instant Form: "Service Needed"</label>
                    <input type="text" name="service_required" placeholder="e.g. Custom ERP &amp; Billing Software" value="Custom ERP &amp; Billing Software" class="meta-code-input" style="font-family: inherit;">
                </div>

                <div>
                    <label class="meta-input-label">Custom Instant Form: "Budget"</label>
                    <input type="text" name="budget" placeholder="e.g. ₹50,000 - ₹1,00,000" value="₹50,000 - ₹1,00,000" class="meta-code-input" style="font-family: inherit;">
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #E2E8F0; padding-top: 14px; flex-wrap: wrap; gap: 12px;">
                <div style="font-size: 12px; color: #64748B;">
                    <i class="fa-solid fa-robot" style="color: #0081FB;"></i> Pipeline triggers: <strong>Duplicate Check &rarr; Lead Creation &rarr; Telecaller Allocation &rarr; Timeline Activity Log</strong>.
                </div>
                <button type="submit" class="meta-action-btn meta-action-btn-primary" style="background: linear-gradient(135deg, #F59E0B, #D97706); box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);">
                    <i class="fa-solid fa-paper-plane"></i> Send Test Lead to Webhook
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================ -->
<!-- 6. AUTO-IMPORTED META LEADS STREAM TABLE                     -->
<!-- ============================================================ -->
<div class="doxa-table-container" style="margin-bottom: 26px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.5);">
        <div>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-brands fa-meta" style="color: #0081FB;"></i> Live Ingested Meta Leads Stream
            </h3>
            <span style="font-size: 12px; color: #64748B;">Real-time feed of leads ingested through Facebook &amp; Instagram ads</span>
        </div>
        <a href="{{ route('admin.leads.index') }}?source=META_ADS" style="color: #0081FB; font-size: 12.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
            <span>View All in CRM</span> <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
        </a>
    </div>

    <div class="table-responsive-wrapper" style="overflow-x: auto;">
        <table class="doxa-table" id="meta-leads-table" style="table-layout: fixed; width: 100%;">
            <thead>
                <tr>
                    <th style="width: 25%;">LEAD NAME &amp; CONTACT</th>
                    <th style="width: 20%;">META CAMPAIGN &amp; IDS</th>
                    <th style="width: 25%;">CUSTOM INSTANT FORM Q&amp;A</th>
                    <th style="width: 15%;">ROUND-ROBIN STAFF</th>
                    <th style="width: 15%; text-align: right;">INGESTED / ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLeads as $lead)
                <tr>
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; display: block;">{{ $lead->name }}</strong>
                        <div style="font-size: 12px; color: #475569; margin-top: 3px; display: flex; align-items: center; gap: 5px;">
                            <i class="fa-solid fa-phone" style="font-size: 10px; color: #64748B;"></i> {{ $lead->phone }}
                        </div>
                        @if($lead->email)
                            <div style="font-size: 11.5px; color: #64748B; margin-top: 1px; display: flex; align-items: center; gap: 5px;">
                                <i class="fa-regular fa-envelope" style="font-size: 10px;"></i> {{ $lead->email }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 700; color: #1E293B; font-size: 12.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $lead->campaign?->name ?? 'Meta Lead Ad Campaign' }}
                        </div>
                        <div style="font-size: 11px; color: #0081FB; font-family: 'JetBrains Mono', monospace; margin: 2px 0;">
                            ID: {{ $lead->meta_leadgen_id ?? 'N/A' }}
                        </div>
                        <span class="badge-pill badge-pill-blue" style="font-size: 10px; padding: 2px 7px;">
                            <i class="fa-brands fa-meta"></i> META_ADS
                        </span>
                    </td>
                    <td>
                        @php
                            $customAnswers = [];
                            if (!empty($lead->raw_field_data) && is_array($lead->raw_field_data)) {
                                foreach($lead->raw_field_data as $fld) {
                                    $fName = strtolower($fld['name'] ?? '');
                                    if (!in_array($fName, ['full_name', 'name', 'phone_number', 'phone', 'email'])) {
                                        $val = is_array($fld['values'] ?? null) ? ($fld['values'][0] ?? '') : ($fld['values'] ?? '');
                                        if (!empty($val)) {
                                            $customAnswers[] = [
                                                'label' => ucwords(str_replace(['_', '-'], ' ', $fName)),
                                                'val'   => $val
                                            ];
                                        }
                                    }
                                }
                            }
                        @endphp

                        @if(!empty($customAnswers))
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                @foreach(array_slice($customAnswers, 0, 2) as $ca)
                                    <div style="font-size: 11.5px; line-height: 1.35; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <span style="color: #64748B; font-weight: 600;">{{ $ca['label'] }}:</span>
                                        <strong style="color: #0F172A;">{{ Str::limit($ca['val'], 38) }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        @elseif(!empty($lead->requirement_notes))
                            <div style="font-size: 11.5px; color: #334155; line-height: 1.35; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Str::limit($lead->requirement_notes, 50) }}
                            </div>
                        @else
                            <span style="font-size: 11px; color: #94A3B8;">Standard Lead Form</span>
                        @endif
                    </td>
                    <td>
                        @if($lead->assignedUser)
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 30px; height: 30px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">
                                    {{ strtoupper(substr($lead->assignedUser->name, 0, 2)) }}
                                </div>
                                <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <div style="font-weight: 700; font-size: 12px; color: #0F172A;">{{ $lead->assignedUser->name }}</div>
                                    <span style="font-size: 10.5px; color: #64748B;">{{ ucwords(str_replace('_', ' ', $lead->assignedUser->role)) }}</span>
                                </div>
                            </div>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">Unassigned</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <div style="font-size: 11.5px; color: #1E293B; font-weight: 700;">{{ $lead->created_at->format('d M Y') }}</div>
                        <div style="font-size: 10.5px; color: #64748B; font-family: 'JetBrains Mono', monospace; margin-bottom: 5px;">{{ $lead->created_at->format('h:i A') }}</div>
                        <a href="{{ route('admin.leads.edit', $lead) }}" style="background: #F8FAFC; border: 1px solid #CBD5E1; color: #334155; font-size: 11.5px; font-weight: 600; border-radius: 6px; padding: 4px 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="table-empty-row" style="text-align: center; padding: 40px; color: #94A3B8;">
                        <i class="fa-brands fa-meta" style="font-size: 32px; color: #CBD5E1; margin-bottom: 10px; display: block;"></i>
                        No Meta leads imported yet. Use the <strong>Meta Lead Importer</strong> above to upload your enquiries!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(isset($recentLeads) && method_exists($recentLeads, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $recentLeads->links() }}
</div>
@endif

<script>
function copyToClipboard(elementId, btnElement) {
    const input = document.getElementById(elementId);
    if (!input) return;
    
    input.select();
    input.setSelectionRange(0, 99999);
    
    const showSuccess = () => {
        if (!btnElement) return;
        const originalHtml = btnElement.innerHTML;
        btnElement.style.background = '#ECFDF5';
        btnElement.style.borderColor = '#10B981';
        btnElement.style.color = '#059669';
        btnElement.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
        
        setTimeout(() => {
            btnElement.style.background = '';
            btnElement.style.borderColor = '';
            btnElement.style.color = '';
            btnElement.innerHTML = originalHtml;
        }, 2000);
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value).then(showSuccess).catch(() => {
            document.execCommand('copy');
            showSuccess();
        });
    } else {
        document.execCommand('copy');
        showSuccess();
    }
}

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    } else {
        input.type = 'password';
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
}

function toggleSimulator(forceOpen = false) {
    const body = document.getElementById('simulatorBody');
    const chevron = document.getElementById('simChevron');
    const toggleText = document.getElementById('simToggleText');
    if (!body) return;
    
    const isClosed = body.style.display === 'none' || body.style.display === '';
    if (isClosed || forceOpen) {
        body.style.display = 'block';
        if (toggleText) toggleText.innerHTML = '<span>Close Form</span> <i id="simChevron" class="fa-solid fa-chevron-up" style="font-size: 11px;"></i>';
    } else {
        body.style.display = 'none';
        if (toggleText) toggleText.innerHTML = '<span>Open Form</span> <i id="simChevron" class="fa-solid fa-chevron-down" style="font-size: 11px;"></i>';
    }
}

function toggleImportSection(forceOpen = false) {
    const body = document.getElementById('importBody');
    const chevron = document.getElementById('importChevron');
    const toggleText = document.getElementById('importToggleText');
    if (!body) return;

    const isClosed = body.style.display === 'none' || body.style.display === '';
    if (isClosed || forceOpen) {
        body.style.display = 'block';
        if (toggleText) toggleText.innerHTML = '<span>Close Panel</span> <i id="importChevron" class="fa-solid fa-chevron-up" style="font-size: 11px;"></i>';
    } else {
        body.style.display = 'none';
        if (toggleText) toggleText.innerHTML = '<span>Open Panel</span> <i id="importChevron" class="fa-solid fa-chevron-down" style="font-size: 11px;"></i>';
    }
}

function switchImportTab(tabName) {
    const tabUpload = document.getElementById('tabContentUpload');
    const tabPaste = document.getElementById('tabContentPaste');
    const tabSync = document.getElementById('tabContentSync');
    const metaImportForm = document.getElementById('metaImportForm');

    const btnUpload = document.getElementById('tabBtnUpload');
    const btnPaste = document.getElementById('tabBtnPaste');
    const btnSync = document.getElementById('tabBtnSync');

    // Reset styles
    [btnUpload, btnPaste, btnSync].forEach(b => {
        if (!b) return;
        b.classList.remove('active');
    });

    if (tabName === 'upload') {
        tabUpload.style.display = 'block';
        tabPaste.style.display = 'none';
        tabSync.style.display = 'none';
        metaImportForm.style.display = 'block';
        btnUpload.classList.add('active');
    } else if (tabName === 'paste') {
        tabUpload.style.display = 'none';
        tabPaste.style.display = 'block';
        tabSync.style.display = 'none';
        metaImportForm.style.display = 'block';
        btnPaste.classList.add('active');
    } else if (tabName === 'sync') {
        tabUpload.style.display = 'none';
        tabPaste.style.display = 'none';
        tabSync.style.display = 'block';
        metaImportForm.style.display = 'none';
        btnSync.classList.add('active');
    }
}

function toggleNewCampaignInput(selectElem) {
    const wrapper = document.getElementById('newCampaignWrapper');
    if (selectElem.value === '__new__') {
        wrapper.style.display = 'block';
        wrapper.querySelector('input').focus();
    } else {
        wrapper.style.display = 'none';
    }
}

// Drag & drop file handler
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('csvFileInput');

if (dropZone && fileInput) {
    dropZone.addEventListener('click', () => fileInput.click());

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.borderColor = '#0081FB';
            dropZone.style.background = '#EFF6FF';
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.borderColor = '#CBD5E1';
            dropZone.style.background = '#F8FAFC';
        }, false);
    });

    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            fileInput.files = files;
            handleFileSelected(fileInput);
        }
    });
}

function handleFileSelected(input) {
    const display = document.getElementById('fileSelectedDisplay');
    const nameText = document.getElementById('fileNameText');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        nameText.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
        display.style.display = 'block';
    }
}

function clearSelectedFile(e) {
    e.stopPropagation();
    const input = document.getElementById('csvFileInput');
    const display = document.getElementById('fileSelectedDisplay');
    if (input) input.value = '';
    if (display) display.style.display = 'none';
}

// Form submit animation
const importForm = document.getElementById('metaImportForm');
if (importForm) {
    importForm.addEventListener('submit', function() {
        const btn = document.getElementById('submitImportBtn');
        if (btn) {
            btn.disabled = true;
            btn.style.opacity = '0.75';
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Ingesting Leads...</span>';
        }
    });
}
</script>
@endsection
