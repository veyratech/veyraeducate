<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function guruIndex(Request $request): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $query = Absensi::query()
            ->where('school_id', $schoolId)
            ->with(['siswa', 'mataPelajaran']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensis = $query->latest()->paginate(20)->withQueryString();

        $siswas = \App\Models\User::where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->orderBy('name')
            ->get();

        $mapel = MataPelajaran::where('school_id', $schoolId)->orderBy('nama')->get();

        return view('guru.absensi.index', compact('absensis', 'siswas', 'mapel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $validated = $request->validate([
            'siswa_id'            => 'required|exists:users,id',
            'tanggal'             => 'required|date',
            'status'              => 'required|in:hadir,izin,sakit,alpha',
            'keterangan'          => 'nullable|string|max:255',
        ]);

        $validated['school_id'] = $schoolId;

        DB::transaction(fn () => Absensi::create($validated));

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }

    public function siswaIndex(): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $absensi = Absensi::forSiswa($user->id, $schoolId)
            ->paginate(20);

        return view('siswa.absensi.index', compact('absensi'));
    }

    public function exportCsv(Request $request): Response
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $query = Absensi::query()
            ->where('school_id', $schoolId)
            ->with(['siswa']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $absensis = $query->get();

        $filename = 'absensi_' . date('Y-m-d') . '.csv';
        $stream = fopen('php://output', 'w');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF";
        fputcsv($stream, ['№', 'Сисва', 'Дата', 'Статус', 'Комментарий']);

        foreach ($absensis as $i => $a) {
            fputcsv($stream, [
                $i + 1,
                optional($a->siswa)->name ?? '—',
                $a->tanggal->format('d.m.Y'),
                ucfirst($a->status),
                $a->keterangan ?? '—',
            ]);
        }

        fclose($stream);
        exit;
    }
}
