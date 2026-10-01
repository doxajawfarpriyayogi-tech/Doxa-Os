<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_masters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('name', 191);
            $table->string('category', 100);
            $table->decimal('default_price', 12, 2)->default(0.00);
            $table->string('hsn_sac_code', 30)->nullable();
            $table->decimal('default_gst_rate', 5, 2)->default(18.00);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->enum('source', [
                'META_ADS',
                'GOOGLE_ADS',
                'WHATSAPP_BUSINESS',
                'WEBSITE_LANDING_PAGE',
                'FIELD_MANUAL',
                'REFERRAL',
                'DIGITAL_PARTNER',
                'EXCEL_CSV',
                'MANUAL_LEAD'
            ])->default('MANUAL_LEAD');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('partner_id')->nullable();
            $table->string('name', 191);
            $table->string('company_name', 191)->nullable();
            $table->string('phone', 30);
            $table->string('email', 191)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->text('requirement_notes')->nullable();
            $table->decimal('budget_estimate', 12, 2)->nullable();
            $table->enum('stage', [
                'NEW',
                'CONTACTED',
                'REQUIREMENT_COLLECTED',
                'QUOTATION_SENT',
                'NEGOTIATION',
                'CONVERTED_WON',
                'LOST'
            ])->default('NEW');
            $table->enum('temperature', ['COLD', 'WARM', 'HOT'])->default('WARM');
            $table->boolean('is_duplicate')->default(false);
            $table->unsignedBigInteger('converted_client_id')->nullable();
            $table->timestamps();

            $table->index('phone');
            $table->index(['business_id', 'stage']);
        });

        Schema::create('lead_timelines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 50);
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_timelines');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('service_masters');
    }
};
