<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('email', 'seller@dapurwarga')->firstOrFail();

        $menus = [
            ['Nasi Kuning Komplit', 'Nasi kuning dengan ayam suwir, telur, orek tempe, dan sambal.', 18000, 'Sarapan', ['SEN', 'SEL', 'RAB', 'KAM', 'JUM'], 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Bubur Ayam Kampung', 'Bubur ayam hangat dengan suwiran ayam, cakwe, dan daun bawang.', 14000, 'Sarapan', ['SEN', 'RAB', 'JUM', 'SAB'], 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Lontong Sayur Betawi', 'Lontong lembut dengan kuah santan gurih, telur, dan kerupuk.', 16000, 'Sarapan', ['SEL', 'KAM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Paket Nasi Liwet', 'Nasi liwet wangi dengan ayam goreng, tahu, lalapan, dan sambal.', 22000, 'Makan Siang', ['SEN', 'SEL', 'KAM', 'JUM'], 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Ayam Bakar Madu', 'Ayam bakar dengan bumbu madu manis gurih dan sambal kecap.', 25000, 'Lauk Pauk', ['SEN', 'RAB', 'JUM', 'SAB'], 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Ikan Goreng Sambal Matah', 'Ikan goreng renyah disajikan dengan sambal matah segar.', 24000, 'Lauk Pauk', ['SEL', 'KAM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Rendang Daging Rumahan', 'Daging sapi empuk dengan bumbu rempah khas rumahan.', 30000, 'Lauk Pauk', ['SEN', 'RAB', 'KAM', 'MIN'], 'https://images.unsplash.com/photo-1601050690117-94f5f6fa8bd7?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Capcay Kuah Segar', 'Campuran sayuran segar dengan kuah gurih dan bakso ikan.', 17000, 'Makan Siang', ['SEN', 'SEL', 'RAB', 'JUM'], 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Mie Goreng Jawa', 'Mie goreng dengan telur, ayam, sayuran, dan taburan bawang goreng.', 16000, 'Makan Siang', ['SEL', 'KAM', 'JUM', 'SAB'], 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Soto Ayam Lamongan', 'Soto ayam berkuah gurih dengan koya, telur, dan perasan jeruk.', 18000, 'Makan Siang', ['SEN', 'RAB', 'JUM', 'MIN'], 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Risoles Mayo', 'Risoles renyah berisi smoked beef, telur, dan mayones.', 5000, 'Cemilan', ['SEN', 'SEL', 'RAB', 'KAM', 'JUM'], 'https://images.unsplash.com/photo-1626776876729-bab4369a5a5a?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Pisang Cokelat Lumer', 'Pisang goreng renyah dengan isian cokelat yang lumer.', 12000, 'Cemilan', ['SEN', 'RAB', 'JUM', 'SAB'], 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Cireng Bumbu Rujak', 'Cireng kenyal dengan bumbu rujak pedas manis.', 10000, 'Cemilan', ['SEL', 'KAM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1625398407796-82650a8c0f1f?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Tahu Walik Ayam', 'Tahu goreng renyah dengan isian adonan ayam berbumbu.', 13000, 'Cemilan', ['SEN', 'SEL', 'KAM', 'JUM'], 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Klepon Gula Aren', 'Klepon kenyal berisi gula aren dan dibalut kelapa parut.', 10000, 'Cemilan', ['RAB', 'JUM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Es Teh Lemon', 'Teh dingin segar dengan perasan lemon dan es batu.', 8000, 'Minuman', ['SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Es Kopi Susu Gula Aren', 'Kopi susu creamy dengan manis gula aren khas.', 15000, 'Minuman', ['SEN', 'SEL', 'KAM', 'JUM', 'SAB'], 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Jus Alpukat Cokelat', 'Jus alpukat lembut dengan susu dan saus cokelat.', 17000, 'Minuman', ['SEL', 'RAB', 'JUM', 'MIN'], 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Es Cendol Dawet', 'Cendol lembut dengan santan dan gula aren yang harum.', 12000, 'Minuman', ['RAB', 'KAM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Wedang Jahe Susu', 'Minuman jahe hangat dengan susu dan gula aren.', 10000, 'Minuman', ['SEN', 'SEL', 'RAB', 'KAM', 'MIN'], 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=800&h=800&q=80'],
        ];

        foreach ($menus as [$name, $description, $price, $category, $days, $imageUrl]) {
            Menu::updateOrCreate(
                ['user_id' => $seller->id, 'name' => $name],
                [
                    'description' => $description,
                    'price' => $price,
                    'category' => $category,
                    'image_url' => $imageUrl,
                    'stock' => 20,
                    'available' => true,
                    'days' => $days,
                ],
            );
        }
    }
}
