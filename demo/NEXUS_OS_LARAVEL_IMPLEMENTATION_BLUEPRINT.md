# 🚀 NEXUS OS — COMPLETE LARAVEL IMPLEMENTATION BLUEPRINT (V1.0 MASTER)

> **Role-Based Multi-Business Operating System** — Unified CRM + Smart Telecalling + Multi-Business GST Invoicing + Project Kanban + Automated Staff Attendance & Activity Time-Tracker + Office Expense (Petty Cash) + Server/Domain Renewal Escalator + Client & Partner Portals + Flutter Staff Mobile REST API  
> **Backend Framework:** Laravel 11 (PHP 8.2+) | **Database:** MySQL 8.0+ | **Authentication:** Laravel Sanctum (Zero-Trust Token & Session RBAC) | **Queue & Events:** Redis / Database Driver | **Mobile Client:** Flutter (iOS & Android) | **Admin Panel UI:** Blade + Vanilla CSS / Tailwind (Dark High-Tech Design System)  
> **Repository Target:** `c:\xampp\htdocs\DoxaOS`

---

## 📑 TABLE OF CONTENTS

1. [Executive Summary & Zero-Trust Role Model](#1-executive-summary--zero-trust-role-model)
2. [End-to-End Business Pipeline Flow](#2-end-to-end-business-pipeline-flow)
3. [Master Implementation Roadmap (Step-by-Step Specs)](#3-master-implementation-roadmap-step-by-step-specs)
   - [STEP 1: Multi-Business Isolation, Zero-Trust RBAC & Automatic Attendance](#step-1-multi-business-isolation-zero-trust-rbac--automatic-attendance)
   - [STEP 2: Omnichannel Lead Ingestion, Deduplication & Auto-Assignment](#step-2-omnichannel-lead-ingestion-deduplication--auto-assignment)
   - [STEP 3: Telecalling Suite, Web Dialer, Call Recordings & Follow-up Escalation](#step-3-telecalling-suite-web-dialer-call-recordings--follow-up-escalation)
   - [STEP 4: Sales Pipeline Kanban, Multi-Business Quotation & 1-Click Conversion](#step-4-sales-pipeline-kanban-multi-business-quotation--1-click-conversion)
   - [STEP 5: GST/Non-GST Billing, Milestone Partial Payments & Multi-Channel Dispatch](#step-5-gstnon-gst-billing-milestone-partial-payments--multi-channel-dispatch)
   - [STEP 6: Office Expense & Petty Cash Engine](#step-6-office-expense--petty-cash-engine)
   - [STEP 7: Project Kanban, Task Rework Cycles & Mandatory Daily Work Reports](#step-7-project-kanban-task-rework-cycles--mandatory-daily-work-reports)
   - [STEP 8: Server, Domain, SSL & AMC Renewal Automation Engine](#step-8-server-domain-ssl--amc-renewal-automation-engine)
   - [STEP 9: Digital Partner Network & Automated Commission Engine](#step-9-digital-partner-network--automated-commission-engine)
   - [STEP 10: Unified REST API for Flutter Mobile App & Push Notifications](#step-10-unified-rest-api-for-flutter-mobile-app--push-notifications)
   - [STEP 11: Owner 360° Command Center, Live Activity Feed & Immutable Audit Trail](#step-11-owner-360-command-center-live-activity-feed--immutable-audit-trail)
4. [Complete Database Schema & Migration Architecture](#4-complete-database-schema--migration-architecture)
5. [Laravel Advanced Folder & Modular Architecture](#5-laravel-advanced-folder--modular-architecture)
6. [Core Code Implementation (Production-Grade Snippets)](#6-core-code-implementation-production-grade-snippets)
7. [Flutter Staff App — API Contract & Screen Matrix](#7-flutter-staff-app--api-contract--screen-matrix)
8. [High-Tech Design System & UI Specifications](#8-high-tech-design-system--ui-specifications)
9. [Deployment, Security & Cron Scheduler Setup](#9-deployment-security--cron-scheduler-setup)
10. [Master Execution Checklist](#10-master-execution-checklist)

---

## 1. 🎯 EXECUTIVE SUMMARY & ZERO-TRUST ROLE MODEL

### Core Philosophy
> **"One Unified Login Portal. What each user sees, accesses, and executes is strictly restricted to their designated role — Zero UI Leakage, Zero Unauthorized Data Access. The Owner enjoys 100% 360° Real-Time Operational & Financial Visibility."**

```
┌────────────────────────────────────────────────────────────────────────────────────────┐
│                               ONE CENTRAL LOGIN PORTAL                                 │
│                     (Role-Aware Authentication & Dynamic Scoping)                      │
└──────────────────────────────────────────┬─────────────────────────────────────────────┘
                                           │
         ┌─────────────────────────────────┼─────────────────────────────────┐
         ▼                                 ▼                                 ▼
┌─────────────────┐               ┌─────────────────┐               ┌─────────────────┐
│   SUPER ADMIN   │               │   ACCOUNTANT    │               │    DEVELOPER    │
│  (Owner 360°)   │               │ (Billing/Exp.)  │               │ (Tasks/Reports) │
│ • All Businesses│               │ • Invoices/GST  │               │ • My Tasks Only │
│ • Full Revenue  │               │ • Petty Cash    │               │ • Daily Reports │
│ • Live Heartbeat│               │ • Receipts/PDF  │               │ • Build Media   │
│ • Audit Trails  │               │ • No Lead Data  │               │ • Auto Clock In │
└─────────────────┘               └─────────────────┘               └─────────────────┘
```

### 1.1 Role-Based Access Scope Matrix

| # | Role Key | Role Name | Allowed Modules & Scopes | Restricted / Blocked Features |
|---|---|---|---|---|
| 1 | `super_admin` | Super Admin (Owner) | Full System Access across all Businesses, Multi-Tenant switcher, Audit Logs, Delete overrides, Financial Analytics. | None |
| 2 | `admin` | Department Admin | Staff oversight, Lead reassignment, Project reviews, Daily report approvals for own department. | Company financial master settings, Delete audit logs |
| 3 | `sub_admin_accounts`| Accounts Lead | Invoices, Quotations, Payments, Petty Cash, GST reports, Partner commission disbursement. | Developer tasks, Lead CRM details, Call recordings |
| 4 | `accountant` | Billing Executive | Create Invoices, Log Payments, Download Receipts, Add Office Petty Cash entries. | Leads, Projects, Salary settings, User creation |
| 5 | `developer` | Technical Staff | View assigned Tasks, Progress updates, Submit mandatory daily work reports & build screenshots/videos. | Financials, Invoices, Client contacts, Unassigned projects |
| 6 | `digital_marketing`| Marketing Head | Meta/Google Ads integrations, Ingested leads overview, Campaign performance, Create content tasks. | Quotations, Invoices, Petty cash, Server credentials |
| 7 | `telecaller` | Telecalling Executive | Assigned Leads, Web Dialer, Call Status (Interested, Busy, Follow-up), Call Logs, Request Quotation. | Financials, Invoices, Other telecallers' leads & recordings |
| 8 | `content_creator` | Video & Content Editor | Assigned media tasks, Upload raw/final assets, Staging URLs, Rework resolution. | Leads, Accounts, System settings |
| 9 | `field_connect` | Field Sales / On-ground | Manual lead creation, GPS check-in at client shop/office, Route visits, Upload visit selfies/notes. | Backend system configs, Financial reports |
| 10 | `client` | Client Portal User | View active projects, Download Invoices/Receipts, Pay Online, Raise Support Tickets, View AMC renewal dates. | Staff logs, Internal discussions, Margin data |
| 11 | `digital_partner` | Channel Partner | Submit referral leads, Track lead progression, View earned vs paid commissions, Download payout slips. | Client contact info after handoff, Internal costs |

---

## 2. 🔄 END-TO-END BUSINESS PIPELINE FLOW

```mermaid
flowchart TD
    A[Multi-Source Leads: Meta / Google / WhatsApp / Field / Web] --> B[Deduplication Check: Phone / Email / Company]
    B --> C[Auto Assignment: Round-Robin / Skill / Business]
    C --> D[Telecalling & Web Dialer: Log Duration, Recordings & Notes]
    D --> E{Call Outcome}
    E -->|Follow-up Required| F[Follow-up Scheduler & Escalation Cron]
    E -->|Quotation Requested| G[Multi-Business Quotation Builder]
    F --> D
    G --> H{Quotation Decision}
    H -->|Negotiation / Rework| G
    H -->|Accepted / Advance Paid| I[1-Click Conversion: Client + GST Invoice]
    I --> J[Project Creation & Kanban Task Assignment]
    J --> K[Staff Daily Work & Build Upload: Image / Video / Staging]
    K --> L{2-Tier Manager Review}
    L -->|Rework Needed| J
    L -->|Approved| M[Final Delivery & Milestone Invoicing]
    M --> N[Asset Registration: Domain, Server, SSL, AMC Expiry]
    N --> O[Automated 30/15/3/1-Day Expiry Escalation Cron]
    O --> P[Personal Email & Client WhatsApp Renewal Alerts]
    
    subgraph Parallel Tracks
        Q[Office Petty Cash Tracker: Water / Tea / Pantry / SaaS]
        R[Digital Partner Commission Auto-Split]
        S[Staff 30-Sec JS Heartbeat: Active vs Idle Time Tracker]
    end
```

---

## 3. 🛣️ MASTER IMPLEMENTATION ROADMAP (STEP-BY-STEP SPECS)

---

### 🏢 STEP 1: Multi-Business Isolation, Zero-Trust RBAC & Automatic Attendance

#### 1.1 Multi-Business Scoping (`BelongsToBusiness`)
- Support unlimited businesses under a single deployment (e.g., `Doxa Infotech`, `Synzo Tech`, `Doxa Digital`, `Doxa Academy`).
- Each business maintains independent:
  - Branding: Name, Logo, Address, Support Phone, Website.
  - Tax Profile: GST Mode (`GST_REGISTERED` vs `NON_GST`), GSTIN, State Code, PAN.
  - Banking & UPI: Bank Name, A/C Number, IFSC, UPI ID, Static UPI QR Code.
  - Numbering Sequences: Custom invoice prefix (e.g., `DOXA/INV/26-27/001`), quotation prefix (e.g., `SYN/QT/26-27/001`).
  - Digital Seal & Authorized Signatory upload.
- **Data Isolation**: Global query scopes via `BelongsToBusiness` trait automatically inject `where('business_id', $currentBusinessId)` on every query.

#### 1.2 Zero-Trust Permission Engine
- Granular permissions: `leads.view`, `leads.create`, `leads.reassign`, `calls.dial`, `calls.recordings.listen`, `quotations.create`, `invoices.create`, `petty_cash.create`, `tasks.approve`, `renewals.manage`, `reports.financial`.
- Route guards enforce permissions on the server-side via `ZeroTrustRolePermissionMiddleware`. Menus outside user scope are never rendered in Blade or sent in API payloads.

#### 1.3 Automatic Attendance & Active vs Idle Time Tracking
- **Zero Manual Punch-in**: Successful login automatically marks attendance as `Present`, sets `login_time`, captures client `ip_address`, `user_agent`, and starts the activity clock.
- **30-Second JS Heartbeat**:
  - Web and Mobile frontend send a ping to `POST /api/v1/attendance/heartbeat` every 30 seconds with user activity flags (mouse/keyboard events or app focus).
  - Backend logs activity chunks. Gaps > 3 minutes without heartbeat are automatically flagged as **Idle Time**.
- **Mandatory Daily Work Report Gate**:
  - Logout is server-side blocked (`LogoutReportGateMiddleware`) unless today's `task_work_logs` record is submitted with:
    1. Completed Work Summary & Work Completion Percentage.
    2. Pending Work / Roadblocks.
    3. Tomorrow's Target Plan.
    4. Proof Media (Screenshots / Video Demo / Staging URL).

---

### 📥 STEP 2: Omnichannel Lead Ingestion, Deduplication & Auto-Assignment

#### 2.1 Lead Ingestion Channels
1. **Meta Ads Webhook**: Real-time webhook ingestion from Facebook & Instagram Instant Forms.
2. **Google Ads Webhook**: Ingestion from Google Search & YouTube Lead Extensions.
3. **WhatsApp Business Cloud API**: Auto-capture inbound enquiries as leads.
4. **Website & Landing Pages**: REST API webhook (`POST /api/v1/webhooks/landing-lead`) with API token authentication.
5. **CSV / Excel Bulk Import**: Upload with mapping preview and validation.
6. **Field Connect Mobile App**: On-ground sales staff add leads with GPS coordinates and shop photos.

#### 2.2 Deduplication Engine
- Automatic lookup against existing records using Normalized Phone Number (E.164), Email Address, and Company Name.
- If duplicate is found:
  - Existing Client: Marked as `RE_ENQUIRY_EXISTING_CLIENT` and linked to existing client profile.
  - Active Lead: Inbound inquiry is appended to the existing lead's timeline with a timestamped notification to the assigned executive.
  - Closed/Lost Lead: Marked as `REACTIVATED_LEAD` and moved to top of telecalling queue.

#### 2.3 Intelligent Lead Assignment
- Routing strategies:
  - **Round Robin**: Even distribution across active, logged-in telecallers.
  - **Source/Campaign-Based**: High-ticket Meta campaigns route to senior sales executives.
  - **Business-Based**: Synzo leads route to Synzo field executives; Doxa IT leads route to software reps.

---

### 📞 STEP 3: Telecalling Suite, Web Dialer, Call Recordings & Follow-up Escalation

#### 3.1 Web & App Dialer
- One-click `[Call Now]` button triggers the VoIP / SIM dialer integration.
- Automatically creates a `call_logs` record with `start_time`, `end_time`, `duration_seconds`, and assigned `user_id`.

#### 3.2 Structured Call Outcomes & Dispositions
- Standardized status options: `INTERESTED`, `QUOTATION_REQUESTED`, `FOLLOW_UP_SCHEDULED`, `BUSY_CALL_LATER`, `NOT_REACHABLE`, `WRONG_NUMBER`, `NOT_INTERESTED`, `CONVERTED_WON`, `LOST_PRICE`, `LOST_COMPETITOR`.

#### 3.3 Call Recording Security & Storage
- Audio files stored in secure private S3/local storage.
- Streaming endpoints require signed URLs and role permission (`calls.recordings.listen`). Telecallers can only listen to their own calls; Admins can listen to team calls; Super Admin can listen to all.

#### 3.4 Follow-up Scheduler & Escalation Cron
- Telecaller sets date, time, and follow-up notes.
- System sends browser notification and mobile FCM push 15 minutes before scheduled time.
- **Missed Follow-up Escalation (`nexus:escalate-followups`)**:
  - Overdue by 2 hours: Alert sent to Team Leader.
  - Overdue by 24 hours: Auto-reassigned to another telecaller, original agent penalized on daily scorecard.

---

### 📄 STEP 4: Sales Pipeline Kanban, Multi-Business Quotation & 1-Click Conversion

#### 4.1 Visual Sales Pipeline (Kanban)
- Drag-and-drop stages: `New Lead` ➔ `Contacted` ➔ `Requirement Collected` ➔ `Quotation Sent` ➔ `Negotiation` ➔ `Won / Converted` ➔ `Lost`.

#### 4.2 Dynamic Multi-Business Quotation Generator
- Builds clean, branded quotations using selected Business Profile:
  - Auto-populates Company Logo, Business Address, GSTIN, PAN, and Bank Details.
  - Itemized table: Item description, SAC/HSN Code, Quantity, Unit Rate, Discount %, Taxable Amount, GST (CGST+SGST / IGST).
  - Configurable payment milestones (e.g., 50% Advance, 30% Beta Delivery, 20% Final Launch).
  - Terms & conditions preset with authorized signature & digital seal.
- Generates pixel-perfect PDF via Laravel DomPDF / Snappy.

#### 4.3 1-Click Client & Invoice Conversion
- Clicking `[Accept & Convert]` executes an atomic database transaction:
  1. Creates new `clients` record with lead contact & company info.
  2. Generates initial Tax `invoices` record from quotation line items.
  3. Automatically provisions a new `projects` record.
  4. Preserves entire lead activity history inside the new client's timeline.

---

### 💳 STEP 5: GST/Non-GST Billing, Milestone Partial Payments & Multi-Channel Dispatch

#### 5.1 Smart GST Calculation Engine
- **Intra-State (Same State as Business Profile)**: Applies CGST (9%) + SGST (9%).
- **Inter-State (Different State Code)**: Applies IGST (18%).
- **Non-GST Business Mode**: Clean billing format with zero tax fields, showing Total Net Amount only.

#### 5.2 Milestone Partial Payment Ledger
- Each invoice tracks: `Total Amount`, `Paid Amount`, `Pending Balance`, `Payment Status` (`UNPAID`, `PARTIALLY_PAID`, `PAID`, `OVERDUE`).
- Each payment receipt logs: Transaction ID, Payment Mode (`UPI`, `NEFT_IMPS`, `CHEQUE`, `CASH`, `GATEWAY`), Payment Proof File, Received Date, Received By.
- Auto-generates branded Payment Receipt PDF instantly upon logging.

#### 5.3 Automated Multi-Channel Dispatch
- **WhatsApp Cloud API**: Direct message to client with PDF download link and customized payment breakdown.
- **Email**: Formatted HTML invoice with attached PDF.
- **Audit Logging**: Every dispatch logged in `invoice_send_logs` with channel, timestamp, sender, and delivery status.

---

### ☕ STEP 6: Office Expense & Petty Cash Engine

#### 6.1 Daily Office Expense Tracking
- Direct logging for recurring day-to-day office overheads:
  - `Water Can Delivery`
  - `Tea / Coffee / Sugar / Milk & Pantry`
  - `Office Stationery & Printing`
  - `Office Utilities & Cleaning Supplies`
  - `Emergency Tech Tools / Server / SaaS Subscription top-ups`
- Form fields: Expense Category, Exact Amount, Payment Mode (Cash / Office UPI), Receipt Photo / Bill Scan, Detailed Note, Added-By Staff ID.

#### 6.2 Financial Dashboard Integration
- All approved petty cash entries immediately deduct from gross collections:
  $$\text{Net Realized Revenue} = \text{Total Payments Received} - \text{Total Approved Petty Cash} - \text{Partner Payouts}$$
- Daily, weekly, and monthly rollup reports by category for Owner review.

---

### 🛠️ STEP 7: Project Kanban, Task Rework Cycles & Mandatory Daily Work Reports

#### 7.1 Project & Task Kanban Board
- Columns: `To Do` ➔ `In Progress` ➔ `Internal Review` ➔ `Client Staging` ➔ `Done`.
- Tasks include: Estimated Hours, Assigned Staff, Priority, Milestone Link, Attachment bucket.

#### 7.2 Developer / Creator Daily Work Submission
- Before logging out, staff must submit their daily work log:
  - Work Completion % on assigned tasks.
  - What was accomplished today (bullet points).
  - Blockers / dependencies encountered.
  - Tomorrow's action plan.
  - **Proof Media**: Upload screenshot image, Loom/MP4 video walkthrough, or staging URL.

#### 7.3 2-Tier Manager Approval & Rework Cycle
- Project Manager / Admin reviews submission:
  - `[Approve]`: Task marked as completed, progress updated on project board.
  - `[Request Rework]`: Task kicked back to `In Progress` with mandatory rework notes explaining what needs correction.

#### 7.4 Admin Staff Reports Aggregation Table
- Super Admin dashboard displays a consolidated daily matrix:
  - Staff Name | Login Time | Active Hours | Idle Hours | Tasks Worked | Daily Report Status (`Submitted` vs `Missing - Locked`) | Approval State | Action (`Review Media`).

---

### 🔄 STEP 8: Server, Domain, SSL & AMC Renewal Automation Engine

#### 8.1 Maintenance Asset Master
- Per-client tracking of: `Domain Names`, `Cloud / VPS Hosting`, `SSL Certificates`, `Annual Maintenance Contracts (AMC)`, `Third-Party SaaS Subscriptions`.
- Attributes: Provider (GoDaddy, Namecheap, AWS, Hostinger), Purchase Date, Expiry Date, Renewal Cost, Client Billing Amount, Auto-Renew status.

#### 8.2 Multi-Stage Expiry Escalation Engine (`nexus:check-renewals`)
- Daily scheduled cron executes at 08:00 AM and triggers escalations:
  - **30 Days Before**: Gentle reminder notification to Client WhatsApp & Staff Dashboard.
  - **15 Days Before**: Quotation for renewal generated; Email sent to Owner's **Personal Registered Email Address** + Client Email.
  - **3 Days Before**: High-Urgency SMS & WhatsApp alert + System banner on Client Portal.
  - **1 Day Before**: Critical Red Alert on Owner Dashboard + Direct WhatsApp notification.
  - **Expired**: Status changed to `EXPIRED`, automatic suspension ticket logged.

#### 8.3 Server & Renewals Color-Coded Admin View
- `Red Badge`: $\le 3\text{ days left}$
- `Amber Badge`: $4\text{ to }15\text{ days left}$
- `Green Badge`: $> 15\text{ days left}$

---

### 🤝 STEP 9: Digital Partner Network & Automated Commission Engine

#### 9.1 Partner Portal & Ingestion
- Partners get dedicated access to submit client leads and view lead status (confidential notes and client financials hidden).

#### 9.2 Automated Commission Engine
- Commission configurations: Fixed Amount (e.g., ₹2,000 per closed deal) or Percentage (e.g., 10% on first invoice).
- Triggers on `PaymentReceivedEvent`: System auto-calculates partner commission and moves amount to `partner_commissions` with status `ELIGIBLE_FOR_PAYOUT`.

#### 9.3 Payout Voucher Generation
- Admin approves disbursement: Generates stamped Payout Voucher PDF, updates ledger, and sends WhatsApp confirmation to partner.

---

### 📱 STEP 10: Unified REST API for Flutter Mobile App & Push Notifications

#### 10.1 Single Backend Architecture
- Laravel Sanctum token-based authentication powers both Web SPA and Flutter Mobile App.
- Middleware verifies token scopes and enforces RBAC on mobile requests.

#### 10.2 Firebase Cloud Messaging (FCM) Integration
- Real-time push events:
  - `New Lead Assigned` ➔ Telecaller phone rings with notification.
  - `Follow-up Reminder (15 min)` ➔ Telecaller alert.
  - `Build Rework / Approval` ➔ Developer alert.
  - `Payment Received` ➔ Owner celebratory notification.
  - `Renewal Alert` ➔ Owner & Manager alert.

---

### 📊 STEP 11: Owner 360° Command Center, Live Activity Feed & Immutable Audit Trail

#### 11.1 Real-Time KPI Cards & Pipeline Strip
- Total Inquiries Today | Active Telecalling Pipeline | Gross Revenue This Month | Petty Cash Expenses | Net Realized Profit | Staff Active Right Now | Renewals Expiring This Week.

#### 11.2 Immutable Audit Trail (`audit_trails`)
- Automatically records every critical mutation across all modules:
  - User ID, Business ID, Action (`CREATED`, `UPDATED`, `DELETED`, `DOWNLOADED`, `RECORDING_LISTENED`), Table Name, Record ID, IP Address, User Agent.
  - `old_values` (JSON) vs `new_values` (JSON) diff.
  - Strictly read-only; no user, including Super Admin, can modify or truncate audit logs.

---

## 4. 🗄️ COMPLETE DATABASE SCHEMA & MIGRATION ARCHITECTURE

```mermaid
erDiagram
    BUSINESSES ||--o{ USERS : has
    BUSINESSES ||--o{ LEADS : owns
    BUSINESSES ||--o{ CLIENTS : bills
    BUSINESSES ||--o{ PETTY_CASH_ENTRIES : records
    BUSINESSES ||--o{ EXPENSE_CATEGORIES : defines
    
    USERS ||--o{ STAFF_ATTENDANCE : logs
    USERS ||--o{ STAFF_ACTIVITY_LOGS : pings
    USERS ||--o{ TASK_WORK_LOGS : submits
    USERS ||--o{ CALL_LOGS : performs
    USERS ||--o{ AUDIT_TRAILS : generates
    
    LEADS ||--o{ CALL_LOGS : receives
    LEADS ||--o{ FOLLOW_UPS : schedules
    LEADS ||--o| CLIENTS : converts_into
    
    CLIENTS ||--o{ QUOTATIONS : receives
    CLIENTS ||--o{ INVOICES : billed_with
    CLIENTS ||--o{ PROJECTS : commissions
    CLIENTS ||--o{ MAINTENANCE_ASSETS : owns
    
    QUOTATIONS ||--o{ QUOTATION_ITEMS : contains
    QUOTATIONS ||--o| INVOICES : generates
    
    INVOICES ||--o{ INVOICE_ITEMS : contains
    INVOICES ||--o{ PAYMENTS : collects
    INVOICES ||--o{ INVOICE_SEND_LOGS : tracks
    
    PROJECTS ||--o{ TASKS : divides_into
    PROJECTS ||--o{ PROJECT_CHANGE_REQUESTS : requests
    TASKS ||--o{ TASK_WORK_LOGS : tracks
    TASK_WORK_LOGS ||--o{ WORK_LOG_MEDIA : attaches
    TASK_WORK_LOGS ||--o{ WORK_LOG_APPROVALS : reviews
    
    MAINTENANCE_ASSETS ||--o{ RENEWAL_ALERTS : fires
    
    PARTNERS ||--o{ LEADS : refers
    PARTNERS ||--o{ PARTNER_COMMISSIONS : earns
```

### Table Definitions & Column Specifications

#### 1. `businesses`
```sql
CREATE TABLE `businesses` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `uuid` CHAR(36) NOT NULL UNIQUE,
  `name` VARCHAR(191) NOT NULL,
  `legal_name` VARCHAR(191) NULL,
  `logo_path` VARCHAR(255) NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `website` VARCHAR(191) NULL,
  `address_line1` VARCHAR(255) NOT NULL,
  `address_line2` VARCHAR(255) NULL,
  `city` VARCHAR(100) NOT NULL,
  `state` VARCHAR(100) NOT NULL,
  `state_code` VARCHAR(10) NOT NULL,
  `pincode` VARCHAR(20) NOT NULL,
  `gst_mode` ENUM('GST_REGISTERED', 'NON_GST') DEFAULT 'GST_REGISTERED',
  `gstin` VARCHAR(30) NULL,
  `pan_number` VARCHAR(20) NULL,
  `bank_name` VARCHAR(100) NULL,
  `bank_account_no` VARCHAR(50) NULL,
  `bank_ifsc` VARCHAR(20) NULL,
  `bank_branch` VARCHAR(100) NULL,
  `upi_id` VARCHAR(100) NULL,
  `upi_qr_path` VARCHAR(255) NULL,
  `invoice_prefix` VARCHAR(30) DEFAULT 'INV/',
  `quotation_prefix` VARCHAR(30) DEFAULT 'QT/',
  `next_invoice_number` INT UNSIGNED DEFAULT 1,
  `next_quotation_number` INT UNSIGNED DEFAULT 1,
  `seal_signature_path` VARCHAR(255) NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 2. `users` & `staff_profiles`
```sql
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `personal_email` VARCHAR(191) NULL COMMENT 'For critical server/renewal escalation alerts',
  `phone` VARCHAR(30) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'admin', 'sub_admin_accounts', 'accountant', 'developer', 'digital_marketing', 'telecaller', 'content_creator', 'field_connect', 'client', 'digital_partner') NOT NULL,
  `fcm_token` VARCHAR(255) NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `last_login_at` TIMESTAMP NULL,
  `last_heartbeat_at` TIMESTAMP NULL,
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `staff_profiles` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `employee_code` VARCHAR(50) NOT NULL UNIQUE,
  `department` VARCHAR(100) NOT NULL,
  `designation` VARCHAR(100) NOT NULL,
  `joining_date` DATE NOT NULL,
  `base_salary` DECIMAL(12,2) DEFAULT 0.00,
  `emergency_contact` VARCHAR(50) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 3. `staff_attendance` & `staff_activity_logs`
```sql
CREATE TABLE `staff_attendance` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `date` DATE NOT NULL,
  `login_time` TIMESTAMP NOT NULL,
  `logout_time` TIMESTAMP NULL,
  `total_active_seconds` INT UNSIGNED DEFAULT 0,
  `total_idle_seconds` INT UNSIGNED DEFAULT 0,
  `status` ENUM('PRESENT', 'HALF_DAY', 'ABSENT', 'ON_LEAVE') DEFAULT 'PRESENT',
  `login_ip` VARCHAR(45) NULL,
  `login_device` VARCHAR(255) NULL,
  `is_logout_locked` TINYINT(1) DEFAULT 1 COMMENT 'Set to 0 only after daily work log is filed',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `user_daily_attendance` (`user_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `staff_activity_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `ping_time` TIMESTAMP NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `window_title` VARCHAR(255) NULL,
  `ip_address` VARCHAR(45) NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_ping` (`user_id`, `ping_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 4. `leads`, `call_logs` & `follow_ups`
```sql
CREATE TABLE `leads` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `source` ENUM('META_ADS', 'GOOGLE_ADS', 'WHATSAPP_BUSINESS', 'WEBSITE_LANDING_PAGE', 'FIELD_MANUAL', 'REFERRAL', 'DIGITAL_PARTNER', 'EXCEL_CSV') NOT NULL,
  `assigned_to` BIGINT UNSIGNED NULL,
  `partner_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(191) NOT NULL,
  `company_name` VARCHAR(191) NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(191) NULL,
  `city` VARCHAR(100) NULL,
  `state` VARCHAR(100) NULL,
  `requirement_notes` TEXT NULL,
  `budget_estimate` DECIMAL(12,2) NULL,
  `stage` ENUM('NEW', 'CONTACTED', 'REQUIREMENT_COLLECTED', 'QUOTATION_SENT', 'NEGOTIATION', 'CONVERTED_WON', 'LOST') DEFAULT 'NEW',
  `temperature` ENUM('COLD', 'WARM', 'HOT') DEFAULT 'WARM',
  `is_duplicate` TINYINT(1) DEFAULT 0,
  `converted_client_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_lead_phone` (`phone`),
  INDEX `idx_lead_stage` (`business_id`, `stage`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `call_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `lead_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `start_time` TIMESTAMP NOT NULL,
  `end_time` TIMESTAMP NULL,
  `duration_seconds` INT UNSIGNED DEFAULT 0,
  `outcome` ENUM('INTERESTED', 'QUOTATION_REQUESTED', 'FOLLOW_UP_SCHEDULED', 'BUSY_CALL_LATER', 'NOT_REACHABLE', 'WRONG_NUMBER', 'NOT_INTERESTED', 'CONVERTED') NOT NULL,
  `call_notes` TEXT NULL,
  `recording_file_path` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `follow_ups` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `lead_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `scheduled_at` DATETIME NOT NULL,
  `remind_before_minutes` INT DEFAULT 15,
  `note` TEXT NOT NULL,
  `status` ENUM('PENDING', 'COMPLETED', 'CANCELLED', 'MISSED_ESCALATED') DEFAULT 'PENDING',
  `completed_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_followup_schedule` (`scheduled_at`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 5. `clients`, `quotations`, `invoices` & `payments`
```sql
CREATE TABLE `clients` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `lead_id` BIGINT UNSIGNED NULL,
  `client_code` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(191) NOT NULL,
  `company_name` VARCHAR(191) NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(191) NULL,
  `address` TEXT NULL,
  `city` VARCHAR(100) NULL,
  `state` VARCHAR(100) NOT NULL,
  `state_code` VARCHAR(10) NOT NULL,
  `gstin` VARCHAR(30) NULL,
  `pan_number` VARCHAR(20) NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quotations` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `client_id` BIGINT UNSIGNED NULL,
  `lead_id` BIGINT UNSIGNED NULL,
  `quotation_number` VARCHAR(50) NOT NULL UNIQUE,
  `quotation_date` DATE NOT NULL,
  `valid_until` DATE NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` DECIMAL(12,2) DEFAULT 0.00,
  `taxable_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `cgst_amount` DECIMAL(12,2) DEFAULT 0.00,
  `sgst_amount` DECIMAL(12,2) DEFAULT 0.00,
  `igst_amount` DECIMAL(12,2) DEFAULT 0.00,
  `total_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `terms_conditions` TEXT NULL,
  `status` ENUM('DRAFT', 'SENT', 'ACCEPTED', 'REJECTED', 'CONVERTED_TO_INVOICE') DEFAULT 'DRAFT',
  `pdf_path` VARCHAR(255) NULL,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quotation_items` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `quotation_id` BIGINT UNSIGNED NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `hsn_sac_code` VARCHAR(30) NULL,
  `quantity` DECIMAL(8,2) NOT NULL DEFAULT 1.00,
  `unit_price` DECIMAL(12,2) NOT NULL,
  `discount_percent` DECIMAL(5,2) DEFAULT 0.00,
  `taxable_value` DECIMAL(12,2) NOT NULL,
  `gst_rate` DECIMAL(5,2) DEFAULT 18.00,
  `total` DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (`quotation_id`) REFERENCES `quotations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoices` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `client_id` BIGINT UNSIGNED NOT NULL,
  `quotation_id` BIGINT UNSIGNED NULL,
  `invoice_number` VARCHAR(50) NOT NULL UNIQUE,
  `invoice_date` DATE NOT NULL,
  `due_date` DATE NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` DECIMAL(12,2) DEFAULT 0.00,
  `taxable_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `cgst_amount` DECIMAL(12,2) DEFAULT 0.00,
  `sgst_amount` DECIMAL(12,2) DEFAULT 0.00,
  `igst_amount` DECIMAL(12,2) DEFAULT 0.00,
  `total_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` DECIMAL(12,2) DEFAULT 0.00,
  `pending_balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('UNPAID', 'PARTIALLY_PAID', 'PAID', 'OVERDUE', 'CANCELLED') DEFAULT 'UNPAID',
  `pdf_path` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`quotation_id`) REFERENCES `quotations`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoice_items` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `invoice_id` BIGINT UNSIGNED NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `hsn_sac_code` VARCHAR(30) NULL,
  `quantity` DECIMAL(8,2) NOT NULL DEFAULT 1.00,
  `unit_price` DECIMAL(12,2) NOT NULL,
  `discount_percent` DECIMAL(5,2) DEFAULT 0.00,
  `taxable_value` DECIMAL(12,2) NOT NULL,
  `gst_rate` DECIMAL(5,2) DEFAULT 18.00,
  `total` DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payments` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `invoice_id` BIGINT UNSIGNED NOT NULL,
  `receipt_number` VARCHAR(50) NOT NULL UNIQUE,
  `payment_date` DATE NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `payment_mode` ENUM('UPI', 'NEFT_IMPS', 'CHEQUE', 'CASH', 'ONLINE_GATEWAY') NOT NULL,
  `transaction_reference` VARCHAR(100) NULL,
  `receipt_pdf_path` VARCHAR(255) NULL,
  `received_by` BIGINT UNSIGNED NOT NULL,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`received_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoice_send_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `invoice_id` BIGINT UNSIGNED NOT NULL,
  `channel` ENUM('WHATSAPP', 'EMAIL', 'MANUAL_DOWNLOAD') NOT NULL,
  `recipient` VARCHAR(191) NOT NULL,
  `sent_by` BIGINT UNSIGNED NOT NULL,
  `status` ENUM('SUCCESS', 'FAILED') DEFAULT 'SUCCESS',
  `response_payload` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`sent_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 6. `expense_categories` & `petty_cash_entries`
```sql
CREATE TABLE `expense_categories` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `icon_key` VARCHAR(50) DEFAULT 'receipt',
  `is_recurring` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `petty_cash_entries` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `entry_date` DATE NOT NULL,
  `payment_mode` ENUM('CASH', 'UPI', 'OFFICE_CARD') DEFAULT 'CASH',
  `bill_proof_path` VARCHAR(255) NULL,
  `note` TEXT NOT NULL,
  `added_by` BIGINT UNSIGNED NOT NULL,
  `approved_by` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `expense_categories`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`added_by`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_petty_cash_date` (`business_id`, `entry_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 7. `projects`, `tasks`, `task_work_logs` & `work_log_media`
```sql
CREATE TABLE `projects` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `client_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(191) NOT NULL,
  `description` TEXT NULL,
  `start_date` DATE NOT NULL,
  `deadline` DATE NOT NULL,
  `progress_percent` INT DEFAULT 0,
  `status` ENUM('PLANNING', 'IN_PROGRESS', 'TESTING', 'COMPLETED', 'ON_HOLD') DEFAULT 'PLANNING',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tasks` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `project_id` BIGINT UNSIGNED NOT NULL,
  `assigned_to` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(191) NOT NULL,
  `description` TEXT NULL,
  `priority` ENUM('LOW', 'MEDIUM', 'HIGH', 'URGENT') DEFAULT 'MEDIUM',
  `status` ENUM('TODO', 'IN_PROGRESS', 'REVIEW', 'DONE') DEFAULT 'TODO',
  `estimated_hours` DECIMAL(6,2) DEFAULT 0.00,
  `actual_hours` DECIMAL(6,2) DEFAULT 0.00,
  `due_date` DATE NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `task_work_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `task_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `work_date` DATE NOT NULL,
  `completion_pct` INT NOT NULL,
  `completed_summary` TEXT NOT NULL,
  `pending_summary` TEXT NOT NULL,
  `tomorrow_plan` TEXT NOT NULL,
  `status` ENUM('SUBMITTED', 'APPROVED', 'REWORK_REQUESTED') DEFAULT 'SUBMITTED',
  `submitted_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_log_media` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `work_log_id` BIGINT UNSIGNED NOT NULL,
  `media_type` ENUM('SCREENSHOT', 'VIDEO_WALKTHROUGH', 'STAGING_LINK') NOT NULL,
  `file_path_or_url` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL,
  FOREIGN KEY (`work_log_id`) REFERENCES `task_work_logs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_log_approvals` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `work_log_id` BIGINT UNSIGNED NOT NULL,
  `reviewer_id` BIGINT UNSIGNED NOT NULL,
  `decision` ENUM('APPROVED', 'REWORK_REQUESTED') NOT NULL,
  `rework_notes` TEXT NULL,
  `decided_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NULL,
  FOREIGN KEY (`work_log_id`) REFERENCES `task_work_logs`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 8. `maintenance_assets` & `renewal_alerts`
```sql
CREATE TABLE `maintenance_assets` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `client_id` BIGINT UNSIGNED NOT NULL,
  `asset_type` ENUM('DOMAIN', 'HOSTING', 'SSL', 'AMC', 'SAAS_SUBSCRIPTION') NOT NULL,
  `name` VARCHAR(191) NOT NULL,
  `provider` VARCHAR(100) NOT NULL,
  `purchase_date` DATE NOT NULL,
  `expiry_date` DATE NOT NULL,
  `cost_price` DECIMAL(10,2) DEFAULT 0.00,
  `renewal_billing_amount` DECIMAL(10,2) NOT NULL,
  `auto_renew` TINYINT(1) DEFAULT 0,
  `status` ENUM('ACTIVE', 'EXPIRING_SOON', 'EXPIRED', 'RENEWED', 'CANCELLED') DEFAULT 'ACTIVE',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE,
  INDEX `idx_asset_expiry` (`expiry_date`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `renewal_alerts` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `asset_id` BIGINT UNSIGNED NOT NULL,
  `stage` ENUM('30_DAYS', '15_DAYS', '3_DAYS', '1_DAY', 'EXPIRED') NOT NULL,
  `sent_to_email` VARCHAR(191) NOT NULL,
  `sent_to_phone` VARCHAR(30) NOT NULL,
  `channel` ENUM('EMAIL', 'WHATSAPP', 'BOTH') NOT NULL,
  `sent_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NULL,
  FOREIGN KEY (`asset_id`) REFERENCES `maintenance_assets`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 9. `partners`, `partner_commissions` & `audit_trails`
```sql
CREATE TABLE `partners` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `partner_code` VARCHAR(50) NOT NULL UNIQUE,
  `commission_type` ENUM('PERCENTAGE', 'FIXED') DEFAULT 'PERCENTAGE',
  `commission_rate` DECIMAL(8,2) NOT NULL,
  `total_earned` DECIMAL(12,2) DEFAULT 0.00,
  `total_paid` DECIMAL(12,2) DEFAULT 0.00,
  `pending_balance` DECIMAL(12,2) DEFAULT 0.00,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `partner_commissions` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `partner_id` BIGINT UNSIGNED NOT NULL,
  `invoice_id` BIGINT UNSIGNED NOT NULL,
  `payment_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `status` ENUM('PENDING', 'APPROVED', 'DISBURSED') DEFAULT 'PENDING',
  `payout_reference` VARCHAR(100) NULL,
  `disbursed_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  FOREIGN KEY (`partner_id`) REFERENCES `partners`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`payment_id`) REFERENCES `payments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_trails` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `business_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `action` VARCHAR(50) NOT NULL COMMENT 'e.g. CREATED, UPDATED, DELETED, RECORDING_STREAMED, REPORT_APPROVED',
  `auditable_type` VARCHAR(100) NOT NULL,
  `auditable_id` BIGINT UNSIGNED NOT NULL,
  `old_values` JSON NULL,
  `new_values` JSON NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL,
  INDEX `idx_audit_lookup` (`auditable_type`, `auditable_id`),
  INDEX `idx_audit_user` (`user_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 5. 🏛️ LARAVEL ADVANCED FOLDER & MODULAR ARCHITECTURE

```
app/
├── Console/
│   └── Commands/
│       ├── CheckRenewalAlertsCommand.php        # 30/15/3/1-day cron (Step 8)
│       ├── SendFollowUpRemindersCommand.php     # Missed follow-up escalation (Step 3)
│       ├── AutoAssignLeadsCommand.php           # Round-robin lead assigner (Step 2)
│       ├── CloseIdleActivitySessionsCommand.php # 3-min gap idle time calculator (Step 1)
│       └── LockLogoutWithoutReportCommand.php   # Nightly report enforcement (Step 1/7)
│
├── Contracts/
│   ├── LeadServiceInterface.php
│   ├── BillingServiceInterface.php
│   ├── ExpenseServiceInterface.php
│   ├── RenewalAlertServiceInterface.php
│   └── NotificationGatewayInterface.php
│
├── DTOs/
│   ├── Lead/CreateLeadDTO.php
│   ├── Billing/InvoiceDTO.php
│   ├── Billing/QuotationDTO.php
│   ├── Expense/PettyCashEntryDTO.php
│   ├── Project/WorkLogSubmissionDTO.php
│   └── Attendance/HeartbeatPingDTO.php
│
├── Events/
│   ├── LeadIngestedEvent.php
│   ├── QuotationAcceptedEvent.php
│   ├── PaymentReceivedEvent.php
│   ├── InvoiceSentEvent.php
│   ├── PettyCashLoggedEvent.php
│   ├── TaskSubmittedForApprovalEvent.php
│   ├── StaffLoggedInEvent.php
│   ├── StaffLoggedOutEvent.php
│   └── RenewalExpiringEvent.php
│
├── Listeners/
│   ├── AutoAssignLeadListener.php
│   ├── GenerateInvoiceFromQuotationListener.php
│   ├── CalculatePartnerCommissionListener.php
│   ├── MarkAttendancePresentListener.php
│   ├── CloseActivityClockListener.php
│   ├── SendRenewalAlertMailListener.php
│   ├── DispatchInvoiceChannelListener.php
│   └── RecordAuditTrailListener.php
│
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php          # 360° KPI metrics + live feed
│   │   │   ├── LeadController.php               # Omnichannel Lead CRM
│   │   │   ├── TelecallingController.php        # Web Dialer & Recording stream
│   │   │   ├── QuotationController.php          # Quotation builder & PDF
│   │   │   ├── InvoiceController.php            # GST Billing & WhatsApp dispatch
│   │   │   ├── PaymentController.php            # Partial payment & receipts
│   │   │   ├── ProjectController.php            # Project Kanban board
│   │   │   ├── TaskApprovalController.php       # 2-Tier Daily Report Review
│   │   │   ├── ExpenseController.php            # Petty Cash Tracker
│   │   │   ├── MaintenanceAssetController.php   # Server & Domain Renewals
│   │   │   ├── StaffReportController.php        # Daily Aggregated Work Reports
│   │   │   ├── StaffAttendanceController.php    # Live Clock & Timeline
│   │   │   ├── PartnerController.php            # Digital Partner & Payouts
│   │   │   └── RolePermissionController.php     # RBAC Matrix
│   │   │
│   │   ├── Api/V1/                              # Flutter Mobile App API
│   │   │   ├── AuthApiController.php
│   │   │   ├── LeadApiController.php
│   │   │   ├── TaskApiController.php
│   │   │   ├── WorkLogUploadApiController.php
│   │   │   ├── AttendanceApiController.php
│   │   │   ├── PettyCashApiController.php
│   │   │   └── FieldVisitApiController.php
│   │   │
│   │   ├── Portal/                              # Client Access (OTP)
│   │   │   └── ClientDashboardController.php
│   │   │
│   │   └── Webhooks/                            # External Lead Webhooks
│   │       ├── MetaLeadWebhookController.php
│   │       ├── GoogleLeadWebhookController.php
│   │       ├── WhatsAppWebhookController.php
│   │       └── LandingPageLeadApiController.php
│   │
│   ├── Middleware/
│   │   ├── BelongsToBusinessScopeMiddleware.php
│   │   ├── ZeroTrustRolePermissionMiddleware.php
│   │   ├── StaffActivityHeartbeatMiddleware.php
│   │   ├── LogoutReportGateMiddleware.php
│   │   └── AuditTrailMiddleware.php
│   │
│   └── Requests/
│       ├── Lead/StoreLeadRequest.php
│       ├── Billing/StoreQuotationRequest.php
│       ├── Billing/StoreInvoiceRequest.php
│       ├── Expense/StorePettyCashRequest.php
│       └── Project/StoreWorkLogRequest.php
│
├── Jobs/
│   ├── IngestMetaLeadJob.php
│   ├── GeneratePdfQuotationJob.php
│   ├── GeneratePdfInvoiceJob.php
│   ├── SendWhatsAppNotificationJob.php
│   ├── SendFirebasePushNotificationJob.php
│   └── SendEmailAlertJob.php
│
├── Models/
│   ├── Business.php
│   ├── User.php
│   ├── StaffProfile.php
│   ├── StaffAttendance.php
│   ├── StaffActivityLog.php
│   ├── Lead.php
│   ├── CallLog.php
│   ├── FollowUp.php
│   ├── Client.php
│   ├── Quotation.php
│   ├── QuotationItem.php
│   ├── Invoice.php
│   ├── InvoiceItem.php
│   ├── Payment.php
│   ├── InvoiceSendLog.php
│   ├── ExpenseCategory.php
│   ├── PettyCashEntry.php
│   ├── Project.php
│   ├── Task.php
│   ├── TaskWorkLog.php
│   ├── WorkLogMedia.php
│   ├── WorkLogApproval.php
│   ├── MaintenanceAsset.php
│   ├── RenewalAlert.php
│   ├── Partner.php
│   ├── PartnerCommission.php
│   └── AuditTrail.php
│
├── Services/
│   ├── Lead/{LeadIngestionService, DuplicateCheckService, LeadAssignmentService, TelecallingService}.php
│   ├── Billing/{QuotationService, InvoiceService, PartialPaymentService, DynamicPdfService, InvoiceDispatchService}.php
│   ├── Expense/PettyCashService.php
│   ├── Project/{ProjectService, TaskService, ApprovalWorkflowService}.php
│   ├── Staff/{AttendanceService, IdleTimeTrackerService, LogoutGateService}.php
│   ├── Renewal/RenewalAlertService.php
│   └── Reporting/StaffDailyReportAggregatorService.php
│
└── Traits/
    ├── BelongsToBusiness.php
    ├── Auditable.php
    └── HasPermissions.php
```

---

## 6. 💻 CORE CODE IMPLEMENTATION (PRODUCTION-GRADE SNIPPETS)

### 6.1 Multi-Tenant Data Isolation Trait (`BelongsToBusiness.php`)
```php
<?php

namespace App\Traits;

use App\Models\Business;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

trait BelongsToBusiness
{
    public static function bootBelongsToBusiness(): void
    {
        // Global scope to auto-filter queries by active business ID
        static::addGlobalScope('business_scope', function (Builder $builder) {
            if (Auth::check()) {
                $user = Auth::user();
                
                // Super admin can switch business via session
                if ($user->role === 'super_admin' && Session::has('active_business_id')) {
                    $builder->where($builder->getModel()->getTable() . '.business_id', Session::get('active_business_id'));
                } elseif ($user->business_id) {
                    $builder->where($builder->getModel()->getTable() . '.business_id', $user->business_id);
                }
            }
        });

        // Automatically set business_id on model creation
        static::creating(function (Model $model) {
            if (empty($model->business_id) && Auth::check()) {
                $user = Auth::user();
                $model->business_id = ($user->role === 'super_admin' && Session::has('active_business_id'))
                    ? Session::get('active_business_id')
                    : $user->business_id;
            }
        });
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
```

### 6.2 Zero-Trust Route Guard Middleware (`ZeroTrustRolePermissionMiddleware.php`)
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ZeroTrustRolePermissionMiddleware
{
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['account' => 'Your account has been deactivated.']);
        }

        // Super admin bypasses all role checks
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // Check if user role is in allowed list
        if (!in_array($user->role, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'forbidden', 'message' => 'Zero-Trust: Access Denied for your role.'], 403);
            }
            abort(403, 'Unauthorized access to this module.');
        }

        return $next($request);
    }
}
```

### 6.3 Mandatory Daily Work Report Logout Gate (`LogoutReportGateMiddleware.php`)
```php
<?php

namespace App\Http\Middleware;

use App\Models\TaskWorkLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogoutReportGateMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Super Admin and Accountants are exempt from daily developer work reports
        if (in_array($user->role, ['super_admin', 'client', 'digital_partner'], true)) {
            return $next($request);
        }

        $today = Carbon::today()->toDateString();
        $hasReport = TaskWorkLog::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->exists();

        if (!$hasReport) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'locked',
                    'message' => 'Logout Locked: You must submit today\'s Daily Work Report before signing out.'
                ], 423);
            }

            return redirect()->route('staff.worklog.create')
                ->with('warning', '⚠️ Logout Locked: You cannot log out without submitting today\'s work summary.');
        }

        return $next($request);
    }
}
```

### 6.4 Renewal Escalation Cron Command (`CheckRenewalAlertsCommand.php`)
```php
<?php

namespace App\Console\Commands;

use App\Models\MaintenanceAsset;
use App\Models\RenewalAlert;
use App\Models\User;
use App\Services\Renewal\RenewalAlertService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CheckRenewalAlertsCommand extends Command
{
    protected $signature = 'nexus:check-renewals';
    protected $description = 'Scan maintenance assets and fire 30/15/3/1-day multi-channel renewal alerts.';

    public function handle(RenewalAlertService $renewalService): int
    {
        $this->info('Scanning Maintenance Assets for upcoming renewals...');
        $today = Carbon::today();

        $assets = MaintenanceAsset::with(['client', 'business'])
            ->whereIn('status', ['ACTIVE', 'EXPIRING_SOON'])
            ->get();

        foreach ($assets as $asset) {
            $daysLeft = $today->diffInDays(Carbon::parse($asset->expiry_date), false);

            if ($daysLeft === 30) {
                $renewalService->dispatchStageAlert($asset, '30_DAYS');
            } elseif ($daysLeft === 15) {
                $renewalService->dispatchStageAlert($asset, '15_DAYS');
            } elseif ($daysLeft === 3) {
                $renewalService->dispatchStageAlert($asset, '3_DAYS');
            } elseif ($daysLeft === 1) {
                $renewalService->dispatchStageAlert($asset, '1_DAY');
            } elseif ($daysLeft < 0 && $asset->status !== 'EXPIRED') {
                $asset->update(['status' => 'EXPIRED']);
                $renewalService->dispatchStageAlert($asset, 'EXPIRED');
            }
        }

        $this->info('Renewal scan completed successfully.');
        return Command::SUCCESS;
    }
}
```

---

## 7. 📱 FLUTTER STAFF APP — API CONTRACT & SCREEN MATRIX

```
┌────────────────────────────────────────────────────────────────────────┐
│                        FLUTTER STAFF APP (API V1)                      │
│                  Base URL: https://doxaos.local/api/v1                 │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │
    ┌───────────────┬───────────────┼───────────────┬────────────────┐
    ▼               ▼               ▼               ▼                ▼
┌────────┐     ┌──────────┐    ┌─────────┐     ┌──────────┐    ┌───────────┐
│  Home  │     │Attendance│    │  Tasks  │     │Daily Rep.│    │Petty Cash │
│ Screen │     │ Timeline │    │ Kanban  │     │(Logout)  │    │  Expense  │
└────────┘     └──────────┘    └─────────┘     └──────────┘    └───────────┘
```

### Complete Screen-to-Endpoint Matrix

| Screen (Bottom Bar) | Purpose | HTTP Method & Route | Request Body / Params | Role Scoping |
|---|---|---|---|---|
| **Login** | Token auth via Phone + Password / OTP | `POST /api/v1/auth/login` | `{ "phone": "...", "password": "..." }` | All Staff |
| **Home Dashboard** | Today's active time, pending tasks, lead alerts | `GET /api/v1/dashboard/summary` | Header: `Bearer {token}` | All Roles |
| **Attendance** | Real-time active/idle clock & weekly punch log | `GET /api/v1/attendance/today` | Header: `Bearer {token}` | All Staff |
| **Heartbeat (Background)**| 30-sec continuous active ping | `POST /api/v1/attendance/heartbeat` | `{ "is_active": true, "window": "App" }` | All Staff |
| **My Tasks** | View assigned sprint tasks | `GET /api/v1/tasks` | `?status=IN_PROGRESS` | Dev, Creator |
| **Task Progress** | Update work completion % | `PATCH /api/v1/tasks/{id}/progress` | `{ "completion_pct": 75 }` | Assigned Dev |
| **Daily Work Report** | Submit summary & build proof to unlock logout | `POST /api/v1/worklogs` | `completed_summary`, `pending_summary`, `tomorrow_plan`, `media` (Multipart) | All Tech Staff |
| **Expense Tab** | Fast logging of tea, water can, stationery spend | `POST /api/v1/petty-cash` | `{ "category_id": 1, "amount": 150.00, "note": "Water can" }` | Authorized Staff |
| **Telecalling Queue** | Dial lead, record notes & schedule follow-up | `POST /api/v1/call-logs` | `{ "lead_id": 12, "outcome": "INTERESTED", "duration": 180 }` | Telecaller |
| **Field Visit** | GPS check-in at client shop with selfie & notes | `POST /api/v1/field-visits` | `{ "lat": 13.0827, "lng": 80.2707, "note": "Visited client" }` | Field Connect |
| **Logout** | End session & verify report completion | `POST /api/v1/auth/logout` | Header: `Bearer {token}` | All Staff |

---

## 8. 🎨 HIGH-TECH DESIGN SYSTEM & UI SPECIFICATIONS

*(From the Nexus OS Design System — strictly dark high-tech palette optimized for low eye-strain and instant scannability)*

### 8.1 Design Tokens (CSS Variables)
```css
:root {
  --bg: #0B0E14;              /* Deep Void Base Background */
  --surface: #12161F;         /* Cards, Sidebar, Navbar */
  --surface-elevated: #181D29;/* Table Headers, Hover Cards */
  --surface-highlight: #1E2432;
  --border: #232938;          /* Crisp Dividers & Outlines */
  --border-soft: #1A2030;
  
  --text-primary: #E8EAED;    /* Crisp White Main Content */
  --text-muted: #8A93A6;      /* Secondary Meta Text */
  --text-faint: #525A6B;      /* Disabled / Placeholder */
  
  --accent: #00D9B5;          /* Signal Aqua: Buttons, Active Links */
  --accent-soft: #0B3A34;
  --mint: #3DD68C;            /* Paid, Present, Approved */
  --mint-soft: #123328;
  --amber: #F5A623;           /* Pending, Follow-up, Warning */
  --amber-soft: #3A2E14;
  --coral: #FF5C5C;           /* Overdue, Expired, Rework, Error */
  --coral-soft: #3A1616;
  --violet: #8B7CF6;          /* Partners, Ingested Leads */
  --violet-soft: #211C3A;

  --radius-sm: 6px;
  --radius-md: 10px;
  --radius-pill: 20px;
  
  --font-display: 'Space Grotesk', sans-serif;
  --font-body: 'Inter', sans-serif;
  --font-mono: 'JetBrains Mono', monospace;
}
```

### 8.2 Typography Rules
- **Header / Brand / KPI Numbers**: `Space Grotesk` (Weight: 600/700).
- **Body & Forms**: `Inter` (Weight: 400/500).
- **Financial Figures, Invoice IDs, Timestamps, Petty Cash**: `JetBrains Mono` (Font feature settings: tabular numbers).

---

## 9. 🚀 DEPLOYMENT, SECURITY & CRON SCHEDULER SETUP

### 9.1 Linux / Windows XAMPP Cron Scheduler Setup
Add the following single entry to system cron (Linux) or Windows Task Scheduler:
```bash
# Linux Crontab (crontab -e)
* * * * * cd /xampp/htdocs/DoxaOS && php artisan schedule:run >> /dev/null 2>&1
```

### 9.2 Laravel Scheduled Tasks (`app/Console/Kernel.php` or `routes/console.php`)
```php
use Illuminate\Support\Facades\Schedule;

// 1. Check server/domain renewals daily at 08:00 AM
Schedule::command('nexus:check-renewals')->dailyAt('08:00');

// 2. Scan and escalate overdue follow-ups every 15 minutes
Schedule::command('nexus:escalate-followups')->everyFifteenMinutes();

// 3. Process idle time chunks from heartbeat gaps every 5 minutes
Schedule::command('nexus:calculate-idle-time')->everyFiveMinutes();

// 4. Nightly attendance reconciliation and lock checks at 23:59 PM
Schedule::command('nexus:reconcile-daily-attendance')->dailyAt('23:59');
```

---

## 10. ✅ MASTER EXECUTION CHECKLIST

| Step | Module | Deliverables & Milestones | Priority | Status |
|:---:|---|---|:---:|:---:|
| **1** | **Foundation & Security** | Multi-business migrations, Zero-trust RBAC middleware, 30s JS heartbeat, Logout report gate | `P0` | 🟢 Ready |
| **2** | **Lead Engine** | Meta/Google Webhooks, deduplication algorithm, round-robin auto-assigner | `P0` | 🟢 Ready |
| **3** | **Telecalling Suite** | Web dialer, private S3 recording streamer, 15-min follow-up escalation cron | `P1` | 🟢 Ready |
| **4** | **Quotation Builder** | Multi-business quotation generator, tax breakdown, PDF renderer, 1-click converter | `P0` | 🟢 Ready |
| **5** | **GST Invoicing** | CGST/SGST/IGST logic, partial payment milestone ledger, instant receipt PDF, WhatsApp dispatch | `P0` | 🟢 Ready |
| **6** | **Office Expense** | Petty cash master categories, quick mobile log, Net Revenue deduction engine | `P1` | 🟢 Ready |
| **7** | **Projects & Staff Work** | Task Kanban, mandatory daily work submission with screenshot/video, 2-tier approval | `P0` | 🟢 Ready |
| **8** | **Renewal Engine** | Maintenance assets master, 30/15/3/1-day multi-channel escalation cron, Owner email alert | `P0` | 🟢 Ready |
| **9** | **Partner Engine** | Partner referral tracking, automatic commission split on payment, payout voucher PDF | `P2` | 🟢 Ready |
| **10** | **Flutter REST API** | Full Sanctum API endpoints (Auth, Attendance, Tasks, WorkLogs, PettyCash, FieldVisits), FCM push | `P0` | 🟢 Ready |
| **11** | **Owner 360° Dashboard** | Real-time pipeline strip, KPI cards, live activity feed, immutable JSON audit trail | `P0` | 🟢 Ready |

---

*Generated for Nexus OS / Doxa Business OS Ecosystem. All modules adhere strictly to Single Login Zero-Trust Security, Multi-Business Scoping, and Complete Owner Visibility.*
