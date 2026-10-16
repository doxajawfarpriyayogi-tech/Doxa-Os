# DoxaOS — Enterprise Multi-Department Business Operating System & Meta Lead Ads Auto-Import Architecture

> **DoxaOS (Business Operating System)** என்பது 8 துறைகளை (Departments) ஒருங்கிணைக்கும் ஒரு முழுமையான ERP + Omnichannel CRM Enterprise Platform ஆகும். இதில் Facebook மற்றும் Instagram Lead Ads-ல் இருந்து வரும் enquiries நேரடியாக Webhook மற்றும் Meta Graph API வழியாக நொடிப் பொழுதில் (real-time) தானாகவே Import ஆகி, Round-Robin முறையில் Telecallers-க்கு Assign செய்யப்படும்.

---

## 1. Enterprise Tech Stack

| Layer | Technology / Package | Purpose |
|---|---|---|
| **Core Framework** | Laravel 11.56.x (PHP 8.2+) | Enterprise REST API, Scheduled Jobs, Service Architecture |
| **User Interface** | Custom Holographic & Iridescent Glassmorphism (Blade + Vanilla CSS/JS) | Ultra-premium, high-speed, dynamic dashboard with Kanban & Data Table views |
| **Meta Lead Integration** | Meta Graph API (v19.0+) + Webhook Handler | Real-time Facebook & Instagram Instant Lead Form auto-import |
| **Multi-Tenancy** | Single Database Multi-Tenant (`businesses` isolation via Global Scopes & Traits) | Separate business units while sharing the infrastructure |
| **Lead Routing & Queues** | Laravel Queue (`sync` / `database` / `redis`) + Round-Robin Cache Dispatcher | Asynchronous processing to prevent Meta webhook timeout (< 5 sec limit) |
| **Lead Pipeline Engine** | DTO Ingestion Pipeline (`LeadIngestionService` + `DuplicateCheckService`) | Strict deduplication, timeline recording, and round-robin telecaller allocation |
| **Automated Scheduler** | Laravel Scheduler (Cron) | Daily campaign insights sync, renewal alerts, overdue follow-up escalations |
| **Audit & Security** | `AuditTrailMiddleware` + `ZeroTrustRolePermissionMiddleware` | Immutable event logs, IP/Device tracking, and role-based permissions |

---

## 2. Meta Lead Ads Auto-Import Pipeline (Core Architecture)

### 2.1 Complete Architectural Flowchart

```
┌────────────────────────────────────────────────────────┐
│   Facebook / Instagram Lead Ad (Instant Form Submit)    │
└───────────────────────────┬────────────────────────────┘
                            │ (Real-time POST within 2-5 sec)
                            ▼
┌────────────────────────────────────────────────────────┐
│   Meta Webhook Endpoint: /api/webhook/meta-leads        │
│   Controller: MetaWebhookController@handle              │
├────────────────────────────────────────────────────────┤
│ 1. Validate Optional HMAC-SHA256 Signature (App Secret) │
│ 2. Extract: leadgen_id, page_id, form_id, adgroup_id    │
│ 3. Dispatch Background Job: ProcessMetaLead::dispatch   │
│ 4. Instantly Return HTTP 200 { status: 'success' }     │
└───────────────────────────┬────────────────────────────┘
                            │ (Asynchronous Queue)
                            ▼
┌────────────────────────────────────────────────────────┐
│   Queue Job: ProcessMetaLead -> MetaLeadService         │
├────────────────────────────────────────────────────────┤
│ 1. Idempotency Check: Lead::where('meta_leadgen_id')   │
│ 2. Call Graph API: GET /v19.0/{leadgen_id}             │
│    (using Page Access Token)                           │
│ 3. Extract Fields: Name, Phone, Email, City, Custom Q&A │
│ 4. Resolve Campaign from Ad ID (Graph API parent link) │
└───────────────────────────┬────────────────────────────┘
                            │ (CreateLeadDTO)
                            ▼
┌────────────────────────────────────────────────────────┐
│   DoxaOS Pipeline: LeadIngestionService                 │
├────────────────────────────────────────────────────────┤
│ 1. DuplicateCheckService: Scan Phone & Email in Leads  │
│    and Clients. Flag if duplicate found.               │
│ 2. Insert into `leads` table with:                     │
│    - source = 'META_ADS'                               │
│    - meta_leadgen_id, meta_ad_id, meta_form_id         │
│    - raw_field_data (JSON with full questions/answers) │
│    - campaign_id & lead_created_time                   │
│ 3. Increment Campaign's leads_count                    │
│ 4. Round-Robin Auto Assignment to Active Telecallers    │
│ 5. Record LeadTimeline Event: 'INGESTED'               │
│ 6. Dispatch LeadIngestedEvent (Real-time Alert)        │
└───────────────────────────┬────────────────────────────┘
                            │
                            ▼
┌────────────────────────────────────────────────────────┐
│   Telecalling / Digital Marketing Dashboard UI         │
│   - Instant notification badge                         │
│   - Meta Ads gradient pill & Instant Form Q&A Review   │
│   - One-click click-to-call dialer                     │
└────────────────────────────────────────────────────────┘
```

