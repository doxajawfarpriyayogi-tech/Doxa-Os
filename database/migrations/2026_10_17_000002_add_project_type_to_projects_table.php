<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'project_type')) {
                $table->string('project_type', 50)->default('service')->after('client_id')->index();
            }
            if (!Schema::hasColumn('projects', 'platform_type')) {
                $table->string('platform_type', 100)->nullable()->after('project_type');
            }
            if (!Schema::hasColumn('projects', 'live_url')) {
                $table->string('live_url', 255)->nullable()->after('description');
            }
            if (!Schema::hasColumn('projects', 'app_store_url')) {
                $table->string('app_store_url', 255)->nullable()->after('live_url');
            }
            if (!Schema::hasColumn('projects', 'play_store_url')) {
                $table->string('play_store_url', 255)->nullable()->after('app_store_url');
            }
        });

        // Make client_id nullable for In-House company products
        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE `projects` MODIFY `client_id` BIGINT UNSIGNED NULL;');
        } catch (\Throwable $e) {
            // Ignore if already nullable or driver specific
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'project_type')) {
                $table->dropColumn('project_type');
            }
            if (Schema::hasColumn('projects', 'platform_type')) {
                $table->dropColumn('platform_type');
            }
            if (Schema::hasColumn('projects', 'live_url')) {
                $table->dropColumn('live_url');
            }
            if (Schema::hasColumn('projects', 'app_store_url')) {
                $table->dropColumn('app_store_url');
            }
            if (Schema::hasColumn('projects', 'play_store_url')) {
                $table->dropColumn('play_store_url');
            }
        });
    }
};
