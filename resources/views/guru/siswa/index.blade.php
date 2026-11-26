<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Daftar Siswa
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Seluruh siswa di sekolah Anda, difilter berdasarkan kelas atau rombel.
                </p>
            </div>
        </div>
    </x-slot>

    <form method="GET" action="{{ route('guru.siswa') }}" class="bg-white dark:bg-slate-850 rounded-2xl p-4 sm:p-6 border border-slate-100 dark:border-slate-800 shadow-sm mb-6 flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[180px]">
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Cari Nama</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama siswa…" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Kelas</label>
            <select name="tingkat_kelas" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                <option value="">Semua Kelas</option>
                @foreach ($tingkats as $t)
                    <option value="{{ $t }}" {{ request('tingkat_kelas') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Rombel</label>
            <select name="rombel" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                <option value="">Semua Rombel</option>
                @foreach ($rombels as $r)
                    <option value="{{ $r }}" {{ request('rombel') == $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="primary-button whitespace-nowrap">Filter</button>
        <a href="{{ route('guru.siswa') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Reset</a>
    </form>

    <div class="bg-white dark:bg-slate-850 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">NISN</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Rombel</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Jenis Kelamin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                    @forelse ($siswas as $i => $s)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $siswas->firstItem() + $i }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">{{ $s->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $s->nisn ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $s->tingkat_kelas ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $s->rombel ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">
                                @if($s->jenis_kelamin === 'L')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">Laki-laki</span>
                                @elseif($s->jenis_kelamin === 'P')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-pink-50 text-pink-700 dark:bg-pink-950/40 dark:text-pink-300">Perempuan</span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
            {{ $siswas->links() }}
        </div>
    </div>
</x-app-layout>
