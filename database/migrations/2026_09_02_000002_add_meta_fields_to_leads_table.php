<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'meta_leadgen_id')) {
                $table->string('meta_leadgen_id', 100)->nullable()->unique()->after('business_id');
            }
            if (!Schema::hasColumn('leads', 'meta_ad_id')) {
                $table->string('meta_ad_id', 100)->nullable()->after('meta_leadgen_id');
            }
            if (!Schema::hasColumn('leads', 'meta_form_id')) {
                $table->string('meta_form_id', 100)->nullable()->after('meta_ad_id');
            }
            if (!Schema::hasColumn('leads', 'meta_page_id')) {
                $table->string('meta_page_id', 100)->nullable()->after('meta_form_id');
            }
            if (!Schema::hasColumn('leads', 'campaign_id')) {
                $table->foreignId('campaign_id')->nullable()->after('meta_page_id')->constrained('campaigns')->nullOnDelete();
            }
            if (!Schema::hasColumn('leads', 'raw_field_data')) {
                $table->json('raw_field_data')->nullable()->after('requirement_notes');
            }
            if (!Schema::hasColumn('leads', 'lead_created_time')) {
                $table->timestamp('lead_created_time')->nullable()->after('converted_client_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'campaign_id')) {
                $table->dropForeign(['campaign_id']);
                $table->dropColumn('campaign_id');
            }
            $columnsToDrop = [
                'meta_leadgen_id',
                'meta_ad_id',
                'meta_form_id',
                'meta_page_id',
                'raw_field_data',
                'lead_created_time',
            ];
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('leads', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
