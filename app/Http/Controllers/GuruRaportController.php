<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Raport;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class GuruRaportController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $raports = Raport::where('school_id', $schoolId)
            ->with('siswa')
            ->latest()
            ->paginate(20);

        return view('guru.raport.index', compact('raports'));
    }

    public function create(): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $siswas = User::where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->orderBy('name')
            ->get();

        $mapel = MataPelajaran::where('school_id', $schoolId)->orderBy('nama')->get();

        return view('guru.raport.create', compact('siswas', 'mapel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $validated = $request->validate([
            'siswa_id'     => 'required|exists:users,id',
            'semester'     => 'required|string|max:50',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        Raport::updateOrCreate(
            [
                'siswa_id'     => $validated['siswa_id'],
                'semester'     => $validated['semester'],
                'school_id'    => $schoolId,
            ],
            [
                'tahun_ajaran' => $validated['tahun_ajaran'],
            ]
        );

        return redirect()->route('guru.raport.index')->with('success', 'Rapor berhasil dibuat/disinkronkan.');
    }

    public function generate(string $semester, string $siswaId): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $siswa = User::where('id', $siswaId)
            ->where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->firstOrFail();

        $mapel = MataPelajaran::where('school_id', $schoolId)->orderBy('nama')->get();

        $nilaiPerMapel = [];
        foreach ($mapel as $m) {
            $nilai = Nilai::where('school_id', $schoolId)
                ->where('siswa_id', $siswa->id)
                ->where('mata_pelajaran_id', $m->id)
                ->where('semester', $semester)
                ->get();

            $avg = $nilai->isNotEmpty() ? round($nilai->avg('nilai'), 2) : null;

            $nilaiPerMapel[] = [
                'mapel'   => $m,
                'nilai'   => $nilai,
                'rata'    => $avg,
            ];
        }

        $absensi = Absensi::where('school_id', $schoolId)
            ->where('siswa_id', $siswa->id)
            ->whereMonth('tanggal', function ($q) use ($semester) {
                // Extract month from semester string like "Ganjil 2026/2027" or "Genap"
            })
            ->get();

        $hadir = $absensi->where('status', 'hadir')->count();
        $izin  = $absensi->where('status', 'izin')->count();
        $sakit = $absensi->where('status', 'sakit')->count();
        $alpha = $absensi->where('status', 'alpha')->count();
        $total = $absensi->count();

        return view('guru.raport.generate', compact(
            'siswa', 'semester', 'nilaiPerMapel',
            'hadir', 'izin', 'sakit', 'alpha', 'total'
        ));
    }

    public function preview(string $semester, string $siswaId): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $siswa = User::where('id', $siswaId)
            ->where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->firstOrFail();

        $rapor = Raport::where('siswa_id', $siswa->id)
            ->where('school_id', $schoolId)
            ->where('semester', $semester)
            ->first();

        $mapel = MataPelajaran::where('school_id', $schoolId)->orderBy('nama')->get();

        $nilaiPerMapel = [];
        foreach ($mapel as $m) {
            $nilai = Nilai::where('school_id', $schoolId)
                ->where('siswa_id', $siswa->id)
                ->where('mata_pelajaran_id', $m->id)
                ->where('semester', $semester)
                ->get();
            $avg = $nilai->isNotEmpty() ? round($nilai->avg('nilai'), 2) : null;

            $uts  = $nilai->where('jenis_nilai', 'UTS')->sum('nilai');
            $uas  = $nilai->where('jenis_nilai', 'UAS')->sum('nilai');
            $tugas = $nilai->where('jenis_nilai', 'Tugas')->sum('nilai');
            $uh   = $nilai->where('jenis_nilai', 'UH')->sum('nilai');

            $nilaiPerMapel[] = [
                'mapel'  => $m,
                'nilai'  => $nilai,
                'rata'   => $avg,
                'uts'    => round($uts / max(1, $nilai->where('jenis_nilai', 'UTS')->count()), 2),
                'uas'    => round($uas / max(1, $nilai->where('jenis_nilai', 'UAS')->count()), 2),
                'tugas'  => round($tugas / max(1, $nilai->where('jenis_nilai', 'Tugas')->count()), 2),
                'uh'     => round($uh / max(1, $nilai->where('jenis_nilai', 'UH')->count()), 2),
            ];
        }

        $absensi = Absensi::where('school_id', $schoolId)
            ->where('siswa_id', $siswa->id)
            ->get();

        $hadir = $absensi->where('status', 'hadir')->count();
        $izin  = $absensi->where('status', 'izin')->count();
        $sakit = $absensi->where('status', 'sakit')->count();
        $alpha = $absensi->where('status', 'alpha')->count();
        $total = $absensi->count();

        $pctHadir = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

        return view('guru.raport.preview', compact(
            'siswa', 'semester', 'rapor', 'nilaiPerMapel',
            'hadir', 'izin', 'sakit', 'alpha', 'total', 'pctHadir'
        ));
    }

    public function exportCsv(string $semester, string $siswaId): RedirectResponse
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $siswa = User::where('id', $siswaId)
            ->where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->firstOrFail();

        $mapel = MataPelajaran::where('school_id', $schoolId)->orderBy('nama')->get();

        $rows = [['No', 'NAMA SISWA', 'NISN', 'KELAS', 'MAPEL', 'UTS', 'UAS', 'TUGAS', 'UH', 'RATA-RATA']];

        foreach ($mapel as $i => $m) {
            $nilai = Nilai::where('school_id', $schoolId)
                ->where('siswa_id', $siswa->id)
                ->where('mata_pelajaran_id', $m->id)
                ->where('semester', $semester)
                ->get();

            $uts  = $nilai->where('jenis_nilai', 'UTS')->avg('nilai') ?: '-';
            $uas  = $nilai->where('jenis_nilai', 'UAS')->avg('nilai') ?: '-';
            $tgs  = $nilai->where('jenis_nilai', 'Tugas')->avg('nilai') ?: '-';
            $uh   = $nilai->where('jenis_nilai', 'UH')->avg('nilai') ?: '-';
            $avg  = $nilai->isNotEmpty() ? round($nilai->avg('nilai'), 2) : '-';

            $rows[] = [
                $i + 1,
                $siswa->name,
                $siswa->nisn ?? '-',
                $siswa->rombel ?? '-',
                $m->nama,
                $uts,
                $uas,
                $tgs,
                $uh,
                $avg,
            ];
        }

        $filename = 'rapor_' . str_replace([' ', '/'], ['_', '-'], $semester) . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $siswa->name) . '.csv';
        $stream   = fopen('php://output', 'w');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF";

        foreach ($rows as $row) {
            echo implode(',', array_map(function ($v) { return '"' . str_replace('"', '""', $v) . '"'; }, $row)) . PHP_EOL;
        }
        fclose($stream);
        exit;
    }

    public function exportPdf(string $semester, string $siswaId): Response
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $siswa = User::where('id', $siswaId)
            ->where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->firstOrFail();

        $mapel = MataPelajaran::where('school_id', $schoolId)->orderBy('nama')->get();

        $nilaiPerMapel = [];
        foreach ($mapel as $m) {
            $nilai = Nilai::where('school_id', $schoolId)
                ->where('siswa_id', $siswa->id)
                ->where('mata_pelajaran_id', $m->id)
                ->where('semester', $semester)
                ->get();
            $avg = $nilai->isNotEmpty() ? round($nilai->avg('nilai'), 2) : null;

            $uts   = $nilai->where('jenis_nilai', 'UTS')->sum('nilai');
            $uas   = $nilai->where('jenis_nilai', 'UAS')->sum('nilai');
            $tugas = $nilai->where('jenis_nilai', 'Tugas')->sum('nilai');
            $uh    = $nilai->where('jenis_nilai', 'UH')->sum('nilai');

            $nilaiPerMapel[] = [
                'mapel' => $m,
                'nilai' => $nilai,
                'rata'  => $avg,
                'uts'   => round($uts / max(1, $nilai->where('jenis_nilai', 'UTS')->count()), 2),
                'uas'   => round($uas / max(1, $nilai->where('jenis_nilai', 'UAS')->count()), 2),
                'tugas' => round($tugas / max(1, $nilai->where('jenis_nilai', 'Tugas')->count()), 2),
                'uh'    => round($uh / max(1, $nilai->where('jenis_nilai', 'UH')->count()), 2),
            ];
        }

        $absensi = Absensi::where('school_id', $schoolId)
            ->where('siswa_id', $siswa->id)
            ->get();

        $hadir = $absensi->where('status', 'hadir')->count();
        $izin  = $absensi->where('status', 'izin')->count();
        $sakit = $absensi->where('status', 'sakit')->count();
        $alpha = $absensi->where('status', 'alpha')->count();
        $total = $absensi->count();
        $pctHadir = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

        $pdf = Pdf::loadView('guru.raport.pdf', compact(
            'siswa', 'semester', 'nilaiPerMapel',
            'hadir', 'izin', 'sakit', 'alpha', 'total', 'pctHadir'
        ));

        $filename = 'rapor_' . str_replace([' ', '/'], ['_', '-'], $semester) . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $siswa->name) . '.pdf';

        return $pdf->download($filename);
    }
}
