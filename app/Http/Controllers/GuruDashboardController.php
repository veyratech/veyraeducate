<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Nilai;
use Illuminate\View\View;

class GuruDashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $totalSiswa = \App\Models\User::where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->count();

        $nilaiCount = Nilai::where('guru_id', $user->id)
            ->where('school_id', $schoolId)
            ->count();

        $avgNilai = Nilai::where('guru_id', $user->id)
            ->where('school_id', $schoolId)
            ->avg('nilai');

        $totalAbsensi = Absensi::where('school_id', $schoolId)
            ->count();

        $hadirCount = Absensi::where('school_id', $schoolId)
            ->where('status', 'hadir')
            ->count();

        $hadirPct = $totalAbsensi > 0 ? round(($hadirCount / $totalAbsensi) * 100, 1) : 0;

        $recentNilai = Nilai::where('guru_id', $user->id)
            ->where('school_id', $schoolId)
            ->with(['siswa', 'mataPelajaran'])
            ->latest()
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact(
            'totalSiswa',
            'nilaiCount',
            'avgNilai',
            'totalAbsensi',
            'hadirCount',
            'hadirPct',
            'recentNilai'
        ));
    }
}
