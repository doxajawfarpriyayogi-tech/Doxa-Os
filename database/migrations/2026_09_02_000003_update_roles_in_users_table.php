<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Change enum to VARCHAR(50) so new Head and Staff roles are supported cleanly
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'telecalling_staff'");

        // Migrate legacy role names to standard new roles
        DB::table('users')->where('role', 'telecaller')->update(['role' => 'telecalling_staff']);
        DB::table('users')->where('role', 'accountant')->update(['role' => 'accounts_staff']);
        DB::table('users')->where('role', 'sub_admin_accounts')->update(['role' => 'accounts_head']);
        DB::table('users')->where('role', 'digital_marketing')->update(['role' => 'digital_marketing_head']);
        DB::table('users')->where('role', 'developer')->update(['role' => 'backend_staff']);
    }

    public function down(): void
    {
        // No-op
    }
};