---

## 3. Step-by-Step Meta Developer Portal Setup

Facebook மற்றும் Instagram Lead Ads-ல் இருந்து leads auto-import ஆக உங்கள் Meta Developer கணக்கில் பின்வரும் அமைப்புகளைச் செய்ய வேண்டும்:

### படி 1: Meta App உருவாக்குதல்
1. [Meta for Developers](https://developers.facebook.com/) பக்கத்திற்குச் சென்று **Log in** செய்யவும்.
2. **My Apps** > **Create App** கிளிக் செய்யவும்.
3. Use case-ல் **Other** அல்லது **Business** என்பதைத் தேர்ந்தெடுக்கவும்.
4. App Name கொடுக்கவும் (உதாரணமாக: `DoxaOS Lead Ingestion`).
5. உங்கள் Meta Business Account-ஐத் தேர்ந்தெடுத்து App-ஐ உருவாக்கவும்.

### படி 2: Webhooks Product சேர்த்தல்
1. App Dashboard-ல் இடதுபுற மெனுவில் **Add Product** சென்று **Webhooks**-ஐ Set Up செய்யவும்.
2. Dropdown-ல் **Page** என்பதைத் தேர்ந்தெடுக்கவும்.
3. **Subscribe to this object** கிளிக் செய்யவும்:
   - **Callback URL**: `https://your-domain.com/api/webhook/meta-leads`
     *(Localhost testing-ல் ngrok URL பயன்படுத்தலாம்: `https://xxxx.ngrok-free.app/api/webhook/meta-leads`)*
   - **Verify Token**: `.env`-ல் நீங்கள் கொடுத்துள்ள அதே Token (Default: `doxa_meta_verify_token_2026`).
4. **Verify and Save** கிளிக் செய்யவும்.
   *(DoxaOS உடனே `hub_challenge`-ஐ 200 Status-டன் திருப்பி அனுப்பி verify செய்துவிடும்).*

### படி 3: Page Leadgen Event-க்கு Subscribe செய்தல்
1. Webhooks Page Subscription பக்கத்தில், கீழே உள்ள event list-ல் **`leadgen`** என்ற event-ஐக் கண்டறிந்து **Subscribe** செய்யவும்.
2. உங்கள் Facebook Page-ஐ உங்கள் Meta App-உடன் இணைக்க:
   - [Meta Webhook Subscriptions Tool](https://developers.facebook.com/tools/lead-ads-testing) அல்லது Graph API Explorer-ல்:
   - `POST /{page-id}/subscribed_apps?subscribed_fields=leadgen&access_token={PAGE_ACCESS_TOKEN}` இயக்கவும்.

### படி 4: Page Access Token உருவாக்குதல்
1. [Graph API Explorer](https://developers.facebook.com/tools/explorer/) செல்லவும்.
2. உங்கள் App மற்றும் நீங்கள் leads பெற விரும்பும் Facebook Page-ஐத் தேர்ந்தெடுக்கவும்.
3. Permissions-ல் பின்வருவனவற்றைச் சேர்க்கவும்:
   - `leads_retrieval`
   - `pages_show_list`
   - `pages_read_engagement`
   - `pages_manage_ads`
4. **Generate Access Token** கொடுத்து Page Access Token-ஐப் பெறவும்.
5. Production-ல் இது expire ஆகாமல் இருக்க **Long-Lived Page Access Token** (60 days or Never Expiring) உருவாக்கவும்.
6. இந்த Token-ஐ `.env` கோப்பில் `META_PAGE_ACCESS_TOKEN` ஆக paste செய்யவும்.

---

## 4. Environment Variables (`.env`) Reference

```env
# Meta Lead Ads (Facebook & Instagram) Ingestion Configuration
META_WEBHOOK_VERIFY_TOKEN="doxa_meta_verify_token_2026"
META_PAGE_ACCESS_TOKEN="EAAxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
META_APP_SECRET="your_meta_app_secret_here"
META_GRAPH_VERSION="v19.0"
META_DEFAULT_BUSINESS_ID=1

# Queue Configuration (Local: sync | Production: database / redis)
QUEUE_CONNECTION=sync
```

> [!TIP]
> **Local Testing**: Localhost-ல் `QUEUE_CONNECTION=sync` இருக்கும்போது, webhook வந்ததும் உடனடியாக queue வேலை செய்து lead-ஐ insert செய்துவிடும். Production-ல் அதிகப்படியான traffic இருக்கும்போது `QUEUE_CONNECTION=database` அல்லது `redis` வைத்துவிட்டு, `php artisan queue:work` இயக்கலாம்.

---

## 5. CLI Simulation & Testing Commands

Meta-வில் விளம்பரங்கள் live ஆவதற்கு முன்பே, local development அல்லது staging server-ல் Lead Auto-Import Pipeline-ஐ முழுமையாகச் சோதிக்க DoxaOS-ல் பிரத்யேக Artisan command உருவாக்கப்பட்டுள்ளது:

### 5.1 Instant Simulation Test
```bash
php artisan meta:test-lead
```

### 5.2 Custom Lead Parameters உடன் Test செய்தல்
```bash
php artisan meta:test-lead \
  --name="Sundar Raman" \
  --phone="+919876543210" \
  --email="sundar@example.com" \
  --city="Coimbatore" \
  --company="Raman Textiles" \
  --campaign="Deepavali Special Meta Ad" \
  --service="ERP & E-Commerce Web App"
```

### 5.3 Daily Campaign Insights Sync (Manual Run)
```bash
php artisan meta:sync-insights
```

---

## 6. Database Schema & Data Models

### 6.1 `campaigns` Table
Facebook, Instagram, Google Ads போன்ற பிரச்சாரங்களின் செயல்திறனைக் கண்காணிக்கும் அட்டவணை:

```sql
CREATE TABLE `campaigns` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `business_id` BIGINT UNSIGNED NOT NULL DEFAULT 1,
    `name` VARCHAR(255) NOT NULL,
    `platform` ENUM('facebook', 'instagram', 'google', 'manual') DEFAULT 'facebook',
    `meta_campaign_id` VARCHAR(255) NULL,
    `budget` DECIMAL(12, 2) NULL,
    `start_date` DATE NULL,
    `end_date` DATE NULL,
    `reach` BIGINT UNSIGNED DEFAULT 0,
    `impressions` BIGINT UNSIGNED DEFAULT 0,
    `clicks` BIGINT UNSIGNED DEFAULT 0,
    `leads_count` BIGINT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX (`meta_campaign_id`),
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
);
```

### 6.2 `leads` Table (Meta Enhanced Fields)
Omnichannel Lead தகவல்களுடன் Meta-விற்கான பிரத்யேக fields:

```sql
-- Meta Integration Fields added to `leads` table:
`meta_leadgen_id`   VARCHAR(100) NULL UNIQUE, -- Meta Lead ID (deduplication guarantee)
`meta_ad_id`        VARCHAR(100) NULL,        -- Facebook/Instagram Ad ID
`meta_form_id`      VARCHAR(100) NULL,        -- Instant Form ID
`meta_page_id`      VARCHAR(100) NULL,        -- Facebook Page ID
`campaign_id`       BIGINT UNSIGNED NULL,     -- Foreign Key to `campaigns`
`raw_field_data`    JSON NULL,                -- Full Question & Answer JSON from Form
`lead_created_time` TIMESTAMP NULL            -- Exact submission timestamp from Meta
```

### 6.3 `lead_timelines` Table
ஒவ்வொரு lead-ன் வாழ்க்கை சுழற்சியையும் (Lifecycle) துல்லியமாகப் பதிவு செய்கிறது:
- `event_type`: `'INGESTED'`, `'ASSIGNED'`, `'CONTACTED'`, `'STAGE_CHANGED'`, `'QUOTATION_CREATED'`.
- `metadata`: Meta Lead ID, Duplicate warning details, Ad ID.

---

## 7. Core Architecture — Roles & 8-Department Structure

DoxaOS-ல் **Department** மற்றும் **Position Level** இரண்டும் தெளிவாகப் பிரிக்கப்பட்டுள்ளது:

```
Super Admin (Business Owner / Master Controller)
 ├── 1. Digital Marketing (Campaigns, Meta Ads, Reach Analytics, Social Posting)
 ├── 2. Telecalling (Round-Robin Leads, Call Logs, Follow-ups, First Invoice)
 ├── 3. Accounts & Finance (Payments, Quotations, Invoices, Petty Cash, Expenses)
 ├── 4. Developer Team (Projects, Sprints, Work Logs, Code Delivery)
 ├── 5. QA & Testing Team (Bug Reports, Verification, Test Cases)
 ├── 6. Product Sales Team (Packages, Delivery Sign-off, Client Onboarding)
 ├── 7. Support & Tickets (Client Issue Resolution, AMC Maintenance, Ticket SLA)
 └── 8. System Compliance (Heartbeat Attendance, Renewal Alerts, Audit Trails)
```

---

## 8. Department-Wise Operational Workflows

### 8.1 Digital Marketing Module
- **Meta Ads Integration**: Facebook/Instagram Instant forms மூலம் வரும் leads தானாகவே pipeline-ல் இணையும்.
- **Campaign Tracker**: Facebook Ad spend vs Ingested Leads vs Telecalling Conversion Ratio (ROI Tracking).
- **Social Media Calendar**: Scheduled posts tracking and platform-wise reach.
- **Audience Quality Report**: Telecalling feedback அடிப்படையில் "எந்த Ad set அதிக High-Quality Leads தருகிறது" என்ற analytics.

### 8.2 Telecalling Module
- **Automated Lead Allocation**: புதிதாக import ஆகும் Meta leads தானாகவே Active Telecallers-க்கு சம அளவில் (Round Robin) பகிரப்படும்.
- **One-Click Dialing & Call Logs**: போன் நம்பரை கிளிக் செய்து அழைப்பு பதிவு செய்தல் (Call Duration, Discussion Notes, Recording Link).
- **Lead Temperature**: HOT 🔥, WARM ⚡, COLD ❄️ தரம் பிரித்தல்.
- **Follow-up Reminders**: அடுத்த follow-up தேதி நெருங்கும்போது தானியங்கி System Notification மற்றும் Badge Alert.
- **First Invoice / Quotation**: Lead convert ஆனவுடன் Telecalling திரையிலிருந்தே முதல் Invoice/Quotation generate செய்து Accounts-க்கு அனுப்பலாம்.

### 8.3 Account & Finance Module
- **Quotation & Invoicing**: GST-compliant automated invoices with PDF generation and email dispatch.
- **Payment Milestones**: Advance payment, Milestone payments, மற்றும் Final settlement tracking.
- **Developer Start Signal**: Advance தொகை பெறப்பட்டவுடன் Developer team-க்கு project துவங்குவதற்கான automated signal அனுப்பப்படும்.
- **Expense & Petty Cash**: அன்றாட அலுவலகச் செலவுகள், ரசீது upload மற்றும் Super Admin approval.

### 8.4 Developer Module
- **Project Assignments**: Telecalling client requirement sheet அடிப்படையில் Developer-க்கு project ஒதுக்கீடு.
- **Completion Tracking**: Daily milestone progress percentage (0% to 100%).
- **Automated Completion Alert**: 100% முடிந்தவுடன் Accounts team-க்கு "Remaining Payment Collect பண்ணு" என்ற auto-notification அனுப்பப்படும்.

### 8.5 QA & Testing Module
- **Bug Reporting System**: Developer code மீது கண்டறியப்படும் பிழைகளை Screenshots, Logs, மற்றும் Priority (Low/Medium/High/Critical) உடன் பதிவு செய்தல்.
- **Bug Resolution Lifecycle**: `REPORTED` -> `IN_PROGRESS` -> `RESOLVED` -> `RE_TESTED` -> `CLOSED`.

### 8.6 Product Sales & Delivery Module
- **Package Confirmation**: Software/Product delivery உறுதிப்படுத்தப்பட்டு Client sign-off பெறப்படும்.
- **Cross-flow Signal**: Accounts-க்கு AMC Renewal மற்றும் Balance settlement தகவலை அனுப்பும்.

### 8.7 Customer Support & Ticket SLA Module
- **Support Tickets**: Client issues (Email/Phone/Portal வழியாக வருபவை) ticket-ஆக மாற்றப்படும்.
- **SLA & Escalation**: 24 மணி நேரத்திற்குள் தீர்க்கப்படாத tickets தானாகவே Super Admin-க்கு escalate செய்யப்படும்.

### 8.8 System Monitoring, Renewals & Attendance
- **Heartbeat Work Tracking**: Staff உலாவியில் 30 வினாடிகளுக்கு ஒருமுறை background heartbeat துடிக்கும். 3 நிமிடங்களுக்கு மேல் activity இல்லையென்றால் "Idle Time" கணக்கிடப்படும்.
- **Server & Asset Renewals**: Client server, Domain, SSL சான்றிதழ் காலாவதியாகும் தேதிக்கு 30, 15, 3, 1 நாட்களுக்கு முன்பாக தானியங்கி எச்சரிக்கை (Automated Renewal Alerts).

---

## 9. Master Report Flow & Aggregation

```
Staff Daily Work Log (Tasks / Calls / Commits)
       ↓
Team Head Dashboard (Daily Team Sub-Report)
       ↓
Super Admin Consolidated Executive Summary (Single Glassmorphism Screen)
```

ஒவ்வொரு துறையின் தலைவரும் தங்கள் குழுவின் தினசரி அறிக்கையை ஒரு கிளிக்கில் consolidate செய்து Super Admin-க்கு அனுப்பலாம். Super Admin ஒரே திரையில்:
- Total Leads Ingested (Meta + Google + Manual)
- Total Revenue & Expenses Today
- Projects Delivered & Open Bugs
- Staff Attendance & Active Hours
- Critical System Renewals

---

## 10. Production Deployment & Queue Management

### 10.1 Background Queue Worker (Supervisor Configuration)
Linux/Ubuntu server-ல் Meta Webhook-ஐ விரைவாக இயக்க Supervisor daemon அமைக்கவும்:

```ini
[program:doxaos-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/DoxaOS/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/DoxaOS/storage/logs/worker.log
```

### 10.2 Cron Job Configuration
```bash
* * * * * cd /var/www/DoxaOS && php artisan schedule:run >> /dev/null 2>&1
```

---

## 11. Troubleshooting & FAQs

| பிரச்சனை | சாத்தியமான காரணம் | தீர்வு |
|---|---|---|
| **Webhook Verification Failed (403)** | Token mismatch | `.env`-ல் உள்ள `META_WEBHOOK_VERIFY_TOKEN` மற்றும் Facebook App-ல் உள்ள token ஒரே மாதிரியாக இருப்பதை உறுதி செய்யவும். |
| **Leads Not Auto-Importing** | Missing Page Access Token | `.env`-ல் `META_PAGE_ACCESS_TOKEN` சரியாக கொடுக்கப்பட்டுள்ளதா என்பதைச் சரிபார்க்கவும். `php artisan meta:test-lead` இயக்கி பார்க்கவும். |
| **Meta Returns 500 Error** | Graph API Permissions | Facebook App-ல் `leads_retrieval` permission கொடுக்கப்பட்டுள்ளதா மற்றும் User Token அல்லாமல் Page Token பயன்படுத்தப்படுகிறதா என்பதைச் சரிபார்க்கவும். |
| **Duplicate Leads Warning** | Same phone/email | DoxaOS duplicate engine ஏற்கனவே உள்ள lead அல்லது client-ஐக் கண்டறிந்து `is_duplicate = true` மற்றும் Timeline-ல் எச்சரிக்கை பதிவு செய்யும். |

---
*DoxaOS Architectural Documentation — Maintained by Antigravity Engineering Team.*
