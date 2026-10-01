<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->enum('asset_type', ['DOMAIN', 'HOSTING', 'SSL', 'AMC', 'SAAS_SUBSCRIPTION']);
            $table->string('name', 191);
            $table->string('provider', 100);
            $table->date('purchase_date');
            $table->date('expiry_date');
            $table->decimal('cost_price', 10, 2)->default(0.00);
            $table->decimal('renewal_billing_amount', 10, 2);
            $table->boolean('auto_renew')->default(false);
            $table->enum('status', ['ACTIVE', 'EXPIRING_SOON', 'EXPIRED', 'RENEWED', 'CANCELLED'])->default('ACTIVE');
            $table->timestamps();

            $table->index(['expiry_date', 'status']);
        });

        Schema::create('renewal_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('maintenance_assets')->cascadeOnDelete();
            $table->enum('stage', ['30_DAYS', '15_DAYS', '3_DAYS', '1_DAY', 'EXPIRED']);
            $table->string('sent_to_email', 191);
            $table->string('sent_to_phone', 30);
            $table->enum('channel', ['EMAIL', 'WHATSAPP', 'BOTH']);
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renewal_alerts');
        Schema::dropIfExists('maintenance_assets');
    }
};
