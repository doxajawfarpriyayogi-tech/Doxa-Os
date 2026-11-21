<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('office_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('business_id')->nullable()->constrained('businesses')->nullOnDelete();
            $table->string('department', 100)->nullable();
            $table->string('category', 50)->default('facilities'); // facilities, work_culture, equipment_tools, cafeteria, suggestions, grievances, other
            $table->string('priority', 20)->default('medium'); // low, medium, high, urgent
            $table->string('subject', 255);
            $table->text('message');
            $table->unsignedTinyInteger('rating')->nullable()->default(5); // 1 to 5
            $table->boolean('is_anonymous')->default(false);
            $table->string('status', 30)->default('pending'); // pending, under_review, resolved, dismissed
            $table->text('admin_notes')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['category', 'status']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_feedbacks');
    }
};
