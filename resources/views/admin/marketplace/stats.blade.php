<x-admin-layout title="Statistik Marketplace — Admin {{ config('app.name') }}">
    <x-slot name="header">
        <div>
            <p class="eyebrow">Marketplace</p>
            <h2 class="mt-1 text-xl font-bold leading-tight text-ink dark:text-slate-100">Statistik Marketplace</h2>
            <p class="mt-1 text-sm text-muted">Ringkasan aplikasi pihak ketiga di platform Veyra Educate.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="container-site space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 stagger-in">
                <div class="card-minimal p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Aplikasi</p>
                    <h3 class="mt-2 text-2xl sm:text-3xl font-black text-ink dark:text-slate-100">{{ $total }}</h3>
                </div>

                <div class="card-minimal p-5" style="animation-delay: 60ms;">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Pending Review</p>
                    <h3 class="mt-2 text-2xl sm:text-3xl font-black text-amber-600 dark:text-amber-400">{{ $pending }}</h3>
                </div>

                <div class="card-minimal p-5" style="animation-delay: 120ms;">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Disetujui</p>
                    <h3 class="mt-2 text-2xl sm:text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ $approved }}</h3>
                </div>

                <div class="card-minimal p-5" style="animation-delay: 180ms;">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Ditolak</p>
                    <h3 class="mt-2 text-2xl sm:text-3xl font-black text-rose-600 dark:text-rose-400">{{ $rejected }}</h3>
                </div>

                <div class="card-minimal p-5" style="animation-delay: 240ms;">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Pengembang</p>
                    <h3 class="mt-2 text-2xl sm:text-3xl font-black text-ink dark:text-slate-100">{{ $developers }}</h3>
                </div>
            </div>

            <a href="{{ route('admin.marketplace.index') }}" class="btn-minimal-secondary inline-flex items-center gap-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Moderasi
            </a>
        </div>
    </div>
</x-admin-layout>
