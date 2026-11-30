<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'kategori_layanan')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('kategori_layanan', ['servis', 'makanan'])
                    ->nullable()
                    ->after('role');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'kategori_layanan')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('kategori_layanan');
            });
        }
    }
};