<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('project_milestones')) {
            Schema::create('project_milestones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
                $table->string('name', 150); // e.g., "Phase 1: UI/UX Wireframe & High-Fidelity Design"
                $table->integer('phase_order')->default(1);
                $table->text('description')->nullable();
                $table->decimal('percentage_share', 5, 2)->default(0.00); // e.g. 25%
                $table->decimal('payment_amount', 12, 2)->default(0.00); // e.g. ₹50,000
                $table->date('due_date')->nullable();
                $table->enum('status', ['pending', 'in_progress', 'completed', 'approved'])->default('pending');
                $table->boolean('is_payment_released')->default(false);
                $table->foreignId('invoice_id')->nullable()->constrained('invoices')->onDelete('set null');
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_milestones');
    }
};
