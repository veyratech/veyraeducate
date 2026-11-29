<x-admin-layout title="Dokumentasi API — Admin {{ config('app.name') }}">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Akses API</p>
                <h2 class="mt-1 text-xl font-bold leading-tight text-ink dark:text-slate-100">Dokumentasi API</h2>
                <p class="mt-1 text-sm text-muted">Panduan memakai token API untuk integrasi pihak ketiga.</p>
            </div>
            <a href="{{ route('admin.api-tokens.create') }}" class="btn-minimal-primary whitespace-nowrap">Buat Token</a>
        </div>
    </x-slot>

    @php
        $apiBase = url('/api');
        $tokenExample = '123|abcdef123456';
        $authHeaderExample = "Authorization: Bearer {$tokenExample}";
        $curlExample = "curl {$apiBase}/v1/school -H \"Authorization: Bearer {$tokenExample}\"";
        $jsExample = "const res = await fetch('{$apiBase}/v1/apps', {\n"
            . "    headers: { Authorization: 'Bearer {$tokenExample}' },\n"
            . "});\n"
            . "const { data } = await res.json();";
        $pyExample = "import requests\n\n"
            . "r = requests.get(\n"
            . "    \"{$apiBase}/v1/subscription\",\n"
            . "    headers={\"Authorization\": \"Bearer {$tokenExample}\"},\n"
            . ")\n"
            . "print(r.status_code, r.json())";
    @endphp

    <div class="py-8">
        <div class="container-site space-y-6 max-w-4xl">

            {{-- 1. Cara memakai token --}}
            <div class="card-minimal p-6 stagger-in">
                <p class="eyebrow">Mulai</p>
                <h3 class="mt-1.5 text-base font-bold text-ink dark:text-slate-100">Cara memakai token</h3>
                <ol class="mt-3 space-y-2.5 text-sm text-muted dark:text-slate-400 list-decimal list-inside">
                    <li>Buat token di <a href="{{ route('admin.api-tokens.create') }}" class="font-semibold text-brand-700 dark:text-brand-400 hover:underline">API Tokens &rarr; Buat Token</a> dengan ability <strong class="font-semibold text-ink dark:text-slate-200">read</strong>. Token terikat ke <em>sekolah dari akun yang membuat</em>.</li>
                    <li>Salin token yang tampil <strong class="font-semibold text-ink dark:text-slate-200">sekali</strong> (format <code class="font-mono text-xs">123|abcdef...</code>). Tidak bisa dilihat lagi.</li>
                    <li>Kirim di setiap request lewat header <code class="font-mono text-xs">Authorization: Bearer &lt;token&gt;</code>.</li>
                </ol>
            </div>

            {{-- 2. Autentikasi --}}
            <div class="card-minimal p-6 stagger-in" style="animation-delay: 60ms;">
                <p class="eyebrow">Autentikasi</p>
                <h3 class="mt-1.5 text-base font-bold text-ink dark:text-slate-100">Format request</h3>
                <p class="mt-2 text-sm text-muted dark:text-slate-400">Base URL saat ini: <code class="font-mono text-xs text-ink dark:text-slate-200">{{ $apiBase }}</code></p>

                <div class="mt-3">
                    <x-code-block lang="header" :code="$authHeaderExample" />
                </div>

                <div class="mt-4 p-3 rounded-lg bg-gold-50/60 border border-gold-200/70 text-xs text-gold-800 dark:bg-gold-950/20 dark:border-gold-800/40 dark:text-gold-300">
                    <strong class="font-bold">Kebijakan expiry:</strong> token tanpa tanggal kedaluwarsa otomatis hidup 90 hari. Token dapat dicabut manual lewat menu API Tokens.
                </div>
            </div>

            {{-- 3. Endpoint --}}
            <div class="card-minimal overflow-hidden stagger-in" style="animation-delay: 120ms;">
                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                    <p class="eyebrow">Endpoint</p>
                    <h3 class="mt-1 text-sm font-bold text-ink dark:text-slate-100">
                        API v1 <span class="font-normal text-muted dark:text-slate-400">&mdash; read-only, butuh ability <code class="font-mono text-[10px]">read</code> atau <code class="font-mono text-[10px]">*</code></span>
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-minimal w-full">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Endpoint</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([
                                ['path' => '/v1/school', 'desc' => 'Data sekolah pemilik token (404 jika akun tidak terikat sekolah)'],
                                ['path' => '/v1/apps', 'desc' => 'Daftar aplikasi yang tersedia di sekolah'],
                                ['path' => '/v1/apps/{slug}', 'desc' => 'Detail satu aplikasi berdasarkan slug'],
                                ['path' => '/v1/subscription', 'desc' => 'Status langganan sekolah'],
                                ['path' => '/v1/announcements', 'desc' => 'List pengumuman'],
                            ] as $ep)
                                <tr>
                                    <td class="table-cell">
                                        <span class="badge-minimal badge-minimal-active">GET</span>
                                    </td>
                                    <td class="table-cell">
                                        <code class="font-mono text-xs text-ink dark:text-slate-200">{{ $ep['path'] }}</code>
                                    </td>
                                    <td class="table-cell table-cell-muted">{{ $ep['desc'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 4. Contoh request --}}
            <div class="card-minimal p-6 space-y-4 stagger-in" style="animation-delay: 180ms;">
                <div>
                    <p class="eyebrow">Contoh</p>
                    <h3 class="mt-1.5 text-sm font-bold text-ink dark:text-slate-100">
                        Panggil endpoint &mdash; ganti <code class="font-mono text-xs">{{ $tokenExample }}</code> dengan token lo
                    </h3>
                </div>

                <x-code-block lang="cURL" :code="$curlExample" />
                <x-code-block lang="JavaScript" :code="$jsExample" />
                <x-code-block lang="Python" :code="$pyExample" />
            </div>

            {{-- 5. Error codes --}}
            <div class="card-minimal overflow-hidden stagger-in" style="animation-delay: 240ms;">
                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                    <p class="eyebrow">Troubleshooting</p>
                    <h3 class="mt-1 text-sm font-bold text-ink dark:text-slate-100">Kode error umum</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-minimal w-full">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Arti</th>
                                <th>Solusi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="table-cell"><span class="badge-minimal badge-minimal-pending">401</span></td>
                                <td class="table-cell">Token kosong, salah, atau sudah kedaluwarsa</td>
                                <td class="table-cell table-cell-muted">Buat token baru</td>
                            </tr>
                            <tr>
                                <td class="table-cell"><span class="badge-minimal badge-minimal-danger">403</span></td>
                                <td class="table-cell">Token tidak punya ability <code class="font-mono text-[10px]">read</code> (mis. hanya <code class="font-mono text-[10px]">write</code>)</td>
                                <td class="table-cell table-cell-muted">Buat token dengan ability <code class="font-mono text-[10px]">read</code> atau <code class="font-mono text-[10px]">*</code></td>
                            </tr>
                            <tr>
                                <td class="table-cell"><span class="badge-minimal badge-minimal-inactive">404</span></td>
                                <td class="table-cell">Akun pemilik token tidak terikat sekolah (<code class="font-mono text-[10px]">/v1/school</code>)</td>
                                <td class="table-cell table-cell-muted">Buat token dari akun operator sekolah</td>
                            </tr>
                            <tr>
                                <td class="table-cell"><span class="badge-minimal badge-minimal-draft">422</span></td>
                                <td class="table-cell">Format request salah / resource tidak ada</td>
                                <td class="table-cell table-cell-muted">Cek slug aplikasi via <code class="font-mono text-[10px]">/v1/apps</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
