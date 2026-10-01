<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('start_time')->useCurrent();
            $table->timestamp('end_time')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->enum('outcome', [
                'INTERESTED',
                'QUOTATION_REQUESTED',
                'FOLLOW_UP_SCHEDULED',
                'BUSY_CALL_LATER',
                'NOT_REACHABLE',
                'WRONG_NUMBER',
                'NOT_INTERESTED',
                'CONVERTED'
            ]);
            $table->text('call_notes')->nullable();
            $table->string('recording_file_path', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->integer('remind_before_minutes')->default(15);
            $table->text('note');
            $table->enum('status', ['PENDING', 'COMPLETED', 'CANCELLED', 'MISSED_ESCALATED'])->default('PENDING');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['scheduled_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('call_logs');
    }
};
