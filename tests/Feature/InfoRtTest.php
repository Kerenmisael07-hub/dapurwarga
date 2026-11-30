<?php

namespace Tests\Feature;

use App\Models\RtContent;
use App\Models\RtGallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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

    public function test_superadmin_can_create_info_rt_content(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $response = $this->actingAs($superadmin)->post(route('admin.info-rt.store'), [
            'title' => 'Jadwal Posyandu',
            'category' => 'Kesehatan',
            'content' => 'Posyandu dibuka pada hari Sabtu.',
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('admin.info-rt.index'));
        $this->assertDatabaseHas('rt_contents', [
            'title' => 'Jadwal Posyandu',
            'status' => 'draft',
            'author_id' => $superadmin->id,
        ]);
    }

    public function test_admin_and_superadmin_dashboards_show_info_rt_summary(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        RtContent::create([
            'title' => 'Pengumuman Warga',
            'slug' => 'pengumuman-warga',
            'category' => 'Pengumuman',
            'content' => 'Info warga.',
            'status' => 'published',
            'author_id' => $admin->id,
        ]);
        RtContent::create([
            'title' => 'Draft Kegiatan',
            'slug' => 'draft-kegiatan',
            'category' => 'Kegiatan',
            'content' => 'Rencana kegiatan.',
            'status' => 'draft',
            'author_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1 terbit · 1 draft')
            ->assertSee('Pengumuman Warga');

        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $this->actingAs($superadmin)
            ->get(route('superadmin.dashboard'))
            ->assertOk()
            ->assertSee('2 total konten informasi')
            ->assertSee('Pengumuman Warga');
    }

    public function test_superadmin_can_update_publish_and_delete_info_rt_content(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $content = RtContent::create([
            'title' => 'Informasi Awal',
            'slug' => 'informasi-awal',
            'category' => 'Pengumuman',
            'content' => 'Isi awal.',
            'status' => 'draft',
            'author_id' => $superadmin->id,
        ]);

        $this->actingAs($superadmin)
            ->get(route('admin.info-rt.index'))
            ->assertOk()
            ->assertSee('Informasi Awal');

        $this->get(route('admin.info-rt.edit', $content))
            ->assertOk()
            ->assertSee('Informasi Awal');

        $this->put(route('admin.info-rt.update', $content), [
            'title' => 'Informasi Diperbarui',
            'category' => 'Kegiatan',
            'content' => 'Isi terbaru.',
            'status' => 'draft',
        ])
            ->assertRedirect(route('admin.info-rt.index'));

        $content->refresh();
        $this->assertSame('informasi-diperbarui', $content->slug);

        $this->patch(route('admin.info-rt.toggle', $content))
            ->assertRedirect();
        $this->assertDatabaseHas('rt_contents', [
            'id' => $content->id,
            'status' => 'published',
        ]);

        $this->delete(route('admin.info-rt.destroy', $content))
            ->assertRedirect();
        $this->assertDatabaseMissing('rt_contents', ['id' => $content->id]);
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
            ->assertSee($content->title)
            ->assertSee(route('info-rt.show', ['rtContent' => $content->slug]));

        $this->get(route('info-rt.show', ['rtContent' => $content->slug]))
            ->assertOk()
            ->assertSee($content->content);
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

    public function test_public_info_rt_hides_news_sections_when_no_content_is_published(): void
    {
        $this->get(route('info-rt'))
            ->assertOk()
            ->assertDontSee('Info Terbaru')
            ->assertDontSee('Berita Utama')
            ->assertDontSee('Berita Terbaru')
            ->assertDontSee('Info Lingkungan')
            ->assertDontSee('Kontak Penting')
            ->assertDontSee('Kanal Informasi');
    }

    public function test_admin_and_superadmin_can_open_gallery_management(): void
    {
        foreach (['admin', 'superadmin'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('admin.info-rt.gallery.index'))
                ->assertOk()
                ->assertSee('Tambah foto kegiatan');
        }
    }

    public function test_admin_can_upload_and_delete_a_gallery_photo(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $image = UploadedFile::fake()->image('kegiatan.png', 10, 10);

        $this->actingAs($admin)
            ->post(route('admin.info-rt.gallery.store'), ['image_upload' => $image])
            ->assertRedirect(route('admin.info-rt.gallery.index'));

        $photo = RtGallery::query()->where('image', 'like', 'uploads/info-rt/gallery/%')->firstOrFail();
        $storedImagePath = public_path($photo->getRawOriginal('image'));

        $this->assertFileExists($storedImagePath);
        $this->assertDatabaseHas('rt_gallery', ['id' => $photo->id]);

        $this->actingAs($admin)
            ->delete(route('admin.info-rt.gallery.destroy', $photo))
            ->assertRedirect();

        $this->assertDatabaseMissing('rt_gallery', ['id' => $photo->id]);
        $this->assertFileDoesNotExist($storedImagePath);
    }
}
