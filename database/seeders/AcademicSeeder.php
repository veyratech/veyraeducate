<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\User;
use Illuminate\Database\Seeder;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        $school = \App\Models\School::first() ?? \App\Models\School::factory()->create();
        $schoolId = $school->id;

        // --- Create teachers ---
        $guruA = User::updateOrCreate(
            ['email' => 'guru.mas@veyra.test'],
            [
                'name'         => 'Budi Santoso',
                'password'     => bcrypt('password'),
                'role'         => 'teacher',
                'school_id'    => $schoolId,
                'nuptk'        => '8877665544332211',
                'email_verified_at' => now(),
            ]
        );

        $guruB = User::updateOrCreate(
            ['email' => 'guru.neti@veyra.test'],
            [
                'name'         => 'Neti Rahayu',
                'password'     => bcrypt('password'),
                'role'         => 'teacher',
                'school_id'    => $schoolId,
                'nuptk'        => '1122334455667788',
                'email_verified_at' => now(),
            ]
        );

        // --- Create students ---
        $siswaData = [
            ['nisn' => '0012345678', 'rombel' => 'XI RPL 1'],
            ['nisn' => '0012345679', 'rombel' => 'XI RPL 1'],
            ['nisn' => '0012345680', 'rombel' => 'XI RPL 1'],
            ['nisn' => '0012345681', 'rombel' => 'XI TKJ 1'],
            ['nisn' => '0012345682', 'rombel' => 'XI TKJ 1'],
            ['nisn' => '0012345683', 'rombel' => 'XII RPL 1'],
            ['nisn' => '0012345684', 'rombel' => 'XII TKJ 1'],
        ];

        foreach ($siswaData as $idx => $s) {
            User::updateOrCreate(
                ['email' => 'siswa' . ($idx + 1) . '@student.test'],
                [
                    'name'              => 'Siswa ' . ucfirst(['andi','baya','citra','deni','evan','fira','gina'][$idx]),
                    'password'          => bcrypt('password'),
                    'role'              => 'siswa',
                    'school_id'         => $schoolId,
                    'nisn'              => $s['nisn'],
                    'rombel'            => $s['rombel'],
                    'email_verified_at' => now(),
                ]
            );
        }

        // --- Mata Pelajaran ---
        $mapelList = [
            'Pendidikan Agama dan Budi Pekerti'      => 'PAI',
            'Pendidikan Pancasila dan Kewarganegaraan' => 'PPKn',
            'Bahasa Indonesia'                        => 'BIN',
            'Matematika'                              => 'MATEK',
            'Bahasa Inggris'                          => 'BING',
            'Sejarah Indonesia'                       => 'SHI',
            'Fisika'                                  => 'FIK',
            'Kimia'                                   => 'KIM',
            'Biologi'                                 => 'BIO',
            'Ilmu Pengetahuan Sosial'                 => 'IPS',
            'Seni Budaya'                             => 'SBDA',
            'Pendidikan Jasmani, Olahraga & Kesehatan'=> 'PJOK',
            'Pemrograman Dasar'                       => 'PDAS',
            'Basis Data'                              => 'BSDA',
            'Web Programming'                         => 'WEBPR',
        ];

        foreach ($mapelList as $nama => $kode) {
            MataPelajaran::firstOrCreate(
                ['school_id' => $schoolId, 'kode' => $kode],
                ['nama' => $nama]
            );
        }

        $allMapel   = MataPelajaran::where('school_id', $schoolId)->get();
        $allSiswa   = User::where('school_id', $schoolId)->where('role', 'siswa')->get();
        $semester   = 'Ganjil 2026/2027';
        $jenisNilai = ['UTS', 'UAS', 'Tugas', 'UH'];

        // --- Nilai ---
        $nilaiCount = 0;
        foreach ($allSiswa as $siswa) {
            foreach ($allMapel as $mapel) {
                foreach ($jenisNilai as $jenis) {
                    $score = rand(55, 98);
                    Nilai::create([
                        'school_id'         => $schoolId,
                        'siswa_id'          => $siswa->id,
                        'mata_pelajaran_id' => $mapel->id,
                        'guru_id'           => $guruA->id,
                        'semester'          => $semester,
                        'jenis_nilai'       => $jenis,
                        'nilai'             => $score,
                    ]);
                    $nilaiCount++;
                }
            }
        }

        // --- Absensi (sekanjar 20 hari kerja di bulan November 2026) ---
        $absenCount = 0;
        $statuses   = ['hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'izin', 'sakit'];
        foreach ($allSiswa as $siswa) {
            for ($day = 2; $day <= 20; $day++) {
                $date = '2026-11-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                if (date('N', strtotime($date)) > 5) continue; // skip weekends

                $status = $statuses[array_rand($statuses)];
                Absensi::firstOrCreate(
                    [
                        'school_id' => $schoolId,
                        'siswa_id'  => $siswa->id,
                        'tanggal'   => $date,
                    ],
                    [
                        'status' => $status,
                    ]
                );
                $absenCount++;
            }
        }

        $this->command->info("Academic seeded: {$allMapel->count()} mapel, {$allSiswa->count()} siswa, {$nilaiCount} nilai, {$absenCount} absensi.");
    }
}
