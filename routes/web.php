<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\BusinessController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\TelecallingController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\BugController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\TaskApprovalController;
use App\Http\Controllers\Admin\StaffWorkLogController;
use App\Http\Controllers\Admin\StaffSalaryController;
use App\Http\Controllers\Admin\ReportHubController;
use App\Http\Controllers\Admin\StaffAttendanceController;
use App\Http\Controllers\Admin\StaffReportController;
use App\Http\Controllers\Admin\MaintenanceAssetController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\AuditTrailController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\MetaIntegrationController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\TelecallingReportController;
use App\Http\Controllers\Admin\HrLettersController;
use App\Http\Controllers\Admin\NotificationPopupController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\OfficeFeedbackController;
use App\Http\Controllers\Webhooks\MetaLeadWebhookController;
use App\Http\Controllers\Webhooks\WhatsAppWebhookController;
use Illuminate\Support\Facades\Route;

// Guest Authentication Routes (SMS OTP Direct Sign-In & Password Fallback with Rate Limiting)
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:60,1')->name('login.post');
Route::post('/login/send-otp', [AuthController::class, 'sendOtp'])->middleware('throttle:30,1')->name('login.send-otp');
Route::post('/login/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:30,1')->name('login.verify-otp');

// Forgot Password — 3-Step Dedicated OTP Flow
use App\Http\Controllers\Admin\ForgotPasswordController;
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])->middleware('throttle:30,1')->name('password.send-otp');
Route::get('/forgot-password/verify-otp', [ForgotPasswordController::class, 'showOtpForm'])->name('password.otp.form');
Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->middleware('throttle:30,1')->name('password.otp.verify');
Route::get('/forgot-password/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/forgot-password/reset-password', [ForgotPasswordController::class, 'resetPassword'])->middleware('throttle:30,1')->name('password.reset');

// Shortcuts
Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'));
Route::get('/home', fn() => redirect()->route('admin.dashboard'));

use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\FollowUpController;
use App\Http\Controllers\Admin\MarketingReportController;
use App\Http\Controllers\Admin\ReminderController;
use App\Http\Controllers\Admin\InternTrainingController;

// Webhook Endpoints
Route::prefix('webhooks')->group(function () {
    Route::get('meta', [MetaLeadWebhookController::class, 'verify']);
    Route::post('meta', [MetaLeadWebhookController::class, 'handle']);
    Route::get('whatsapp', [WhatsAppWebhookController::class, 'verify']);
    Route::post('whatsapp', [WhatsAppWebhookController::class, 'handle']);
});

