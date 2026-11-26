<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Portal Siswa
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Selamat datang, {{ auth()->user()->name }}. Lihat nilai, absensi, dan rapor Anda di sini.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        {{-- Rata-rata Nilai --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Rata-rata Nilai</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                        {{ $rataRataNilai ? number_format($rataRataNilai, 2) : '-' }}
                    </h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h2m-9 0h2.25m-1.875 3a4.5 4.5 0 015.628 5.628l1.242-1.242a4.5 4.5 0 105.628-5.628l1.242 1.242A4.5 4.5 0 0112 20.25m0-10.5a4.5 4.5 0 105.628 5.628l1.242-1.242a4.5 4.5 0 11-5.628-5.628l-1.242 1.242a4.5 4.5 0 01-5.628-5.628l-1.242 1.242z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Kehadiran --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Kehadiran</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $kehadiranPersen }}%</h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                {{ $totalHadir }} dari {{ $totalAbsensi }} kehadiran
            </div>
        </div>

        {{-- Nilai Tertinggi --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Nilai Tertinggi</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                        @php $maxNilai = $nilaiTerbaru->max('nilai') ?? '-'; @endphp {{ $maxNilai }}
                    </h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Nilai Terendah --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Nilai Terendah</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                        @php $minNilai = $nilaiTerbaru->min('nilai') ?? '-'; @endphp {{ $minNilai }}
                    </h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Nilai Terbaru --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Nilai Terbaru</h3>
                <a href="{{ route('siswa.nilai.index') }}" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:underline">Lihat Semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Mata Pelajaran</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Jenis Nilai</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Nilai</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Semester</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                        @forelse ($nilaiTerbaru as $n)
                            <tr>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ optional($n->mataPelajaran)->nama ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $n->jenis_nilai }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-slate-900 dark:text-white">{{ $n->nilai }}</td>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $n->semester }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada nilai yang tercantum.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Absensi Terbaru --}}
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Absensi Terbaru</h3>
                <a href="{{ route('siswa.absensi.index') }}" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:underline">Lihat Semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                        @forelse ($absensiTerbaru as $a)
                            <tr>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $a->tanggal }}</td>
                                <td class="px-4 py-3 text-sm font-medium">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs
                                        @if($a->status === 'hadir') bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300
                                        @elseif($a->status === 'izin') bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300
                                        @elseif($a->status === 'sakit') bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300
                                        @else bg-slate-50 text-slate-700 dark:bg-slate-950/60 dark:text-slate-300 @endif">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $a->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada absensi yang tercantum.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
