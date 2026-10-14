<?php

$collection = [
    'info' => [
        '_postman_id' => 'doxaos-v1-api-collection',
        'name'        => 'DoxaOS Enterprise REST API Suite (v1)',
        'description' => 'Complete RESTful API Suite for DoxaOS ERP, CRM & Project Management. Includes Staff & Intern Workflows, Leads, Invoices, WhatsApp Gateway, and Webhooks.',
        'schema'      => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
    ],
    'variable' => [
        [
            'key'   => 'baseUrl',
            'value' => 'http://localhost/DoxaOs/public/api/v1',
            'type'  => 'string',
        ],
        [
            'key'   => 'bearerToken',
            'value' => '',
            'type'  => 'string',
        ],
    ],
    'auth' => [
        'type'   => 'bearer',
        'bearer' => [
            [
                'key'   => 'token',
                'value' => '{{bearerToken}}',
                'type'  => 'string',
            ],
        ],
    ],
    'item' => [],
];

function req($name, $method, $path, $body = null, $auth = true, $desc = '', $tests = null) {
    $urlParts = explode('/', ltrim($path, '/'));
    $item = [
        'name'    => $name,
        'request' => [
            'method' => strtoupper($method),
            'header' => [
                ['key' => 'Accept', 'value' => 'application/json', 'type' => 'text'],
            ],
            'url' => [
                'raw'  => '{{baseUrl}}/' . ltrim($path, '/'),
                'host' => ['{{baseUrl}}'],
                'path' => $urlParts,
            ],
            'description' => $desc,
        ],
    ];

    if (!$auth) {
        $item['request']['auth'] = ['type' => 'noauth'];
    }

    if ($body !== null) {
        $item['request']['header'][] = ['key' => 'Content-Type', 'value' => 'application/json', 'type' => 'text'];
        $item['request']['body'] = [
            'mode' => 'raw',
            'raw'  => json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            'options' => [
                'raw' => ['language' => 'json'],
            ],
        ];
    }

    if ($tests) {
        $item['event'] = [
            [
                'listen' => 'test',
                'script' => [
                    'type' => 'text/javascript',
                    'exec' => $tests,
                ],
            ],
        ];
    }

    return $item;
}

// -------------------------------------------------------------
// 1. Authentication & Password Reset
// -------------------------------------------------------------
$authLoginScript = [
    'if (pm.response.code === 200) {',
    '    var res = pm.response.json();',
    '    if (res.token) {',
    '        pm.collectionVariables.set("bearerToken", res.token);',
    '        if (pm.environment) pm.environment.set("bearerToken", res.token);',
    '        console.log("Token stored successfully: " + res.token);',
    '    }',
    '}'
];

$authFolder = [
    'name' => '🔐 01. Authentication & OTP Login (SMS Gateway)',
    'item' => [
        req('1. Send Login OTP (SMS Gateway)', 'POST', 'auth/send-otp', [
            'phone' => '9840000000',
        ], false, 'Dispatch 6-digit Login OTP to registered Mobile number via SMS Gateway (or Simulator). Returns demo OTP in debug mode.', null),

        req('2. Verify OTP & Login (Receive Bearer Token)', 'POST', 'auth/verify-otp', [
            'phone'       => '9840000000',
            'otp'         => '123456',
            'device_name' => 'Postman Client / Mobile App',
        ], false, 'Verify 6-digit SMS OTP, authenticate user, auto punch in attendance, and store Sanctum Bearer Token.', $authLoginScript),

        req('3. Password Login (Optional Fallback)', 'POST', 'auth/login', [
            'login'       => 'admin@doxaos.com',
            'password'    => 'password',
            'device_name' => 'Postman Client / Mobile App',
        ], false, 'Authenticate user with Email/Phone and Password, obtain Sanctum Bearer Token.', $authLoginScript),

        req('4. Get Authenticated User & Permissions', 'GET', 'auth/user', null, true, 'Retrieve current authenticated profile, role, business ID, and permission matrix.'),

        req('5. Logout', 'POST', 'auth/logout', null, true, 'Revoke current Sanctum Bearer Token.'),
    ],
];

