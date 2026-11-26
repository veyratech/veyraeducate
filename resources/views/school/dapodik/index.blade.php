<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Integrasi Dapodik
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Impor dan eksport data siswa & guru dalam format CSV Dapodik/EMIS.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Siswa Terdaftar</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $siswaCount }}</h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h2m-9 0h2.25m-1.875 3a4.5 4.5 0 015.628 5.628l1.242-1.242a4.5 4.5 0 105.628-5.628l1.242 1.242A4.5 4.5 0 0112 20.25m0-10.5a4.5 4.5 0 105.628 5.628l1.242-1.242a4.5 4.5 0 11-5.628-5.628l-1.242 1.242a4.5 4.5 0 01-5.628-5.628l-1.242 1.242z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex gap-3">
                <a
                    href="{{ route('dapodik.export-siswa') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 px-3 py-2 text-xs font-semibold hover:bg-emerald-100 dark:hover:bg-emerald-950/60 transition"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Guru Terdaftar</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $guruCount }}</h3>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex gap-3">
                <a
                    href="{{ route('dapodik.export-guru') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 dark:border-indigo-800/60 bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-300 px-3 py-2 text-xs font-semibold hover:bg-indigo-100 dark:hover:bg-indigo-950/60 transition"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>

        <div class="lg:col-span-3 bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Template Format CSV Dapodik</h3>
                <div class="flex gap-2">
                    <a
                        href="{{ route('school.settings.template-dapodik', 'siswa') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-brand-200 dark:border-brand-800 bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-300 px-3 py-2 text-xs font-semibold hover:bg-brand-100 dark:hover:bg-brand-950/60 transition"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Template Siswa
                    </a>
                    <a
                        href="{{ route('school.settings.template-dapodik', 'guru') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-brand-200 dark:border-brand-800 bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-300 px-3 py-2 text-xs font-semibold hover:bg-brand-100 dark:hover:bg-brand-950/60 transition"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Template Guru
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Import Siswa --}}
                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-6 border border-slate-200/50 dark:border-slate-800">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100 mb-4">Impor Siswa dari CSV</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                        Upload berkas CSV hasil unduhan dari Dapodik/EMIS. Kolom yang dibaca: NISN, NIK, Nama Siswa, Jenis Kelamin, Tingkat Kelas, Rombel, Tempat Lahir, Tanggal Lahir, No WhatsApp.
                    </p>
                    <form method="POST" action="{{ route('dapodik.import-siswa') }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Berkas CSV</label>
                            <input type="file" name="file" accept=".csv,.txt" required
                                class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-xl file:border-0 file:bg-brand-600 file:px-3 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-500">
                        </div>
                        <button type="submit" class="primary-button w-full text-xs py-2">
                            Impor Siswa
                        </button>
                    </form>
                </div>

                {{-- Import Guru --}}
                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-6 border border-slate-200/50 dark:border-slate-800">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100 mb-4">Impor Guru dari CSV</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                        Upload berkas CSV guru dari Dapodik/EMIS. Kolom yang dibaca: NUPTK, NIP, Nama Lengkap, Gelar, Jenis Kelamin, Mata Pelajaran, No WhatsApp, Email Akun.
                    </p>
                    <form method="POST" action="{{ route('dapodik.import-guru') }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Berkas CSV</label>
                            <input type="file" name="file" accept=".csv,.txt" required
                                class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-xl file:border-0 file:bg-indigo-600 file:px-3 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-indigo-500">
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl font-semibold text-xs shadow-lg shadow-indigo-500/25 transition hover:-translate-y-0.5 w-full">
                            Impor Guru
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3 bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Catatan Penting</h3>
            <ul class="space-y-2 text-xs text-slate-500 dark:text-slate-400 list-disc pl-5">
                <li>Akun siswa yang diimpor akan otomatis diberi role <strong>Siswa</strong> dan dapat login ke <strong>Portal Siswa</strong>.</li>
                <li>Akun guru yang diimpor akan otomatis diberi role <strong>Guru</strong> dan dapat login ke <strong>Portal Guru</strong>.</li>
                <li>Kata sandi default untuk semua akun impor adalah <code>password</code>. Harap ganti setelah login pertama kali.</li>
                <li>Email akun dihasilkan otomatis dari NISN/NUPTK jika kolom email kosong (contoh: <code>0081234567@sekolah.local</code>).</li>
                <li>Pastikan file CSV menggunakan encoding <strong>UTF-8</strong> agar karakter khusus tidak rusak.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
