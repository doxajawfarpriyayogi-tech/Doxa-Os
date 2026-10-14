<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('salary_month', 7)->comment('Format YYYY-MM, e.g. 2026-10');
            $table->decimal('base_salary', 12, 2)->default(0.00);
            $table->unsignedTinyInteger('working_days')->default(30);
            $table->decimal('present_days', 5, 2)->default(0.00);
            $table->unsignedTinyInteger('half_days')->default(0);
            $table->decimal('absent_days', 5, 2)->default(0.00);
            $table->decimal('allowances', 12, 2)->default(0.00);
            $table->decimal('bonus', 12, 2)->default(0.00);
            $table->decimal('deductions', 12, 2)->default(0.00);
            $table->decimal('net_salary', 12, 2)->default(0.00);
            $table->enum('payment_status', ['PENDING', 'APPROVED', 'PAID'])->default('PENDING');
            $table->date('payment_date')->nullable();
            $table->string('payment_method', 50)->nullable()->comment('BANK_TRANSFER, UPI, CASH, CHEQUE');
            $table->string('transaction_reference', 100)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'salary_month']);
            $table->index(['salary_month', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_salaries');
    }
};
