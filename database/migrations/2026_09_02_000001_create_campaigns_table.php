<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('campaigns')) {
            Schema::create('campaigns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_id')->default(1)->constrained('businesses')->cascadeOnDelete();
                $table->string('name');
                $table->enum('platform', ['facebook', 'instagram', 'google', 'manual'])->default('facebook');
                $table->string('meta_campaign_id')->nullable()->index();
                $table->decimal('budget', 12, 2)->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->unsignedBigInteger('reach')->nullable()->default(0);
                $table->unsignedBigInteger('impressions')->nullable()->default(0);
                $table->unsignedBigInteger('clicks')->nullable()->default(0);
                $table->unsignedBigInteger('leads_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