// Authenticated Admin Portal Routes
Route::middleware(['auth', 'business.scope', 'audit.trail', 'staff.heartbeat'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/switch-business', [AuthController::class, 'switchBusiness'])->name('switch-business');

    // Self Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Real-Time Notifications Center & Alerts
    Route::get('/notifications', [NotificationPopupController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-popup', [NotificationPopupController::class, 'getUnreadPopup'])->name('notifications.unreadPopup');
    Route::post('/notifications/{notification}/mark-read', [NotificationPopupController::class, 'markRead'])->name('notifications.markRead');
    Route::post('/notifications/{notification}/toggle-read', [NotificationPopupController::class, 'toggleRead'])->name('notifications.toggleRead');
    Route::post('/notifications/mark-all-read', [NotificationPopupController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/{notification}', [NotificationPopupController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/clear-all', [NotificationPopupController::class, 'clearAll'])->name('notifications.clearAll');

    // Global Omni Live Instant Search API
    Route::get('/global-search', [GlobalSearchController::class, 'search'])->name('global.search');

    // 1. Dashboard (Owner 360° & Department Operational View)
    Route::middleware('permission:dashboard.view')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    // 2. Leads Engine & CRM
    Route::middleware('permission:lead.view')->group(function () {
        Route::resource('leads', LeadController::class);
        Route::patch('leads/{lead}/stage', [LeadController::class, 'updateStage'])->name('leads.stage');
        Route::post('leads/{lead}/reassign', [LeadController::class, 'reassign'])->name('leads.reassign');
    });

    // 3. Telecalling & Web Dialer
    Route::middleware('permission:telecalling.view')->group(function () {
        Route::get('/telecalling', [TelecallingController::class, 'index'])->name('telecalling.index');
        Route::post('/telecalling/call', [TelecallingController::class, 'storeCall'])->name('telecalling.storeCall');
    });

    // 3.5 Meta Ads Auto-Import Control Center
    Route::middleware('permission:marketing.edit,campaign.create,meta-leads.import')->group(function () {
        Route::get('/meta-integration', [MetaIntegrationController::class, 'index'])->name('meta-integration.index');
        Route::post('/meta-integration/credentials', [MetaIntegrationController::class, 'updateCredentials'])->name('meta-integration.credentials');
        Route::post('/meta-integration/test', [MetaIntegrationController::class, 'testSimulation'])->name('meta-integration.test');
        Route::post('/meta-integration/import', [MetaIntegrationController::class, 'importLeads'])->name('meta-integration.import');
        Route::get('/meta-integration/sample-csv', [MetaIntegrationController::class, 'downloadSampleCsv'])->name('meta-integration.sample-csv');
        Route::post('/meta-integration/sync-api', [MetaIntegrationController::class, 'syncFromMetaApi'])->name('meta-integration.sync-api');
    });

    // 3.6 Campaign Management & Performance Analytics
    Route::middleware('permission:campaign.view')->group(function () {
        Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
        Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
        Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
        Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
        Route::get('/campaigns/{campaign}/performance', [CampaignController::class, 'performance'])->name('campaigns.performance');
    });

    // 3.7 Social Media Management & Scheduler
    Route::middleware('permission:social-media.view')->group(function () {
        Route::get('/social-media', [SocialMediaController::class, 'index'])->name('social-media.index');
        Route::post('/social-media', [SocialMediaController::class, 'store'])->name('social-media.store');
        Route::put('/social-media/{post}', [SocialMediaController::class, 'update'])->name('social-media.update');
        Route::delete('/social-media/{post}', [SocialMediaController::class, 'destroy'])->name('social-media.destroy');
    });

    // 3.8 Follow-ups Center
    Route::middleware('permission:followup.view')->group(function () {
        Route::get('/followups', [FollowUpController::class, 'index'])->name('followups.index');
        Route::post('/followups', [FollowUpController::class, 'store'])->name('followups.store');
        Route::put('/followups/{followup}', [FollowUpController::class, 'update'])->name('followups.update');
        Route::delete('/followups/{followup}', [FollowUpController::class, 'destroy'])->name('followups.destroy');
    });

    // 3.9 Intern Training & Upskilling
    Route::middleware('permission:training.view')->group(function () {
        Route::get('/trainings', [InternTrainingController::class, 'index'])->name('trainings.index');
        Route::post('/trainings', [InternTrainingController::class, 'store'])->name('trainings.store');
        Route::put('/trainings/{training}', [InternTrainingController::class, 'update'])->name('trainings.update');
        Route::delete('/trainings/{training}', [InternTrainingController::class, 'destroy'])->name('trainings.destroy');
    });

    // 3.10 Reminders Engine
    Route::middleware('permission:reminder.view')->group(function () {
        Route::get('/reminders/check-due', [ReminderController::class, 'checkDue'])->name('reminders.check-due');
        Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
        Route::post('/reminders', [ReminderController::class, 'store'])->name('reminders.store');
        Route::put('/reminders/{reminder}', [ReminderController::class, 'update'])->name('reminders.update');
        Route::post('/reminders/{reminder}/snooze', [ReminderController::class, 'snooze'])->name('reminders.snooze');
        Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');
    });

    // 3.11 Marketing Reports & Analytics
    Route::middleware('permission:campaign.report')->group(function () {
        Route::get('/marketing/reports', [MarketingReportController::class, 'index'])->name('marketing.reports.index');
        Route::get('/marketing/reports/export', [MarketingReportController::class, 'export'])->name('marketing.reports.export');
    });

    // 3.12 Telecalling Reports & Performance Analytics
    Route::middleware('permission:telecalling.report')->group(function () {
        Route::get('/telecalling/reports', [TelecallingReportController::class, 'index'])->name('telecalling.reports.index');
        Route::get('/telecalling/reports/export', [TelecallingReportController::class, 'export'])->name('telecalling.reports.export');
    });

    // 4. Quotations & Software Proposals
    Route::middleware('permission:client.view')->group(function () {
        Route::get('quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf');
        Route::resource('quotations', QuotationController::class);
        Route::post('quotations/{quotation}/convert-invoice', [QuotationController::class, 'convertToInvoice'])->name('quotations.convert');
    });

    // 5. Tax Invoices & Partial Payments
    Route::middleware('permission:invoice.view')->group(function () {
        Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
        Route::resource('invoices', InvoiceController::class);
        Route::post('invoices/{invoice}/dispatch', [InvoiceController::class, 'dispatchChannel'])->name('invoices.dispatch');
    });

    Route::middleware('permission:payment.view')->group(function () {
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'showReceipt'])->name('payments.receipt');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });

    // 6. Petty Cash Expenses
    Route::middleware('permission:expense.view')->group(function () {
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::post('/expenses/categories', [ExpenseController::class, 'storeCategory'])->name('expenses.categories.store');
    });

    // 6.1 Staff Salary Maintenance & Payroll
    Route::middleware('permission:accounts.view')->group(function () {
        Route::get('/salaries', [StaffSalaryController::class, 'index'])->name('salaries.index');
        Route::post('/salaries/generate', [StaffSalaryController::class, 'generate'])->name('salaries.generate');
        Route::put('/salaries/{salary}', [StaffSalaryController::class, 'update'])->name('salaries.update');
        Route::post('/salaries/{salary}/pay', [StaffSalaryController::class, 'pay'])->name('salaries.pay');
        Route::post('/salaries/bulk-pay', [StaffSalaryController::class, 'bulkPay'])->name('salaries.bulk-pay');
        Route::get('/salaries/{salary}/payslip', [StaffSalaryController::class, 'payslip'])->name('salaries.payslip');
        Route::delete('/salaries/{salary}', [StaffSalaryController::class, 'destroy'])->name('salaries.destroy');
    });

    // 7. Projects & Tasks Kanban
    Route::middleware('permission:project.view')->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::post('projects/{project}/tasks', [ProjectController::class, 'storeTask'])->name('projects.tasks.store');
        Route::post('projects/{project}/milestones', [ProjectController::class, 'storeMilestone'])->name('projects.milestones.store');
        Route::patch('projects/{project}/milestones/{milestone}', [ProjectController::class, 'updateMilestoneStatus'])->name('projects.milestones.update');
        Route::delete('projects/{project}/milestones/{milestone}', [ProjectController::class, 'destroyMilestone'])->name('projects.milestones.destroy');
        Route::post('projects/{project}/credentials', [ProjectController::class, 'storeCredential'])->name('projects.credentials.store');
        Route::delete('projects/{project}/credentials/{credential}', [ProjectController::class, 'deleteCredential'])->name('projects.credentials.destroy');
    });

    // 8. Bug & Issue Tracker (QA Defect Management - Testing Team Head Only)
    Route::middleware('permission:testing.view')->group(function () {
        Route::resource('bugs', BugController::class);
        Route::patch('bugs/{bug}/status', [BugController::class, 'updateStatus'])->name('bugs.status');
    });

    // 9. Client Support Ticket System
    Route::middleware('permission:support.view')->group(function () {
        Route::resource('tickets', SupportTicketController::class);
        Route::post('tickets/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('tickets.reply');
        Route::patch('tickets/{ticket}/status', [SupportTicketController::class, 'updateStatus'])->name('tickets.status');
    });

    // 10. 2-Tier Daily Work Approval & Staff Reports
    Route::middleware('permission:task.view')->group(function () {
        Route::get('/tasks/approvals', [TaskApprovalController::class, 'index'])->name('tasks.approvals');
        Route::post('/tasks/worklogs/{workLog}/decision', [TaskApprovalController::class, 'decide'])->name('tasks.worklogs.decide');
        Route::post('/tasks/quick-assign', [TaskApprovalController::class, 'quickAssign'])->name('tasks.quickAssign');
    });

    // 11. Staff Daily Work Submission (Logout Gate)
    Route::get('/staff/worklog/create', [StaffWorkLogController::class, 'create'])->name('staff.worklog.create');
    Route::post('/staff/worklog', [StaffWorkLogController::class, 'store'])->name('staff.worklog.store');
    Route::delete('/staff/worklog/{workLog}', [StaffWorkLogController::class, 'destroy'])->name('staff.worklog.destroy');

    // 12. Staff Attendance Matrix
    Route::middleware('permission:staff-tracking.view')->group(function () {
        Route::get('/staff/attendance', [StaffAttendanceController::class, 'index'])->name('staff.attendance');
        Route::get('/staff/attendance/{attendance}/activity-logs', [StaffAttendanceController::class, 'activityLogs'])->name('staff.attendance.activity-logs');
        Route::post('/staff/attendance/mark', [StaffAttendanceController::class, 'markAttendance'])->name('staff.attendance.mark');
        Route::delete('/staff/attendance/{attendance}', [StaffAttendanceController::class, 'destroy'])->name('staff.attendance.destroy');
    });

    // Real-Time Staff Heartbeat & Chrome Tab Close Logout (All authenticated staff)
    Route::post('/staff/attendance/heartbeat', [StaffAttendanceController::class, 'heartbeat'])->name('staff.attendance.heartbeat');
    Route::post('/staff/attendance/tab-close', [StaffAttendanceController::class, 'recordTabClose'])->name('staff.attendance.tab-close');

    Route::middleware('permission:staff-tracking.manage')->group(function () {
        Route::get('/staff/attendance/report', [StaffAttendanceController::class, 'report'])->name('staff.attendance.report');
    });

    Route::middleware('permission:report.hub')->group(function () {
        Route::get('/reports', [ReportHubController::class, 'index'])->name('reports.index');
    });

    Route::middleware('permission:task.view')->group(function () {
        Route::get('/staff/reports', [StaffReportController::class, 'index'])->name('staff.reports');
    });

    // 13. Maintenance Assets & Renewals (Domain, Server, SSL, AMC)
    Route::middleware('permission:renewal.view')->group(function () {
        Route::get('/renewals', [MaintenanceAssetController::class, 'index'])->name('renewals.index');
        Route::get('/renewals/report', [MaintenanceAssetController::class, 'report'])->name('renewals.report');
        Route::post('/renewals', [MaintenanceAssetController::class, 'store'])->name('renewals.store');
        Route::put('/renewals/{asset}', [MaintenanceAssetController::class, 'update'])->name('renewals.update');
        Route::delete('/renewals/{asset}', [MaintenanceAssetController::class, 'destroy'])->name('renewals.destroy');
        Route::post('/renewals/scan', [MaintenanceAssetController::class, 'runScan'])->name('renewals.scan');
        Route::post('/renewals/{asset}/invoice', [MaintenanceAssetController::class, 'generateInvoice'])->name('renewals.invoice');
    });

    // 14. Digital Partners & Commission Payouts (Restricted to Super Admin)
    Route::middleware('permission:partner.view')->group(function () {
        Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
        Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
        Route::put('/partners/{partner}', [PartnerController::class, 'update'])->name('partners.update');
        Route::patch('/partners/{partner}/toggle-status', [PartnerController::class, 'toggleStatus'])->name('partners.toggleStatus');
        Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');
        Route::post('/partners/commissions/{commission}/payout', [PartnerController::class, 'disbursePayout'])->name('partners.payout');
    });

    // 15. Zero-Trust Audit Trails & RBAC Management
    Route::middleware('permission:audit.view')->group(function () {
        Route::get('/audit-trails', [AuditTrailController::class, 'index'])->name('audit-trails.index');
    });

    // Organization Teams
    Route::middleware('permission:team.view')->group(function () {
        Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
        Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
        Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');
        Route::put('/teams/{team}', [TeamController::class, 'update'])->name('teams.update');
        Route::patch('/teams/{team}/toggle-status', [TeamController::class, 'toggleStatus'])->name('teams.toggleStatus');
        Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy');
    });

    // Staff & Interns Directory
    Route::middleware('permission:staff.view')->group(function () {
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');
        Route::patch('/staff/{user}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggleStatus');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
    });

    // HR Letters & Lifecycle Management (Offer Letters, Resignations, Intern Course Certificates)
    Route::middleware('permission:staff.view')->prefix('hr-letters')->name('hr-letters.')->group(function () {
        Route::get('/', [HrLettersController::class, 'index'])->name('index');

        // Offer Letters
        Route::post('/offers', [HrLettersController::class, 'storeOffer'])->name('offers.store');
        Route::patch('/offers/{offer}/status', [HrLettersController::class, 'updateOfferStatus'])->name('offers.status');
        Route::get('/offers/{offer}/print', [HrLettersController::class, 'printOffer'])->name('offers.print');
        Route::delete('/offers/{offer}', [HrLettersController::class, 'destroyOffer'])->name('offers.destroy');

        // Resignations & Relieving
        Route::post('/resignations', [HrLettersController::class, 'storeResignation'])->name('resignations.store');
        Route::patch('/resignations/{resignation}/status', [HrLettersController::class, 'updateResignationStatus'])->name('resignations.status');
        Route::get('/resignations/{resignation}/print', [HrLettersController::class, 'printRelieving'])->name('resignations.print');
        Route::delete('/resignations/{resignation}', [HrLettersController::class, 'destroyResignation'])->name('resignations.destroy');

        // Intern Course Completion Certificates
        Route::post('/intern-certificates', [HrLettersController::class, 'storeCertificate'])->name('intern-certificates.store');
        Route::get('/intern-certificates/{certificate}/print', [HrLettersController::class, 'printCertificate'])->name('intern-certificates.print');
        Route::delete('/intern-certificates/{certificate}', [HrLettersController::class, 'destroyCertificate'])->name('intern-certificates.destroy');
    });

    // Super Admin: Team Heads Management
    Route::middleware('permission:team.assign-head')->group(function () {
        Route::get('/team-heads', [RoleController::class, 'teamHeads'])->name('team-heads.index');
        Route::post('/team-heads', [RoleController::class, 'assignTeamHead'])->name('team-heads.assign');
    });

    // Super Admin: Role & Permission Management
    Route::middleware('permission:role.view')->group(function () {
        Route::get('roles/{role}/permissions', [RoleController::class, 'permissions'])->name('roles.permissions');
        Route::put('roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');
        Route::get('roles/{role}/users', [RoleController::class, 'users'])->name('roles.users');
        Route::put('roles/{role}/users', [RoleController::class, 'updateUsers'])->name('roles.users.update');
        Route::patch('roles/{role}/toggle-status', [RoleController::class, 'toggleStatus'])->name('roles.toggleStatus');
        Route::resource('roles', RoleController::class);

        // Legacy Staff Modals Support
        Route::post('/roles/staff', [RolePermissionController::class, 'storeStaff'])->name('roles.storeStaff');
        Route::put('/roles/staff/{user}', [RolePermissionController::class, 'updateStaff'])->name('roles.updateStaff');
        Route::delete('/roles/staff/{user}', [RolePermissionController::class, 'destroyStaff'])->name('roles.destroyStaff');
        Route::post('/roles/{user}/update-legacy', [RolePermissionController::class, 'updateRole'])->name('roles.updateLegacy');
    });

    // 16. Multi-Business Settings
    Route::middleware('permission:settings.view')->group(function () {
        Route::put('businesses/{business}', [BusinessController::class, 'update'])->name('businesses.update');
        Route::patch('businesses/{business}/toggle-status', [BusinessController::class, 'toggleStatus'])->name('businesses.toggleStatus');
        Route::resource('businesses', BusinessController::class)->only(['index', 'store', 'destroy']);
    });

    // 17. App Config & Smart Cache Center
    Route::middleware('permission:settings.edit')->group(function () {
        Route::get('/app-config', [\App\Http\Controllers\Admin\AppConfigController::class, 'index'])->name('app-config.index');
        Route::post('/app-config', [\App\Http\Controllers\Admin\AppConfigController::class, 'update'])->name('app-config.update');
        Route::post('/smart-cache/clear', [\App\Http\Controllers\Admin\AppConfigController::class, 'clearSmartCache'])->name('smart-cache.clear');
        Route::post('/app-config/test-mail', [\App\Http\Controllers\Admin\AppConfigController::class, 'testMail'])->name('app-config.test-mail');
    });

    // 18. Doxa Internal Team Chat & Direct Messaging
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/contacts', [ChatController::class, 'getContacts'])->name('contacts');
        Route::get('/unread-count', [ChatController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/messages/{user}', [ChatController::class, 'getMessages'])->name('messages');
        Route::post('/messages/{user}', [ChatController::class, 'sendMessage'])->name('send');
        Route::post('/messages/{user}/mark-read', [ChatController::class, 'markRead'])->name('mark-read');
    });

    // 19. Office Feedback & Suggestions System (Direct to Executive Admin & Super Admin)
    Route::prefix('office-feedback')->name('office-feedback.')->group(function () {
        Route::get('/', [OfficeFeedbackController::class, 'index'])->name('index');
        Route::post('/', [OfficeFeedbackController::class, 'store'])->name('store');
        Route::get('/{feedback}', [OfficeFeedbackController::class, 'show'])->name('show');
        Route::patch('/{feedback}/status', [OfficeFeedbackController::class, 'updateStatus'])->name('status');
        Route::delete('/{feedback}', [OfficeFeedbackController::class, 'destroy'])->name('destroy');
    });
});

