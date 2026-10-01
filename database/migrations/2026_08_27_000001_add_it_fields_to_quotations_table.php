<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            if (!Schema::hasColumn('quotations', 'scope_of_work')) {
                $table->json('scope_of_work')->nullable();
            }
            if (!Schema::hasColumn('quotations', 'tech_stack')) {
                $table->json('tech_stack')->nullable();
            }
            if (!Schema::hasColumn('quotations', 'timeline_weeks')) {
                $table->integer('timeline_weeks')->nullable();
            }
            if (!Schema::hasColumn('quotations', 'payment_terms')) {
                $table->text('payment_terms')->nullable();
            }
            if (!Schema::hasColumn('quotations', 'deliverables')) {
                $table->text('deliverables')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropColumn([
                'scope_of_work',
                'tech_stack',
                'timeline_weeks',
                'payment_terms',
                'deliverables',
            ]);
        });
    }
};
