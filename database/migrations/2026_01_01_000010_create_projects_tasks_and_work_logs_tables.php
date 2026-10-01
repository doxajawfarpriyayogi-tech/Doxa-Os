<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('deadline');
            $table->integer('progress_percent')->default(0);
            $table->enum('status', ['PLANNING', 'IN_PROGRESS', 'TESTING', 'COMPLETED', 'ON_HOLD'])->default('PLANNING');
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('assigned_to')->constrained('users')->cascadeOnDelete();
            $table->string('title', 191);
            $table->text('description')->nullable();
            $table->enum('priority', ['LOW', 'MEDIUM', 'HIGH', 'URGENT'])->default('MEDIUM');
            $table->enum('status', ['TODO', 'IN_PROGRESS', 'REVIEW', 'DONE'])->default('TODO');
            $table->decimal('estimated_hours', 6, 2)->default(0.00);
            $table->decimal('actual_hours', 6, 2)->default(0.00);
            $table->date('due_date');
            $table->timestamps();
        });

        Schema::create('task_work_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('work_date');
            $table->integer('completion_pct');
            $table->text('completed_summary');
            $table->text('pending_summary');
            $table->text('tomorrow_plan');
            $table->enum('status', ['SUBMITTED', 'APPROVED', 'REWORK_REQUESTED'])->default('SUBMITTED');
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('work_log_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_log_id')->constrained('task_work_logs')->cascadeOnDelete();
            $table->enum('media_type', ['SCREENSHOT', 'VIDEO_WALKTHROUGH', 'STAGING_LINK']);
            $table->string('file_path_or_url', 255);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('work_log_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_log_id')->constrained('task_work_logs')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('decision', ['APPROVED', 'REWORK_REQUESTED']);
            $table->text('rework_notes')->nullable();
            $table->timestamp('decided_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_log_approvals');
        Schema::dropIfExists('work_log_media');
        Schema::dropIfExists('task_work_logs');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('projects');
    }
};
