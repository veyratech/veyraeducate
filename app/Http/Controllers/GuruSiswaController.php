<?php

namespace App\Http\Controllers;

use App\Models\User;

class GuruSiswaController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        $query = User::where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->orderBy('name');

        if (request('rombel')) {
            $query->where('rombel', request('rombel'));
        }

        if (request('tingkat_kelas')) {
            $query->where('tingkat_kelas', request('tingkat_kelas'));
        }

        if (request('q')) {
            $query->where('name', 'like', '%' . request('q') . '%');
        }

        $siswas = $query->paginate(30)->withQueryString();
        $rombels = User::where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->distinct()
            ->pluck('rombel')
            ->filter()
            ->sort()
            ->values();
        $tingkats = User::where('school_id', $schoolId)
            ->where('role', 'siswa')
            ->distinct()
            ->pluck('tingkat_kelas')
            ->filter()
            ->sort()
            ->values();

        return view('guru.siswa.index', compact('siswas', 'rombels', 'tingkats'));
    }
}
