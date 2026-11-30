<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'layanan')
            ->update(['role' => 'seller']);
    }

    public function down(): void
    {
        // The previous role represented the same seller dashboard and cannot
        // be restored safely after the roles have been merged.
    }
};
