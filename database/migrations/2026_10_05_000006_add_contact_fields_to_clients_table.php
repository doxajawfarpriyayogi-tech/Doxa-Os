<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (!Schema::hasColumn('clients', 'contact_person')) {
                $table->string('contact_person', 191)->nullable()->after('name');
            }
            if (!Schema::hasColumn('clients', 'website')) {
                $table->string('website', 191)->nullable()->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'contact_person')) {
                $table->dropColumn('contact_person');
            }
            if (Schema::hasColumn('clients', 'website')) {
                $table->dropColumn('website');
            }
        });
    }
};
