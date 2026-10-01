<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Extend campaigns table if missing columns
        if (Schema::hasTable('campaigns')) {
            Schema::table('campaigns', function (Blueprint $table) {
                if (!Schema::hasColumn('campaigns', 'status')) {
                    $table->enum('status', ['Draft', 'Active', 'Paused', 'Completed', 'Cancelled'])->default('Active')->after('name');
                }
                if (!Schema::hasColumn('campaigns', 'type')) {
                    $table->string('type', 100)->nullable()->after('status');
                }
                if (!Schema::hasColumn('campaigns', 'target_audience')) {
                    $table->string('target_audience', 255)->nullable()->after('type');
                }
                if (!Schema::hasColumn('campaigns', 'cost')) {
                    $table->decimal('cost', 12, 2)->default(0)->after('budget');
                }
                if (!Schema::hasColumn('campaigns', 'conversions')) {
                    $table->unsignedBigInteger('conversions')->default(0)->after('clicks');
                }
                if (!Schema::hasColumn('campaigns', 'assigned_to')) {
                    $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete()->after('leads_count');
                }
            });
        }

        // 2. Safe create social_posts table
        if (!Schema::hasTable('social_posts')) {
            Schema::create('social_posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_id')->default(1)->constrained('businesses')->cascadeOnDelete();
                $table->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->enum('platform', ['facebook', 'instagram', 'linkedin', 'twitter', 'youtube', 'other'])->default('instagram');
                $table->string('title');
                $table->text('content')->nullable();
                $table->string('media_url')->nullable();
                $table->enum('status', ['Draft', 'Scheduled', 'Published', 'Failed', 'Cancelled'])->default('Draft');
                $table->dateTime('scheduled_at')->nullable();
                $table->dateTime('published_at')->nullable();
                $table->unsignedBigInteger('reach')->default(0);
                $table->unsignedBigInteger('likes')->default(0);
                $table->unsignedBigInteger('comments')->default(0);
                $table->unsignedBigInteger('shares')->default(0);
                $table->timestamps();
            });
        }

        // 3. Safe create reminders table
        if (!Schema::hasTable('reminders')) {
            Schema::create('reminders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_id')->default(1)->constrained('businesses')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
                $table->string('title');
                $table->enum('type', [
                    'pending_lead',
                    'followup',
                    'campaign_deadline',
                    'scheduled_post',
                    'marketing_task',
                    'intern_training',
                    'pending_approval',
                    'other'
                ])->default('marketing_task');
                $table->dateTime('remind_at');
                $table->text('notes')->nullable();
                $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
                $table->dateTime('completed_at')->nullable();
                $table->timestamps();
            });
        }

        // 4. Safe create intern_trainings table
        if (!Schema::hasTable('intern_trainings')) {
            Schema::create('intern_trainings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_id')->default(1)->constrained('businesses')->cascadeOnDelete();
                $table->string('topic');
                $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('trainer_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('training_date');
                $table->enum('status', ['Scheduled', 'In Progress', 'Completed', 'Evaluated'])->default('Scheduled');
                $table->unsignedTinyInteger('progress_percent')->default(0);
                $table->text('notes')->nullable();
                $table->text('feedback')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('intern_trainings');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('social_posts');
    }
};
