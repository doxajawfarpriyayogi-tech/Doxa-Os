<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `call_logs` MODIFY COLUMN `outcome` VARCHAR(100) NOT NULL DEFAULT 'INTERESTED'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `call_logs` MODIFY COLUMN `outcome` ENUM('INTERESTED','QUOTATION_REQUESTED','FOLLOW_UP_SCHEDULED','BUSY_CALL_LATER','NOT_REACHABLE','WRONG_NUMBER','NOT_INTERESTED','CONVERTED') NOT NULL DEFAULT 'INTERESTED'");
    }
};
