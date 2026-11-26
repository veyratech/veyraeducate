<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Statistik Marketplace
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Ringkasan aplikasi pihak ketiga di platform Veyra Educate.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-6 mb-8">
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Aplikasi</p>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $total }}</h3>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Pending Review</p>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $pending }}</h3>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Disetujui</p>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $approved }}</h3>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Ditolak</p>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $rejected }}</h3>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Pengembang</p>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $developers }}</h3>
        </div>
    </div>
</x-app-layout>
