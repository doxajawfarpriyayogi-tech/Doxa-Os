<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['module' => 'Dashboard', 'slug' => 'dashboard.view', 'name' => 'View 360° Dashboard', 'description' => 'Access executive and operational overview metrics.'],

            // Organization: Teams, Staff, Roles
            ['module' => 'Organization', 'slug' => 'team.view', 'name' => 'View Teams', 'description' => 'View organization teams list.'],
            ['module' => 'Organization', 'slug' => 'team.create', 'name' => 'Create Team', 'description' => 'Create new operating department teams.'],
            ['module' => 'Organization', 'slug' => 'team.edit', 'name' => 'Edit Team', 'description' => 'Edit team properties and details.'],
            ['module' => 'Organization', 'slug' => 'team.delete', 'name' => 'Delete Team', 'description' => 'Remove teams from organization.'],
            ['module' => 'Organization', 'slug' => 'team.assign-head', 'name' => 'Assign Team Heads', 'description' => 'Appoint team leadership heads.'],

            ['module' => 'Organization', 'slug' => 'staff.view', 'name' => 'View Staff Directory', 'description' => 'View employee accounts and profiles.'],
            ['module' => 'Organization', 'slug' => 'staff.create', 'name' => 'Create Staff Member', 'description' => 'Add new employee or intern accounts.'],
            ['module' => 'Organization', 'slug' => 'staff.edit', 'name' => 'Edit Staff Member', 'description' => 'Modify staff profiles and department allocations.'],
            ['module' => 'Organization', 'slug' => 'staff.delete', 'name' => 'Delete Staff Member', 'description' => 'Deactivate or delete staff profiles.'],
            ['module' => 'Organization', 'slug' => 'staff.assign', 'name' => 'Assign Staff to Roles', 'description' => 'Allocate team members to system roles.'],

            ['module' => 'Organization', 'slug' => 'role.view', 'name' => 'View Roles', 'description' => 'Inspect configured security roles.'],
            ['module' => 'Organization', 'slug' => 'role.create', 'name' => 'Create Roles', 'description' => 'Create custom roles.'],
            ['module' => 'Organization', 'slug' => 'role.edit', 'name' => 'Edit Roles', 'description' => 'Update role titles and scopes.'],
            ['module' => 'Organization', 'slug' => 'role.delete', 'name' => 'Delete Roles', 'description' => 'Soft delete non-system roles.'],
            ['module' => 'Organization', 'slug' => 'role.assign-permission', 'name' => 'Assign Permissions to Role', 'description' => 'Synchronize capabilities to roles.'],

            // Leads Engine & CRM
            ['module' => 'Leads', 'slug' => 'lead.view', 'name' => 'View Leads', 'description' => 'Browse CRM leads and enquiry pipelines.'],
            ['module' => 'Leads', 'slug' => 'lead.create', 'name' => 'Create Lead', 'description' => 'Log new enquiries and customer records.'],
            ['module' => 'Leads', 'slug' => 'lead.edit', 'name' => 'Edit Lead', 'description' => 'Update lead stages and contact data.'],
            ['module' => 'Leads', 'slug' => 'lead.delete', 'name' => 'Delete Lead', 'description' => 'Archive or remove prospect records.'],
            ['module' => 'Leads', 'slug' => 'lead.assign', 'name' => 'Assign Leads', 'description' => 'Reassign leads among telecallers.'],

            // Clients
            ['module' => 'Clients', 'slug' => 'client.view', 'name' => 'View Clients', 'description' => 'View client accounts and historical engagements.'],
            ['module' => 'Clients', 'slug' => 'client.create', 'name' => 'Create Client', 'description' => 'Onboard new company clients.'],
            ['module' => 'Clients', 'slug' => 'client.edit', 'name' => 'Edit Client', 'description' => 'Update client profiles and billing data.'],
            ['module' => 'Clients', 'slug' => 'client.delete', 'name' => 'Delete Client', 'description' => 'Remove or archive client records.'],

            // Marketing
            ['module' => 'Marketing', 'slug' => 'marketing.view', 'name' => 'View Marketing', 'description' => 'Access marketing dashboard and ad metrics.'],
            ['module' => 'Marketing', 'slug' => 'campaign.view', 'name' => 'View Campaigns', 'description' => 'Browse digital advertising campaigns.'],
            ['module' => 'Marketing', 'slug' => 'campaign.create', 'name' => 'Create Campaign', 'description' => 'Launch ad campaigns.'],
            ['module' => 'Marketing', 'slug' => 'campaign.edit', 'name' => 'Edit Campaign', 'description' => 'Update ad budget and targeting.'],
            ['module' => 'Marketing', 'slug' => 'campaign.delete', 'name' => 'Delete Campaign', 'description' => 'Permanently delete ad campaigns.'],
            ['module' => 'Marketing', 'slug' => 'campaign.report', 'name' => 'Marketing Analytics', 'description' => 'Review campaign conversions and ROI.'],
            ['module' => 'Marketing', 'slug' => 'social-media.view', 'name' => 'View Social Media', 'description' => 'Monitor social media lead funnels.'],
            ['module' => 'Marketing', 'slug' => 'social-media.create', 'name' => 'Create Social Post', 'description' => 'Schedule social campaigns.'],
            ['module' => 'Marketing', 'slug' => 'social-media.edit', 'name' => 'Edit Social Post', 'description' => 'Modify social media schedules.'],
            ['module' => 'Marketing', 'slug' => 'social-media.delete', 'name' => 'Delete Social Post', 'description' => 'Delete social media posts.'],

            // Telecalling
            ['module' => 'Telecalling', 'slug' => 'telecalling.view', 'name' => 'Access Web Dialer', 'description' => 'Engage callers on the dialer system.'],
            ['module' => 'Telecalling', 'slug' => 'followup.view', 'name' => 'View Follow-ups', 'description' => 'Inspect scheduled prospect follow-ups.'],
            ['module' => 'Telecalling', 'slug' => 'followup.create', 'name' => 'Schedule Follow-up', 'description' => 'Set future reminder calls.'],
            ['module' => 'Telecalling', 'slug' => 'followup.edit', 'name' => 'Update Follow-up', 'description' => 'Reschedule or close follow-ups.'],
            ['module' => 'Telecalling', 'slug' => 'call.view', 'name' => 'View Call Logs', 'description' => 'Review recording notes and call audits.'],
            ['module' => 'Telecalling', 'slug' => 'call.create', 'name' => 'Log Call', 'description' => 'Record outbound/inbound call outcomes.'],
            ['module' => 'Telecalling', 'slug' => 'call.update', 'name' => 'Update Call Notes', 'description' => 'Update call dispositions.'],

            // Accounts & Billing
            ['module' => 'Accounts', 'slug' => 'accounts.view', 'name' => 'View Finance Overview', 'description' => 'Access financial summaries.'],
            ['module' => 'Accounts', 'slug' => 'invoice.view', 'name' => 'View Invoices', 'description' => 'Inspect GST tax invoices.'],
            ['module' => 'Accounts', 'slug' => 'invoice.create', 'name' => 'Create Invoice', 'description' => 'Generate quotations and GST tax invoices.'],
            ['module' => 'Accounts', 'slug' => 'invoice.edit', 'name' => 'Edit Invoice', 'description' => 'Modify invoice items, discounts, or terms.'],
            ['module' => 'Accounts', 'slug' => 'invoice.send', 'name' => 'Dispatch Invoices', 'description' => 'Send invoice PDFs via WhatsApp/Email.'],
            ['module' => 'Accounts', 'slug' => 'payment.view', 'name' => 'View Payments', 'description' => 'Inspect receipts and transaction logs.'],
            ['module' => 'Accounts', 'slug' => 'payment.create', 'name' => 'Record Payment', 'description' => 'Record incoming client payments.'],
            ['module' => 'Accounts', 'slug' => 'payment.verify', 'name' => 'Verify Payment', 'description' => 'Audit bank transfers and advance deposits.'],
            ['module' => 'Accounts', 'slug' => 'expense.view', 'name' => 'View Expenses', 'description' => 'Review petty cash and operating expenses.'],
            ['module' => 'Accounts', 'slug' => 'expense.create', 'name' => 'Record Expense', 'description' => 'Submit company expenditures.'],
            ['module' => 'Accounts', 'slug' => 'expense.edit', 'name' => 'Edit Expense', 'description' => 'Modify expense categories and vouchers.'],
            ['module' => 'Accounts', 'slug' => 'income.view', 'name' => 'View Income Statements', 'description' => 'Review profit and gross margins.'],

            // Projects & Tasks
            ['module' => 'Projects', 'slug' => 'project.view', 'name' => 'View Projects', 'description' => 'View client delivery sprints and milestones.'],
            ['module' => 'Projects', 'slug' => 'project.create', 'name' => 'Create Project', 'description' => 'Kick off new engineering projects.'],
            ['module' => 'Projects', 'slug' => 'project.edit', 'name' => 'Edit Project', 'description' => 'Update project scopes and credentials.'],
            ['module' => 'Projects', 'slug' => 'project.assign', 'name' => 'Assign Projects', 'description' => 'Assign leads and developers to projects.'],
            ['module' => 'Projects', 'slug' => 'project.progress', 'name' => 'Update Project Progress', 'description' => 'Progress milestones through sprint gates.'],
            ['module' => 'Projects', 'slug' => 'project.payment', 'name' => 'Link Milestone Payments', 'description' => 'Track milestone billing.'],
            ['module' => 'Projects', 'slug' => 'task.view', 'name' => 'View Tasks', 'description' => 'Browse developer task backlogs.'],
            ['module' => 'Projects', 'slug' => 'task.create', 'name' => 'Create Task', 'description' => 'Assign deliverables to engineering staff.'],
            ['module' => 'Projects', 'slug' => 'task.edit', 'name' => 'Edit Task', 'description' => 'Re-estimate or modify task deliverables.'],
            ['module' => 'Projects', 'slug' => 'task.assign', 'name' => 'Assign Task', 'description' => 'Allocate sprint tasks to staff.'],
            ['module' => 'Projects', 'slug' => 'feature-sheet.view', 'name' => 'View Feature Sheets', 'description' => 'Inspect software specification documents.'],
            ['module' => 'Projects', 'slug' => 'feature-sheet.create', 'name' => 'Create Feature Sheet', 'description' => 'Draft functional software specs.'],
            ['module' => 'Projects', 'slug' => 'feature-sheet.edit', 'name' => 'Edit Feature Sheet', 'description' => 'Revise scope of work specs.'],

            // Testing / QA
            ['module' => 'Testing', 'slug' => 'testing.view', 'name' => 'View QA Testing Hub', 'description' => 'Access QA defect tracking dashboard.'],
            ['module' => 'Testing', 'slug' => 'testing.create', 'name' => 'Create Test Run', 'description' => 'Schedule QA test scenarios.'],
            ['module' => 'Testing', 'slug' => 'testing.update', 'name' => 'Update Test Outcomes', 'description' => 'Mark regression suites passed or failed.'],
            ['module' => 'Testing', 'slug' => 'bug.view', 'name' => 'View Bugs', 'description' => 'Browse defect tracker and issue logs.'],
            ['module' => 'Testing', 'slug' => 'bug.create', 'name' => 'Log Bug', 'description' => 'Submit software bugs with repro steps.'],
            ['module' => 'Testing', 'slug' => 'bug.assign', 'name' => 'Assign Bug', 'description' => 'Assign defects to developer queues.'],
            ['module' => 'Testing', 'slug' => 'bug.update', 'name' => 'Update Bug Status', 'description' => 'Resolve, close, or re-open defects.'],

            // Product Sales
            ['module' => 'Product Sales', 'slug' => 'product-sales.view', 'name' => 'View Product Sales', 'description' => 'Inspect product packages and catalogs.'],
            ['module' => 'Product Sales', 'slug' => 'product.view', 'name' => 'View Products', 'description' => 'Browse ready software products.'],
            ['module' => 'Product Sales', 'slug' => 'product.create', 'name' => 'Create Product', 'description' => 'Add new product masters.'],
            ['module' => 'Product Sales', 'slug' => 'product.edit', 'name' => 'Edit Product', 'description' => 'Modify pricing and software packages.'],
            ['module' => 'Product Sales', 'slug' => 'package.view', 'name' => 'View Packages', 'description' => 'Inspect bundled software suites.'],
            ['module' => 'Product Sales', 'slug' => 'package.create', 'name' => 'Create Package', 'description' => 'Bundle software solutions.'],
            ['module' => 'Product Sales', 'slug' => 'package.edit', 'name' => 'Edit Package', 'description' => 'Modify package inclusions.'],
            ['module' => 'Product Sales', 'slug' => 'sales.view', 'name' => 'View Sales Orders', 'description' => 'Review signed contracts and order entries.'],
            ['module' => 'Product Sales', 'slug' => 'sales.create', 'name' => 'Create Sales Order', 'description' => 'Book client product orders.'],
            ['module' => 'Product Sales', 'slug' => 'sales.edit', 'name' => 'Edit Sales Order', 'description' => 'Modify booked order terms.'],

            // Support & SLA
            ['module' => 'Support', 'slug' => 'support.view', 'name' => 'View Support Tickets', 'description' => 'Access 2-tier client helpdesk.'],
            ['module' => 'Support', 'slug' => 'support.create', 'name' => 'Create Ticket', 'description' => 'File support complaints on behalf of clients.'],
            ['module' => 'Support', 'slug' => 'support.assign', 'name' => 'Assign Ticket', 'description' => 'Route ticket to support engineers.'],
            ['module' => 'Support', 'slug' => 'support.update', 'name' => 'Resolve Ticket', 'description' => 'Reply and mark ticket resolved.'],

            // Renewals
            ['module' => 'Renewals', 'slug' => 'renewal.view', 'name' => 'View Renewals', 'description' => 'Track domain, server, SSL, and AMC expirations.'],
            ['module' => 'Renewals', 'slug' => 'renewal.create', 'name' => 'Create Asset Renewal', 'description' => 'Register new assets with renewal dates.'],
            ['module' => 'Renewals', 'slug' => 'renewal.edit', 'name' => 'Update Renewal', 'description' => 'Log renewed cycle invoices.'],

            // Communication
            ['module' => 'Communication', 'slug' => 'communication.view', 'name' => 'View Internal Messages', 'description' => 'Read team channels and internal requests.'],
            ['module' => 'Communication', 'slug' => 'communication.create', 'name' => 'Send Messages', 'description' => 'Post team requests and transfer notices.'],

            // Reports & Analytics
            ['module' => 'Reports', 'slug' => 'report.view', 'name' => 'View Reports', 'description' => 'Access executive and operational analytics.'],
            ['module' => 'Reports', 'slug' => 'report.export', 'name' => 'Export Reports', 'description' => 'Export CSV / PDF financial and work reports.'],
            ['module' => 'Reports', 'slug' => 'report.hub', 'name' => 'View Global Reports Hub', 'description' => 'Access master executive analytics hub.'],
            ['module' => 'Telecalling', 'slug' => 'telecalling.report', 'name' => 'View Telecalling Reports', 'description' => 'Access telecaller conversion and dialer performance reports.'],

            // Staff Tracking & Attendance
            ['module' => 'Staff Tracking', 'slug' => 'staff-tracking.view', 'name' => 'View Staff Attendance', 'description' => 'Inspect real-time clock-in and daily worklogs.'],
            ['module' => 'Staff Tracking', 'slug' => 'staff-tracking.manage', 'name' => 'Manage Attendance', 'description' => 'Approve daily work reports and adjust clock records.'],

            // Reminders & Notifications
            ['module' => 'Notifications', 'slug' => 'reminder.view', 'name' => 'View Reminders', 'description' => 'Check active reminders and calendar alerts.'],
            ['module' => 'Notifications', 'slug' => 'reminder.create', 'name' => 'Create Reminder', 'description' => 'Set custom alert timers.'],
            ['module' => 'Notifications', 'slug' => 'notification.view', 'name' => 'View Notifications', 'description' => 'Receive in-app alerts and notifications.'],

            // Audit & Security
            ['module' => 'Audit & Security', 'slug' => 'audit.view', 'name' => 'View Audit Logs', 'description' => 'Inspect immutable Zero-Trust audit trails.'],

            // Channel Partners
            ['module' => 'Partners', 'slug' => 'partner.view', 'name' => 'View Channel Partners', 'description' => 'View channel partners and affiliate commission ledgers.'],
            ['module' => 'Partners', 'slug' => 'partner.manage', 'name' => 'Manage Channel Partners', 'description' => 'Onboard channel partners, update commission rates, and disburse payouts.'],

            // Settings
            ['module' => 'Settings', 'slug' => 'settings.view', 'name' => 'View Settings', 'description' => 'Inspect system configuration.'],
            ['module' => 'Settings', 'slug' => 'settings.edit', 'name' => 'Edit Settings', 'description' => 'Update system preferences, SMTP and API credentials.'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'module'      => $p['module'],
                    'name'        => $p['name'],
                    'description' => $p['description'],
                ]
            );
        }
    }
}
