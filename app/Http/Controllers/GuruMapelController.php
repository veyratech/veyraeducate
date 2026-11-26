<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuruMapelController extends Controller
{
    public function index(): View
    {
        $mapel = MataPelajaran::where('school_id', auth()->user()->school_id)
            ->orderBy('nama')
            ->paginate(20);

        return view('guru.mapel.index', compact('mapel'));
    }

    public function create(): View
    {
        return view('guru.mapel.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100|unique:mata_pelajarans,nama',
            'kode'      => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $validated['school_id'] = auth()->user()->school_id;

        MataPelajaran::create($validated);

        return redirect()->route('guru.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel): View
    {
        $this->authorize('view', $mapel);

        return view('guru.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel): RedirectResponse
    {
        $this->authorize('view', $mapel);

        $validated = $request->validate([
            'nama'      => "required|string|max:100|unique:mata_pelajarans,nama,{$mapel->id}",
            'kode'      => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $mapel->update($validated);

        return redirect()->route('guru.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel): RedirectResponse
    {
        $this->authorize('view', $mapel);

        if ($mapel->nilais()->exists() || $mapel->absensis()->exists()) {
            return redirect()->back()->with('error', 'Mata pelajaran tidak dapat dihapus karena masih memiliki data nilai atau absensi.');
        }

        $mapel->delete();

        return redirect()->route('guru.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    protected function authorize(string $ability, MataPelajaran $mapel): void
    {
        if ($mapel->school_id !== auth()->user()->school_id) {
            abort(403, 'Akses ditolak.');
        }
    }
}
