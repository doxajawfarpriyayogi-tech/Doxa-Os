<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            if (!Schema::hasColumn('staff_attendance', 'device_status')) {
                $table->enum('device_status', ['ONLINE', 'IDLE', 'OFFLINE'])
                    ->default('OFFLINE')
                    ->after('status');
            }
            if (!Schema::hasColumn('staff_attendance', 'is_session_closed')) {
                $table->boolean('is_session_closed')
                    ->default(false)
                    ->after('device_status');
            }
            if (!Schema::hasColumn('staff_attendance', 'last_source')) {
                $table->string('last_source', 30)
                    ->nullable()
                    ->after('login_device');
            }
        });
    }

    public function down(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            $cols = array_filter(
                ['device_status', 'is_session_closed', 'last_source'],
                fn ($c) => Schema::hasColumn('staff_attendance', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
