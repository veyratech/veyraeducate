<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DapodikController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $school = $user->school;

        if (! $school) {
            return redirect()->route('dashboard')->with('error', 'Sekolah tidak ditemukan.');
        }

        $siswaCount = User::where('school_id', $school->id)
            ->where('role', User::ROLE_SISWA)
            ->count();

        $guruCount = User::where('school_id', $school->id)
            ->where('role', User::ROLE_TEACHER)
            ->count();

        return view('school.dapodik.index', compact('school', 'siswaCount', 'guruCount'));
    }

    /**
     * Import siswa dari CSV Dapodik.
     */
    public function importSiswa(Request $request): RedirectResponse
    {
        $user = $request->user();
        $school = $user->school;

        if (! $school || ! $user->canManageSchoolProfile()) {
            abort(403, 'Anda tidak memiliki akses ke fitur ini.');
        }

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('file')->getRealPath();
        if (($handle = fopen($path, 'r')) === false) {
            return back()->withErrors(['file' => 'Gagal membaca berkas CSV.']);
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return back()->withErrors(['file' => 'Berkas CSV kosong atau tidak valid.']);
        }

        $imported = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (empty(array_filter($row))) {
                continue;
            }

            $data = array_combine($header, $row);
            if ($data === false) {
                continue;
            }

            $nisn = trim($data['NISN'] ?? '');
            $nama = trim($data['Nama Siswa'] ?? '');
            $email = trim($data['Email'] ?? '');
            if ($email === '') {
                $email = strtolower($nisn).'@sekolah.local';
            }

            if ($nisn === '' || $nama === '') {
                $errors[] = 'Baris melewati: NISN atau Nama Siswa kosong.';
                continue;
            }

            if (User::where('school_id', $school->id)->where('nisn', $nisn)->exists()) {
                $errors[] = "NISN {$nisn} sudah terdaftar.";
                continue;
            }

            User::create([
                'school_id' => $school->id,
                'name' => $nama,
                'email' => $email,
                'role' => User::ROLE_SISWA,
                'nisn' => $nisn,
                'nis' => trim($data['NIK'] ?? null),
                'jenis_kelamin' => trim($data['Jenis Kelamin (L/P)'] ?? null),
                'tempat_lahir' => trim($data['Tempat Lahir'] ?? null),
                'tanggal_lahir' => $this->parseDate(trim($data['Tanggal Lahir (YYYY-MM-DD)'] ?? null)),
                'tingkat_kelas' => trim($data['Tingkat Kelas'] ?? null),
                'rombel' => trim($data['Rombongan Belajar'] ?? null),
                'phone' => trim($data['No WhatsApp'] ?? null),
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);

            $imported++;
        }

        fclose($handle);

        if ($imported > 0) {
            return back()->with('status', "Berhasil mengimpor {$imported} siswa dari Dapodik CSV.");
        }

        if (! empty($errors)) {
            return back()->withErrors(implode('<br>', array_slice($errors, 0, 10)));
        }

        return back()->with('error', 'Tidak ada data siswa yang diimpor.');
    }

    /**
     * Import guru dari CSV Dapodik.
     */
    public function importGuru(Request $request): RedirectResponse
    {
        $user = $request->user();
        $school = $user->school;

        if (! $school || ! $user->canManageSchoolProfile()) {
            abort(403, 'Anda tidak memiliki akses ke fitur ini.');
        }

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('file')->getRealPath();
        if (($handle = fopen($path, 'r')) === false) {
            return back()->withErrors(['file' => 'Gagal membaca berkas CSV.']);
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return back()->withErrors(['file' => 'Berkas CSV kosong atau tidak valid.']);
        }

        $imported = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (empty(array_filter($row))) {
                continue;
            }

            $data = array_combine($header, $row);
            if ($data === false) {
                continue;
            }

            $nuptk = trim($data['NUPTK'] ?? '');
            $nama = trim($data['Nama Lengkap'] ?? '');
            $email = trim($data['Email Akun'] ?? '');
            if ($email === '') {
                $email = strtolower($nuptk).'@sekolah.local';
            }

            if ($nuptk === '' || $nama === '') {
                $errors[] = 'Baris melewati: NUPTK atau Nama Lengkap kosong.';
                continue;
            }

            if (User::where('school_id', $school->id)->where('nuptk', $nuptk)->exists()) {
                $errors[] = "NUPTK {$nuptk} sudah terdaftar.";
                continue;
            }

            User::create([
                'school_id' => $school->id,
                'name' => $nama,
                'email' => $email,
                'role' => User::ROLE_TEACHER,
                'nuptk' => $nuptk,
                'nis' => trim($data['NIP'] ?? null),
                'jenis_kelamin' => trim($data['Jenis Kelamin (L/P)'] ?? null),
                'phone' => trim($data['No WhatsApp'] ?? null),
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'meta' => [
                    'gelar' => trim($data['Gelar'] ?? null),
                    'mata_pelajaran' => trim($data['Mata Pelajaran'] ?? null),
                ],
            ]);

            $imported++;
        }

        fclose($handle);

        if ($imported > 0) {
            return back()->with('status', "Berhasil mengimpor {$imported} guru dari Dapodik CSV.");
        }

        if (! empty($errors)) {
            return back()->withErrors(implode('<br>', array_slice($errors, 0, 10)));
        }

        return back()->with('error', 'Tidak ada data guru yang diimpor.');
    }

    /**
     * Export data siswa ke format CSV Dapodik.
     */
    public function exportSiswa(): StreamedResponse
    {
        $user = auth()->user();
        $school = $user->school;

        if (! $school || ! $user->canManageSchoolProfile()) {
            abort(403, 'Anda tidak memiliki akses ke fitur ini.');
        }

        $siswa = User::where('school_id', $school->id)
            ->where('role', User::ROLE_SISWA)
            ->get();

        return response()->streamDownload(function () use ($siswa) {
            echo "\xEF\xBB\xBF";
            echo "NISN,NIK,Nama Siswa,Jenis Kelamin (L/P),Tingkat Kelas,Rombongan Belajar,Tempat Lahir,Tanggal Lahir (YYYY-MM-DD),Nama Ibu Kandung,No WhatsApp\n";

            foreach ($siswa as $s) {
                echo '"'.$s->nisn.'",';
                echo '"'.$s->nis.'",';
                echo '"'.addslashes($s->name).'",';
                echo '"'.$s->jenis_kelamin.'",';
                echo '"'.$s->tingkat_kelas.'",';
                echo '"'.$s->rombel.'",';
                echo '"'.addslashes($s->tempat_lahir ?? '').'",';
                echo '"'.$s->tanggal_lahir?->format('Y-m-d').'",';
                echo '"",';
                echo '"'.$s->phone.'",';
                echo "\n";
            }
        }, 'export_dapodik_siswa.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export data guru ke format CSV Dapodik.
     */
    public function exportGuru(): StreamedResponse
    {
        $user = auth()->user();
        $school = $user->school;

        if (! $school || ! $user->canManageSchoolProfile()) {
            abort(403, 'Anda tidak memiliki akses ke fitur ini.');
        }

        $guru = User::where('school_id', $school->id)
            ->where('role', User::ROLE_TEACHER)
            ->get();

        return response()->streamDownload(function () use ($guru) {
            echo "\xEF\xBB\xBF";
            echo "NUPTK,NIP,Nama Lengkap,Gelar,Jenis Kelamin (L/P),Mata Pelajaran,No WhatsApp,Email Akun\n";

            foreach ($guru as $g) {
                $meta = $g->meta ?? [];
                echo '"'.$g->nuptk.'",';
                echo '"'.$g->nis.'",';
                echo '"'.addslashes($g->name).'",';
                echo '"'.addslashes($meta['gelar'] ?? '').'",';
                echo '"'.$g->jenis_kelamin.'",';
                echo '"'.addslashes($meta['mata_pelajaran'] ?? '').'",';
                echo '"'.$g->phone.'",';
                echo '"'.$g->email.'",';
                echo "\n";
            }
        }, 'export_dapodik_guru.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function parseDate(?string $date): ?string
    {
        if ($date === '' || $date === null) {
            return null;
        }

        $parsed = \DateTime::createFromFormat('Y-m-d', $date);
        if ($parsed === false) {
            $parsed = \DateTime::createFromFormat('d/m/Y', $date);
        }

        return $parsed?->format('Y-m-d');
    }
}
