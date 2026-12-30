<?php

use App\Http\Controllers\Api\V1\AttendanceApiController;
use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\BugApiController;
use App\Http\Controllers\Api\V1\CallLogApiController;
use App\Http\Controllers\Api\V1\CampaignApiController;
use App\Http\Controllers\Api\V1\ClientApiController;
use App\Http\Controllers\Api\V1\DashboardApiController;
use App\Http\Controllers\Api\V1\FollowUpApiController;
use App\Http\Controllers\Api\V1\InternTrainingApiController;
use App\Http\Controllers\Api\V1\InvoiceApiController;
use App\Http\Controllers\Api\V1\LeadApiController;
use App\Http\Controllers\Api\V1\OrganizationApiController;
use App\Http\Controllers\Api\V1\PartnerApiController;
use App\Http\Controllers\Api\V1\PaymentApiController;
use App\Http\Controllers\Api\V1\PettyCashApiController;
use App\Http\Controllers\Api\V1\ProjectApiController;
use App\Http\Controllers\Api\V1\QuotationApiController;
use App\Http\Controllers\Api\V1\ReminderApiController;
use App\Http\Controllers\Api\V1\RenewalApiController;
use App\Http\Controllers\Api\V1\SocialMediaApiController;
use App\Http\Controllers\Api\V1\StaffAppApiController;
use App\Http\Controllers\Api\V1\SupportTicketApiController;
use App\Http\Controllers\Api\V1\TaskApiController;
use App\Http\Controllers\Api\V1\WorkLogUploadApiController;
use App\Http\Controllers\Webhooks\GoogleLeadWebhookController;
use App\Http\Controllers\Webhooks\LandingPageLeadApiController;
use App\Http\Controllers\Webhooks\MetaWebhookController;
use Illuminate\Support\Facades\Route;

// Meta Lead Ads Webhook (Direct /api/webhook/meta-leads)
Route::get('webhook/meta-leads', [MetaWebhookController::class, 'verify']);
Route::post('webhook/meta-leads', [MetaWebhookController::class, 'handle']);

