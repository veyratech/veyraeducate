<x-admin-layout title="Analitik — Admin {{ config('app.name') }}">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Dashboard</p>
                <h2 class="mt-1 text-xl font-bold leading-tight text-ink dark:text-slate-100">Analitik</h2>
            </div>
            <span class="text-xs text-muted dark:text-slate-400">Diperbarui otomatis</span>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="container-site space-y-6">

            {{-- Summary Stat Cards --}}
            @php
                $totalRevenue = $revenueByMonth->sum(fn ($m) => $m['amount']);
                $thisMonthRevenue = $revenueByMonth->last()['amount'] ?? 0;
                $lastMonthRevenue = $revenueByMonth->count() > 1 ? ($revenueByMonth->slice(-2, 1)->first()['amount'] ?? 0) : 0;
                $activeSubsTotal = array_sum(array_map(fn ($p) => $p['active'], $planBreakdown));
                $avgDailyActive = $dailyActiveUsers->sum(fn ($d) => $d['count']) / max(1, count($dailyActiveUsers));
                $paidCount = \App\Models\PaymentOrder::withoutGlobalScope(\App\Scopes\SchoolScope::class)->where('status', \App\Enums\PaymentStatus::Paid)->count();
            @endphp
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Pendapatan --}}
                <div class="card-minimal card-tint-brand stat-card-minimal">
                    <div class="stat-icon bg-brand-100 text-brand-700 dark:bg-brand-950/40 dark:text-brand-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="stat-label">Total Pendapatan</p>
                    <p class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    <p class="stat-change neutral">{{ $paidCount }} pembayaran lunas</p>
                </div>

                {{-- Pendapatan Bulan Ini --}}
                <div class="card-minimal card-tint-emerald stat-card-minimal">
                    <div class="stat-icon bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="stat-label">Bulan Ini</p>
                    <p class="stat-value">Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}</p>
                    @php
                        if ($lastMonthRevenue > 0) {
                            $revDelta = round(($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue * 100);
                        } else {
                            $revDelta = null;
                        }
                    @endphp
                    @if ($revDelta !== null)
                        <p class="stat-change {{ $revDelta >= 0 ? 'positive' : 'negative' }}">
                            {{ $revDelta >= 0 ? '+' : '' }}{{ $revDelta }}% vs bulan lalu
                        </p>
                    @elseif ($lastMonthRevenue > 0)
                        <p class="stat-change negative">-</p>
                    @else
                        <p class="stat-change neutral">Data baru</p>
                    @endif
                </div>

                {{-- Langganan Aktif --}}
                <div class="card-minimal card-tint-violet stat-card-minimal">
                    <div class="stat-icon bg-violet-100 text-violet-700 dark:bg-violet-950/40 dark:text-violet-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="stat-label">Langganan Aktif</p>
                    <p class="stat-value">{{ number_format($activeSubsTotal, 0, ',', '.') }}</p>
                    <p class="stat-change neutral">{{ count($planBreakdown) }} paket tersedia</p>
                </div>

                {{-- Rata-rata Pengguna Harian --}}
                <div class="card-minimal card-tint-amber stat-card-minimal">
                    <div class="stat-icon bg-gold-100 text-gold-700 dark:bg-gold-950/40 dark:text-gold-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <p class="stat-label">Rata-rata Aktif/Hari</p>
                    <p class="stat-value">{{ number_format(round($avgDailyActive), 0, ',', '.') }}</p>
                    <p class="stat-change neutral">7 hari terakhir</p>
                </div>

            </div>

            {{-- Charts Row 1: Revenue + Plan Breakdown --}}
            <div class="grid gap-3 lg:grid-cols-3">

                {{-- Revenue Trend Chart --}}
                <div class="card-minimal lg:col-span-2">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-5 py-4">
                        <div>
                            <p class="text-sm font-semibold text-ink dark:text-slate-100">Tren Pendapatan</p>
                            <p class="mt-0.5 text-xs text-muted dark:text-slate-400">Pendapatan lunas 12 bulan terakhir</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 dark:bg-brand-950/50 border border-brand-200/60 dark:border-brand-800/50 px-3 py-1 text-xs font-bold text-brand-700 dark:text-brand-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                            Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="px-5 py-5">
                        @php
                            $maxRev = max(1, ...array_map(fn ($m) => $m['amount'], $revenueByMonth->toArray()));
                        @endphp
                        <div class="relative h-48 flex items-end gap-1.5 sm:gap-3 pt-6">
                            <div class="pointer-events-none absolute inset-x-0 top-6 bottom-6 flex flex-col justify-between" aria-hidden="true">
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                            </div>
                            @foreach ($revenueByMonth as $month)
                                @php
                                    $height = $month['amount'] > 0 ? max(6, ($month['amount'] / $maxRev) * 100) : 4;
                                    $isCurrent = $loop->last;
                                @endphp
                                <div class="group relative z-10 flex flex-1 flex-col items-center h-full justify-end gap-1">
                                    <div class="pointer-events-none absolute -top-12 opacity-0 group-hover:opacity-100 group-hover:-translate-y-1 transition-all duration-150 z-20 whitespace-nowrap rounded-lg bg-slate-900 dark:bg-white px-2 py-1 text-[10px] font-bold text-white dark:text-slate-900 shadow-lg">
                                        {{ $month['label'] }}<br>Rp {{ number_format($month['amount'], 0, ',', '.') }} · {{ $month['orders'] }} order
                                    </div>
                                    <span class="text-[9px] font-bold text-ink dark:text-slate-200 tabular-nums">
                                        {{ $month['amount'] > 0 ? number_format($month['amount'] / 1000, 0, ',', '.') . 'k' : '0' }}
                                    </span>
                                    <div class="w-full flex-1 flex items-end">
                                        <div
                                            class="w-full rounded-t transition-all duration-500 group-hover:brightness-110 {{ $month['amount'] > 0 ? ($isCurrent ? 'bg-gradient-to-t from-brand-600 to-sky-400 shadow-sm shadow-brand-500/25' : 'bg-gradient-to-t from-brand-600/80 to-brand-400/80 dark:from-brand-600/70 dark:to-brand-400/70') : 'bg-slate-100 dark:bg-slate-800' }}"
                                            style="height: {{ $height }}%"
                                        ></div>
                                    </div>
                                    <span class="text-[9px] font-semibold {{ $isCurrent ? 'text-brand-600 dark:text-brand-400' : 'text-muted dark:text-slate-500' }}">
                                        {{ explode(' ', $month['label'])[0] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Plan Breakdown --}}
                <div class="card-minimal">
                    <div class="border-b border-slate-100 dark:border-slate-800 px-5 py-4">
                        <p class="text-sm font-semibold text-ink dark:text-slate-100">Paket Langganan</p>
                        <p class="mt-0.5 text-xs text-muted dark:text-slate-400">Sebaran pelanggan per paket</p>
                    </div>
                    <div class="p-5 space-y-3">
                        @foreach ($planBreakdown as $plan)
                            @php
                                $totalForPlan = max($plan['total'], 1);
                                $pct = round($plan['active'] / $totalForPlan * 100);
                            @endphp
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-sm font-medium text-ink dark:text-slate-100">{{ $plan['label'] }}</span>
                                    <span class="text-xs font-bold text-muted dark:text-slate-400 tabular-nums">{{ $plan['active'] }} / {{ $plan['total'] }}</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div
                                        class="h-full rounded-full transition-all duration-700"
                                        style="width: {{ $pct }}%; background-color: {{ $plan['color'] }};"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                        @if (empty($planBreakdown))
                            <p class="text-sm text-muted dark:text-slate-400">Belum ada paket langganan.</p>
                        @endif
                    </div>
                    <div class="border-t border-slate-100 dark:border-slate-800 px-5 py-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-muted dark:text-slate-400">Total pelanggan aktif</span>
                            <span class="text-sm font-bold text-ink dark:text-slate-100">{{ number_format($activeSubsTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Charts Row 2: Registration Traffic + Daily Active Users --}}
            <div class="grid gap-3 lg:grid-cols-2">

                {{-- Registrasi 30 Hari --}}
                <div class="card-minimal">
                    <div class="border-b border-slate-100 dark:border-slate-800 px-5 py-4">
                        <p class="text-sm font-semibold text-ink dark:text-slate-100">Registrasi Sekolah</p>
                        <p class="mt-0.5 text-xs text-muted dark:text-slate-400">30 hari terakhir</p>
                    </div>
                    <div class="px-5 py-5">
                        @php
                            $maxReg = max(1, ...array_map(fn ($d) => $d['count'], $registrationTraffic->toArray()));
                            $sampled = [];
                            for ($i = 0; $i < 15; $i++) {
                                $idx = intval(floor($i * count($registrationTraffic) / 15));
                                $sampled[] = $registrationTraffic[$idx] ?? null;
                            }
                            $sampled = array_values(array_filter($sampled));
                        @endphp
                        <div class="relative h-40 flex items-end gap-1 pt-6">
                            <div class="pointer-events-none absolute inset-x-0 top-6 bottom-6 flex flex-col justify-between" aria-hidden="true">
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                            </div>
                            @foreach ($sampled as $day)
                                @php
                                    $height = max(4, ($day['count'] / $maxReg) * 100);
                                @endphp
                                <div class="group relative z-10 flex flex-1 flex-col items-center h-full justify-end">
                                    <div class="pointer-events-none absolute -top-10 opacity-0 group-hover:opacity-100 transition-all duration-150 z-20 whitespace-nowrap rounded-lg bg-slate-900 dark:bg-white px-2 py-1 text-[10px] font-bold text-white dark:text-slate-900 shadow-lg">
                                        {{ $day['label'] }}: {{ $day['count'] }}
                                    </div>
                                    <div class="w-full rounded-t bg-gradient-to-t from-brand-600 to-brand-400 dark:from-brand-600/70 dark:to-brand-400/70 hover:brightness-110 transition-all duration-300" style="height: {{ $height }}%"></div>
                                    @if ($loop->index === 0 || $loop->index === floor(count($sampled)/2) || $loop->last)
                                        <span class="mt-1 text-[9px] font-semibold text-muted dark:text-slate-500">{{ $day['dayName'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3 flex items-center justify-between text-xs text-muted dark:text-slate-400">
                            <span>30 hari ke belakang</span>
                            <span class="font-semibold text-ink dark:text-slate-100">Total: {{ $registrationTraffic->sum('count') }} sekolah</span>
                        </div>
                    </div>
                </div>

                {{-- Pengguna Aktif Harian --}}
                <div class="card-minimal">
                    <div class="border-b border-slate-100 dark:border-slate-800 px-5 py-4">
                        <p class="text-sm font-semibold text-ink dark:text-slate-100">Pengguna Aktif Harian</p>
                        <p class="mt-0.5 text-xs text-muted dark:text-slate-400">7 hari terakhir</p>
                    </div>
                    <div class="px-5 py-5">
                        @php
                            $maxDAU = max(1, ...array_map(fn ($d) => $d['count'], $dailyActiveUsers->toArray()));
                        @endphp
                        <div class="relative h-40 flex items-end gap-3 pt-6">
                            <div class="pointer-events-none absolute inset-x-0 top-6 bottom-6 flex flex-col justify-between" aria-hidden="true">
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 dark:border-slate-800/80 w-full"></div>
                            </div>
                            @foreach ($dailyActiveUsers as $day)
                                @php
                                    $height = max(6, ($day['count'] / $maxDAU) * 100);
                                    $isToday = $loop->last;
                                @endphp
                                <div class="group relative z-10 flex flex-1 flex-col items-center h-full justify-end gap-1.5">
                                    <div class="pointer-events-none absolute -top-10 opacity-0 group-hover:opacity-100 transition-all duration-150 z-20 whitespace-nowrap rounded-lg bg-slate-900 dark:bg-white px-2 py-1 text-[10px] font-bold text-white dark:text-slate-900 shadow-lg">
                                        {{ $day['fullLabel'] }}: {{ number_format($day['count'], 0, ',', '.') }} pengguna
                                    </div>
                                    <span class="text-[10px] font-bold text-ink dark:text-slate-200 tabular-nums">
                                        {{ number_format($day['count'], 0, ',', '.') }}
                                    </span>
                                    <div class="w-full flex-1 flex items-end">
                                        <div
                                            class="w-full rounded-t transition-all duration-500 {{ $isToday ? 'bg-gradient-to-t from-emerald-600 to-emerald-400 shadow-sm shadow-emerald-500/25' : 'bg-gradient-to-t from-emerald-600/70 to-emerald-400/70 dark:from-emerald-600/60 dark:to-emerald-400/60' }} group-hover:brightness-110"
                                            style="height: {{ $height }}%"
                                        ></div>
                                    </div>
                                    <span class="text-[10px] font-semibold {{ $isToday ? 'text-emerald-600 dark:text-emerald-400' : 'text-muted dark:text-slate-500' }}">
                                        {{ $day['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3 text-right text-xs text-muted dark:text-slate-400">
                            Rata-rata: <span class="font-semibold text-ink dark:text-slate-100">{{ number_format(round($avgDailyActive), 0, ',', '.') }}</span> pengguna/hari
                        </div>
                    </div>
                </div>

            </div>

            {{-- Charts Row 3: School Growth + Payment Funnel --}}
            <div class="grid gap-3 lg:grid-cols-2">

                {{-- Pertumbuhan Sekolah --}}
                <div class="card-minimal">
                    <div class="border-b border-slate-100 dark:border-slate-800 px-5 py-4">
                        <p class="text-sm font-semibold text-ink dark:text-slate-100">Pertumbuhan Sekolah</p>
                        <p class="mt-0.5 text-xs text-muted dark:text-slate-400">6 bulan terakhir</p>
                    </div>
                    <div class="px-5 py-5">
                        @php
                            $maxGrowth = max(1, ...array_map(fn ($s) => $s['cumulative'], $schoolGrowth->toArray()));
                            $maxNew = max(1, ...array_map(fn ($s) => $s['new'], $schoolGrowth->toArray()));
                        @endphp
                        <div class="space-y-3">
                            @foreach ($schoolGrowth as $g)
                                <div class="flex items-center gap-3">
                                    <span class="w-10 shrink-0 text-[11px] font-semibold text-muted dark:text-slate-400 tabular-nums">{{ $g['label'] }}</span>
                                    <div class="flex-1 flex items-center gap-2">
                                        <div class="h-4 w-full overflow-hidden rounded bg-slate-100 dark:bg-slate-800 relative">
                                            <div
                                                class="absolute inset-y-0 left-0 rounded bg-emerald-500 dark:bg-emerald-600 transition-all duration-700"
                                                style="width: {{ $maxGrowth > 0 ? ($g['cumulative'] / $maxGrowth) * 100 : 0 }}%"
                                            ></div>
                                            <div
                                                class="absolute inset-y-0 left-0 rounded bg-emerald-300 dark:bg-emerald-500/60 opacity-60"
                                                style="width: {{ $maxNew > 0 ? ($g['new'] / $maxNew) * 100 : 0 }}%"
                                            ></div>
                                        </div>
                                    </div>
                                    <span class="w-16 shrink-0 text-right text-[11px] font-bold text-ink dark:text-slate-100 tabular-nums">
                                        {{ number_format($g['cumulative'], 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 flex items-center gap-4 text-[11px] text-muted dark:text-slate-400">
                            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-sm bg-emerald-500 inline-block"></span>Total kumulatif</span>
                            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-sm bg-emerald-300 dark:bg-emerald-500/60 inline-block"></span>Pendaftaran bulan ini</span>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                            <span class="text-muted dark:text-slate-400">Total sekolah terdaftar</span>
                            <span class="font-bold text-ink dark:text-slate-100">{{ number_format($schoolGrowth->last()['cumulative'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Payment Funnel --}}
                <div class="card-minimal">
                    <div class="border-b border-slate-100 dark:border-slate-800 px-5 py-4">
                        <p class="text-sm font-semibold text-ink dark:text-slate-100">Funnel Pembayaran</p>
                        <p class="mt-0.5 text-xs text-muted dark:text-slate-400">Konversi order → pembayaran</p>
                    </div>
                    <div class="p-5 space-y-2">
                        @php
                            $funnelMax = max(1, ...array_map(fn ($f) => $f['value'], $paymentFunnel));
                        @endphp
                        @foreach ($paymentFunnel as $step)
                            @php
                                $barWidth = max(4, ($step['value'] / $funnelMax) * 100);
                            @endphp
                            <div class="flex items-center gap-3">
                                <span class="w-32 shrink-0 text-xs font-medium text-muted dark:text-slate-400 truncate">{{ $step['label'] }}</span>
                                <div class="flex-1 h-5 overflow-hidden rounded bg-slate-100 dark:bg-slate-800 relative">
                                    <div
                                        class="h-full rounded transition-all duration-700"
                                        style="width: {{ $barWidth }}%; background-color: {{ $step['color'] }};"
                                    ></div>
                                </div>
                                <span class="w-16 shrink-0 text-right text-xs font-bold text-ink dark:text-slate-100 tabular-nums">
                                    {{ number_format($step['value'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                        @php
                            $convRate = $paymentFunnel[0]['value'] > 0 ? round(($paymentFunnel[3]['value'] / $paymentFunnel[0]['value']) * 100, 1) : 0;
                        @endphp
                        <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] uppercase tracking-wider text-muted dark:text-slate-400 mb-1">Tingkat Konversi</p>
                                <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $convRate }}%</p>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-wider text-muted dark:text-slate-400 mb-1">Total Order</p>
                                <p class="text-2xl font-extrabold text-ink dark:text-slate-100">{{ number_format($paymentFunnel[0]['value'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-admin-layout>
