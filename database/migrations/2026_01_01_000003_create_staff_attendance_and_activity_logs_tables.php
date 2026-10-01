<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->timestamp('login_time')->useCurrent();
            $table->timestamp('logout_time')->nullable();
            $table->unsignedInteger('total_active_seconds')->default(0);
            $table->unsignedInteger('total_idle_seconds')->default(0);
            $table->enum('status', ['PRESENT', 'HALF_DAY', 'ABSENT', 'ON_LEAVE'])->default('PRESENT');
            $table->string('login_ip', 45)->nullable();
            $table->string('login_device', 255)->nullable();
            $table->boolean('is_logout_locked')->default(true)->comment('Set to false only after daily work log is filed');
            $table->timestamps();

            $table->unique(['user_id', 'date']);
        });

        Schema::create('staff_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('ping_time')->useCurrent();
            $table->boolean('is_active')->default(true);
            $table->string('window_title', 255)->nullable();
            $table->string('ip_address', 45)->nullable();

            $table->index(['user_id', 'ping_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_activity_logs');
        Schema::dropIfExists('staff_attendance');
    }
};