// -------------------------------------------------------------
// Dedicated Staff & Intern Mobile & Desktop App Suite
// -------------------------------------------------------------
$dedicatedStaffAppFolder = [
    'name' => '📱 00. Dedicated Staff & Intern Mobile & Desktop App Suite',
    'item' => [
        req('Staff App Home Dashboard (Single Fast Call)', 'GET', 'staff/dashboard', null, true, 'Unified home screen payload: profile, today attendance, daily report status, logout lock gate, and assigned tasks.'),
        req('Get Detailed Staff Profile', 'GET', 'staff/profile', null, true, 'Detailed profile including employee code, department, designation, emergency contacts, and team assignments.'),
        req('Update Profile (Phone & Emergency Contact)', 'PUT', 'staff/profile', [
            'phone'             => '9876543210',
            'personal_email'    => 'staff.personal@gmail.com',
            'emergency_contact' => '+91 9988776655 (Father)',
        ], true, 'Update personal and emergency contact information from mobile app.'),
        req('Morning Punch-In (Check-In)', 'POST', 'staff/attendance/check-in', [
            'device_name' => 'Staff Mobile App (Samsung Galaxy S24)',
        ], true, 'Morning punch-in: records login timestamp, device info, IP address, and initializes logout lock.'),
        req('Evening Punch-Out (Zero-Trust Gate Check)', 'POST', 'staff/attendance/check-out', null, true, 'Evening punch-out: Zero-trust gate automatically verifies daily report submission. Returns 403 Forbidden if work report is pending!'),
        req('Monthly Attendance Calendar History', 'GET', 'staff/attendance/history', null, true, 'Returns monthly attendance history with login/logout times, active seconds, and daily status (supports ?month=10&year=2026).'),
        req('Active/Idle Heartbeat Ping', 'POST', 'staff/attendance/heartbeat', [
            'is_active' => true,
            'window'    => 'Staff Mobile App / IDE',
        ], true, 'Periodic background heartbeat tracking active vs idle duration.'),
        req('My Assigned Tasks (Kanban / List)', 'GET', 'staff/tasks', null, true, 'Returns tasks assigned to the authenticated staff member with project details and deadline. Filterable by ?status=TODO,IN_PROGRESS,REVIEW,DONE.'),
        req('Update Task Status', 'PATCH', 'staff/tasks/1/status', [
            'status' => 'IN_PROGRESS',
        ], true, 'Quickly update task progress: TODO -> IN_PROGRESS -> REVIEW -> DONE.'),
        req('Check Today Work Report & Checkout Status', 'GET', 'staff/worklogs/today-status', null, true, 'Quick status check: submitted_today, can_logout, and lock status message.'),
        req('Submit Evening Daily Work Report', 'POST', 'staff/worklogs', [
            'task_id'           => 1,
            'work_date'         => date('Y-m-d'),
            'completion_pct'    => 100,
            'completed_summary' => 'Developed responsive staff app screens and completed Sanctum auth integration.',
            'pending_summary'   => 'None. All modules verified.',
            'tomorrow_plan'     => 'Start offline data synchronization and background push notifications.',
            'staging_url'       => 'https://staging.doxaos.com/build-preview/v1',
            'media_type'        => 'STAGING_LINK',
        ], true, 'Staff & Intern submit their daily work report with proof/link to unlock logout and evening checkout!'),
        req('My Past Daily Work Reports', 'GET', 'staff/worklogs', null, true, 'History of past daily work logs with supervisor approvals and rework notes.'),
        req('Intern Training Curriculum & Lessons', 'GET', 'staff/trainings', null, true, 'For Interns: view assigned training modules, video lectures, and assignments.'),
        req('Submit Intern Training Assignment', 'POST', 'staff/trainings/1/submit', [
            'submission_url' => 'https://github.com/intern/doxaos-assignment-solution',
            'notes'          => 'Implemented all required endpoints with unit tests.',
        ], true, 'For Interns: submit assignment solution repo or document URL for mentor review.'),
    ],
];

