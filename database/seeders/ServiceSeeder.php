<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = [
            'seller@dapurwarga' => [
                ['name' => 'Service AC & Elektronik', 'description' => 'Cuci AC, isi freon, dan perbaikan elektronik ringan dengan garansi layanan.', 'category' => 'Perbaikan Rumah', 'price' => 75000, 'price_unit' => 'Panggilan'],
                ['name' => 'Les Privat Matematika dan IPA', 'description' => 'Bimbingan belajar untuk SD dan SMP dengan jadwal sore yang fleksibel.', 'category' => 'Pendidikan & Les', 'price' => 50000, 'price_unit' => 'Sesi'],
                ['name' => 'Jasa Bersih Rumah', 'description' => 'Membantu membersihkan dan merapikan rumah dengan amanah.', 'category' => 'Rumah Tangga', 'price' => 100000, 'price_unit' => 'Panggilan'],
                ['name' => 'Potong Rambut Panggilan', 'description' => 'Cukur rambut pria dan anak-anak langsung di rumah Anda.', 'category' => 'Kecantikan', 'price' => 35000, 'price_unit' => 'Panggilan'],
                ['name' => 'Cuci Sofa dan Kasur', 'description' => 'Membersihkan sofa dan kasur dari debu serta noda membandel.', 'category' => 'Rumah Tangga', 'price' => 150000, 'price_unit' => 'Panggilan'],
            ],
            'Mart@gmail.com' => [
                ['name' => 'Antar Belanja Harian', 'description' => 'Belanja kebutuhan rumah dan antar sampai ke depan rumah warga.', 'category' => 'Belanja', 'price' => 10000, 'price_unit' => 'Panggilan'],
                ['name' => 'Paket Sembako Hemat', 'description' => 'Paket kebutuhan pokok pilihan untuk keluarga dengan harga bersahabat.', 'category' => 'Sembako', 'price' => 75000, 'price_unit' => 'Paket'],
                ['name' => 'Pesan Antar Makanan', 'description' => 'Antar menu dan minuman dari Lapak Mart ke lingkungan sekitar.', 'category' => 'Makanan', 'price' => 5000, 'price_unit' => 'Panggilan'],
                ['name' => 'Isi Ulang Galon', 'description' => 'Layanan antar-jemput galon untuk kebutuhan air minum warga.', 'category' => 'Rumah Tangga', 'price' => 8000, 'price_unit' => 'Galon'],
                ['name' => 'Kirim Paket Lingkungan', 'description' => 'Bantu antar paket dan dokumen untuk tujuan di sekitar lingkungan.', 'category' => 'Pengantaran', 'price' => 10000, 'price_unit' => 'Panggilan'],
            ],
        ];

        foreach ($sellers as $email => $services) {
            $seller = User::where('email', $email)->firstOrFail();

            foreach ($services as $service) {
                Service::updateOrCreate(
                    ['user_id' => $seller->id, 'name' => $service['name']],
                    array_merge($service, ['available' => true, 'status' => 'tersedia']),
                );
            }
        }
    }
}
