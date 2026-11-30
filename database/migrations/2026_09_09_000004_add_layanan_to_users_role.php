<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('superadmin', 'admin', 'seller', 'layanan') NOT NULL DEFAULT 'seller'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' && Schema::hasTable('users')) {
            DB::statement("ALTER TABLE users MODIFY role ENUM('superadmin', 'admin', 'seller') NOT NULL DEFAULT 'seller'");
        }
    }
};