// -------------------------------------------------------------
// 2. Dashboard & Attendance
// -------------------------------------------------------------
$dashboardFolder = [
    'name' => '📊 02. Dashboard & Attendance',
    'item' => [
        req('Get Dashboard KPI Summary', 'GET', 'dashboard/summary', null, true, 'High-level business KPIs: active projects, revenue, pending tasks, lead pipeline.'),
        req('Daily Staff Attendance List (KPIs & Filters)', 'GET', 'attendance/daily', null, true, 'Daily attendance across all staff with punch-in counts, active/idle hours, search, and department filter. Query: ?date=YYYY-MM-DD&department=General&filter=active'),
        req('Monthly Attendance Matrix & Analytics Report', 'GET', 'attendance/report', null, true, 'Full monthly heatmap matrix, attendance %, present/half/leave days per staff. Query: ?month=YYYY-MM'),
        req('Mark Staff Attendance (Single or All)', 'POST', 'attendance/mark', [
            'date'    => date('Y-m-d'),
            'status'  => 'PRESENT',
            'user_id' => 'all',
        ], true, 'Mark attendance as PRESENT, HALF_DAY, ABSENT, or ON_LEAVE for user_id or all active staff.'),
        req('Get Today Attendance Status', 'GET', 'attendance/today', null, true, 'Check check-in time, active hours, and today punch logs.'),
        req('Send Attendance Heartbeat / Punch', 'POST', 'attendance/heartbeat', [
            'latitude'    => 13.0827,
            'longitude'   => 80.2707,
            'status'      => 'online',
            'device_info' => 'Android 14 - Samsung Galaxy S24',
        ], true, 'Real-time presence heartbeat or GPS check-in.'),
    ],
];

// -------------------------------------------------------------
// 3. Staff & Intern Daily Work Lifecycle
// -------------------------------------------------------------
$staffInternFolder = [
    'name' => '💼 03. Staff & Intern Daily Work Lifecycle',
    'item' => [
        req('List Assigned Tasks (Kanban / List)', 'GET', 'tasks', null, true, 'Returns active tasks assigned to the logged-in staff or intern. Supports ?status=TODO,IN_PROGRESS,REVIEW,DONE filter.'),
        req('Get Task Details', 'GET', 'tasks/1', null, true, 'Get single task details including past work logs and proof submissions.'),
        req('Update Task Status', 'PATCH', 'tasks/1/status', [
            'status' => 'IN_PROGRESS',
        ], true, 'Update status of task: TODO, IN_PROGRESS, REVIEW, DONE.'),
        req('Check Today Work Report & Logout Status', 'GET', 'worklogs/today-status', null, true, 'Zero-Trust Logout Gate: Checks if today report is submitted. Returns can_logout: true/false.'),
        req('Submit Daily Work Report (Evening 6 PM)', 'POST', 'worklogs', [
            'task_id'           => 1,
            'work_date'         => date('Y-m-d'),
            'completion_pct'    => 85,
            'completed_summary' => 'Completed frontend responsive navbar, added Sanctum API authentication, and tested API endpoints.',
            'pending_summary'   => 'Need to finalize Swagger / Postman export tomorrow.',
            'tomorrow_plan'     => 'Implement biometric login in mobile app and start client testing.',
            'staging_url'       => 'https://staging.doxaos.com/build-preview/v1',
            'media_type'        => 'STAGING_LINK',
        ], true, 'Staff & Intern submit their daily work report with proof/link to unlock logout.'),
        req('My Past Work Reports History', 'GET', 'worklogs', null, true, 'List all daily work submissions of the logged in user with approval statuses.'),
        req('Daily Work Reports Matrix (Head, Staff, Intern)', 'GET', 'worklogs/report', null, true, 'Aggregated daily work reports across role tiers. Supports ?date=YYYY-MM-DD, ?role=head|staff|intern, ?user_id=1, ?status=APPROVED|SUBMITTED'),
        req('Review Pending Work Submissions (TL / Manager)', 'GET', 'worklogs/approvals', null, true, 'Team Leads / Managers view pending reports submitted by team staff and interns.'),
        req('Approve or Request Rework (TL / Manager)', 'POST', 'worklogs/1/decision', [
            'decision'     => 'APPROVED',
            'rework_notes' => 'Great work! Ready for QA staging deployment.',
        ], true, 'Decision can be APPROVED or REWORK_REQUESTED.'),
        req('Quick Assign Task to Staff / Intern', 'POST', 'tasks/quick-assign', [
            'project_id'      => 1,
            'assigned_to'     => 1,
            'title'           => 'Fix API response serialization on mobile client',
            'description'     => 'Ensure null values are correctly transformed to empty objects in Flutter model.',
            'priority'        => 'HIGH',
            'estimated_hours' => 3.5,
            'due_date'        => date('Y-m-d', strtotime('+2 days')),
        ], true, 'Manager / TL directly dispatches new task to a developer or intern.'),
    ],
];

