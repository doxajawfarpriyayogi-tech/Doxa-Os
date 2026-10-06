<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `leads` MODIFY COLUMN `source` VARCHAR(100) NOT NULL DEFAULT 'MANUAL_LEAD'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `leads` MODIFY COLUMN `source` ENUM('META_ADS','GOOGLE_ADS','WHATSAPP_BUSINESS','WEBSITE_LANDING_PAGE','FIELD_MANUAL','REFERRAL','DIGITAL_PARTNER','EXCEL_CSV','MANUAL_LEAD') NOT NULL DEFAULT 'MANUAL_LEAD'");
    }
};
