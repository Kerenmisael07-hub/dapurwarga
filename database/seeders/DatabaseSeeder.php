<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@dapurwarga',
                'role' => 'superadmin',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@dapurwarga',
                'role' => 'admin',
            ],
            [
                'name' => 'Seller',
                'email' => 'seller@dapurwarga',
                'role' => 'seller',
                'nama_lapak' => 'Dapur Keren',
                'no_wa' => '081356733258',
            ],
            [
                'name' => 'Seller Layanan',
                'email' => 'layanan@dapurwarga',
                'role' => 'seller',
                'kategori_layanan' => 'servis',
            ],
            [
                'name' => 'Mart',
                'email' => 'Mart@gmail.com',
                'role' => 'seller',
                'nama_lapak' => 'Lapak Mart',
                'no_wa' => '081234567890',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'is_active' => true,
                    'kategori_layanan' => $user['kategori_layanan'] ?? null,
                    'nama_lapak' => $user['nama_lapak'] ?? null,
                    'no_wa' => $user['no_wa'] ?? null,
                    'password' => 'password',
                    'email_verified_at' => now(),
                ],
            );
        }

        $this->call(RtContentSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(UserMartSeeder::class);
        $this->call(ServiceSeeder::class);
    }
}
