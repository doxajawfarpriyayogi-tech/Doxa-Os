<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            if (!Schema::hasColumn('follow_ups', 'channel')) {
                $table->string('channel', 50)->default('CALL')->nullable()->after('scheduled_at');
            }
            if (!Schema::hasColumn('follow_ups', 'remarks')) {
                $table->text('remarks')->nullable()->after('note');
            }
            $table->text('note')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            if (Schema::hasColumn('follow_ups', 'channel')) {
                $table->dropColumn('channel');
            }
            if (Schema::hasColumn('follow_ups', 'remarks')) {
                $table->dropColumn('remarks');
            }
        });
    }
};