// -------------------------------------------------------------
// 4. Intern Training & Upskilling
// -------------------------------------------------------------
$internTrainingFolder = [
    'name' => '🎓 04. Intern Training & Learning Modules',
    'item' => [
        req('List Intern Training Modules', 'GET', 'trainings', null, true, 'Interns can fetch curriculum modules, video links, tasks, and submission status.'),
        req('Create Training Module (Admin / Lead)', 'POST', 'trainings', [
            'title'           => 'Full Stack Laravel 11 & Vue.js Mastery',
            'description'     => 'Module covering Eloquent ORM, Sanctum Auth, Queues, and RESTful API best practices.',
            'department'      => 'Web Development',
            'mentor_id'       => 1,
            'video_url'       => 'https://youtube.com/watch?v=example',
            'assignment_text' => 'Build a REST API controller with validation and pagination.',
            'due_days'        => 7,
        ], true, 'Create a new training course / assignment module.'),
        req('Update Training Status / Submit Work', 'PATCH', 'trainings/1', [
            'status'         => 'COMPLETED',
            'submission_url' => 'https://github.com/doxa-intern/task-solution',
            'score'          => 95,
            'feedback'       => 'Excellent adherence to coding standards.',
        ], true, 'Update progress or submit intern assignment solution.'),
    ],
];

// -------------------------------------------------------------
// 5. Leads Engine & Telecalling
// -------------------------------------------------------------
$leadsFolder = [
    'name' => '🎯 05. Leads Engine & Telecalling',
    'item' => [
        req('List Leads', 'GET', 'leads', null, true, 'Filter leads by status (NEW, CONTACTED, QUALIFIED, WON, LOST), priority, or search term.'),
        req('Create New Lead', 'POST', 'leads', [
            'name'          => 'Karthik Raja',
            'phone'         => '9876543210',
            'email'         => 'karthik@example.com',
            'company_name'  => 'Apex Logistics Chennai',
            'service'       => 'Custom ERP & Mobile App',
            'source'        => 'INSTAGRAM',
            'budget'        => 150000,
            'notes'         => 'Interested in cloud ERP with WhatsApp notification integration.',
        ], true, 'Create manual lead into the CRM pipeline.'),
        req('List Call Logs & Recordings', 'GET', 'call-logs', null, true, 'Paginated telecalling logs with streaming audio URLs (recording_url), agent name, lead details, and filters: ?has_recording=true, ?outcome=INTERESTED, ?date=YYYY-MM-DD, ?search='),
        req('Call Analytics & Recording Stats', 'GET', 'call-logs/stats', null, true, 'Aggregate statistics: total calls, total talk time (formatted), calls with audio, and outcomes breakdown. ?date=YYYY-MM-DD or ?month=YYYY-MM'),
        req('Get Call Log Details', 'GET', 'call-logs/1', null, true, 'View single call log with audio recording player URL.'),
        req('Create Call Log with Audio Recording', 'POST', 'call-logs', [
            'lead_id'             => 1,
            'outcome'             => 'INTERESTED',
            'duration_seconds'    => 185,
            'call_notes'          => 'Client answered warmly. Requested quotation and demo for 5 team members.',
            'recording_file_path' => 'call_recordings/call_rec_demo.wav',
        ], true, 'Log telecalling call outcome with audio recording file or path.'),
        req('Log Telecalling Call Record', 'POST', 'leads/1/call', [
            'outcome'          => 'INTERESTED',
            'duration_seconds' => 185,
            'call_notes'       => 'Client answered warmly. Requested quotation and demo for 5 team members.',
            'next_follow_up'   => date('Y-m-d H:i:s', strtotime('+1 day')),
        ], true, 'Log call outcome directly from mobile dialer.'),
    ],
];

