<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Rapor {{ $semester }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Unduh dokumen rapor resmi dari sekolah Anda.
                </p>
            </div>

            @if($rapor->file_path)
                <a href="{{ asset('storage/' . $rapor->file_path) }}" target="_blank" class="primary-button">
                    Unduh Rapor PDF
                </a>
            @endif
        </div>
    </x-slot>

    <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
        <dl class="space-y-4">
            <div class="flex justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Siswa</dt>
                <dd class="text-xs text-slate-900 dark:text-slate-100">{{ auth()->user()->name }}</dd>
            </div>

            <div class="flex justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Semester</dt>
                <dd class="text-xs text-slate-900 dark:text-slate-100">{{ $semester }}</dd>
            </div>

            <div class="flex justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Tahun Ajaran</dt>
                <dd class="text-xs text-slate-900 dark:text-slate-100">{{ $rapor->tahun_ajaran }}</dd>
            </div>

            <div class="flex justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</dt>
                <dd class="text-xs font-medium
                    @if($rapor->diterbitkan_at) text-emerald-600 dark:text-emerald-400
                    @else text-slate-500 dark:text-slate-400 @endif">
                    {{ $rapor->diterbitkan_at ? 'Diterbitkan' : 'Belum Diterbitkan' }}
                </dd>
            </div>

            <div class="flex justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Tanggal Upload</dt>
                <dd class="text-xs text-slate-900 dark:text-slate-100">{{ $rapor->created_at->format('d M Y H:i') }}</dd>
            </div>
        </dl>

        @if(!$rapor->file_path)
            <div class="mt-6 rounded-xl border border-dashed border-slate-200 dark:border-slate-700/50 bg-slate-50 dark:bg-slate-900/50 p-6 text-center">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    File rapor untuk semester ini belum tersedia. Hubungi admin sekolah untuk informasi lebih lanjut.
                </p>
            </div>
        @endif
    </div>
</x-app-layout>
