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
                ['name' => 'Service AC & Elektronik', 'description' => 'Cuci AC, isi freon, dan perbaikan elektronik ringan dengan garansi layanan.', 'category' => 'Perbaikan Rumah', 'price' => 'Mulai Rp 75.000'],
                ['name' => 'Les Privat Matematika dan IPA', 'description' => 'Bimbingan belajar untuk SD dan SMP dengan jadwal sore yang fleksibel.', 'category' => 'Pendidikan & Les', 'price' => 'Rp 50.000 / sesi'],
                ['name' => 'Jasa Bersih Rumah', 'description' => 'Membantu membersihkan dan merapikan rumah dengan amanah.', 'category' => 'Rumah Tangga', 'price' => 'Mulai Rp 100.000'],
                ['name' => 'Potong Rambut Panggilan', 'description' => 'Cukur rambut pria dan anak-anak langsung di rumah Anda.', 'category' => 'Kecantikan', 'price' => 'Mulai Rp 35.000'],
                ['name' => 'Cuci Sofa dan Kasur', 'description' => 'Membersihkan sofa dan kasur dari debu serta noda membandel.', 'category' => 'Rumah Tangga', 'price' => 'Mulai Rp 150.000'],
            ],
            'Mart@gmail.com' => [
                ['name' => 'Antar Belanja Harian', 'description' => 'Belanja kebutuhan rumah dan antar sampai ke depan rumah warga.', 'category' => 'Belanja', 'price' => 'Mulai Rp 10.000'],
                ['name' => 'Paket Sembako Hemat', 'description' => 'Paket kebutuhan pokok pilihan untuk keluarga dengan harga bersahabat.', 'category' => 'Sembako', 'price' => 'Mulai Rp 75.000'],
                ['name' => 'Pesan Antar Makanan', 'description' => 'Antar menu dan minuman dari Lapak Mart ke lingkungan sekitar.', 'category' => 'Makanan', 'price' => 'Mulai Rp 5.000'],
                ['name' => 'Isi Ulang Galon', 'description' => 'Layanan antar-jemput galon untuk kebutuhan air minum warga.', 'category' => 'Rumah Tangga', 'price' => 'Rp 8.000 / galon'],
                ['name' => 'Kirim Paket Lingkungan', 'description' => 'Bantu antar paket dan dokumen untuk tujuan di sekitar lingkungan.', 'category' => 'Pengantaran', 'price' => 'Mulai Rp 10.000'],
            ],
        ];

        foreach ($sellers as $email => $services) {
            $seller = User::where('email', $email)->firstOrFail();

            foreach ($services as $service) {
                Service::updateOrCreate(
                    ['user_id' => $seller->id, 'name' => $service['name']],
                    array_merge($service, ['available' => true]),
                );
            }
        }
    }
}