// -------------------------------------------------------------
// 6. Follow-ups & Reminders
// -------------------------------------------------------------
$followupFolder = [
    'name' => '🔔 06. Follow-ups & Reminders',
    'item' => [
        req('List Follow-ups', 'GET', 'followups', null, true, 'List scheduled follow-ups with leads or active clients.'),
        req('Schedule Follow-up', 'POST', 'followups', [
            'lead_id'        => 1,
            'scheduled_at'   => date('Y-m-d H:i:s', strtotime('+1 day 11:00')),
            'channel'        => 'PHONE',
            'note'           => 'Follow up regarding quotation discounts.',
        ], true, 'Schedule a CRM follow-up.'),
        req('Update Follow-up Status', 'PATCH', 'followups/1', [
            'status'         => 'COMPLETED',
            'remarks'        => 'Client agreed to proceed with milestone payment.',
        ], true, 'Mark follow-up as completed or rescheduled.'),
        req('List Reminders', 'GET', 'reminders', null, true, 'List personal and team reminders.'),
        req('Create Reminder', 'POST', 'reminders', [
            'title'       => 'Call Mr. Sundar for Domain Renewal',
            'remind_at'   => date('Y-m-d H:i:s', strtotime('+3 hours')),
            'priority'    => 'HIGH',
        ], true, 'Create personal alarm/notification reminder.'),
        req('Update Reminder', 'PATCH', 'reminders/1', ['is_completed' => true], true, 'Update reminder status.'),
        req('Delete Reminder', 'DELETE', 'reminders/1', null, true, 'Delete a reminder.'),
    ],
];

// -------------------------------------------------------------
// 7. Clients Directory
// -------------------------------------------------------------
$clientsFolder = [
    'name' => '🏢 07. Clients Directory',
    'item' => [
        req('List Clients', 'GET', 'clients', null, true, 'Search and paginate business clients.'),
        req('Get Client Details', 'GET', 'clients/1', null, true, 'Client profile, active projects, unpaid invoices, and credentials.'),
        req('Create New Client', 'POST', 'clients', [
            'name'           => 'Apex Global Logistics Pvt Ltd',
            'contact_person' => 'Ravi Sundaram',
            'email'          => 'ravi@apexlogistics.in',
            'phone'          => '9876500123',
            'company_name'   => 'Apex Global Logistics',
            'tax_number'     => '33ABCDE1234F1Z5',
            'address'        => 'T Nagar, Chennai, Tamil Nadu',
            'website'        => 'https://apexlogistics.in',
        ], true, 'Add client to directory.'),
    ],
];

// -------------------------------------------------------------
// 8. Quotations & IT Proposals
// -------------------------------------------------------------
$quotationFolder = [
    'name' => '📄 08. Quotations & IT Proposals',
    'item' => [
        req('List Quotations', 'GET', 'quotations', null, true, 'List all draft, sent, and approved quotations.'),
        req('Get Quotation Details', 'GET', 'quotations/1', null, true, 'Quotation line items, subtotal, GST, and terms.'),
        req('Create Quotation', 'POST', 'quotations', [
            'client_id'      => 1,
            'subject'        => 'Proposal for Enterprise Logistics Management System',
            'quotation_date' => date('Y-m-d'),
            'valid_until'    => date('Y-m-d', strtotime('+30 days')),
            'tax_rate'       => 18.00,
            'notes'          => 'Includes 6 months warranty, cloud deployment, and WhatsApp API setup.',
            'items'          => [
                ['description' => 'Custom Android & iOS Driver App', 'quantity' => 1, 'unit_price' => 85000],
                ['description' => 'Real-Time Dispatch Admin Panel', 'quantity' => 1, 'unit_price' => 65000],
                ['description' => 'Cloud Server Setup & SSL', 'quantity' => 1, 'unit_price' => 15000],
            ],
        ], true, 'Create quotation with line items.'),
        req('Convert Quotation to Tax Invoice', 'POST', 'quotations/1/convert-invoice', null, true, '1-click conversion from approved quotation into an official Tax Invoice.'),
    ],
];

