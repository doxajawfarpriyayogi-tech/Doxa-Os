# 📱 DoxaOS — Enterprise REST API Documentation (v1)

> **DoxaOS (Business Operating System)**-க்கான முழுமையான RESTful API ஆவணம். இந்த API-களைப் பயன்படுத்தி **Flutter, React Native, iOS, Android அல்லது Electron Desktop App** போன்ற எந்தவொரு OS App-ஐயும் எளிதாக உருவாக்க முடியும்.

---

## 📑 பொருளடக்கம் (Table of Contents)

1. [🔑 Authentication & Security Headers](#1--authentication--security-headers)
2. [👤 Auth & User Profile APIs](#2--auth--user-profile-apis)
   - 📱 [Dedicated Staff & Intern Mobile / Desktop App Suite](#25--dedicated-staff--intern-mobile--desktop-app-suite-apiv1staff)
3. [📊 Dashboard & Attendance Matrix APIs](#3--dashboard--attendance-matrix-apis)
4. [👥 Leads & Telecalling CRM APIs](#4--leads--telecalling-crm-apis)
5. [🏢 Clients Directory APIs](#5--clients-directory-apis)
6. [📑 Quotations & IT Proposals APIs](#6--quotations--it-proposals-apis)
7. [🧾 Invoices & Client Payments APIs](#7--invoices--client-payments-apis)
8. [🚀 Projects, Kanban & Milestones APIs](#8--projects-kanban--milestones-apis)
9. [🐞 QA Defect & Bug Tracker APIs](#9--qa-defect--bug-tracker-apis)
10. [🎧 Client Support & SLA Tickets APIs](#10--client-support--sla-tickets-apis)
11. [🔄 Maintenance Assets & Renewals APIs](#11--maintenance-assets--renewals-apis)
12. [📢 Campaigns & Social Media Scheduler APIs](#12--campaigns--social-media-scheduler-apis)
13. [⏰ Follow-ups & Reminders APIs](#13--follow-ups--reminders-apis)
14. [🎓 Intern Training & Organization APIs](#14--intern-training--organization-apis)
15. [🌐 Inbound Webhook Endpoints](#15--inbound-webhook-endpoints)

---

## 1. 🔑 Authentication & Security Headers

அனைத்து பாதுகாக்கப்பட்ட API-களுக்கும் (Protected Endpoints) `Authorization` Header வழியாக **Laravel Sanctum Bearer Token** அனுப்பப்பட வேண்டும்:

```http
Accept: application/json
Content-Type: application/json
Authorization: Bearer <your_access_token_here>
```

---

## 2. 👤 Auth & User Profile APIs

### 2.1 Send Login OTP (SMS Gateway)
- **Endpoint:** `POST /api/v1/auth/send-otp`
- **Request Body:**
```json
{
  "phone": "9840000000" // or email, or identifier
}
```
- **Response (200 OK):**
```json
{
  "status": "success",
  "message": "6-digit OTP has been sent via SMS to mobile (984****000).",
  "channel": "SMS",
  "expires_in_minutes": 10,
  "demo_otp": "123456"
}
```

### 2.2 Verify OTP & Login (Receive Sanctum Bearer Token)
- **Endpoint:** `POST /api/v1/auth/verify-otp`
- **Request Body:**
```json
{
  "phone": "9840000000",
  "otp": "123456",
  "device_name": "Postman Client / Mobile App"
}
```
- **Response (200 OK):**
```json
{
  "status": "success",
  "message": "OTP verified successfully. Logged in to Doxa Business OS.",
  "token": "1|qW8eR9tY0uI1oP2...",
  "user": {
    "id": 59,
    "name": "Doxa Admin",
    "phone": "9840000000",
    "email": "admin@doxaos.com",
    "role": "super_admin",
    "business_id": 1
  },
  "permissions": [
    "dashboard.view", "lead.view", "project.view", "invoice.view"
  ]
}
```

### 2.3 Password Login (Fallback)
- **Endpoint:** `POST /api/v1/auth/login`
- **Request Body:**
```json
{
  "login": "admin@doxaos.com",
  "password": "password",
  "device_name": "Postman Client / Mobile App"
}
```
- **Response (200 OK):**
```json
{
  "status": "success",
  "token": "1|qW8eR9tY0uI1oP2...",
  "user": {
    "id": 1,
    "name": "Swetha",
    "phone": "+919876543210",
    "email": "swethamary22022005@gmail.com",
    "role": "super_admin",
    "business_id": 1
  },
  "permissions": [
    "dashboard.view", "lead.view", "project.view", "invoice.view"
  ]
}
```

### 2.2 Get User Profile & Permissions
- **Endpoint:** `GET /api/v1/auth/user`
- **Response (200 OK):** Current user object with business, teams, profile, and permissions.

### 2.3 Logout (with Daily Report Gatekeeper)
- **Endpoint:** `POST /api/v1/auth/logout`
- **Response (200 OK):** `{"status": "success", "message": "Logged out successfully."}`
- **Response (423 Locked):** If daily report not submitted: `{"status": "locked", "message": "Logout Locked: Submit Daily Work Report first."}`

### 2.4 Forgot Password Flow
1. `POST /api/v1/auth/forgot-password/send-otp` -> `{"email": "user@example.com"}`
2. `POST /api/v1/auth/forgot-password/verify-otp` -> `{"email": "user@example.com", "otp": "123456"}`
3. `POST /api/v1/auth/forgot-password/reset-password` -> `{"reset_token": "xxx", "password": "newpass", "password_confirmation": "newpass"}`

---

## 2.5 📱 Dedicated Staff & Intern Mobile / Desktop App Suite (`/api/v1/staff/*`)

> Staff மற்றும் Intern-களுக்கான பிரத்யேக மொபைல் (Flutter/React Native) அல்லது டெஸ்க்டாப் (Electron) ஆப் உருவாக்குவதற்காக வடிவமைக்கப்பட்ட பிரத்யேக Endpoints:

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/staff/dashboard` | **Unified Single Call:** Profile, Today Attendance, Daily Report Status, Logout Lock Gate, and Assigned Tasks in 1 network roundtrip. |
| `GET` | `/api/v1/staff/profile` | Detailed Staff Profile (Employee Code, Department, Designation, Emergency Contact, Team). |
| `PUT` | `/api/v1/staff/profile` | Update Staff personal info (Phone, Personal Email, Emergency Contact). |
| `POST` | `/api/v1/staff/attendance/check-in` | **Morning Punch-In:** Logs device, IP, login timestamp, and initializes daily lock. |
| `POST` | `/api/v1/staff/attendance/check-out` | **Evening Punch-Out:** Zero-Trust Gate. Returns `403 Forbidden` if daily report is not submitted. Unlocks upon report submission! |
| `GET` | `/api/v1/staff/attendance/history` | Monthly Attendance Calendar (`?month=10&year=2026`). |
| `POST` | `/api/v1/staff/attendance/heartbeat` | Background active/idle duration heartbeat tracker. |
| `GET` | `/api/v1/staff/tasks` | Assigned Tasks Kanban (`TODO`, `IN_PROGRESS`, `REVIEW`, `DONE`). |
| `PATCH` | `/api/v1/staff/tasks/{id}/status` | 1-click update task status (`TODO` ➔ `IN_PROGRESS` ➔ `REVIEW` ➔ `DONE`). |
| `GET` | `/api/v1/staff/worklogs/today-status` | Check if today report is submitted & if checkout is unlocked. |
| `POST` | `/api/v1/staff/worklogs` | **Submit Evening Daily Work Report** (Summary, Proof Screenshot/Video, Staging URL, Tomorrow Plan). Unlocks checkout immediately! |
| `GET` | `/api/v1/staff/worklogs` | Past Work Reports and Team Lead approvals/rework notes. |
| `GET` | `/api/v1/staff/trainings` | Intern training curriculum, video lectures, and assignments. |
| `POST` | `/api/v1/staff/trainings/{id}/submit` | Submit intern assignment URL/repo for mentor evaluation. |

---

## 3. 📊 Dashboard & Attendance Matrix APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/dashboard/summary` | Today active hours, pending tasks count, assigned leads count, attendance status. |
| `GET` | `/api/v1/attendance/today` | Today login time, punch-out time, active seconds, breaks. |
| `POST` | `/api/v1/attendance/heartbeat` | 30-sec background ping to record real-time staff activity & idle time. |

---

## 4. 👥 Leads & Telecalling CRM APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/leads` | Paginated lead list with stage, temperature, source, and assigned telecaller. |
| `POST` | `/api/v1/leads` | Create/ingest new lead manually or from mobile. |
| `POST` | `/api/v1/leads/{id}/call` | Log telecalling dialer outcome (duration, notes, next follow-up). |

---

## 5. 🏢 Clients Directory APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/clients` | List all corporate and individual clients with search. |
| `GET` | `/api/v1/clients/{id}` | Client detail with history of invoices, proposals, and projects. |
| `POST` | `/api/v1/clients` | Onboard new client (Name, Company, GSTIN, Phone, Address). |

---

## 6. 📑 Quotations & IT Proposals APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/quotations` | List all proposals with status and values. |
| `GET` | `/api/v1/quotations/{id}` | Proposal details with scope of work, deliverables, tech stack, and items. |
| `POST` | `/api/v1/quotations` | Create new commercial quotation with line items and GST. |
| `POST` | `/api/v1/quotations/{id}/convert-invoice` | 1-click convert quotation into Tax Invoice! |

---

## 7. 🧾 Invoices & Client Payments APIs

### 7.1 Invoices
- `GET /api/v1/invoices` — List tax invoices (Filter by `status`, `client_id`, `search`).
- `GET /api/v1/invoices/{id}` — Invoice breakdown with line items, tax breakdown, and payments.
- `POST /api/v1/invoices` — Create GST tax invoice.
- `POST /api/v1/invoices/{id}/dispatch` — 1-click dispatch invoice via **WhatsApp** or **Email** to client's phone/inbox with bank payment instructions.

### 7.2 Payments
- `GET /api/v1/payments` — Payment transactions history with receipt numbers.
- `POST /api/v1/payments` — Record client payment (`invoice_id`, `amount`, `payment_mode`: UPI, NEFT, CASH, CHEQUE). Auto-generates receipt!

---

## 8. 🚀 Projects, Kanban & Milestones APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/projects` | List projects with progress percentage and deadlines. |
| `GET` | `/api/v1/projects/{id}` | Full project dashboard (milestones, Kanban tasks, bugs, credentials). |
| `POST` | `/api/v1/projects` | Create new project (Automatically creates 5 default IT lifecycle milestones). |
| `POST` | `/api/v1/projects/{id}/tasks` | Add task with priority (`LOW`, `MEDIUM`, `HIGH`, `URGENT`) and assigned developer. |
| `POST` | `/api/v1/projects/{id}/milestones` | Add custom milestone. |
| `PATCH` | `/api/v1/projects/{id}/milestones/{milestone_id}` | Update milestone status (`in_progress`, `completed`, `approved`) and optionally trigger Tax Invoice! |
| `POST` | `/api/v1/projects/{id}/credentials` | Store encrypted database/server/repository credentials in Project Vault. |

---

## 8.5 💼 Staff & Interns Daily Work Reports & Approvals APIs

இந்த API-கள் மூலம் பணியாளர்கள் (Staff) மற்றும் பயிற்சியாளர்கள் (Interns) தங்களின் தினசரி பணிகளைப் பார்க்கவும், மாலை வேலை அறிக்கையைச் சமர்ப்பிக்கவும், குழுத் தலைவர்கள் (Heads/Managers) அதை Approve/Reject செய்யவும் முடியும்:

| Method | Endpoint | யார் பயன்படுத்தலாம் (Target Role) | விளக்கம் (Description) |
|---|---|---|---|
| `GET` | `/api/v1/tasks` | Staff & Interns | தனக்கு ஒதுக்கப்பட்ட பணிகள் (Assigned Tasks). பணி எதுவும் ஒதுக்கப்படவில்லையெனில், Project Sprint-ல் உள்ள நடப்புப் பணிகளைத் தரும். |
| `GET` | `/api/v1/tasks/{id}` | Staff & Interns | குறிப்பிட்ட பணியின் முழு விவரம், முந்தைய Worklogs, மற்றும் Client விவரங்கள். |
| `PATCH` | `/api/v1/tasks/{id}/status` | Staff & Interns | பணியின் நிலையை மாற்றுதல் (`TODO`, `IN_PROGRESS`, `REVIEW`, `DONE`). |
| `GET` | `/api/v1/worklogs/today-status` | Staff & Interns | **Logout Lock Status:** இன்றைய தினசரி வேலை அறிக்கை சமர்ப்பிக்கப்பட்டுவிட்டதா? Logout அன்லாக் ஆகிவிட்டதா என்பதைத் தரும். |
| `POST` | `/api/v1/worklogs` | Staff & Interns | மாலை தினசரி வேலை அறிக்கை சமர்ப்பித்தல் (Task ID, Completion %, Completed Summary, Tomorrow Plan, Screenshots/Staging URL). சமர்ப்பித்தவுடன் Logout அன்லாக் ஆகும்! |
| `GET` | `/api/v1/worklogs` | Staff & Interns | தன்னுடைய முந்தைய வேலை அறிக்கைகளின் வரலாறு மற்றும் Reviewer-ன் கருத்துகள் (Feedback). |
| `GET` | `/api/v1/worklogs/approvals` | Team Heads / Admin | ஊழியர்கள் மற்றும் இன்டர்ன்கள் சமர்ப்பித்த வேலை அறிக்கைகளை Review செய்ய எடுக்கும் பட்டியல். |
| `POST` | `/api/v1/worklogs/{id}/decision` | Team Heads / Admin | வேலை அறிக்கையை **Approve** அல்லது **Rework/Revision** செய்தல் (`APPROVED`, `REWORK_REQUESTED`). |
| `POST` | `/api/v1/tasks/quick-assign` | Team Heads / Admin | மொபைல் ஆப்பிலிருந்தே ஒரு குறிப்பிட்ட இன்டர்ன் அல்லது ஊழியருக்கு உடனடியாக புதிய பணியை ஒதுக்குதல். |

---

## 9. 🐞 QA Defect & Bug Tracker APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/bugs` | List bugs filtered by `project_id`, `severity` (`low`, `medium`, `high`, `critical`), and `status`. |
| `POST` | `/api/v1/bugs` | Report bug with steps to reproduce, screenshot link, and severity. |
| `PATCH` | `/api/v1/bugs/{id}/status` | Update bug lifecycle (`reported` -> `in_progress` -> `resolved` -> `closed`). |

---

## 10. 🎧 Client Support & SLA Tickets APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/tickets` | List support tickets with priority and SLA status. |
| `GET` | `/api/v1/tickets/{id}` | View ticket with full threaded replies. |
| `POST` | `/api/v1/tickets` | Create support ticket. |
| `POST` | `/api/v1/tickets/{id}/reply` | Post message reply to ticket thread. |
| `PATCH` | `/api/v1/tickets/{id}/status` | Update status (`open`, `in_progress`, `waiting_on_client`, `resolved`, `closed`). |

---

## 11. 🔄 Maintenance Assets & Renewals APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/renewals` | List Domain, Hosting, SSL, AMC assets with expiring counts (30 days / expired). |
| `POST` | `/api/v1/renewals` | Track new asset with expiry date and renewal fee. |
| `POST` | `/api/v1/renewals/scan` | Trigger automated renewal scan and dispatch alerts. |
| `POST` | `/api/v1/renewals/{id}/invoice` | 1-click generate renewal Tax Invoice for the client. |

---

## 12. 📢 Campaigns & Social Media Scheduler APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/campaigns` | List ad campaigns (Meta, Google, etc.) with spend vs leads count. |
| `POST` | `/api/v1/campaigns` | Create marketing campaign. |
| `GET` | `/api/v1/campaigns/{id}/performance` | Detailed metrics: Reach, Impressions, Clicks, Cost Per Lead (CPL), CTR %. |
| `GET` | `/api/v1/social-media` | List social media posts (Facebook, Instagram, LinkedIn, X). |
| `POST` | `/api/v1/social-media` | Create / schedule social media post. |

---

## 13. ⏰ Follow-ups & Reminders APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/followups` | List CRM follow-ups (Query: `?status=TODAY` / `OVERDUE` / `PENDING`). |
| `POST` | `/api/v1/followups` | Schedule follow-up with lead and date. |
| `PATCH` | `/api/v1/followups/{id}` | Mark follow-up completed or cancelled. |
| `GET` | `/api/v1/reminders` | User's reminder notifications. |
| `POST` | `/api/v1/reminders` | Create reminder with priority and alert date. |
| `PATCH` | `/api/v1/reminders/{id}` | Mark reminder done. |

---

## 14. 🎓 Intern Training & Organization APIs

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/trainings` | Intern upskilling sessions with module name, trainer, and score. |
| `POST` | `/api/v1/trainings` | Schedule new training module. |
| `GET` | `/api/v1/organization/teams` | List organization teams / departments with members. |
| `GET` | `/api/v1/organization/staff` | List staff & interns with real-time `is_online` status. |
| `GET` | `/api/v1/partner/profile` | Digital partner commission earnings and referrals. |

---

## 15. 🌐 Inbound Webhook Endpoints

| Method | Endpoint | Purpose |
|---|---|---|
| `GET/POST` | `/api/webhook/meta-leads` | Real-time Facebook & Instagram Instant Lead Ads auto-import. |
| `POST` | `/api/v1/webhooks/landing-lead` | External website landing page contact form lead submission. |
| `POST` | `/api/v1/webhooks/google-lead` | Google Search Ads webhook ingestion. |

---
*DoxaOS REST API Architecture — Ready for Flutter / React Native / Electron App Integration.*
