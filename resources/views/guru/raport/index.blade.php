<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Rapor
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Kelola dan cetak rapor siswa per semester.
                </p>
            </div>
            <a href="{{ route('guru.raport.create') }}" class="primary-button">+ Buat Rapor</a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 dark:border-emerald-800/50 bg-emerald-50 dark:bg-emerald-950/20 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-850 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Semester</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Tahun Ajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                    @forelse ($raports as $r)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">{{ optional($r->siswa)->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $r->semester }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $r->tahun_ajaran }}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium
                                    @if($r->diterbitkan_at) bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300
                                    @else bg-slate-50 text-slate-500 dark:bg-slate-950/40 dark:text-slate-400 @endif">
                                    {{ $r->diterbitkan_at ? 'Diterbitkan' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('guru.raport.preview', ['semester' => $r->semester, 'siswaId' => $r->siswa_id]) }}" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">Preview</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada rapor yang dibuat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
            {{ $raports->links() }}
        </div>
    </div>
</x-app-layout>
