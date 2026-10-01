<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name', 191);
            $table->string('legal_name', 191)->nullable();
            $table->string('logo_path', 255)->nullable();
            $table->string('email', 191);
            $table->string('phone', 30);
            $table->string('website', 191)->nullable();
            $table->string('address_line1', 255);
            $table->string('address_line2', 255)->nullable();
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('state_code', 10);
            $table->string('pincode', 20);
            $table->enum('gst_mode', ['GST_REGISTERED', 'NON_GST'])->default('GST_REGISTERED');
            $table->string('gstin', 30)->nullable();
            $table->string('pan_number', 20)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_no', 50)->nullable();
            $table->string('bank_ifsc', 20)->nullable();
            $table->string('bank_branch', 100)->nullable();
            $table->string('upi_id', 100)->nullable();
            $table->string('upi_qr_path', 255)->nullable();
            $table->string('invoice_prefix', 30)->default('INV/');
            $table->string('quotation_prefix', 30)->default('QT/');
            $table->unsignedInteger('next_invoice_number')->default(1);
            $table->unsignedInteger('next_quotation_number')->default(1);
            $table->string('seal_signature_path', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
