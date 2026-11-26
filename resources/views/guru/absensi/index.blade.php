<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Input Absensi
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Tambah atau lihat riwayat absensi siswa.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Form tambah absensi --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Tambah Absensi</h3>
            <form method="POST" action="{{ route('guru.absensi.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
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
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" required value="{{ old('tanggal', date('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                    @error('tanggal') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Status</label>
                    <select name="status" required class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                        <option value="hadir" {{ old('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ old('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="alpha" {{ old('status') === 'alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                    @error('status') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full primary-button">Simpan Absensi</button>
                </div>
                @if ($errors->any())
                    <div class="sm:col-span-4">
                        <div class="rounded-xl border border-red-200 dark:border-red-800/50 bg-red-50 dark:bg-red-950/20 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                            {{ implode('<br>', $errors->all()) }}
                        </div>
                    </div>
                @endif
            </form>
        </div>

        {{-- Tabel absensi --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Riwayat Absensi</h3>
                <form method="GET" action="{{ route('guru.absensi.index') }}" class="flex items-center gap-2">
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" onchange="this.form.submit()" class="rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-300 px-2 py-1.5">
                    <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-300 px-2 py-1.5">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Keterangan</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Dicatat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                        @forelse ($absensis as $a)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">{{ optional($a->siswa)->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $a->tanggal->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs
                                        @if($a->status === 'hadir') bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300
                                        @elseif($a->status === 'izin') bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300
                                        @elseif($a->status === 'sakit') bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300
                                        @else bg-slate-50 text-slate-700 dark:bg-slate-950/60 dark:text-slate-300 @endif">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $a->keterangan ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $a->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada data absensi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                {{ $absensis->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
