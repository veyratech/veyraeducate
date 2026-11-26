<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Nilai Saya
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Lihat seluruh nilai capaian pembelajaran Anda per mata pelajaran.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Jenis Nilai</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Nilai</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Semester</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Dicatat Pada</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                    @forelse ($nilai as $n)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ optional($n->mataPelajaran)->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $n->jenis_nilai }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-slate-900 dark:text-white">{{ $n->nilai }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $n->semester }}</td>
                            <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $n->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada data nilai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $nilai->links() }}
    </div>
</x-app-layout>
