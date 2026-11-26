<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapor {{ $semester }} - {{ $siswa->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: white !important; }
            .no-print { display: none !important; }
            .print-only { display: block !important; }
        }
        .print-only { display: none; }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-900 min-h-screen">

    <div class="no-print max-w-4xl mx-auto px-4 py-4 flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="text-sm font-bold text-blue-600 hover:underline">← Kembali</a>
        <a href="{{ route('guru.raport.pdf', ['semester' => $semester, 'siswaId' => $siswa->id]) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 dark:border-slate-700 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Unduh PDF
        </a>
        <button onclick="window.print()" class="primary-button inline-flex items-center gap-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17H7m10 0v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4m7-6h.01M12 3l-1.5 4.5H6l4.5 3L9 15l4.5-3L18 7.5h-4.5L12 3z"/></svg>
            Cetak
        </button>
    </div>

    <div class="print-only fixed inset-0 bg-white z-50">
        <div class="max-w-4xl mx-auto p-8">
            <button onclick="window.close()" class="fixed top-4 right-4 no-print px-4 py-2 bg-red-500 text-white rounded-lg text-sm font-bold hover:bg-red-600">Tutup</button>
        </div>
    </div>

    <div class="max-w-4xl mx-auto pb-12">
        <div class="bg-white dark:bg-slate-850 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">

            {{-- Header Sekolah --}}
            <div class="bg-gradient-to-r from-[#0f766e] to-[#0d9488] px-8 py-6 text-white">
                <div class="flex items-center gap-4">
                    <div class="h-14 w-14 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center text-white font-black text-xl shrink-0">
                        {{ strtoupper(substr($siswa->rombel ?? 'SK', 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-xs font-bold opacity-80 uppercase tracking-widest">RAPOR SISWA</p>
                        <h1 class="text-2xl font-black">{{ $siswa->name }}</h1>
                        <p class="text-sm opacity-80">{{ $siswa->nisn ?? '—' }} · {{ $siswa->rombel ?? $siswa->tingkat_kelas ?? '—' }}</p>
                    </div>
                    <div class="ml-auto text-right hidden sm:block">
                        <p class="text-xs opacity-70">SEMESTER</p>
                        <p class="text-lg font-black">{{ $semester }}</p>
                    </div>
                </div>
            </div>

            {{-- Info Ringkas --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 px-8 py-5 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kehadiran</p>
                    <p class="text-base font-black text-slate-900 dark:text-white">{{ $pctHadir }}%</p>
                    <p class="text-[10px] text-slate-500">{{ $hadir }}H / {{ $total }} total</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Izin</p>
                    <p class="text-base font-black text-amber-600">{{ $izin }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sakit</p>
                    <p class="text-base font-black text-blue-600">{{ $sakit }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alpha</p>
                    <p class="text-base font-black text-red-600">{{ $alpha }}</p>
                </div>
            </div>

            {{-- Tabel Nilai Per Mapel --}}
            <div class="px-8 py-6">
                <h3 class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-4">Hasil Belajar Per Mata Pelajaran</h3>
                <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                                <th class="px-4 py-3 text-left text-[11px] font-bold text-slate-500 uppercase">No</th>
                                <th class="px-4 py-3 text-left text-[11px] font-bold text-slate-500 uppercase">Mata Pelajaran</th>
                                <th class="px-4 py-3 text-center text-[11px] font-bold text-slate-500 uppercase">UTS</th>
                                <th class="px-4 py-3 text-center text-[11px] font-bold text-slate-500 uppercase">UAS</th>
                                <th class="px-4 py-3 text-center text-[11px] font-bold text-slate-500 uppercase">Tugas</th>
                                <th class="px-4 py-3 text-center text-[11px] font-bold text-slate-500 uppercase">UH</th>
                                <th class="px-4 py-3 text-center text-[11px] font-bold text-slate-500 uppercase">Rata-rata</th>
                                <th class="px-4 py-3 text-center text-[11px] font-bold text-slate-500 uppercase">Predikat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @php $no = 1; $grandAvg = 0; $countAvg = 0; @endphp
                            @foreach ($nilaiPerMapel as $item)
                                @php
                                    $avg = $item['rata'] ?? 0;
                                    if ($avg !== null && $avg !== '-') {
                                        $grandAvg += (float)$avg;
                                        $countAvg++;
                                    }
                                    $predikat = match(true) {
                                        $avg >= 90 => ['A', 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400'],
                                        $avg >= 80 => ['B', 'bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400'],
                                        $avg >= 70 => ['C', 'bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400'],
                                        default     => ['D', 'bg-red-50 text-red-700 dark:bg-red-950/30 dark:text-red-400'],
                                    };
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 text-xs text-slate-500">{{ $no++ }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">{{ $item['mapel']->nama }}</td>
                                    <td class="px-4 py-3 text-center text-xs text-slate-600 dark:text-slate-400">{{ is_numeric($item['uts']) ? number_format($item['uts'], 2) : '—' }}</td>
                                    <td class="px-4 py-3 text-center text-xs text-slate-600 dark:text-slate-400">{{ is_numeric($item['uas']) ? number_format($item['uas'], 2) : '—' }}</td>
                                    <td class="px-4 py-3 text-center text-xs text-slate-600 dark:text-slate-400">{{ is_numeric($item['tugas']) ? number_format($item['tugas'], 2) : '—' }}</td>
                                    <td class="px-4 py-3 text-center text-xs text-slate-600 dark:text-slate-400">{{ is_numeric($item['uh']) ? number_format($item['uh'], 2) : '—' }}</td>
                                    <td class="px-4 py-3 text-center text-sm font-black text-slate-900 dark:text-white">{{ is_numeric($item['rata']) ? number_format($item['rata'], 2) : '—' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-black {{ $predikat[1] }}">
                                            {{ $predikat[0] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            @php $grandAverage = $countAvg > 0 ? round($grandAvg / $countAvg, 2) : null; @endphp
                            <tr class="bg-slate-50 dark:bg-slate-900/30 font-bold">
                                <td colspan="6" class="px-4 py-3 text-xs text-slate-600 dark:text-slate-400">RATA-RATA SEKOLAH</td>
                                <td class="px-4 py-3 text-center text-sm font-black text-[#0f766e]">{{ is_numeric($grandAverage) ? number_format($grandAverage, 2) : '—' }}</td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $gp = match(true) {
                                            $grandAverage >= 90 => ['A', 'bg-emerald-50 text-emerald-700'],
                                            $grandAverage >= 80 => ['B', 'bg-blue-50 text-blue-700'],
                                            $grandAverage >= 70 => ['C', 'bg-amber-50 text-amber-700'],
                                            default => ['D', 'bg-red-50 text-red-700'],
                                        };
                                    @endphp
                                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-black {{ $gp[1] }}">{{ $gp[0] }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Catatan Guru --}}
            <div class="px-8 py-6 border-t border-slate-100 dark:border-slate-800">
                <h3 class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">Catatan Wali Kelas</h3>
                <div class="rounded-xl border border-dashed border-slate-200 dark:border-slate-700 p-4 text-sm text-slate-500 dark:text-slate-400 italic">
                    {{ $siswa->name }} menunjukkan perkembangan yang baik dalam akademik selama semester ini. 
                    Diharapkan dapat lebih giat lagi dalam belajar dan menjaga kehadiran di sekolah.
                </div>
            </div>

            {{-- Tanda Tangan --}}
            <div class="px-8 py-6 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-16 text-center text-sm">
                <div>
                    <p class="text-xs text-slate-400 mb-8">Orang Tua / Wali</p>
                    <p class="font-bold text-slate-700 dark:text-slate-300">(_______________________)</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 mb-8">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
                    <p class="font-bold text-slate-700 dark:text-slate-300">Wali Kelas</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 mb-8">&nbsp;</p>
                    <p class="font-bold text-slate-700 dark:text-slate-300">Kepala Sekolah</p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
