<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained('businesses')->nullOnDelete();
            $table->string('name', 191);
            $table->string('email', 191)->unique();
            $table->string('personal_email', 191)->nullable()->comment('For critical server/renewal escalation alerts');
            $table->string('phone', 30)->unique();
            $table->string('password', 255);
            $table->enum('role', [
                'super_admin',
                'admin',
                'sub_admin_accounts',
                'accountant',
                'developer',
                'digital_marketing',
                'telecaller',
                'content_creator',
                'field_connect',
                'client',
                'digital_partner'
            ])->default('telecaller');
            $table->string('fcm_token', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('employee_code', 50)->unique();
            $table->string('department', 100);
            $table->string('designation', 100);
            $table->date('joining_date');
            $table->decimal('base_salary', 12, 2)->default(0.00);
            $table->string('emergency_contact', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_profiles');
        Schema::dropIfExists('users');
    }
};