// -------------------------------------------------------------
// 9. Invoices & Payments
// -------------------------------------------------------------
$invoiceFolder = [
    'name' => '💳 09. Tax Invoices & Payments',
    'item' => [
        req('List Tax Invoices', 'GET', 'invoices', null, true, 'List invoices filtered by status: DRAFT, SENT, PAID, PARTIAL, OVERDUE.'),
        req('Get Invoice Details', 'GET', 'invoices/1', null, true, 'Invoice breakdown, balance due, and payment history.'),
        req('Create Tax Invoice', 'POST', 'invoices', [
            'client_id'    => 1,
            'invoice_date' => date('Y-m-d'),
            'due_date'     => date('Y-m-d', strtotime('+15 days')),
            'tax_rate'     => 18.00,
            'notes'        => 'Payment due within 15 days of invoice date.',
            'items'        => [
                ['description' => 'Milestone 1: UI/UX & Architecture Signoff', 'quantity' => 1, 'unit_price' => 50000],
            ],
        ], true, 'Issue GST tax invoice.'),
        req('Dispatch Invoice via WhatsApp / Email', 'POST', 'invoices/1/dispatch', [
            'channel' => 'WHATSAPP',
        ], true, 'Send instant PDF invoice link & UPI QR to client via WhatsApp or Email.'),
        req('Financial Collection & Payment Report', 'GET', 'payments/report', null, true, 'Payment collection report filtered by date, month, or payment_mode. Includes UPI/Cash/Bank breakdown, transaction count, average ticket size. ?date=YYYY-MM-DD or ?month=YYYY-MM'),
        req('Quick Payment KPI Summary', 'GET', 'payments/summary', null, true, 'Quick cashflow overview: today collected, this week collected, this month collected, and outstanding unpaid balance.'),
        req('List Payments', 'GET', 'payments', null, true, 'List recorded receipts and transactions.'),
        req('Record Payment / Partial Collection', 'POST', 'payments', [
            'invoice_id'            => 1,
            'amount'                => 25000,
            'payment_date'          => date('Y-m-d'),
            'payment_mode'          => 'UPI',
            'transaction_reference' => 'UPI/20261003/998811',
            'notes'                 => 'Received via GPay business account.',
        ], true, 'Record partial or full invoice collection.'),
    ],
];

// -------------------------------------------------------------
// 10. Projects, Milestones & Credentials
// -------------------------------------------------------------
$projectFolder = [
    'name' => '🚀 10. Projects, Milestones & Credentials',
    'item' => [
        req('List Projects', 'GET', 'projects', null, true, 'List projects with budget, milestone completion %, and team members.'),
        req('Get Project Details', 'GET', 'projects/1', null, true, 'Full project view with tasks, sprint board, and secure credentials vault.'),
        req('Create Project', 'POST', 'projects', [
            'client_id'   => 1,
            'name'        => 'Logistics Tracking Cloud Platform',
            'description' => 'End-to-end logistics platform with live GPS tracking.',
            'status'      => 'IN_PROGRESS',
            'start_date'  => date('Y-m-d'),
            'deadline'    => date('Y-m-d', strtotime('+90 days')),
            'budget'      => 165000,
        ], true, 'Initialize project.'),
        req('Add Project Milestone', 'POST', 'projects/1/milestones', [
            'title'       => 'Milestone 1: Backend Architecture & Core API',
            'due_date'    => date('Y-m-d', strtotime('+20 days')),
            'amount'      => 50000,
            'status'      => 'PENDING',
        ], true, 'Define billing or sprint milestone.'),
        req('Update Milestone Status', 'PATCH', 'projects/1/milestones/1', [
            'status' => 'COMPLETED',
        ], true, 'Mark milestone as completed or in progress.'),
        req('Store Secure Vault Credential', 'POST', 'projects/1/credentials', [
            'service_name' => 'AWS Production EC2',
            'username'     => 'ubuntu',
            'password'     => 'super-secret-pem-key-or-pass',
            'url'          => 'https://console.aws.amazon.com',
            'notes'        => 'Production server IP: 13.234.12.98',
        ], true, 'Safely store encrypted credential in project vault.'),
    ],
];

