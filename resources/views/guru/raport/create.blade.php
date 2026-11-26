<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('guru.raport.index') }}" class="text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition">← Kembali</a>
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Buat / Sinkronisasi Rapor
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
            Pilih siswa dan semester untuk membuat atau menyinkronkan data rapor berdasarkan nilai dan absensi yang sudah diinput.
        </p>
        <form method="POST" action="{{ route('guru.raport.store') }}">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Siswa *</label>
                    <select name="siswa_id" required class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                        <option value="">Pilih siswa…</option>
                        @foreach ($siswas as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} — {{ $s->rombel ?? $s->tingkat_kelas }}</option>
                        @endforeach
                    </select>
                    @error('siswa_id') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Semester *</label>
                    <input type="text" name="semester" required value="{{ old('semester') }}" placeholder="Contoh: Ganjil 2026/2027" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                    @error('semester') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" required value="{{ old('tahun_ajaran') }}" placeholder="Contoh: 2026/2027" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                    @error('tahun_ajaran') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full primary-button">Sinkronisasi</button>
                </div>
            </div>
        </form>
    </div>

    <div class="mt-6 bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
        <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Cara Kerja</h3>
        <ol class="list-decimal list-inside space-y-2 text-sm text-slate-600 dark:text-slate-400">
            <li>Pastikan nilai dan absensi siswa sudah diinput terlebih dahulu.</li>
            <li>Sinkronisasi akan membaca semua nilai per mata pelajaran dan menghitung rata-rata.</li>
            <li>Kemudian buka <strong>Preview</strong> untuk melihat hasil rapor secara visual.</li>
            <li>Cetak ke PDF menggunakan fitur print browser (Ctrl+P).</li>
        </ol>
    </div>
</x-app-layout>
