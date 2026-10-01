<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\DashboardApiController;
use App\Http\Controllers\Api\V1\AttendanceApiController;
use App\Http\Controllers\Api\V1\LeadApiController;
use App\Http\Controllers\Api\V1\TaskApiController;
use App\Http\Controllers\Api\V1\WorkLogUploadApiController;
use App\Http\Controllers\Api\V1\PettyCashApiController;
use App\Http\Controllers\Api\V1\PartnerApiController;
use App\Http\Controllers\Webhooks\LandingPageLeadApiController;
use App\Http\Controllers\Webhooks\GoogleLeadWebhookController;
use App\Http\Controllers\Webhooks\MetaWebhookController;
use Illuminate\Support\Facades\Route;

// Meta Lead Ads Webhook (Direct /api/webhook/meta-leads)
Route::get('webhook/meta-leads', [MetaWebhookController::class, 'verify']);
Route::post('webhook/meta-leads', [MetaWebhookController::class, 'handle']);

// Mobile App REST API (V1)
Route::prefix('v1')->group(function () {
    // Guest Auth & Webhooks
    Route::post('auth/login', [AuthApiController::class, 'login']);
    Route::post('webhooks/landing-lead', [LandingPageLeadApiController::class, 'submit']);
    Route::post('webhooks/google-lead', [GoogleLeadWebhookController::class, 'handle']);
    Route::get('webhooks/meta-lead', [MetaWebhookController::class, 'verify']);
    Route::post('webhooks/meta-lead', [MetaWebhookController::class, 'handle']);

    // Protected Staff Endpoints
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthApiController::class, 'logout']);

        // Dashboard & Attendance
        Route::get('dashboard/summary', [DashboardApiController::class, 'summary']);
        Route::get('attendance/today', [AttendanceApiController::class, 'today']);
        Route::post('attendance/heartbeat', [AttendanceApiController::class, 'heartbeat']);

        // Leads & Telecalling
        Route::get('leads', [LeadApiController::class, 'index']);
        Route::post('leads', [LeadApiController::class, 'store']);
        Route::post('leads/{lead}/call', [LeadApiController::class, 'logCall']);

        // Tasks & Daily Work Reports
        Route::get('tasks', [TaskApiController::class, 'index']);
        Route::patch('tasks/{task}/status', [TaskApiController::class, 'updateStatus']);
        Route::post('worklogs', [WorkLogUploadApiController::class, 'submit']);

        // Petty Cash
        Route::get('petty-cash/categories', [PettyCashApiController::class, 'categories']);
        Route::post('petty-cash', [PettyCashApiController::class, 'store']);

        // Digital Partner
        Route::get('partner/profile', [PartnerApiController::class, 'profile']);
    });
});
