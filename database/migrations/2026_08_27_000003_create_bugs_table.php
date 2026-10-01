<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('bugs')) {
            Schema::create('bugs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
                $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
                $table->foreignId('reported_by_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('assigned_to_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('title', 200);
                $table->text('description');
                $table->text('steps_to_reproduce')->nullable();
                $table->enum('severity', ['critical', 'major', 'minor', 'cosmetic'])->default('minor');
                $table->enum('priority', ['urgent', 'high', 'medium', 'low'])->default('medium');
                $table->enum('status', ['reported', 'confirmed', 'in_progress', 'resolved', 'qa_verified', 'closed'])->default('reported');
                $table->string('environment', 50)->default('staging'); // staging, production, android, ios, web
                $table->string('screenshot_path', 255)->nullable();
                $table->timestamp('fixed_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bugs');
    }
};
