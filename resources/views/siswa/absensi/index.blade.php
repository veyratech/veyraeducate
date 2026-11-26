<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Absensi Saya
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Lihat riwayat kehadiran Anda di sekolah.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Keterangan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Dicatat Pada</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                    @forelse ($absensi as $a)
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
                            <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $a->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada data absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $absensi->links() }}
    </div>
</x-app-layout>
