<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserMartSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('email', 'Mart@gmail.com')->firstOrFail();

        $menus = [
            ['Bubur Ayam Spesial', 'Bubur ayam lembut dengan suwiran ayam, telur, cakwe, dan bawang goreng.', 15000, ['SEN', 'SEL', 'RAB', 'KAM', 'JUM'], 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Bubur Kacang Hijau', 'Kacang hijau manis dengan santan gurih dan aroma pandan.', 10000, ['SEN', 'RAB', 'JUM', 'SAB'], 'https://images.unsplash.com/photo-1601050690117-94f5f6fa8bd7?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Bubur Sumsum Gula Aren', 'Bubur sumsum lembut disiram saus gula aren yang harum.', 11000, ['SEL', 'KAM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Bubur Ikan Kuah Kuning', 'Bubur gurih dengan suwiran ikan dan kuah kuning rempah.', 18000, ['SEL', 'RAB', 'JUM', 'MIN'], 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Bubur Manado Sayur', 'Bubur nasi dengan jagung, labu, kangkung, dan kemangi segar.', 16000, ['SEN', 'KAM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Es Teh Manis Jumbo', 'Teh manis dingin segar dalam porsi jumbo.', 7000, ['SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Es Jeruk Peras', 'Jeruk peras segar dengan rasa manis dan asam yang seimbang.', 9000, ['SEN', 'RAB', 'JUM', 'SAB'], 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Kopi Tubruk Gula Aren', 'Kopi robusta tubruk dengan manis gula aren asli.', 10000, ['SEN', 'SEL', 'KAM', 'JUM'], 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Es Susu Cokelat', 'Susu cokelat dingin yang creamy dan disukai semua usia.', 12000, ['SEL', 'RAB', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=800&h=800&q=80'],
            ['Jus Mangga Segar', 'Jus mangga manis dari buah pilihan tanpa pemanis berlebihan.', 14000, ['RAB', 'KAM', 'JUM', 'SAB', 'MIN'], 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?auto=format&fit=crop&w=800&h=800&q=80'],
        ];

        foreach ($menus as [$name, $description, $price, $days, $imageUrl]) {
            Menu::updateOrCreate(
                ['user_id' => $seller->id, 'name' => $name],
                [
                    'description' => $description,
                    'price' => $price,
                    'category' => str_starts_with($name, 'Bubur') ? 'Bubur' : 'Minuman',
                    'image_url' => $imageUrl,
                    'stock' => 20,
                    'available' => true,
                    'days' => $days,
                ],
            );
        }
    }
}