// -------------------------------------------------------------
// 11. QA Defect & Bug Tracker
// -------------------------------------------------------------
$bugFolder = [
    'name' => '🐛 11. QA Defect & Bug Tracker',
    'item' => [
        req('List Bugs', 'GET', 'bugs', null, true, 'List defects by severity (LOW, MEDIUM, HIGH, CRITICAL) and status (OPEN, IN_PROGRESS, RESOLVED, CLOSED).'),
        req('Get Bug Details', 'GET', 'bugs/1', null, true, 'Bug report details with reproduction steps and resolution.'),
        req('Report New Bug', 'POST', 'bugs', [
            'project_id'          => 1,
            'title'               => 'Token expiration causes black screen on logout',
            'severity'            => 'HIGH',
            'steps_to_reproduce'  => '1. Open app\n2. Wait for 60 min token expiry\n3. Tap Logout button',
            'expected_behavior'   => 'Should cleanly redirect to login screen with message.',
        ], true, 'Log defect with reproduction details.'),
        req('Update Bug Status', 'PATCH', 'bugs/1/status', [
            'status'      => 'RESOLVED',
            'fixed_notes' => 'Handled unauthenticated 401 interceptor in HTTP client.',
        ], true, 'Developer or QA marks bug as resolved or closed.'),
    ],
];

// -------------------------------------------------------------
// 12. Client Support & SLA Tickets
// -------------------------------------------------------------
$ticketFolder = [
    'name' => '🎫 12. Client Support & SLA Tickets',
    'item' => [
        req('List Support Tickets', 'GET', 'tickets', null, true, 'List client tickets, SLA status, and priority.'),
        req('Get Ticket Details & Thread', 'GET', 'tickets/1', null, true, 'Ticket details along with conversation replies thread.'),
        req('Create Support Ticket', 'POST', 'tickets', [
            'client_id'   => 1,
            'subject'     => 'SSL Certificate warning in staging subdomain',
            'description' => 'Browser shows invalid certificate warning on staging.apexlogistics.in.',
            'priority'    => 'URGENT',
        ], true, 'Client or support agent logs SLA ticket.'),
        req('Reply in Ticket Thread', 'POST', 'tickets/1/reply', [
            'message' => 'We have renewed the Let\'s Encrypt certificate. Please verify now.',
        ], true, 'Add message to ticket thread.'),
        req('Update Ticket Status', 'PATCH', 'tickets/1/status', [
            'status' => 'RESOLVED',
        ], true, 'Change ticket status (OPEN, IN_PROGRESS, RESOLVED, CLOSED).'),
    ],
];

// -------------------------------------------------------------
// 13. Renewals & Maintenance (AMC)
// -------------------------------------------------------------
$renewalFolder = [
    'name' => '🔄 13. Maintenance Assets & Renewals (AMC)',
    'item' => [
        req('List Renewal Assets', 'GET', 'renewals', null, true, 'List tracked domains, hosting, SSL, and AMC contracts.'),
        req('Create Renewal Asset', 'POST', 'renewals', [
            'client_id'   => 1,
            'name'        => 'apexlogistics.in (Domain & DNS)',
            'type'        => 'DOMAIN',
            'provider'    => 'GoDaddy',
            'cost'        => 1200,
            'client_fee'  => 2500,
            'expiry_date' => date('Y-m-d', strtotime('+45 days')),
            'auto_renew'  => false,
        ], true, 'Track client digital asset for automated expiry alerts.'),
        req('Trigger Expiry Scan & Automated Alerts', 'POST', 'renewals/scan', null, true, 'Triggers background scan for expiring assets within 30, 15, and 7 days.'),
        req('Generate Renewal Tax Invoice', 'POST', 'renewals/1/invoice', null, true, 'Automatically creates Tax Invoice for this asset renewal.'),
    ],
];

// -------------------------------------------------------------
// 14. Campaigns & Social Media
// -------------------------------------------------------------
$marketingFolder = [
    'name' => '📢 14. Campaigns & Social Media',
    'item' => [
        req('List Ad Campaigns', 'GET', 'campaigns', null, true, 'List Meta, Google, and LinkedIn marketing campaigns.'),
        req('Get Campaign Performance & ROI', 'GET', 'campaigns/1/performance', null, true, 'Spend vs CPL, conversions, and lead count.'),
        req('Create Campaign', 'POST', 'campaigns', [
            'name'       => 'Q4 Logistics SaaS Promo',
            'platform'   => 'META',
            'budget'     => 25000,
            'start_date' => date('Y-m-d'),
            'end_date'   => date('Y-m-d', strtotime('+30 days')),
            'objective'  => 'LEAD_GENERATION',
        ], true, 'Register marketing campaign.'),
        req('List Social Media Calendar', 'GET', 'social-media', null, true, 'Scheduled creative posts across Instagram, LinkedIn, and Facebook.'),
        req('Schedule Social Media Post', 'POST', 'social-media', [
            'platform'      => 'INSTAGRAM',
            'scheduled_at'  => date('Y-m-d 18:00:00', strtotime('+1 day')),
            'caption'       => 'Streamline your enterprise operations with DoxaOS cloud intelligence! 🚀 #ERP #Logistics',
            'media_url'     => 'https://doxaos.com/assets/promo-poster.jpg',
        ], true, 'Schedule post for social media publishing.'),
    ],
];

