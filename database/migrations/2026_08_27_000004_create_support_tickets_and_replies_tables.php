<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('support_tickets')) {
            Schema::create('support_tickets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
                $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
                $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('set null');
                $table->foreignId('assigned_to_id')->nullable()->constrained('users')->onDelete('set null');
                $table->foreignId('created_by_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('ticket_number', 50)->unique(); // e.g. TCK-2026-1001
                $table->string('subject', 200);
                $table->text('description');
                $table->enum('category', ['bug', 'change_request', 'server_issue', 'payment', 'question'])->default('question');
                $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
                $table->enum('status', ['open', 'in_progress', 'waiting_client', 'resolved', 'closed'])->default('open');
                $table->string('attachment_path', 255)->nullable();
                $table->timestamp('sla_due_at')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ticket_replies')) {
            Schema::create('ticket_replies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->onDelete('cascade');
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->text('reply_text');
                $table->string('attachment_path', 255)->nullable();
                $table->boolean('is_internal_note')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_replies');
        Schema::dropIfExists('support_tickets');
    }
};
