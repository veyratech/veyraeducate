<x-admin-guest-layout title="Login Admin - {{ config('app.name') }}">
    <div class="text-center mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">Masuk Panel Admin</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Gunakan kredensial akses admin Anda.</p>
    </div>

    <x-auth-session-status class="mb-6" :status="session('status')" />

    @if (session('admin_login_hint'))
        <div class="mb-6 rounded-xl border border-gold-200 bg-gold-50 px-4 py-3 text-sm text-slate-800 dark:border-gold-900/60 dark:bg-gold-950/40 dark:text-gold-200">
            {{ session('admin_login_hint') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Email Admin</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
                <input id="email" class="input-premium pl-11" type="email" name="email" value="{{ old('email') }}" required placeholder="admin@veyraeducate.com" autocomplete="email">
            </div>
            <x-input-error :messages="$errors->get('email')" class="text-xs mt-1.5" />
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Kata Sandi</label>
                <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300">Lupa kata sandi?</a>
            </div>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
                <input id="password" class="input-premium pl-11" type="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            </div>
            <x-input-error :messages="$errors->get('password')" class="text-xs mt-1.5" />
        </div>

        <label class="flex cursor-pointer items-center gap-2.5 py-1">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 dark:border-slate-600 dark:bg-slate-800">
            <span class="text-sm text-slate-600 dark:text-slate-300">Ingat sesi login</span>
        </label>

        <button type="submit" class="btn-brand w-full">
            Masuk ke Panel Admin
        </button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form[action*="login"]');
            if (!form) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    form.submit();
                    return;
                }
                const overlay = document.getElementById('page-transition');
                if (!overlay) { form.submit(); return; }

                // Tutup layar penuh dengan portal (lingkaran mekar)
                overlay.classList.add('active');
                // Flag: dashboard akan melakukan "zoom out" untuk mengungkap dirinya
                try { sessionStorage.setItem('veyra:enter', '1'); } catch (err) {}

                // Tunggu layar tertutup penuh, lalu navigasi.
                // Dashboard (yang dituju) yang akan menjalankan zoom-out reveal.
                setTimeout(function () { form.submit(); }, 620);
            });
        });
    </script>
</x-admin-guest-layout>
