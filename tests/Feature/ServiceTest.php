<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_available_services_are_visible_on_public_page(): void
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'is_active' => true,
            'nama_lapak' => 'Lapak Keren',
            'no_wa' => '081234567890',
        ]);
        $active = Service::create([
            'user_id' => $seller->id,
            'name' => 'Service Elektronik',
            'category' => 'Perbaikan Rumah',
            'description' => 'Perbaikan alat elektronik warga.',
            'available' => true,
        ]);
        Service::create([
            'user_id' => $seller->id,
            'name' => 'Layanan Tidak Aktif',
            'category' => 'Lainnya',
            'available' => false,
        ]);

        $this->get(route('layanan'))
            ->assertOk()
            ->assertSee($active->name)
            ->assertSee($seller->nama_lapak)
            ->assertDontSee('Layanan Tidak Aktif');
    }

    public function test_services_from_inactive_seller_are_not_visible(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => false]);
        Service::create([
            'user_id' => $seller->id,
            'name' => 'Layanan Seller Nonaktif',
            'category' => 'Lainnya',
            'available' => true,
        ]);

        $this->get(route('layanan'))
            ->assertOk()
            ->assertDontSee('Layanan Seller Nonaktif');
    }
}
