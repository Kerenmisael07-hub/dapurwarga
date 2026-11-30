<?php

namespace Database\Seeders;

use App\Models\RtContent;
use App\Models\User;
use Illuminate\Database\Seeder;

class RtContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@dapurwarga')->firstOrFail();

        $contents = [
            [
                'title' => 'Kerja Bakti Rutin Lingkungan',
                'slug' => 'kerja-bakti-rutin-lingkungan',
                'category' => 'Kebersihan',
                'excerpt' => 'Mari menjaga lingkungan tetap bersih dan nyaman bersama-sama.',
                'content' => 'Kerja bakti rutin akan dilaksanakan pada hari Minggu pukul 07.00 WIB. Warga diharapkan membawa alat kebersihan masing-masing dan berkumpul di pos RT.',
                'status' => 'published',
                'is_pinned' => true,
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Jadwal Posyandu Bulan Ini',
                'slug' => 'jadwal-posyandu-bulan-ini',
                'category' => 'Kesehatan',
                'excerpt' => 'Informasi jadwal pemeriksaan balita dan lansia untuk warga.',
                'content' => 'Posyandu akan dilaksanakan pada tanggal 15 pukul 09.00 WIB di balai warga. Silakan membawa buku kesehatan dan kartu identitas peserta.',
                'status' => 'published',
                'is_pinned' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Pembayaran Iuran Bulanan',
                'slug' => 'pembayaran-iuran-bulanan',
                'category' => 'Layanan Warga',
                'excerpt' => 'Pengingat pembayaran iuran kebersihan dan keamanan lingkungan.',
                'content' => 'Pembayaran iuran bulanan dapat dilakukan melalui bendahara RT paling lambat tanggal 20 setiap bulan. Terima kasih atas partisipasi seluruh warga.',
                'status' => 'published',
                'is_pinned' => false,
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Rapat Koordinasi Warga',
                'slug' => 'rapat-koordinasi-warga',
                'category' => 'Kegiatan',
                'excerpt' => 'Rapat koordinasi membahas kegiatan lingkungan dan pelayanan warga.',
                'content' => 'Rapat koordinasi warga akan dilaksanakan pada Sabtu malam pukul 19.30 WIB di balai RT. Perwakilan setiap keluarga diharapkan hadir.',
                'status' => 'published',
                'is_pinned' => false,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Imbauan Menjaga Keamanan Rumah',
                'slug' => 'imbauan-menjaga-keamanan-rumah',
                'category' => 'Keamanan',
                'excerpt' => 'Mari meningkatkan kewaspadaan dan menjaga keamanan lingkungan.',
                'content' => 'Warga diimbau memastikan pintu dan jendela terkunci saat meninggalkan rumah. Segera laporkan kejadian mencurigakan kepada petugas keamanan atau pengurus RT.',
                'status' => 'published',
                'is_pinned' => false,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Jadwal Pengangkutan Sampah',
                'slug' => 'jadwal-pengangkutan-sampah',
                'category' => 'Kebersihan',
                'excerpt' => 'Perubahan jadwal pengangkutan sampah selama masa perawatan kendaraan.',
                'content' => 'Pengangkutan sampah sementara dilakukan setiap Senin, Rabu, dan Jumat mulai pukul 06.00 WIB. Mohon sampah diletakkan di tempat yang telah ditentukan.',
                'status' => 'published',
                'is_pinned' => false,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Pendataan Warga Pendatang',
                'slug' => 'pendataan-warga-pendatang',
                'category' => 'Administrasi',
                'excerpt' => 'Pendataan diperlukan untuk memperbarui administrasi dan layanan warga.',
                'content' => 'Warga yang baru tinggal di lingkungan RT dimohon melapor kepada pengurus RT dengan membawa identitas diri dan dokumen pendukung yang diperlukan.',
                'status' => 'published',
                'is_pinned' => false,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Layanan Pengaduan Warga',
                'slug' => 'layanan-pengaduan-warga',
                'category' => 'Layanan Warga',
                'excerpt' => 'Salurkan saran dan pengaduan lingkungan melalui kanal resmi RT.',
                'content' => 'Saran dan pengaduan dapat disampaikan melalui halaman Info RT atau kepada pengurus lingkungan. Sertakan lokasi dan penjelasan agar laporan dapat ditindaklanjuti.',
                'status' => 'published',
                'is_pinned' => false,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Persiapan Menghadapi Musim Hujan',
                'slug' => 'persiapan-menghadapi-musim-hujan',
                'category' => 'Pengumuman',
                'excerpt' => 'Beberapa langkah yang perlu dilakukan warga untuk mencegah genangan.',
                'content' => 'Warga dimohon membersihkan selokan di sekitar rumah dan memastikan saluran air tidak tersumbat. Informasikan kepada pengurus RT apabila ditemukan titik rawan genangan.',
                'status' => 'draft',
                'is_pinned' => false,
                'published_at' => null,
            ],
            [
                'title' => 'Dokumentasi Kegiatan Warga',
                'slug' => 'dokumentasi-kegiatan-warga',
                'category' => 'Kegiatan',
                'excerpt' => 'Dokumentasi kegiatan warga yang telah selesai dilaksanakan.',
                'content' => 'Dokumentasi kegiatan warga akan diperbarui setelah seluruh foto dan catatan kegiatan dikumpulkan oleh panitia.',
                'status' => 'archived',
                'is_pinned' => false,
                'published_at' => now()->subMonth(),
            ],
        ];

        foreach ($contents as $content) {
            $content['image'] = match ($content['category']) {
                'Kesehatan' => 'images/info-rt-health.svg',
                'Keamanan' => 'images/info-rt-safety.svg',
                default => 'images/info-rt-community.svg',
            };

            RtContent::updateOrCreate(
                ['slug' => $content['slug']],
                array_merge($content, [
                    'author_id' => $admin->id,
                    'updated_by' => $admin->id,
                ]),
            );
        }
    }
}
