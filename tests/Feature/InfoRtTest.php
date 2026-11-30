<?php

namespace Tests\Feature;

use App\Models\RtContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InfoRtTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_info_rt_content(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.info-rt.store'), [
            'title' => 'Kerja Bakti Minggu Ini',
            'category' => 'Kegiatan',
            'excerpt' => 'Kerja bakti lingkungan.',
            'content' => 'Warga berkumpul pada hari Minggu pukul 07.00.',
            'status' => 'published',
            'is_pinned' => '1',
        ]);

        $response->assertRedirect(route('admin.info-rt.index'));
        $this->assertDatabaseHas('rt_contents', [
            'title' => 'Kerja Bakti Minggu Ini',
            'status' => 'published',
            'author_id' => $admin->id,
            'is_pinned' => true,
        ]);
    }

    public function test_draft_info_rt_content_is_not_public(): void
    {
        $content = RtContent::create([
            'title' => 'Draft Internal',
            'slug' => 'draft-internal',
            'category' => 'Pengumuman',
            'content' => 'Belum dipublikasikan.',
            'status' => 'draft',
            'author_id' => User::factory()->create(['role' => 'admin'])->id,
        ]);

        $this->get(route('info-rt'))
            ->assertOk()
            ->assertDontSee($content->title);
    }

    public function test_published_info_rt_content_is_public(): void
    {
        $content = RtContent::create([
            'title' => 'Pengumuman Warga',
            'slug' => 'pengumuman-warga',
            'category' => 'Pengumuman',
            'content' => 'Informasi yang sudah dipublikasikan.',
            'status' => 'published',
            'published_at' => now()->subMinute(),
            'author_id' => User::factory()->create(['role' => 'admin'])->id,
        ]);

        $this->get(route('info-rt'))
            ->assertOk()
            ->assertSee($content->title);
    }

    public function test_seller_cannot_manage_info_rt(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);

        $this->actingAs($seller)
            ->get(route('admin.info-rt.index'))
            ->assertForbidden();
    }

    public function test_future_published_info_rt_content_is_not_public(): void
    {
        $content = RtContent::create([
            'title' => 'Pengumuman Mendatang',
            'slug' => 'pengumuman-mendatang',
            'category' => 'Pengumuman',
            'content' => 'Belum waktunya tampil.',
            'status' => 'published',
            'published_at' => now()->addDay(),
            'author_id' => User::factory()->create(['role' => 'admin'])->id,
        ]);

        $this->get(route('info-rt'))
            ->assertOk()
            ->assertDontSee($content->title);
    }
}
