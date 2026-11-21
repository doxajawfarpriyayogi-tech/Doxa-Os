<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DoxaOS Enterprise Admin Sidebar Configuration
    |--------------------------------------------------------------------------
    |
    | Streamlined, Zero-Trust RBAC-aware dynamic sidebar configuration.
    | - Standalone items: direct single-click navigation (no dummy submenus).
    | - Grouped items: genuine distinct pages (e.g. Organization, Accounts, Settings).
    | - Auto-hides any section if user has no permission for it.
    |
    */

    'groups' => [
        // 1. Dashboard (Direct Standalone)
        [
            'id'            => 'dashboard',
            'title'         => 'Dashboard',
            'icon'          => 'fa-solid fa-chart-pie',
            'route'         => 'admin.dashboard',
            'pattern'       => 'admin.dashboard',
            'permission'    => 'dashboard.view',
            'is_standalone' => true,
        ],


        // 2. Organization (Dedicated Real Sub-pages - Head & Admin Only)
        [
            'id'         => 'organization',
            'title'      => 'Organization',
            'icon'       => 'fa-solid fa-sitemap',
            'permission' => 'team.view',
            'head_only'  => true,
            'items'      => [
                [
                    'title'      => 'Teams',
                    'icon'       => 'fa-solid fa-people-group',
                    'route'      => 'admin.teams.index',
                    'pattern'    => 'admin.team*',
                    'permission' => 'team.view',
                ],
                [
                    'title'      => 'Staff Directory',
                    'icon'       => 'fa-solid fa-users',
                    'route'      => 'admin.staff.index',
                    'pattern'    => 'admin.staff.index',
                    'permission' => 'staff.view',
                ],
                [
                    'title'      => 'Staff Attendance',
                    'icon'       => 'fa-solid fa-user-clock',
                    'route'      => 'admin.staff.attendance',
                    'pattern'    => 'admin.staff.attendance',
                    'permission' => 'staff-tracking.view',
                ],
                [
                    'title'      => 'Interns',
                    'icon'       => 'fa-solid fa-graduation-cap',
                    'route'      => 'admin.staff.index',
                    'pattern'    => 'admin.staff.index',
                    'params'     => ['type' => 'intern'],
                    'permission' => 'staff.view',
                ],
                [
                    'title'      => 'Roles & Permissions',
                    'icon'       => 'fa-solid fa-shield-halved',
                    'route'      => 'admin.roles.index',
                    'pattern'    => 'admin.roles.*',
                    'permission' => 'role.view',
                    'super_admin_only' => true,
                ],
            ],
        ],

        // 2.5 HR Letters & Desk (Unified Single Lifecycle Hub - Head & Admin Only)
        [
            'id'            => 'hr_lifecycle',
            'title'         => 'HR Letters & Desk',
            'icon'          => 'fa-solid fa-file-signature',
            'route'         => 'admin.hr-letters.index',
            'pattern'       => 'admin.hr-letters.*',
            'permission'    => 'staff.view',
            'head_only'     => true,
            'is_standalone' => true,
        ],

        // 3. Leads & Enquiries CRM (Collapsible Group with Sub-pages)
        [
            'id'         => 'leads',
            'title'      => 'Leads & Enquiries',
            'icon'       => 'fa-solid fa-users-viewfinder',
            'permission' => 'lead.view',
            'items'      => [
                [
                    'title'      => 'All Leads & Pipeline',
                    'icon'       => 'fa-solid fa-table-columns',
                    'route'      => 'admin.leads.index',
                    'pattern'    => 'admin.leads.*',
                    'permission' => 'lead.view',
                ],
                [
                    'title'      => 'Telecalling & Dialer',
                    'icon'       => 'fa-solid fa-headset',
                    'route'      => 'admin.telecalling.index',
                    'pattern'    => 'admin.telecalling.*',
                    'permission' => 'telecalling.view',
                    'badge'      => 'DIALER',
                ],
            ],
        ],

        // 4. Quotations & Clients (Direct Standalone)
        [
            'id'            => 'clients',
            'title'         => 'Quotations & Clients',
            'icon'          => 'fa-solid fa-building-user',
            'route'         => 'admin.quotations.index',
            'pattern'       => 'admin.quotations.*',
            'permission'    => 'client.view',
            'is_standalone' => true,
        ],

        // 5. Marketing & Ads (Collapsible Group)
        [
            'id'         => 'marketing',
            'title'      => 'Marketing & Ads',
            'icon'       => 'fa-solid fa-bullhorn',
            'permission' => 'marketing.view',
            'items'      => [
                [
                    'title'      => 'Meta Ads Integration',
                    'icon'       => 'fa-brands fa-meta',
                    'route'      => 'admin.meta-integration.index',
                    'pattern'    => 'admin.meta-integration.*',
                    'permission' => 'campaign.create',
                ],
                [
                    'title'      => 'Campaigns',
                    'icon'       => 'fa-solid fa-rectangle-ad',
                    'route'      => 'admin.campaigns.index',
                    'pattern'    => 'admin.campaigns.*',
                    'permission' => 'campaign.view',
                ],
                [
                    'title'      => 'Social Media',
                    'icon'       => 'fa-solid fa-share-nodes',
                    'route'      => 'admin.social-media.index',
                    'pattern'    => 'admin.social-media.*',
                    'permission' => 'social-media.view',
                ],
            ],
        ],

        // 6. Follow-ups (Direct Standalone)
        [
            'id'            => 'followups',
            'title'         => 'Follow-ups',
            'icon'          => 'fa-solid fa-clock-rotate-left',
            'route'         => 'admin.followups.index',
            'pattern'       => 'admin.followups.*',
            'permission'    => 'followup.view',
            'is_standalone' => true,
        ],

        // 7. Intern Training (Direct Standalone)
        [
            'id'            => 'intern_training',
            'title'         => 'Intern Training',
            'icon'          => 'fa-solid fa-chalkboard-user',
            'route'         => 'admin.trainings.index',
            'pattern'       => 'admin.trainings.*',
            'permission'    => 'training.view',
            'is_standalone' => true,
        ],

        // 7.8 Notifications Center (Direct Standalone - Accessible for All Heads, Staff, and Interns)
        [
            'id'            => 'notifications',
            'title'         => 'Notifications',
            'icon'          => 'fa-solid fa-bell',
            'route'         => 'admin.notifications.index',
            'pattern'       => 'admin.notifications.*',
            'permission'    => '',
            'is_standalone' => true,
        ],

        // 8. Reminders (Direct Standalone - Accessible for All Heads, Staff, and Interns)
        [
            'id'            => 'reminders',
            'title'         => 'Reminders',
            'icon'          => 'fa-solid fa-clock-rotate-left',
            'route'         => 'admin.reminders.index',
            'pattern'       => 'admin.reminders.*',
            'permission'    => 'reminder.view',
            'is_standalone' => true,
        ],

        // 9. Team Chat & Internal Messaging (Standalone - Accessible for All Heads, Staff, and Interns)
        [
            'id'            => 'chat',
            'title'         => 'Team Chat',
            'icon'          => 'fa-solid fa-comments',
            'route'         => 'admin.chat.index',
            'pattern'       => 'admin.chat.*',
            'permission'    => '',
            'is_standalone' => true,
        ],

        // 9.5 Daily Report Submission (Direct Standalone - Accessible for All Heads, Staff, and Interns)
        [
            'id'            => 'daily_worklog',
            'title'         => 'Daily Report Submission',
            'icon'          => 'fa-solid fa-business-time',
            'route'         => 'admin.staff.worklog.create',
            'pattern'       => 'admin.staff.worklog.*',
            'permission'    => '',
            'is_standalone' => true,
        ],

        // 9.6 Office Feedback & Suggestions (Confidential Submission / Admin Review)
        [
            'id'            => 'office_feedback',
            'title'         => 'Office Feedback',
            'icon'          => 'fa-solid fa-comment-dots',
            'route'         => 'admin.office-feedback.index',
            'pattern'       => 'admin.office-feedback.*',
            'permission'    => '',
            'is_standalone' => true,
        ],

        // Reports & Analytics (Collapsible Group - Head & Super Admin Only)
        [
            'id'         => 'reports',
            'title'      => 'Reports & Analytics',
            'icon'       => 'fa-solid fa-chart-line',
            'permission' => 'report.view',
            'head_only'  => true,
            'items'      => [
                [
                    'title'      => 'All Reports Hub',
                    'icon'       => 'fa-solid fa-chart-pie',
                    'route'      => 'admin.reports.index',
                    'pattern'    => 'admin.reports.*',
                    'permission' => 'report.hub',
                    'super_admin_only' => true,
                    'badge'      => 'HUB',
                ],
                [
                    'title'      => 'Attendance Report',
                    'icon'       => 'fa-solid fa-calendar-days',
                    'route'      => 'admin.staff.attendance.report',
                    'pattern'    => 'admin.staff.attendance.report',
                    'permission' => 'staff-tracking.view',
                ],
                [
                    'title'      => 'Salary & Payroll Report',
                    'icon'       => 'fa-solid fa-money-check-dollar',
                    'route'      => 'admin.salaries.index',
                    'pattern'    => 'admin.salaries.*',
                    'permission' => 'accounts.view',
                    'head_roles' => ['accounts_head', 'accounts-admin'],
                ],
                [
                    'title'      => 'Asset Maintenance Report',
                    'icon'       => 'fa-solid fa-arrows-rotate',
                    'route'      => 'admin.renewals.report',
                    'pattern'    => 'admin.renewals.report',
                    'permission' => 'renewal.view',
                    'head_roles' => ['accounts_head', 'accounts-admin'],
                ],
                [
                    'title'      => 'Daily Work Reports',
                    'icon'       => 'fa-solid fa-briefcase',
                    'route'      => 'admin.staff.reports',
                    'pattern'    => 'admin.staff.reports',
                    'permission' => 'task.view',
                ],
                [
                    'title'      => 'Marketing Reports',
                    'icon'       => 'fa-solid fa-chart-column',
                    'route'      => 'admin.marketing.reports.index',
                    'pattern'    => 'admin.marketing.reports.*',
                    'permission' => 'campaign.report',
                    'head_roles' => ['digital_marketing_head', 'digital-marketing-admin'],
                ],
                [
                    'title'      => 'Telecalling Reports',
                    'icon'       => 'fa-solid fa-headset',
                    'route'      => 'admin.telecalling.reports.index',
                    'pattern'    => 'admin.telecalling.reports.*',
                    'permission' => 'telecalling.report',
                    'head_roles' => ['telecalling_head', 'telecalling-admin'],
                ],
            ],
        ],

        // 10. Accounts & Finance (Dedicated Real Sub-pages)
        [
            'id'         => 'accounts',
            'title'      => 'Accounts & Finance',
            'icon'       => 'fa-solid fa-wallet',
            'permission' => 'accounts.view',
            'items'      => [
                [
                    'title'      => 'Tax Invoices',
                    'icon'       => 'fa-solid fa-file-invoice',
                    'route'      => 'admin.invoices.index',
                    'pattern'    => 'admin.invoices.*',
                    'permission' => 'invoice.view',
                ],
                [
                    'title'      => 'Client Payments',
                    'icon'       => 'fa-solid fa-money-bill-transfer',
                    'route'      => 'admin.payments.index',
                    'pattern'    => 'admin.payments.*',
                    'permission' => 'payment.view',
                ],
                [
                    'title'      => 'Expenses & Petty Cash',
                    'icon'       => 'fa-solid fa-cash-register',
                    'route'      => 'admin.expenses.index',
                    'pattern'    => 'admin.expenses.*',
                    'permission' => 'expense.view',
                ],
            ],
        ],

        // 8. Projects & Portfolio Hub
        [
            'id'         => 'projects',
            'title'      => 'Projects Hub',
            'icon'       => 'fa-solid fa-diagram-project',
            'permission' => 'project.view',
            'items'      => [
                [
                    'title'      => 'All Projects',
                    'icon'       => 'fa-solid fa-folder-tree',
                    'route'      => 'admin.projects.index',
                    'pattern'    => 'admin.projects.*',
                    'permission' => 'project.view',
                ],
            ],
        ],


        // 9. Tasks & Daily Approvals (Direct Standalone - Team Head & Admin Only)
        [
            'id'            => 'tasks',
            'title'         => 'Task Approvals',
            'icon'          => 'fa-solid fa-list-check',
            'route'         => 'admin.tasks.approvals',
            'pattern'       => 'admin.tasks.*',
            'permission'    => 'task.view',
            'head_only'     => true,
            'is_standalone' => true,
        ],

        // 10. Testing & Bug Tracker (Direct Standalone - Testing Team Only)
        [
            'id'            => 'testing',
            'title'         => 'Bug Tracker / QA',
            'icon'          => 'fa-solid fa-bug',
            'route'         => 'admin.bugs.index',
            'pattern'       => 'admin.bugs.*',
            'permission'    => 'testing.view',
            'is_standalone' => true,
        ],

        // 11. Support Tickets (Direct Standalone - Support Team Only)
        [
            'id'            => 'support',
            'title'         => 'Support Tickets',
            'icon'          => 'fa-solid fa-ticket-simple',
            'route'         => 'admin.tickets.index',
            'pattern'       => 'admin.tickets.*',
            'permission'    => 'support.view',
            'is_standalone' => true,
        ],

        // 12. Asset Renewals (Direct Standalone - Accounts & Support Head Only)
        [
            'id'            => 'renewals',
            'title'         => 'Asset Renewals',
            'icon'          => 'fa-solid fa-arrows-rotate',
            'route'         => 'admin.renewals.index',
            'pattern'       => 'admin.renewals.*',
            'permission'    => 'renewal.view',
            'head_roles'    => ['accounts_head', 'accounts-admin', 'support_head', 'support-admin'],
            'is_standalone' => true,
        ],

        // 13. Channel Partners (Direct Standalone - Super Admin Only)
        [
            'id'            => 'partners',
            'title'         => 'Channel Partners',
            'icon'          => 'fa-solid fa-handshake',
            'route'         => 'admin.partners.index',
            'pattern'       => 'admin.partners.*',
            'permission'    => 'partner.view',
            'super_admin_only' => true,
            'is_standalone' => true,
        ],

        // 14. Staff Tracking & Attendance (Dedicated Real Sub-pages - Head & Admin Only)
        [
            'id'         => 'staff_tracking',
            'title'      => 'Staff Tracking',
            'icon'       => 'fa-solid fa-user-clock',
            'permission' => 'staff-tracking.view',
            'head_only'  => true,
            'items'      => [
                [
                    'title'      => 'Attendance Matrix',
                    'icon'       => 'fa-solid fa-calendar-check',
                    'route'      => 'admin.staff.attendance',
                    'pattern'    => 'admin.staff.attendance',
                    'permission' => 'staff-tracking.view',
                ],
            ],
        ],

        // 15. Audit & Security (Direct Standalone - Super Admin Only)
        [
            'id'            => 'audit',
            'title'         => 'Audit Trails',
            'icon'          => 'fa-solid fa-shield-virus',
            'route'         => 'admin.audit-trails.index',
            'pattern'       => 'admin.audit-trails.*',
            'permission'    => 'audit.view',
            'super_admin_only' => true,
            'is_standalone' => true,
        ],

        // 16. System Settings (Dedicated Real Sub-pages - Super Admin Only)
        [
            'id'         => 'settings',
            'title'      => 'System Settings',
            'icon'       => 'fa-solid fa-gears',
            'permission' => 'settings.view',
            'super_admin_only' => true,
            'items'      => [
                [
                    'title'      => 'App Config & Cache',
                    'icon'       => 'fa-solid fa-sliders',
                    'route'      => 'admin.app-config.index',
                    'pattern'    => 'admin.app-config.*',
                    'permission' => 'settings.edit',
                ],
                [
                    'title'      => 'Entities & Businesses',
                    'icon'       => 'fa-solid fa-briefcase',
                    'route'      => 'admin.businesses.index',
                    'pattern'    => 'admin.businesses.*',
                    'permission' => 'settings.view',
                ],
            ],
        ],
    ],
];
