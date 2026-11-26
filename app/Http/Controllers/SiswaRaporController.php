<?php

namespace App\Http\Controllers;

use App\Models\Raport;
use App\Models\User;

class SiswaRaporController extends Controller
{
    public function show(string $semester)
    {
        $user = auth()->user();

        $rapor = Raport::where('siswa_id', $user->id)
            ->where('school_id', $user->school_id)
            ->where('semester', $semester)
            ->firstOrFail();

        return view('siswa.rapor.show', compact('rapor', 'semester'));
    }
}
