<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                        Input Nilai
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Tambah atau lihat seluruh data nilai siswa.
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Form tambah nilai --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Tambah Nilai Baru</h3>
            <form method="POST" action="{{ route('guru.nilai.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Siswa</label>
                    <select name="siswa_id" required class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                        <option value="">Pilih siswa…</option>
                        @foreach ($siswas as $s)
                            <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                    @error('siswa_id') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" required class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                        <option value="">Pilih mapel…</option>
                        @foreach ($mapel as $m)
                            <option value="{{ $m->id }}">{{ $m->nama }}</option>
                        @endforeach
                    </select>
                    @error('mata_pelajaran_id') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Semester</label>
                    <input type="text" name="semester" required value="{{ old('semester', request('semester')) }}" placeholder="Contoh: Ganjil 2026/2027" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                    @error('semester') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Jenis Nilai</label>
                    <select name="jenis_nilai" required class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                        <option value="">Pilih jenis…</option>
                        @php $types = ['UTS','UAS','Tugas','UH','PR','Quiz']; @endphp
                        @foreach ($types as $t)
                            <option value="{{ $t }}" {{ old('jenis_nilai', request('jenis_nilai')) == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('jenis_nilai') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Nilai (0–100)</label>
                    <input type="number" name="nilai" required min="0" max="100" step="0.01" value="{{ old('nilai', request('nilai')) }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                    @error('nilai') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="sm:col-span-2 lg:col-span-1 flex items-end">
                    <button type="submit" class="w-full primary-button">Simpan Nilai</button>
                </div>
                @if ($errors->any())
                    <div class="sm:col-span-3 lg:col-span-3">
                        <div class="rounded-xl border border-red-200 dark:border-red-800/50 bg-red-50 dark:bg-red-950/20 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                            {{ implode('<br>', $errors->all()) }}
                        </div>
                    </div>
                @endif
            </form>
        </div>

        {{-- Tabel nilai --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Daftar Nilai</h3>
                <form method="GET" action="{{ route('guru.nilai.index') }}" class="flex items-center gap-2">
                    <select name="semester" onchange="this.form.submit()" class="rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-300 px-2 py-1.5">
                        <option value="">Semester — Semua</option>
                        @php $semesters = $nilais->pluck('semester')->unique()->sort()->values(); @endphp
                        @foreach ($semesters as $s)
                            <option value="{{ $s }}" {{ request('semester') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    <select name="jenis_nilai" onchange="this.form.submit()" class="rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-300 px-2 py-1.5">
                        <option value="">Jenis — Semua</option>
                        @foreach (['UTS','UAS','Tugas','UH','PR','Quiz'] as $t)
                            <option value="{{ $t }}" {{ request('jenis_nilai') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Mata Pelajaran</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Jenis</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Nilai</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Semester</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Dicatat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                        @forelse ($nilais as $n)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">{{ optional($n->siswa)->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ optional($n->mataPelajaran)->nama ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $n->jenis_nilai }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-slate-900 dark:text-white">{{ $n->nilai }}</td>
                                <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $n->semester }}</td>
                                <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $n->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada data nilai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                {{ $nilais->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
