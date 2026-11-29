@php
    $badge = $section->field('badge', 'Fitur');
    $title = $section->field('title', 'Satu wadah untuk semua aplikasi sekolah');
    $subtitle = $section->field('subtitle', 'Platform siap pakai: akun, langganan, dan slot aplikasi yang menunggu diisi.');
    $items = $section->field('items', [
        ['title' => 'Dashboard sekolah', 'body' => 'Satu dashboard untuk operator: status langganan, ringkasan, dan akses aplikasi.', 'accent' => 'brand'],
        ['title' => 'Slot aplikasi siap tanam', 'body' => 'Aplikasi sekolah tinggal diunggah ke wadah — tampil di dashboard tanpa daftar ulang.', 'accent' => 'gold'],
        ['title' => 'Multi-sekolah (tenant)', 'body' => 'Setiap sekolah punya data terisolasi — aman untuk banyak mitra.', 'accent' => 'sky'],
        ['title' => 'Akun terpusat', 'body' => 'Satu kredensial untuk masuk panel dan seluruh aplikasi aktif dalam langganan.', 'accent' => 'teal'],
        ['title' => 'Pembayaran resmi', 'body' => 'QRIS, virtual account, dan e-wallet via Midtrans — aktivasi otomatis setelah lunas.', 'accent' => 'amber'],
        ['title' => 'Panel admin lengkap', 'body' => 'Kelola sekolah, pengguna, paket, dan pembayaran dari satu tempat.', 'accent' => 'emerald'],
    ]);
    $hasCustomBg = $section->hasCustomBackground();
    $sectionBgClasses = $hasCustomBg ? $section->getBackgroundClasses() : 'bg-gradient-to-b from-slate-50 to-white dark:from-slate-950 dark:to-slate-900';
    $sectionStyle = $hasCustomBg ? $section->getBackgroundInlineStyle() : '';
    $isDark = $section->isDarkBackground();
@endphp

<section class="relative py-14 sm:py-20 {{ $sectionBgClasses }}" @if($sectionStyle) style="{{ $sectionStyle }}" @endif id="fitur">
    @if ($hasCustomBg && $section->getBgType() === 'custom_image')
        <div class="pointer-events-none absolute inset-0 {{ $section->getOverlayClasses() }}" aria-hidden="true"></div>
    @endif
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            @if ($badge)
                <div class="blur-reveal inline-flex items-center gap-2 rounded-full border {{ $isDark ? 'border-white/20 bg-white/10 text-brand-300' : 'border-brand-200 dark:border-brand-800 bg-brand-50 dark:bg-brand-950/40 text-brand-700 dark:text-brand-300' }} px-3.5 py-1 text-xs sm:text-sm font-semibold mb-5 sm:mb-6" style="--reveal-delay: 0ms;">
                    <span class="flex h-1.5 w-1.5 rounded-full {{ $isDark ? 'bg-brand-400' : 'bg-brand-500' }}"></span>
                    {{ $badge }}
                </div>
            @endif
            <h2 data-split data-split-step="90" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight {{ $isDark ? 'text-white' : 'text-slate-900 dark:text-slate-100' }}">
                {{ $title }}
            </h2>
            @if ($subtitle)
                <p class="blur-reveal mt-3 sm:mt-4 text-sm sm:text-lg leading-relaxed {{ $isDark ? 'text-slate-200' : 'text-slate-600 dark:text-slate-400' }}" style="--reveal-delay: 220ms;">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        <div class="mt-8 sm:mt-12 grid gap-4 sm:gap-6 sm:grid-cols-2 lg:grid-cols-3 stagger-reveal">
            @foreach ($items as $fIdx => $item)
                <div class="group relative rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-brand-300 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900/50">
                    <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition-colors group-hover:bg-brand-600 group-hover:text-white dark:bg-slate-800 dark:text-brand-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $item['title'] ?? '' }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $item['body'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
