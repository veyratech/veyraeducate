<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor {{ $semester }} - {{ $siswa->name }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 11pt; color: #1e293b; margin: 0; padding: 0; }
        .page { max-width: 800px; margin: 0 auto; background: #fff; }
        .header { background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%); color: #fff; padding: 24px 32px; display: flex; align-items: center; gap: 16px; }
        .header-icon { width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 900; color: #fff; flex-shrink: 0; }
        .header-info h1 { margin: 0; font-size: 22px; font-weight: 900; }
        .header-info p { margin: 2px 0 0; font-size: 12px; opacity: 0.85; }
        .header-meta { margin-left: auto; text-align: right; }
        .header-meta .label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.75; }
        .header-meta .value { font-size: 16px; font-weight: 900; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); border-bottom: 1px solid #e2e8f0; padding: 16px 32px; }
        .stat-item {}
        .stat-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; margin-bottom: 2px; }
        .stat-value { font-size: 18px; font-weight: 900; color: #1e293b; }
        .stat-sub { font-size: 10px; color: #64748b; }
        .section-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: #94a3b8; margin-bottom: 12px; padding: 0 32px; }
        .table-wrap { padding: 0 32px 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 10pt; }
        thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; }
        thead th.center { text-align: center; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody td.center { text-align: center; }
        tbody td:first-child { color: #94a3b8; font-size: 9pt; }
        .grand-row td { background: #f8fafc; font-weight: 700; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 9px; font-weight: 800; }
        .badge-a { background: #d1fae5; color: #065f46; }
        .badge-b { background: #dbeafe; color: #1e40af; }
        .badge-c { background: #fef3c7; color: #92400e; }
        .badge-d { background: #fee2e2; color: #991b1b; }
        .notes { padding: 16px 32px; border-top: 1px solid #e2e8f0; }
        .notes-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: #94a3b8; margin-bottom: 8px; }
        .notes-content { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px; font-size: 10pt; color: #475569; font-style: italic; line-height: 1.6; }
        .signature { padding: 24px 32px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 64px; font-size: 10pt; }
        .sig-block { text-align: center; }
        .sig-label { color: #94a3b8; font-size: 9px; margin-bottom: 40px; }
        .sig-name { font-weight: 700; color: #334155; }
    </style>
</head>
<body>
    <div class="page">
        {{-- Header --}}
        <div class="header">
            <div class="header-icon">{{ strtoupper(substr($siswa->rombel ?? 'SK', 0, 2)) }}</div>
            <div class="header-info">
                <p style="margin:0;font-size:10px;text-transform:uppercase;letter-spacing:0.15em;opacity:0.8;">RAPOR SISWA</p>
                <h1>{{ $siswa->name }}</h1>
                <p>{{ $siswa->nisn ?? '—' }} &middot; {{ $siswa->rombel ?? '—' }}</p>
            </div>
            <div class="header-meta">
                <p class="label">SEMESTER</p>
                <p class="value">{{ $semester }}</p>
            </div>
        </div>

        {{-- Attendance Stats --}}
        <div class="stats">
            <div class="stat-item">
                <p class="stat-label">Kehadiran</p>
                <p class="stat-value">{{ $pctHadir }}%</p>
                <p class="stat-sub">{{ $hadir }}H / {{ $total }} total</p>
            </div>
            <div class="stat-item">
                <p class="stat-label">Izin</p>
                <p class="stat-value" style="color:#d97706">{{ $izin }}</p>
            </div>
            <div class="stat-item">
                <p class="stat-label">Sakit</p>
                <p class="stat-value" style="color:#2563eb">{{ $sakit }}</p>
            </div>
            <div class="stat-item">
                <p class="stat-label">Alpha</p>
                <p class="stat-value" style="color:#dc2626">{{ $alpha }}</p>
            </div>
        </div>

        {{-- Nilai Table --}}
        <p class="section-title">Hasil Belajar Per Mata Pelajaran</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th class="center">UTS</th>
                        <th class="center">UAS</th>
                        <th class="center">Tugas</th>
                        <th class="center">UH</th>
                        <th class="center">Rata-rata</th>
                        <th class="center">Predikat</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; $grandAvg = 0; $countAvg = 0; @endphp
                    @foreach ($nilaiPerMapel as $item)
                        @php
                            $avg = $item['rata'] ?? 0;
                            if ($avg !== null && $avg !== '-') { $grandAvg += (float)$avg; $countAvg++; }
                            $predikat = match(true) {
                                $avg >= 90 => ['A', 'badge-a'],
                                $avg >= 80 => ['B', 'badge-b'],
                                $avg >= 70 => ['C', 'badge-c'],
                                default     => ['D', 'badge-d'],
                            };
                        @endphp
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $item['mapel']->nama }}</td>
                            <td class="center">{{ is_numeric($item['uts']) ? number_format($item['uts'], 2) : '—' }}</td>
                            <td class="center">{{ is_numeric($item['uas']) ? number_format($item['uas'], 2) : '—' }}</td>
                            <td class="center">{{ is_numeric($item['tugas']) ? number_format($item['tugas'], 2) : '—' }}</td>
                            <td class="center">{{ is_numeric($item['uh']) ? number_format($item['uh'], 2) : '—' }}</td>
                            <td class="center" style="font-weight:800">{{ is_numeric($avg) ? number_format($avg, 2) : '—' }}</td>
                            <td class="center"><span class="badge {{ $predikat[1] }}">{{ $predikat[0] }}</span></td>
                        </tr>
                    @endforeach
                    @php $grandAverage = $countAvg > 0 ? round($grandAvg / $countAvg, 2) : null; @endphp
                    <tr class="grand-row">
                        <td colspan="6">RATA-RATA SEKOLAH</td>
                        <td class="center" style="font-weight:800;color:#0f766e">{{ is_numeric($grandAverage) ? number_format($grandAverage, 2) : '—' }}</td>
                        <td class="center">
                            @php $gp = match(true) { $grandAverage >= 90 => ['A','badge-a'], $grandAverage >= 80 => ['B','badge-b'], $grandAverage >= 70 => ['C','badge-c'], default => ['D','badge-d']; }; @endphp
                            <span class="badge {{ $gp[1] }}">{{ $gp[0] }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Catatan --}}
        <div class="notes">
            <p class="notes-title">Catatan Wali Kelas</p>
            <p class="notes-content">{{ $siswa->name }} menunjukkan perkembangan yang baik dalam akademik selama semester ini. Diharapkan dapat lebih giat lagi dalam belajar dan menjaga kehadiran di sekolah.</p>
        </div>

        {{-- Signature --}}
        <div class="signature">
            <div class="sig-block">
                <p class="sig-label">Orang Tua / Wali</p>
                <p class="sig-name">(_______________________)</p>
            </div>
            <div class="sig-block">
                <p class="sig-label">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
                <p class="sig-name">Wali Kelas</p>
            </div>
            <div class="sig-block">
                <p class="sig-label">&nbsp;</p>
                <p class="sig-name">Kepala Sekolah</p>
            </div>
        </div>
    </div>
</body>
</html>
