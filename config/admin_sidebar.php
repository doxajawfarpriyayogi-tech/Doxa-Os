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


        // 2. Organization (Dedicated Real Sub-pages)
        [
            'id'         => 'organization',
            'title'      => 'Organization',
            'icon'       => 'fa-solid fa-sitemap',
            'permission' => 'team.view',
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
                ],
            ],
        ],

        // 2.5 HR Letters & Desk (Unified Single Lifecycle Hub)
        [
            'id'            => 'hr_lifecycle',
            'title'         => 'HR Letters & Desk',
            'icon'          => 'fa-solid fa-file-signature',
            'route'         => 'admin.hr-letters.index',
            'pattern'       => 'admin.hr-letters.*',
            'permission'    => 'staff.view',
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
                    'permission' => 'marketing.view',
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

        // 8. Reminders (Direct Standalone - Accessible for All Heads, Staff, and Interns)
        [
            'id'            => 'reminders',
            'title'         => 'Reminders',
            'icon'          => 'fa-solid fa-bell',
            'route'         => 'admin.reminders.index',
            'pattern'       => 'admin.reminders.*',
            'permission'    => 'reminder.view',
            'is_standalone' => true,
        ],

        // Reports & Analytics (Collapsible Group)
        [
            'id'         => 'reports',
            'title'      => 'Reports & Analytics',
            'icon'       => 'fa-solid fa-chart-line',
            'permission' => 'report.view',
            'items'      => [
                [
                    'title'      => 'All Reports Hub',
                    'icon'       => 'fa-solid fa-chart-pie',
                    'route'      => 'admin.reports.index',
                    'pattern'    => 'admin.reports.*',
                    'permission' => 'report.view',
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
                ],
                [
                    'title'      => 'Asset Maintenance Report',
                    'icon'       => 'fa-solid fa-arrows-rotate',
                    'route'      => 'admin.renewals.report',
                    'pattern'    => 'admin.renewals.report',
                    'permission' => 'renewal.view',
                ],
                [
                    'title'      => 'Daily Work Reports',
                    'icon'       => 'fa-solid fa-briefcase',
                    'route'      => 'admin.staff.reports',
                    'pattern'    => 'admin.staff.reports',
                    'permission' => 'report.view',
                ],
                [
                    'title'      => 'Marketing Reports',
                    'icon'       => 'fa-solid fa-chart-column',
                    'route'      => 'admin.marketing.reports.index',
                    'pattern'    => 'admin.marketing.reports.*',
                    'permission' => 'report.view',
                ],
                [
                    'title'      => 'Telecalling Reports',
                    'icon'       => 'fa-solid fa-headset',
                    'route'      => 'admin.telecalling.reports.index',
                    'pattern'    => 'admin.telecalling.reports.*',
                    'permission' => 'report.view',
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

        // 8. Projects & Portfolio Hub (Grouped with Product-Based & Service-Based)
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
                [
                    'title'      => 'In-House Products',
                    'icon'       => 'fa-solid fa-rocket',
                    'route'      => 'admin.projects.index',
                    'pattern'    => 'admin.projects.*',
                    'params'     => ['type' => 'product'],
                    'permission' => 'project.view',
                    'badge'      => '10',
                ],
                [
                    'title'      => 'Client Projects',
                    'icon'       => 'fa-solid fa-briefcase',
                    'route'      => 'admin.projects.index',
                    'pattern'    => 'admin.projects.*',
                    'params'     => ['type' => 'service'],
                    'permission' => 'project.view',
                    'badge'      => '13',
                ],
            ],
        ],

        // 9. Tasks & Daily Approvals (Direct Standalone)
        [
            'id'            => 'tasks',
            'title'         => 'Task Approvals',
            'icon'          => 'fa-solid fa-list-check',
            'route'         => 'admin.tasks.approvals',
            'pattern'       => 'admin.tasks.*',
            'permission'    => 'task.view',
            'is_standalone' => true,
        ],

        // 10. Testing & Bug Tracker (Direct Standalone - Testing Team Head Only)
        [
            'id'            => 'testing',
            'title'         => 'Bug Tracker / QA',
            'icon'          => 'fa-solid fa-bug',
            'route'         => 'admin.bugs.index',
            'pattern'       => 'admin.bugs.*',
            'permission'    => 'testing.view',
            'is_standalone' => true,
        ],

        // 11. Support Tickets (Direct Standalone)
        [
            'id'            => 'support',
            'title'         => 'Support Tickets',
            'icon'          => 'fa-solid fa-ticket-simple',
            'route'         => 'admin.tickets.index',
            'pattern'       => 'admin.tickets.*',
            'permission'    => 'support.view',
            'is_standalone' => true,
        ],

        // 12. Asset Renewals (Direct Standalone)
        [
            'id'            => 'renewals',
            'title'         => 'Asset Renewals',
            'icon'          => 'fa-solid fa-arrows-rotate',
            'route'         => 'admin.renewals.index',
            'pattern'       => 'admin.renewals.*',
            'permission'    => 'renewal.view',
            'is_standalone' => true,
        ],

        // 13. Channel Partners (Direct Standalone)
        [
            'id'            => 'partners',
            'title'         => 'Channel Partners',
            'icon'          => 'fa-solid fa-handshake',
            'route'         => 'admin.partners.index',
            'pattern'       => 'admin.partners.*',
            'permission'    => 'client.view',
            'is_standalone' => true,
        ],

        // 14. Staff Tracking & Attendance (Dedicated Real Sub-pages)
        [
            'id'         => 'staff_tracking',
            'title'      => 'Staff Tracking',
            'icon'       => 'fa-solid fa-user-clock',
            'permission' => 'staff-tracking.view',
            'items'      => [
                [
                    'title'      => 'Attendance Matrix',
                    'icon'       => 'fa-solid fa-calendar-check',
                    'route'      => 'admin.staff.attendance',
                    'pattern'    => 'admin.staff.attendance',
                    'permission' => 'staff-tracking.view',
                ],
                [
                    'title'      => 'Daily Report Submission',
                    'icon'       => 'fa-solid fa-business-time',
                    'route'      => 'admin.staff.worklog.create',
                    'pattern'    => 'admin.staff.worklog.*',
                ],
            ],
        ],

        // 15. Audit & Security (Direct Standalone)
        [
            'id'            => 'audit',
            'title'         => 'Audit Trails',
            'icon'          => 'fa-solid fa-shield-virus',
            'route'         => 'admin.audit-trails.index',
            'pattern'       => 'admin.audit-trails.*',
            'permission'    => 'audit.view',
            'is_standalone' => true,
        ],

        // 16. System Settings (Dedicated Real Sub-pages)
        [
            'id'         => 'settings',
            'title'      => 'System Settings',
            'icon'       => 'fa-solid fa-gears',
            'permission' => 'settings.view',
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
