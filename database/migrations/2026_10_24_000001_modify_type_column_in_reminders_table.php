<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('reminders')) {
            DB::statement("ALTER TABLE reminders MODIFY COLUMN type VARCHAR(50) NOT NULL DEFAULT 'marketing_task'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('reminders')) {
            DB::statement("ALTER TABLE reminders MODIFY COLUMN type ENUM('pending_lead','followup','campaign_deadline','scheduled_post','marketing_task','intern_training','pending_approval','other') NOT NULL DEFAULT 'marketing_task'");
        }
    }
};
