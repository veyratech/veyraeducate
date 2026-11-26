<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Portal Guru
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Selamat datang, {{ auth()->user()->name }}. Kelola nilai dan absensi siswa di sini.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Siswa</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ number_format($totalSiswa, 0, ',', '.') }}</h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-950/30 text-brand-600 dark:text-brand-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.665.122M17.788 5.544a7.5 7.5 0 10-12.572 0M8.25 12L3.75 6.75m6.75 5.25l4.5-4.5m0 0l4.5 4.5M12 17.25l-4.5-4.5"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Nilai Diinput</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ number_format($nilaiCount, 0, ',', '.') }}</h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h2.25M11.25 16V7.5m-6 0v15h13.5v-15h-12z M12 3v1m0 16v1m8.364-1.636-.88.88a2.25 2.25 0 01-3.182 0l-2.09-2.09m0 0l-2.09 2.09a2.25 2.25 0 01-3.182 0l-.88-.88m8.364 8.364l-8.364-8.364"/></svg>
                </div>
            </div>
            <div class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                Rata-rata: {{ $avgNilai ? number_format($avgNilai, 1) : '-' }}
            </div>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Absensi</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ number_format($totalAbsensi, 0, ',', '.') }}</h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-950/30 text-violet-600 dark:text-violet-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                Hadir: {{ number_format($hadirPct, 1) }}%
            </div>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Kehadiran</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $hadirPct }}%</h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                {{ number_format($hadirCount, 0, ',', '.') }} dari {{ number_format($totalAbsensi, 0, ',', '.') }}
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Nilai Terbaru Anda</h3>
                <a href="{{ route('guru.nilai.index') }}" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:underline">Kelola Nilai →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Mapel</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Nilai</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Jenis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                        @forelse ($recentNilai as $n)
                            <tr>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ optional($n->siswa)->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ optional($n->mataPelajaran)->nama ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-slate-900 dark:text-white">{{ $n->nilai }}</td>
                                <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $n->jenis_nilai }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada nilai yang diinput.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Akses Cepat</h3>
            </div>
            <div class="space-y-2">
                <a href="{{ route('guru.nilai.index') }}" class="group flex items-center gap-3 rounded-xl p-3 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h2.25M11.25 16V7.5m-6 0v15h13.5v-15h-12zM12 3v1m0 16v1"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100 truncate">Input Nilai</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Catat nilai siswa per mata pelajaran</p>
                    </div>
                    <svg class="h-3.5 w-3.5 shrink-0 text-slate-400 opacity-0 transition group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('guru.absensi.index') }}" class="group flex items-center gap-3 rounded-xl p-3 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100 truncate">Input Absensi</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Catat kehadiran siswa harian</p>
                    </div>
                    <svg class="h-3.5 w-3.5 shrink-0 text-slate-400 opacity-0 transition group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 rounded-xl p-3 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-100 text-violet-700 dark:bg-violet-950/40 dark:text-violet-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100 truncate">Dashboard Sekolah</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Halaman utama sistem sekolah</p>
                    </div>
                    <svg class="h-3.5 w-3.5 shrink-0 text-slate-400 opacity-0 transition group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
