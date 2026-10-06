<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auth_otps', function (Blueprint $table) {
            $table->id();
            $table->string('identifier')->index(); // phone or email
            $table->string('phone')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('otp', 6);
            $table->string('channel')->default('SMS'); // SMS, WHATSAPP, EMAIL
            $table->timestamp('expires_at');
            $table->boolean('used')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_otps');
    }
};