// Mobile / Desktop / External OS REST API Suite (V1)
Route::prefix('v1')->group(function () {
    // -------------------------------------------------------------------------
    // 1. Guest Authentication (SMS OTP Login & Password Fallback) & Webhooks
    // -------------------------------------------------------------------------
    // SMS OTP Direct Login Suite (Send OTP -> Verify OTP & Login with Rate Limiting)
    Route::post('auth/send-otp', [AuthApiController::class, 'sendOtp'])->middleware('throttle:5,1');
    Route::post('auth/verify-otp', [AuthApiController::class, 'verifyOtp'])->middleware('throttle:6,1');
    Route::post('auth/otp/send', [AuthApiController::class, 'sendOtp'])->middleware('throttle:5,1');
    Route::post('auth/otp/verify', [AuthApiController::class, 'verifyOtp'])->middleware('throttle:6,1');
    Route::post('auth/login/send-otp', [AuthApiController::class, 'sendOtp'])->middleware('throttle:5,1');
    Route::post('auth/login/verify-otp', [AuthApiController::class, 'verifyOtp'])->middleware('throttle:6,1');

    // Password Login (Fallback)
    Route::post('auth/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

    // Public Inbound Lead Webhooks
    Route::post('webhooks/landing-lead', [LandingPageLeadApiController::class, 'submit']);
    Route::post('webhooks/google-lead', [GoogleLeadWebhookController::class, 'handle']);
    Route::get('webhooks/meta-lead', [MetaWebhookController::class, 'verify']);
    Route::post('webhooks/meta-lead', [MetaWebhookController::class, 'handle']);

    // -------------------------------------------------------------------------
    // 2. Protected Authenticated Endpoints (Sanctum Bearer Token)
    // -------------------------------------------------------------------------
    Route::middleware('auth:sanctum')->group(function () {
        // Auth & Profile
        Route::get('auth/user', [AuthApiController::class, 'profile']);
        Route::post('auth/logout', [AuthApiController::class, 'logout']);

        // -------------------------------------------------------------------------
        // Dedicated Staff & Intern Mobile / Desktop Application Suite
        // -------------------------------------------------------------------------
        Route::prefix('staff')->group(function () {
            Route::get('dashboard', [StaffAppApiController::class, 'dashboard']);
            Route::get('profile', [StaffAppApiController::class, 'profile']);
            Route::put('profile', [StaffAppApiController::class, 'updateProfile']);
            Route::post('attendance/check-in', [StaffAppApiController::class, 'checkIn']);
            Route::post('attendance/check-out', [StaffAppApiController::class, 'checkOut']);
            Route::get('attendance/history', [StaffAppApiController::class, 'attendanceHistory']);
            Route::post('attendance/heartbeat', [StaffAppApiController::class, 'heartbeat']);
            Route::post('attendance/device-event', [StaffAppApiController::class, 'deviceEvent']);
            Route::get('tasks', [StaffAppApiController::class, 'tasks']);
            Route::patch('tasks/{task}/status', [StaffAppApiController::class, 'updateTaskStatus']);
            Route::get('worklogs/today-status', [StaffAppApiController::class, 'todayWorkStatus']);
            Route::post('worklogs', [StaffAppApiController::class, 'submitWorkLog']);
            Route::get('worklogs', [StaffAppApiController::class, 'workLogHistory']);
            Route::get('trainings', [StaffAppApiController::class, 'trainings']);
            Route::post('trainings/{training}/submit', [StaffAppApiController::class, 'submitTrainingAssignment']);
        });

        // Dashboard & Real-Time Attendance
        Route::get('dashboard/summary', [DashboardApiController::class, 'summary']);
        Route::get('attendance/today', [AttendanceApiController::class, 'today']);
        Route::get('attendance/daily', [AttendanceApiController::class, 'daily']);
        Route::get('attendance/report', [AttendanceApiController::class, 'report']);
        Route::post('attendance/mark', [AttendanceApiController::class, 'mark']);
        Route::post('attendance/heartbeat', [AttendanceApiController::class, 'heartbeat']);

        // Leads Engine, Telecalling & Call Recordings
        Route::get('leads', [LeadApiController::class, 'index']);
        Route::post('leads', [LeadApiController::class, 'store']);
        Route::post('leads/{lead}/call', [LeadApiController::class, 'logCall']);
        Route::get('call-logs/stats', [CallLogApiController::class, 'stats']);
        Route::get('call-logs', [CallLogApiController::class, 'index']);
        Route::get('call-logs/{id}', [CallLogApiController::class, 'show']);
        Route::post('call-logs', [CallLogApiController::class, 'store']);

        // Follow-ups & Reminders
        Route::get('followups', [FollowUpApiController::class, 'index']);
        Route::post('followups', [FollowUpApiController::class, 'store']);
        Route::patch('followups/{followup}', [FollowUpApiController::class, 'update']);

        Route::get('reminders', [ReminderApiController::class, 'index']);
        Route::post('reminders', [ReminderApiController::class, 'store']);
        Route::patch('reminders/{reminder}', [ReminderApiController::class, 'update']);
        Route::delete('reminders/{reminder}', [ReminderApiController::class, 'destroy']);

        // Clients Directory
        Route::get('clients', [ClientApiController::class, 'index']);
        Route::get('clients/{client}', [ClientApiController::class, 'show']);
        Route::post('clients', [ClientApiController::class, 'store']);

        // Quotations & IT Proposals
        Route::get('quotations', [QuotationApiController::class, 'index']);
        Route::get('quotations/{quotation}', [QuotationApiController::class, 'show']);
        Route::post('quotations', [QuotationApiController::class, 'store']);
        Route::post('quotations/{quotation}/convert-invoice', [QuotationApiController::class, 'convertToInvoice']);

        // Tax Invoices & Partial Payments
        Route::get('invoices', [InvoiceApiController::class, 'index']);
        Route::get('invoices/{invoice}', [InvoiceApiController::class, 'show']);
        Route::post('invoices', [InvoiceApiController::class, 'store']);
        Route::post('invoices/{invoice}/dispatch', [InvoiceApiController::class, 'dispatchChannel']);

        Route::get('payments/report', [PaymentApiController::class, 'report']);
        Route::get('payments/summary', [PaymentApiController::class, 'summary']);
        Route::get('payments', [PaymentApiController::class, 'index']);
        Route::get('payments/{payment}', [PaymentApiController::class, 'show']);
        Route::post('payments', [PaymentApiController::class, 'store']);

        // Expenses & Petty Cash
        Route::get('petty-cash/categories', [PettyCashApiController::class, 'categories']);
        Route::get('petty-cash', [PettyCashApiController::class, 'categories']);
        Route::post('petty-cash', [PettyCashApiController::class, 'store']);

        // Projects, Tasks Kanban & Milestones
        Route::get('projects', [ProjectApiController::class, 'index']);
        Route::get('projects/{project}', [ProjectApiController::class, 'show']);
        Route::post('projects', [ProjectApiController::class, 'store']);
        Route::post('projects/{project}/tasks', [ProjectApiController::class, 'storeTask']);
        Route::post('projects/{project}/milestones', [ProjectApiController::class, 'storeMilestone']);
        Route::patch('projects/{project}/milestones/{milestone}', [ProjectApiController::class, 'updateMilestoneStatus']);
        Route::post('projects/{project}/credentials', [ProjectApiController::class, 'storeCredential']);

        // Tasks, Daily Work Reports & Approvals (Staff & Interns)
        Route::get('tasks', [TaskApiController::class, 'index']);
        Route::get('tasks/{task}', [TaskApiController::class, 'show']);
        Route::patch('tasks/{task}/status', [TaskApiController::class, 'updateStatus']);
        Route::post('tasks/quick-assign', [WorkLogUploadApiController::class, 'quickAssign']);

        Route::get('worklogs/report', [WorkLogUploadApiController::class, 'report']);
        Route::get('worklogs', [WorkLogUploadApiController::class, 'index']);
        Route::get('worklogs/today-status', [WorkLogUploadApiController::class, 'todayStatus']);
        Route::post('worklogs', [WorkLogUploadApiController::class, 'submit']);
        Route::get('worklogs/approvals', [WorkLogUploadApiController::class, 'pendingApprovals']);
        Route::post('worklogs/{workLog}/decision', [WorkLogUploadApiController::class, 'decide']);

        // QA Defect & Bug Tracker
        Route::get('bugs', [BugApiController::class, 'index']);
        Route::get('bugs/{id}', [BugApiController::class, 'show']);
        Route::post('bugs', [BugApiController::class, 'store']);
        Route::patch('bugs/{id}/status', [BugApiController::class, 'updateStatus']);

        // Client Support & SLA Tickets
        Route::get('tickets', [SupportTicketApiController::class, 'index']);
        Route::get('tickets/{id}', [SupportTicketApiController::class, 'show']);
        Route::post('tickets', [SupportTicketApiController::class, 'store']);
        Route::post('tickets/{id}/reply', [SupportTicketApiController::class, 'reply']);
        Route::patch('tickets/{id}/status', [SupportTicketApiController::class, 'updateStatus']);

        // Maintenance Assets & Renewals (Domain, Hosting, SSL, AMC)
        Route::get('renewals', [RenewalApiController::class, 'index']);
        Route::post('renewals', [RenewalApiController::class, 'store']);
        Route::post('renewals/scan', [RenewalApiController::class, 'runScan']);
        Route::post('renewals/{asset}/invoice', [RenewalApiController::class, 'generateInvoice']);

        // Campaigns & Social Media
        Route::get('campaigns', [CampaignApiController::class, 'index']);
        Route::get('campaigns/{campaign}', [CampaignApiController::class, 'show']);
        Route::post('campaigns', [CampaignApiController::class, 'store']);
        Route::get('campaigns/{campaign}/performance', [CampaignApiController::class, 'performance']);

        Route::get('social-media', [SocialMediaApiController::class, 'index']);
        Route::post('social-media', [SocialMediaApiController::class, 'store']);
        Route::delete('social-media/{post}', [SocialMediaApiController::class, 'destroy']);

        // Intern Training & Upskilling
        Route::get('trainings', [InternTrainingApiController::class, 'index']);
        Route::post('trainings', [InternTrainingApiController::class, 'store']);
        Route::patch('trainings/{training}', [InternTrainingApiController::class, 'update']);

        // Organization (Teams & Staff Directory)
        Route::get('organization/teams', [OrganizationApiController::class, 'teams']);
        Route::get('organization/staff', [OrganizationApiController::class, 'staff']);

        // Digital Partner
        Route::get('partner/profile', [PartnerApiController::class, 'profile']);
    });
});
