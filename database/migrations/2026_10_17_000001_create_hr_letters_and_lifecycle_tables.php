<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Offer Letters (New Joinees / Staff Onboarding)
        Schema::create('hr_offer_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('reference_no', 50)->unique();
            $table->string('candidate_name', 191);
            $table->string('candidate_email', 191);
            $table->string('candidate_phone', 30);
            $table->enum('candidate_type', ['staff', 'intern'])->default('staff');
            $table->string('designation', 100);
            $table->string('department', 100);
            $table->date('joining_date');
            $table->decimal('salary_or_stipend', 12, 2)->default(0.00);
            $table->enum('salary_period', ['per_month', 'per_annum', 'fixed_stipend'])->default('per_month');
            $table->unsignedTinyInteger('probation_period_months')->default(3);
            $table->string('work_location', 191)->default('Coimbatore Office / Hybrid');
            $table->text('terms_conditions')->nullable();
            $table->enum('status', ['DRAFT', 'ISSUED', 'ACCEPTED', 'JOINED', 'DECLINED'])->default('ISSUED');
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['business_id', 'status']);
        });

        // 2. Staff & Intern Resignations & Exit Clearance
        Schema::create('hr_resignations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('reference_no', 50)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('resignation_date');
            $table->date('requested_last_working_date');
            $table->date('approved_last_working_date')->nullable();
            $table->unsignedTinyInteger('notice_period_days')->default(30);
            $table->string('reason_category', 100)->default('PERSONAL_REASONS');
            $table->text('reason_details')->nullable();
            $table->text('handover_notes')->nullable();
            $table->enum('status', ['SUBMITTED', 'UNDER_REVIEW', 'APPROVED', 'RELIEVED', 'WITHDRAWN', 'REJECTED'])->default('SUBMITTED');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_remarks')->nullable();
            $table->timestamp('relieving_letter_issued_at')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'status']);
        });

        // 3. Intern Course Completion & Experience Certificates
        Schema::create('hr_intern_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('certificate_no', 50)->unique();
            $table->foreignId('intern_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('intern_name', 191);
            $table->string('intern_email', 191)->nullable();
            $table->string('intern_phone', 30)->nullable();
            $table->string('course_or_track', 191);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('duration_weeks')->default(12);
            $table->string('performance_grade', 50)->default('A (Excellent)');
            $table->string('project_title', 255)->nullable();
            $table->enum('status', ['ACTIVE_COURSE', 'COURSE_COMPLETED', 'CERTIFICATE_ISSUED'])->default('CERTIFICATE_ISSUED');
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('issued_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_intern_certificates');
        Schema::dropIfExists('hr_resignations');
        Schema::dropIfExists('hr_offer_letters');
    }
};