// -------------------------------------------------------------
// 15. Organization & Partners
// -------------------------------------------------------------
$orgFolder = [
    'name' => '👥 15. Organization & Partners',
    'item' => [
        req('List Organization Teams', 'GET', 'organization/teams', null, true, 'Retrieve company departments: Development, Marketing, QA, Sales, Telecalling.'),
        req('List Staff & Intern Directory', 'GET', 'organization/staff', null, true, 'List employees and interns with roles and contact information.'),
        req('Get Digital Partner Profile & Referral Earnings', 'GET', 'partner/profile', null, true, 'For digital partner users: shows referral code, assigned leads, and commission stats.'),
    ],
];

// -------------------------------------------------------------
// 16. Inbound Webhooks
// -------------------------------------------------------------
$webhooksFolder = [
    'name' => '🌐 16. Inbound Webhooks (Landing Page & Ads)',
    'item' => [
        req('Landing Page Lead Webhook', 'POST', 'webhooks/landing-lead', [
            'name'    => 'Suresh Kumar',
            'phone'   => '9840112233',
            'email'   => 'suresh@technologies.com',
            'message' => 'Looking for mobile app development quote.',
            'source'  => 'WEBSITE_CONTACT_FORM',
        ], false, 'Inbound lead submission from external website landing page.'),
        req('Google Ads Lead Webhook', 'POST', 'webhooks/google-lead', [
            'lead_id'   => 'GL-98218129',
            'form_id'   => 'GF-7721',
            'full_name' => 'Meena Sundaram',
            'phone'     => '+919944332211',
            'email'     => 'meena@chennaibiz.in',
        ], false, 'Webhook receiving leads directly from Google Lead Form Extensions.'),
        req('Meta Lead Ads Webhook', 'POST', 'webhooks/meta-lead', [
            'entry' => [
                [
                    'id'   => '1029384756',
                    'time' => time(),
                    'changes' => [
                        [
                            'field' => 'leadgen',
                            'value' => [
                                'leadgen_id'   => 'LEAD_99887766',
                                'page_id'      => 'PAGE_112233',
                                'form_id'      => 'FORM_445566',
                                'created_time' => time(),
                            ],
                        ],
                    ],
                ],
            ],
        ], false, 'Webhook processing incoming Facebook & Instagram Lead Ads payload.'),
    ],
];

// Assemble collection
$collection['item'] = [
    $authFolder,
    $dedicatedStaffAppFolder,
    $dashboardFolder,
    $staffInternFolder,
    $internTrainingFolder,
    $leadsFolder,
    $followupFolder,
    $clientsFolder,
    $quotationFolder,
    $invoiceFolder,
    $projectFolder,
    $bugFolder,
    $ticketFolder,
    $renewalFolder,
    $marketingFolder,
    $orgFolder,
    $webhooksFolder,
];

// Output collection JSON
$collectionJson = json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
file_put_contents('c:/xampp/htdocs/DoxaOs/doxaos_api_collection.json', $collectionJson);
echo "Collection written: " . strlen($collectionJson) . " bytes\n";

// Output Postman Environment JSON
$environment = [
    'id'   => 'doxaos-local-env',
    'name' => 'DoxaOS Local (XAMPP)',
    'values' => [
        [
            'key'     => 'baseUrl',
            'value'   => 'http://localhost/DoxaOs/public/api/v1',
            'type'    => 'default',
            'enabled' => true,
        ],
        [
            'key'     => 'bearerToken',
            'value'   => '',
            'type'    => 'secret',
            'enabled' => true,
        ],
    ],
];

$envJson = json_encode($environment, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
file_put_contents('c:/xampp/htdocs/DoxaOs/doxaos_postman_environment.json', $envJson);
echo "Environment written: " . strlen($envJson) . " bytes\n";
