<?php

namespace Database\Seeders;

use App\Models\MarketplaceApp;
use App\Models\User;
use Illuminate\Database\Seeder;

class MarketplaceAppSeeder extends Seeder
{
    public function run(): void
    {
        $developer = User::where('role', User::ROLE_DEVELOPER)->first();

        if (! $developer) {
            $this->command?->warn('Developer user tidak ditemukan. Jalankan DeveloperUserSeeder terlebih dahulu.');
            return;
        }

        $apps = [
            [
                'name' => 'E-Library Digital Sekolah',
                'slug' => 'elibrary-digital',
                'description' => 'Perpustakaan digital sekolah dengan katalog e-book, peminjaman online, dan manajemen stok buku secara terintegrasi.',
                'category' => 'perpustakaan',
                'icon' => 'book-open',
                'access_url' => null,
                'demo_url' => 'https://demo.veyraeducate.test/elibrary',
                'documentation_url' => 'https://docs.veyraeducate.test/elibrary',
                'price_idr' => 1500000,
                'revenue_share_percent' => 80,
                'status' => 'approved',
                'approved_by' => null,
                'approved_at' => null,
            ],
            [
                'name' => 'Quiz Interaktif Kelas',
                'slug' => 'quiz-interaktif',
                'description' => 'Aplikasi kuis kelas dengan leaderboard, timer, dan randomisasi soal untuk penguatan pembelajaran.',
                'category' => 'akademik',
                'icon' => 'calculator',
                'access_url' => null,
                'demo_url' => 'https://demo.veyraeducate.test/quiz',
                'documentation_url' => null,
                'price_idr' => 0,
                'revenue_share_percent' => 85,
                'status' => 'approved',
                'approved_by' => null,
                'approved_at' => null,
            ],
            [
                'name' => 'Jadwal Pengumuman Digital',
                'slug' => 'pengumuman-digital',
                'description' => 'Papan pengumuman digital terintegrasi dengan notifikasi WhatsApp kepada wali murid dan siswa.',
                'category' => 'komunikasi',
                'icon' => 'mail',
                'access_url' => null,
                'demo_url' => null,
                'documentation_url' => 'https://docs.veyraeducate.test/pengumuman',
                'price_idr' => 750000,
                'revenue_share_percent' => 75,
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
            ],
            [
                'name' => 'Catatan Perkembangan Siswa',
                'slug' => 'catatan-siswa',
                'description' => 'Catatan harian perkembangan siswa yang dapat diakses oleh guru dan orang tua melalui portal.',
                'category' => 'kesiswaan',
                'icon' => 'document-text',
                'access_url' => null,
                'demo_url' => null,
                'documentation_url' => null,
                'price_idr' => 1200000,
                'revenue_share_percent' => 80,
                'status' => 'rejected',
                'approved_by' => null,
                'approved_at' => null,
                'rejection_reason' => 'Fitur sinkronisasi ke portal orang tua belum tersedia. Harap lengkapi dokumentasi API sebelum diajukan ulang.',
            ],
        ];

        foreach ($apps as $data) {
            MarketplaceApp::query()->updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['developer_id' => $developer->id]),
            );
        }

        $this->command?->info('Sample marketplace apps created.');
    }
}
