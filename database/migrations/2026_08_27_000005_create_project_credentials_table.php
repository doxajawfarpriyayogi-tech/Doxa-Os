<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('project_credentials')) {
            Schema::create('project_credentials', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
                $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
                $table->string('title', 150); // e.g. "Figma UI/UX File", "GitHub Repo", "AWS Console", "Staging Server SSH"
                $table->enum('category', ['design', 'repository', 'staging', 'production', 'credentials', 'build_files'])->default('credentials');
                $table->string('url_or_host', 255)->nullable();
                $table->string('username_or_key', 255)->nullable();
                $table->text('encrypted_password_or_token')->nullable(); // encrypted with Laravel Crypt
                $table->text('notes')->nullable();
                $table->boolean('is_confidential')->default(false);
                $table->foreignId('created_by_id')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_credentials');
    }
};
