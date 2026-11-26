<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\User;

class SiswaDashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $nilaiTerbaru = Nilai::where('siswa_id', $user->id)
            ->where('school_id', $schoolId)
            ->with('mataPelajaran')
            ->latest()
            ->limit(5)
            ->get();

        $absensiTerbaru = Absensi::where('siswa_id', $user->id)
            ->where('school_id', $schoolId)
            ->latest()
            ->limit(5)
            ->get();

        $rataRataNilai = Nilai::where('siswa_id', $user->id)
            ->where('school_id', $schoolId)
            ->avg('nilai');

        $totalHadir = Absensi::where('siswa_id', $user->id)
            ->where('school_id', $schoolId)
            ->where('status', 'hadir')
            ->count();

        $totalAbsensi = Absensi::where('siswa_id', $user->id)
            ->where('school_id', $schoolId)
            ->count();

        $kehadiranPersen = $totalAbsensi > 0
            ? round(($totalHadir / $totalAbsensi) * 100, 1)
            : 0;

        return view('siswa.dashboard', compact(
            'nilaiTerbaru',
            'absensiTerbaru',
            'rataRataNilai',
            'totalHadir',
            'totalAbsensi',
            'kehadiranPersen'
        ));
    }
}
