<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Nilai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function guruIndex(Request $request): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $query = Nilai::query()
            ->where('school_id', $schoolId)
            ->with(['siswa', 'guru', 'mataPelajaran']);

        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('jenis_nilai')) {
            $query->where('jenis_nilai', $request->jenis_nilai);
        }

        $nilais = $query->latest()->paginate(20)->withQueryString();

        $siswas = \App\Models\User::where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->orderBy('name')
            ->get();

        $mapel = MataPelajaran::where('school_id', $schoolId)->orderBy('nama')->get();

        return view('guru.nilai.index', compact('nilais', 'siswas', 'mapel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $validated = $request->validate([
            'siswa_id'     => 'required|exists:users,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'semester'     => 'required|string|max:50',
            'jenis_nilai'  => 'required|string|in:UTS,UAS,Tugas,UH,PR,Quiz',
            'nilai'        => 'required|numeric|min:0|max:100',
            'catatan'      => 'nullable|string|max:500',
        ]);

        $validated['school_id'] = $schoolId;
        $validated['guru_id'] = $user->id;

        DB::transaction(fn () => Nilai::create($validated));

        return redirect()->back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function siswaIndex(Request $request): View
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $nilais = Nilai::forSiswa($user->id, $schoolId)
            ->paginate(20)
            ->withQueryString();

        return view('siswa.nilai.index', compact('nilais'));
    }

    public function exportCsv(Request $request): Response
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $query = Nilai::query()
            ->where('school_id', $schoolId)
            ->with(['siswa', 'guru', 'mataPelajaran']);

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $nilais = $query->get();

        $filename = 'nilai_' . date('Y-m-d') . '.csv';
        $stream = fopen('php://output', 'w');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF";
        fputcsv($stream, ['№', 'Сисва', 'Преподаватель', 'Предмет', 'Вид оценки', 'Оценка', 'Семестр', 'Дата']);

        foreach ($nilais as $i => $n) {
            fputcsv($stream, [
                $i + 1,
                optional($n->siswa)->name ?? '—',
                optional($n->guru)->name ?? '—',
                optional($n->mataPelajaran)->nama ?? '—',
                $n->jenis_nilai,
                $n->nilai,
                $n->semester,
                $n->created_at->format('d.m.Y'),
            ]);
        }

        fclose($stream);
        exit;
    }
}
