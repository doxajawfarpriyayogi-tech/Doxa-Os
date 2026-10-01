# 🚀 DOXA BUSINESS OS — MASTER ARCHITECTURE & IMPLEMENTATION BLUEPRINT

> **Comprehensive Business Operating System (CRM + Sales + Billing + Project + Staff Tracking + Partner + Renewals + Telecalling)**  
> **Platform:** Laravel 11 / PHP 8.2+ | MySQL | Flutter Mobile REST API | Blade Admin  
> **Prepared For:** Doxa / Synzo Multi-Business Ecosystem  
> **Version:** 1.0 Master Blueprint  

---

## 📑 TABLE OF CONTENTS

1. [Executive Summary & Core Philosophy](#1-executive-summary--core-philosophy)
2. [Master Implementation Roadmap (Step-by-Step Breakdown)](#2-master-implementation-roadmap-step-by-step-breakdown)
   - [STEP 1: Multi-Business Foundation, Zero-Trust Security & Staff Tracking](#step-1-multi-business-foundation-zero-trust-security--staff-tracking)
   - [STEP 2: Centralized Lead Engine, Ingestion & Deduplication](#step-2-centralized-lead-engine-ingestion--deduplication)
   - [STEP 3: Telecalling, Call Logs & Smart Follow-Up System](#step-3-telecalling-call-logs--smart-follow-up-system)
   - [STEP 4: Sales Pipeline, Quotation Builder & Client Conversion](#step-4-sales-pipeline-quotation-builder--client-conversion)
   - [STEP 5: Billing, GST/Non-GST Invoicing, Partial Payments & Expense](#step-5-billing-gstnon-gst-invoicing-partial-payments--expense)
   - [STEP 6: Project Management, Task Workflows & Build Approvals](#step-6-project-management-task-workflows--build-approvals)
   - [STEP 7: Digital Partner Management & Commission Engine](#step-7-digital-partner-management--commission-engine)
   - [STEP 8: AMC, Domain, Hosting & Renewal Automation Engine](#step-8-amc-domain-hosting--renewal-automation-engine)
   - [STEP 9: Unified REST API (Flutter App) & Real-time Webhooks](#step-9-unified-rest-api-flutter-app--real-time-webhooks)
   - [STEP 10: Owner 360° KPI Dashboard, Reports & Audit Trails](#step-10-owner-360-kpi-dashboard-reports--audit-trails)
3. [Complete Database Schema Architecture (Tables & Relationships)](#3-complete-database-schema-architecture)
4. [Laravel Advanced Folder & Modular Architecture](#4-laravel-advanced-folder--modular-architecture)
5. [Step-by-Step Execution Checklist](#5-step-by-step-execution-checklist)

---

## 1. 🎯 EXECUTIVE SUMMARY & CORE PHILOSOPHY

### Core Principle
> **"Owner-க்கு Complete Visibility; Staff-க்கு Assigned Scope மட்டும்."**

Doxa Business OS என்பது தனித்தனியான தனித்தனி மென்பொருட்கள் (Tally, Zoho, Excel, WhatsApp Web, Jira) பயன்படுத்துவதற்கு பதிலாக, ஒரு நிறுவனத்தின் அனைத்து இயக்கங்களையும் **ஒரே Centralized System-ல்** இணைக்கும் முழுமையான இயங்குதளம் ஆகும்.

```mermaid
graph TD
    A[Lead Ingestion: Meta / Google / WhatsApp / Partner] --> B[Lead Deduplication & Auto Assignment]
    B --> C[Telecalling & Follow-up Pipeline]
    C --> D[Quotation PDF Generation]
    D --> E[Client Conversion]
    E --> F[GST/Non-GST Invoicing & Partial Payments]
    F --> G[Project & Task Creation]
    G --> H[Developer Daily Work & Build Upload: Image/Video]
    H --> I[Owner/Manager Approval]
    I --> J[Client Delivery & Support Ticket]
    J --> K[Automated Renewal / AMC Expiry Alerts]
    K --> L[360° Financial & Productivity Report]
```

---

## 2. 🛣️ MASTER IMPLEMENTATION ROADMAP (STEP-BY-STEP BREAKDOWN)

---

### 🏢 STEP 1: Multi-Business Foundation, Zero-Trust Security & Staff Tracking

#### 1.1 Multi-Business Multi-Tenant Scoping
ஒரே instance-ல் பல நிறுவனங்களை (Doxa Infotech, Synzo Tech, Doxa Connect, Digital Marketing, Internship) தனித்தனி Branding மற்றும் GST configuration-உடன் நடத்தலாம்.

* **Business Profile Master**:
  - Name, Logo, Address, Mobile, Email, Website.
  - Tax Configuration: GST Type (`GST` vs `NON_GST`), GSTIN, PAN, State Code.
  - Banking Configuration: Bank Name, A/C No, IFSC, Branch, UPI ID, QR Code.
  - Billing Prefix: Invoice Prefix (e.g., `DOXA/INV/2026/`), Quotation Prefix (e.g., `DOXA/QT/2026/`), Next Counter.
  - Authorized Signature & Digital Seal upload.
* **Data Isolation Trait (`BelongsToBusiness`)**:
  - அனைத்து database queries-லும் தானாக `where('business_id', $currentBusinessId)` சேர்க்கப்படும்.
  - Super Admin / Owner-க்கு மட்டும் அனைத்து Businesses-ஐயும் toggle செய்து பார்க்கும் வசதி.

#### 1.2 Zero-Trust Role & Granular Permission Engine
* **Predefined Roles**:
  1. Super Admin / Owner (Full Access)
  2. Admin / Operations Head
  3. Sales Manager
  4. Sales Executive
  5. Telecaller
  6. Billing / Accounts Staff
  7. Project Manager
  8. Developer / Technical Staff
  9. Designer / Video Editor
  10. Digital Partner
  11. Custom Roles (Admin can create dynamically)
* **Granular Permissions Matrix**:
  - `view`, `create`, `edit`, `delete`, `download`, `export_excel`, `send_whatsapp`, `send_email`, `approve_task`, `assign_lead`, `view_financials`, `view_call_recordings`.

#### 1.3 Staff Attendance, Login Tracking & Activity Logger
* **Automatic Attendance**: Staff லாகின் செய்யும் போது `login_time`, `ip_address`, `device_info` பதிவு செய்யப்பட்டு attendance 'Present' என மாறும்.
* **Active vs Idle Time Detection**: Frontend JS Heartbeat (30-second ping) மூலம் staff கணினியில் வேலை செய்கிறாரா அல்லது Idle-ல் உள்ளாரா என்பது கணக்கிடப்படும்.
* **Daily Report Lockdown**: மாலை Logout செய்வதற்கு முன், அன்றைய Daily Work Report-ஐ பதிவு செய்யாமல் logout செய்ய முடியாது.

---

### 📥 STEP 2: Centralized Lead Engine, Ingestion & Deduplication

#### 2.1 Multi-Source Lead Webhooks & Integrations
* **Lead Sources**:
  - `META_ADS`: Facebook / Instagram Lead Ads Webhook API (instant lead sync).
  - `GOOGLE_ADS`: Google Lead Form Webhook / Connector API.
  - `WHATSAPP_BUSINESS`: Official WhatsApp Cloud API Webhook.
  - `WEBSITE_LANDING_PAGE`: Secure REST POST API token உடன் Landing page forms sync.
  - `DIGITAL_PARTNER`: Partner Mobile App / Portal lead form.
  - `OUTSOURCE_EXCEL_CSV`: Bulk Excel/CSV lead import with validation.
  - `MANUAL_LEAD`: Direct Walk-in / Phone inquiry entry.

#### 2.2 Intelligent Duplicate Lead Prevention
* புதிய Lead வரும்போது **Mobile Number**, **Email**, மற்றும் **Company Name** கொண்டு Database-ல் பரிசோதிக்கப்படும்:
  1. **New Lead**: புதிய Lead ID உருவாக்கப்பட்டு Pipeline-க்கு அனுப்பப்படும்.
  2. **Existing Lead**: ஏற்கனவே உள்ள Lead-ன் timeline-ல் "Customer re-inquired on [Source]" என Note சேர்க்கப்பட்டு, Assigned Staff-க்கு அலர்ட் செல்லும்.
  3. **Existing Client**: ஏற்கனவே உள்ள Client-ஆக இருந்தால் "Existing Client Inquiry" என tag செய்யப்படும்.

#### 2.3 Lead Auto-Assignment Algorithms
* **Round Robin**: Staff A $\to$ Staff B $\to$ Staff C $\to$ Staff A.
* **Source-Based**: Meta Leads $\to$ Team A; Google Leads $\to$ Team B; Partner Leads $\to$ Team C.
* **Business-Based**: Doxa Leads $\to$ Doxa Team; Synzo Leads $\to$ Synzo Team.
* **Manual Assignment**: Admin/Manager நேரடியாக staff-ஐ தேர்வு செய்தல்.

---

### 📞 STEP 3: Telecalling, Call Logs & Smart Follow-Up System

#### 3.1 Integrated Telecalling Workflow
* CRM Lead Screen-ல் உள்ள **[Call Now]** பட்டன் மூலம்:
  - Web Telephony / Mobile App Dialer API Trigger ஆகும்.
  - Call முடிந்ததும் தானாக `Call Duration`, `Date & Time`, `Agent Name` பதிவாகும்.
  - Call Outcome (Interested / Busy / Switch Off / Wrong Number / Follow-up / Quotation Requested) பதிவு செய்யப்படும்.

#### 3.2 Secure Call Recording Archive
* சட்டப்பூர்வ மற்றும் அனுமதியுடன் கூடிய அழைப்பு பதிவுகள் (Call Recordings) Secure Private Storage-ல் சேமிக்கப்படும்.
* **Access Rules**:
  - Owner: அனைத்து recordings கேட்கலாம் / பதிவிறக்கலாம்.
  - Sales Manager: தன் குழுவினரின் recordings கேட்கலாம்.
  - Telecaller: தனது சொந்த calls மட்டுமே கேட்க முடியும் (Download/Delete permission தனி கட்டுப்பாடு).

#### 3.3 Follow-up Reminder & Escalation Matrix
* **Scheduled Reminders**: Call, WhatsApp, Meeting, Demo, Payment Follow-up.
* **Smart Alerts**:
  - 15 நிமிடங்களுக்கு முன் Mobile Push Notification & Dashboard Banner.
  - **Missed Follow-up**: Staff குறித்த நேரத்தில் Follow-up செய்ய தவறினால் $\to$ Team Leader-க்கு Alert $\to$ Admin-க்கு Escalation $\to$ Auto-Reassign to next staff (Optional).

---

### 💼 STEP 4: Sales Pipeline, Quotation Builder & Client Conversion

#### 4.1 Visual Sales Pipeline (Kanban & List View)
Stages: `New Lead` $\to$ `Contacted` $\to$ `Interested` $\to$ `Demo Scheduled` $\to$ `Proposal Sent` $\to$ `Quotation Sent` $\to$ `Negotiation` $\to$ `Won / Convert` (அல்லது `Lost` with reason).

#### 4.2 Dynamic Quotation Builder
* **Itemized Products / Services**: Web Development, App Development, Digital Marketing, Hosting, AMC, Custom.
* **Dynamic Multi-Business Templates**:
  - Doxa Infotech Quotation $\to$ Doxa Logo, Color Theme, Terms, Bank Details.
  - Synzo Tech Quotation $\to$ Synzo Logo, Theme, Bank Details.
* **Quotation Features**:
  - Item Title, Description, Quantity, Rate, Discount (Flat / %), Tax (GST / Non-GST).
  - Validity Date, Payment Terms, Notes, Digital Signature.
  - One-Click PDF Download & Direct WhatsApp / Email Send.

#### 4.3 One-Click Client Conversion
* Quotation Approve ஆனவுடன், Lead-ன் அனைத்து விவரங்களும் (Name, Company, Phone, Email, Address, Lead Source) **Client Master Table**-க்கு மாற்றப்படும்.
* Lead-ன் முந்தைய Timeline History அனைத்தும் Client Profile-ல் பத்திரமாக இணைக்கப்படும்.

---

### 💰 STEP 5: Billing, GST/Non-GST Invoicing, Partial Payments & Expense

#### 5.1 Smart GST / Non-GST Invoicing Engine
* **Automatic Tax Calculations**:
  - Intra-State (Tamil Nadu $\to$ Tamil Nadu): `CGST (9%) + SGST (9%)`.
  - Inter-State (Tamil Nadu $\to$ Other States): `IGST (18%)`.
  - Non-GST Business: No tax breakdown; Clean Non-GST Invoice.
* **Business-Wise Unique Numbering**:
  - Doxa: `DOXA/INV/2026-27/0001`
  - Synzo: `SYN/INV/2026-27/0001`

#### 5.2 Partial Payment & Outstanding Ledger
* ஒரே Invoice-க்கு பல தவணைகளில் (Installments / Partial Payments) பணம் பெறலாம்.
  - Example: Total Invoice = ₹50,000
    - Receipt #1: ₹10,000 (Advance) $\to$ Balance = ₹40,000 (Status: `Partially Paid`)
    - Receipt #2: ₹20,000 (Milestone 1) $\to$ Balance = ₹20,000 (Status: `Partially Paid`)
    - Receipt #3: ₹20,000 (Final) $\to$ Balance = ₹0 (Status: `Paid`)
* ஒவ்வொரு Payment-க்கும் Instant **Payment Receipt PDF** உருவாகி WhatsApp / Email மூலம் Client-க்கு செல்லும்.

#### 5.3 Expense Management & Real Net Profit
* **Expense Categories**: Salary, Office Rent, Electricity, Internet, Meta Ads, Google Ads, Domain/Hosting Purchase, Software/SaaS, Travel, Equipment.
* **Live Net Revenue Calculation**:
  $$\text{Net Revenue} = \text{Total Received Amount} - \text{Total Business Expenses}$$

---

### 🛠️ STEP 6: Project Management, Task Workflows & Build Approvals

#### 6.1 Project Lifecycle & Milestone Setup
* Payment அல்லது Quotation உறுதியானவுடன் தானாக Project உருவாகும்:
  - Project ID, Client, Business, Project Type (Website, Mobile App, Software, Marketing, Internship).
  - Start Date, Target Delivery Date, Project Value, Project Manager, Assigned Developers/Designers.

#### 6.2 Task Decomposition & Daily Work Submission
* Project $\to$ Tasks (UI/UX, Backend API, Frontend Blade/Flutter, Testing, Deployment).
* **Staff Daily Work Submission**:
  - Staff தினமும் மாலை தான் செய்த பணிகளை Update செய்ய வேண்டும்:
    1. Today's Completed Work (%)
    2. Pending Work
    3. Tomorrow's Plan
    4. **Build Assets Upload**: Screenshots, Video Demos, Live Staging URLs.

#### 6.3 2-Tier Approval / Rework Workflow
```mermaid
graph TD
    A[Staff / Developer Submits Work Update + Build Media] --> B{Manager / Owner Review}
    B -->|Approved| C[Task Progress Updated + Logged]
    B -->|Rework Needed| D[Rework Note Added + Task Status Returned to Developer]
    D --> E[Developer Fixes & Resubmits]
    E --> B
```

#### 6.4 Project Change Request (Scope Management)
* Client புதிய Requirement கேட்டால்:
  - Existing Scope மாறாது.
  - **Change Request (CR)** உருவாக்கப்பட்டு கூடுதல் Quotation + Payment பெறப்பட்ட பிறகே புதிய Task உருவாக்கப்படும்.

---

### 🤝 STEP 7: Digital Partner Management & Commission Engine

#### 7.1 Digital Partner Portal & Mobile App
* Partners தங்கள் Login-ல் இருந்து:
  - புதிய Leads சேர்க்கலாம்.
  - தங்கள் Lead என்ன நிலையில் உள்ளது (Lead $\to$ Quotation $\to$ Converted $\to$ Project) என்பதை Live-ஆக பார்க்கலாம் (Client confidential data மறைக்கப்படும்).

#### 7.2 Automated Commission Splits & Payout Ledger
* Client payment செலுத்தியதும், Partner-ன் Commission Percentage (e.g., 10% or Fixed Slab) கணக்கிடப்பட்டு `partner_commissions` அட்டவணையில் சேரும்.
* **Payout Management**:
  - Admin/Accounts staff Partner-க்கு Bank / UPI மூலம் Commission அனுப்பியவுடன் Payout Voucher generate ஆகும்.

---

### 🔁 STEP 8: AMC, Domain, Hosting & Renewal Automation Engine

#### 8.1 Asset & Renewal Tracking Master
* ஒவ்வொரு Client-ன்:
  - Domain Name & Expiry Date (e.g., Godaddy / Namecheap)
  - Hosting Server & Expiry Date (e.g., AWS / Hostinger / DigitalOcean)
  - Annual Maintenance Contract (AMC) & Expiry Date
  - SSL Certificate Expiry Date
  - SaaS Subscription Expiry Date

#### 8.2 Multi-Stage Automated Reminder Engine (Cron Job)
* தினசரி நள்ளிரவு இயங்கும் Scheduled Command (`doxa:check-renewals`):
  - **30 Days Before Expiry**: First Alert to Client WhatsApp + Notification on Owner Dashboard.
  - **15 Days Before Expiry**: Second Alert + Quotation for Renewal Generated.
  - **3 Days Before Expiry**: Urgent Email to **Owner's Personal Email** + Client SMS/WhatsApp.
  - **1 Day Before Expiry**: Critical Final Alert.
  - **On Expiry Date**: "Service Expired / Suspended" Status Update.

---

### 📱 STEP 9: Unified REST API (Flutter App) & Real-time Webhooks

#### 9.1 Single API Backend for Flutter & Web
* Laravel Sanctum / Passport Token Authentication.
* Mobile App Endpoints for:
  - Telecaller: Call initiating, Call Log sync, Follow-up rescheduling.
  - Developer/Designer: Task viewing, Screenshot/Video uploading from mobile, Daily attendance punch-in/out.
  - Sales Team: On-field lead addition, Quotation PDF sharing.
  - Partner: Partner dashboard, Commission balance check.

#### 9.2 Real-time Push Notifications
* Firebase Cloud Messaging (FCM) மூலம்:
  - புதிய Lead வரும்போது Assigned Staff-க்கு instant notification.
  - 15-Minute Follow-up Reminder.
  - Build Approval / Rework Alert to Developer.
  - High-value Payment Alert to Owner.

---

### 📊 STEP 10: Owner 360° KPI Dashboard, Reports & Audit Trails

#### 10.1 Real-Time Executive KPI Dashboard
* **Financial Health**: Today's Collection, Monthly Turnover, Total Pending/Outstanding, Total Expenses, Net Profit Margin.
* **Lead Conversion Funnel**: Lead Source ROI (Meta vs Google vs Referral), Staff-wise Conversion Rate.
* **Project Delivery Status**: On-Time vs Delayed Projects, Pending Approvals, Developer Work Logs.
* **Renewals at Risk**: அடுத்த 30 நாட்களில் Expire ஆகவிருக்கும் Domains & AMCs.

#### 10.2 Zero-Trust Audit Trail System
* கணினியில் நடக்கும் ஒவ்வொரு மாற்றமும் (`Created`, `Updated`, `Deleted`, `Status Changed`, `Downloaded PDF`, `Viewed Recording`):
  - User ID, Timestamp, Old Value, New Value, IP Address, Device Info ஆகியவற்றுடன் **`audit_trails`** அட்டவணையில் நிரந்தரமாகப் பதிவாகும்.

---

## 3. 🗄️ COMPLETE DATABASE SCHEMA ARCHITECTURE

```mermaid
erDiagram
    BUSINESSES ||--o{ USERS : has
    BUSINESSES ||--o{ LEADS : owns
    BUSINESSES ||--o{ CLIENTS : owns
    BUSINESSES ||--o{ QUOTATIONS : generates
    BUSINESSES ||--o{ INVOICES : generates
    BUSINESSES ||--o{ PROJECTS : manages
    BUSINESSES ||--o{ EXPENSES : logs
    
    USERS ||--o{ LEADS : assigned_to
    USERS ||--o{ CALL_LOGS : makes
    USERS ||--o{ FOLLOW_UPS : handles
    USERS ||--o{ TASKS : assigned_to
    USERS ||--o{ TASK_WORK_LOGS : submits
    USERS ||--o{ STAFF_ATTENDANCE : logs
    
    LEADS ||--o{ CALL_LOGS : has
    LEADS ||--o{ FOLLOW_UPS : has
    LEADS ||--o{ LEAD_TIMELINES : tracks
    LEADS ||--o| CLIENTS : converts_to
    
    CLIENTS ||--o{ QUOTATIONS : receives
    CLIENTS ||--o{ INVOICES : billed
    CLIENTS ||--o{ PROJECTS : owns
    CLIENTS ||--o{ RENEWALS : subscribes
    
    QUOTATIONS ||--o{ QUOTATION_ITEMS : contains
    QUOTATIONS ||--o| INVOICES : converts_to
    
    INVOICES ||--o{ INVOICE_ITEMS : contains
    INVOICES ||--o{ PAYMENTS : receives
    
    PROJECTS ||--o{ TASKS : divides_into
    TASKS ||--o{ TASK_WORK_LOGS : tracks
    TASK_WORK_LOGS ||--o{ WORK_LOG_MEDIA : uploads
    
    PARTNERS ||--o{ LEADS : refers
    PARTNERS ||--o{ PARTNER_COMMISSIONS : earns
    PARTNER_COMMISSIONS ||--o{ PAYOUTS : paid_via
```

### Core Database Tables List:
1. `businesses` (Multi-Company master with GST & Bank settings)
2. `users` (Staff, Admins, Partners, Clients)
3. `roles` & `permissions` & `role_has_permissions` (Granular RBAC)
4. `staff_profiles` (Employee code, department, salary, joining date)
5. `staff_attendance` & `staff_activity_logs` (Login/logout, active/idle time)
6. `service_masters` (Website, Mobile App, SEO, AMC, Domain, Hosting catalog)
7. `leads` (All multi-channel leads)
8. `lead_timelines` (Complete chronological activity log per lead)
9. `call_logs` & `call_recordings` (Telephony details & audio links)
10. `follow_ups` (Scheduled reminders & escalation states)
11. `clients` & `client_documents` (Converted customer database)
12. `quotations` & `quotation_items` (Custom multi-business quotations)
13. `invoices` & `invoice_items` (GST / Non-GST billing)
14. `payments` & `payment_receipts` (Partial payments & transaction vouchers)
15. `expenses` & `expense_categories` (Office & operational expenses)
16. `projects` & `project_members` & `project_change_requests`
17. `tasks` (Milestone & individual tasks)
18. `task_work_logs` (Daily work report submissions)
19. `work_log_media` (Build screenshots, screen recordings, video demos)
20. `work_log_approvals` (Manager approval / rework comments)
21. `partners` & `partner_commissions` & `partner_payouts`
22. `renewals` (Domain, Hosting, AMC, SSL expiry tracking)
23. `audit_trails` (Immutable system-wide action logs)
24. `notifications` (In-app, push, and email notification logs)

---

## 4. 🏛️ LARAVEL ADVANCED FOLDER & MODULAR ARCHITECTURE

```
app/
├── Console/
│   └── Commands/
│       ├── CheckRenewalAlertsCommand.php        # Daily renewal checker
│       ├── SendFollowUpRemindersCommand.php     # Missed follow-up escalation
│       └── AutoAssignLeadsCommand.php           # Round-robin lead assignment
│
├── Contracts/                                   # Interfaces for Dependency Inversion
│   ├── LeadServiceInterface.php
│   ├── BillingServiceInterface.php
│   ├── QuotationPdfInterface.php
│   └── NotificationGatewayInterface.php
│
├── DTOs/                                        # Data Transfer Objects
│   ├── Lead/CreateLeadDTO.php
│   ├── Billing/InvoiceDTO.php
│   ├── Billing/QuotationDTO.php
│   └── Project/WorkLogSubmissionDTO.php
│
├── Events/                                      # Domain Events
│   ├── LeadIngestedEvent.php
│   ├── QuotationAcceptedEvent.php
│   ├── PaymentReceivedEvent.php
│   ├── TaskSubmittedForApprovalEvent.php
│   └── RenewalExpiringEvent.php
│
├── Listeners/                                   # Event Handlers
│   ├── AutoAssignLeadListener.php
│   ├── GenerateInvoiceFromQuotationListener.php
│   ├── CalculatePartnerCommissionListener.php
│   ├── SendRenewalAlertMailListener.php
│   └── RecordAuditTrailListener.php
│
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                               # Web Admin (Blade)
│   │   │   ├── DashboardController.php
│   │   │   ├── BusinessController.php
│   │   │   ├── LeadController.php
│   │   │   ├── TelecallingController.php
│   │   │   ├── QuotationController.php
│   │   │   ├── InvoiceController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── ProjectController.php
│   │   │   ├── TaskApprovalController.php
│   │   │   ├── StaffAttendanceController.php
│   │   │   ├── PartnerController.php
│   │   │   ├── RenewalController.php
│   │   │   └── RolePermissionController.php
│   │   │
│   │   ├── Api/V1/                              # Mobile App (Flutter REST API)
│   │   │   ├── AuthApiController.php
│   │   │   ├── LeadApiController.php
│   │   │   ├── TaskApiController.php
│   │   │   ├── WorkLogUploadApiController.php
│   │   │   ├── AttendanceApiController.php
│   │   │   └── PartnerApiController.php
│   │   │
│   │   └── Webhooks/                            # External Integrations
│   │       ├── MetaLeadWebhookController.php
│   │       ├── GoogleLeadWebhookController.php
│   │       ├── WhatsAppWebhookController.php
│   │       └── LandingPageLeadApiController.php
│   │
│   ├── Middleware/
│   │   ├── BelongsToBusinessScopeMiddleware.php
│   │   ├── ZeroTrustRolePermissionMiddleware.php
│   │   ├── StaffActivityHeartbeatMiddleware.php
│   │   └── AuditTrailMiddleware.php
│   │
│   └── Requests/                                # Validation Layer
│       ├── Lead/StoreLeadRequest.php
│       ├── Billing/StoreQuotationRequest.php
│       ├── Billing/StoreInvoiceRequest.php
│       └── Project/StoreWorkLogRequest.php
│
├── Jobs/                                        # Asynchronous Queue Workers
│   ├── IngestMetaLeadJob.php
│   ├── GeneratePdfQuotationJob.php
│   ├── GeneratePdfInvoiceJob.php
│   ├── SendWhatsAppNotificationJob.php
│   ├── SendFirebasePushNotificationJob.php
│   └── SendEmailAlertJob.php
│
├── Models/                                      # Eloquent Models with Global Scopes
├── Repositories/                                # Data Access Layer
├── Services/                                    # Pure Business Logic Layer
│   ├── Lead/
│   │   ├── LeadIngestionService.php
│   │   ├── DuplicateCheckService.php
│   │   ├── LeadAssignmentService.php
│   │   └── TelecallingService.php
│   ├── Billing/
│   │   ├── QuotationService.php
│   │   ├── InvoiceService.php
│   │   ├── PartialPaymentService.php
│   │   └── DynamicPdfService.php
│   ├── Project/
│   │   ├── ProjectService.php
│   │   ├── TaskService.php
│   │   └── ApprovalWorkflowService.php
│   ├── Staff/
│   │   ├── AttendanceService.php
│   │   └── IdleTimeTrackerService.php
│   └── Renewal/
│       └── RenewalAlertService.php
│
└── Traits/
    ├── BelongsToBusiness.php                    # Multi-company global scope
    ├── Auditable.php                            # Automatic creator/updater log
    └── HasPermissions.php
```

---

## 5. ✅ STEP-BY-STEP EXECUTION CHECKLIST

| Step | Phase / Module | Deliverables & Tasks | Target Status |
| :---: | :--- | :--- | :---: |
| **STEP 1** | **Foundation & Auth** | Setup Multi-Business schema, RBAC tables, Staff profile, Attendance & Activity tracker middleware. | ⏳ Ready to Start |
| **STEP 2** | **Lead Engine** | Webhook controllers (Meta, Google, WhatsApp, Web API), Duplicate prevention service, Round-robin assigner. | ⏳ Queued |
| **STEP 3** | **Telecalling & CRM** | Lead timeline, Call logging, Call recording storage link, Follow-up reminder cron & notifications. | ⏳ Queued |
| **STEP 4** | **Quotation & Sales** | Visual Kanban pipeline, Multi-business PDF Quotation generator, One-click Client conversion. | ⏳ Queued |
| **STEP 5** | **Billing & Payments** | GST/Non-GST Invoice builder, Partial payment ledger, Payment receipt PDF, Expense tracker. | ⏳ Queued |
| **STEP 6** | **Projects & Builds** | Project milestones, Task assignment, Staff daily work upload (Screenshots/Videos), Approval/Rework pipeline. | ⏳ Queued |
| **STEP 7** | **Digital Partners** | Partner portal/API, Commission split calculator, Payout disbursement tracker. | ⏳ Queued |
| **STEP 8** | **Renewals & Alerts** | Asset tracking (Domain/Hosting/AMC), 30-15-3-1 day automated alert cron to Owner personal email & Client WhatsApp. | ⏳ Queued |
| **STEP 9** | **Flutter REST API** | Sanctum Token Auth, Mobile API V1 endpoints, Firebase Push Notifications. | ⏳ Queued |
| **STEP 10**| **Owner Dashboard** | 360° Financial & Operations dashboard, Live profit calculation, Immutable audit log viewer. | ⏳ Queued |

---

*Blueprint Created by Antigravity AI — Pair Programming Partner for Doxa Business OS.*
