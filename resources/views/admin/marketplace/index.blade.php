<x-admin-layout title="Moderasi Marketplace — Admin {{ config('app.name') }}">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Marketplace</p>
                <h2 class="mt-1 text-xl font-bold leading-tight text-ink dark:text-slate-100">Moderasi Marketplace</h2>
                <p class="mt-1 text-sm text-muted">Tinjau aplikasi yang diajukan oleh pengembang pihak ketiga.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.marketplace.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status', 'pending') === 'pending' ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Pending</a>
                <a href="{{ route('admin.marketplace.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status') === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Disetujui</a>
                <a href="{{ route('admin.marketplace.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status') === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Ditolak</a>
                <a href="{{ route('admin.marketplace.index', ['status' => 'all']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status') === 'all' ? 'bg-slate-200 text-slate-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="container-site space-y-6">
            <div class="card-minimal overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Pengembang</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Kategori</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Harga</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Diajukan</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                            @forelse ($apps as $app)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                                    <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100 font-medium">{{ $app->name }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ optional($app->developer)->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ ucfirst($app->category) }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $app->formatPrice() }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs
                                            @if($app->status === 'pending') bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300
                                            @elseif($app->status === 'approved') bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300
                                            @else bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 @endif">
                                            {{ ucfirst($app->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $app->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3 text-right text-sm">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.marketplace.show', $app) }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">Lihat</a>
                                            @if($app->status === 'pending')
                                                <form method="POST" action="{{ route('admin.marketplace.approve', $app) }}" class="inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">Setujui</button>
                                                </form>
                                                <button type="button" class="text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline" onclick="rejectApp({{ $app->id }})">Tolak</button>
                                            @elseif($app->status === 'approved')
                                                <form method="POST" action="{{ route('admin.marketplace.publish', $app) }}" class="inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Terbitkan</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">Tidak ada aplikasi dengan status ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $apps->links() }}
            </div>

            <div class="card-minimal p-4 stagger-in" style="animation-delay: 200ms;">
                <p class="eyebrow">Tentang marketplace</p>
                <ul class="mt-2 space-y-1 text-xs text-muted dark:text-slate-400">
                    <li>&bull; Aplikasi dari pengembang pihak ketiga masuk ke tahap <strong class="font-semibold text-ink dark:text-slate-200">Pending</strong> setelah diajukan.</li>
                    <li>&bull; Setelah <strong class="font-semibold text-ink dark:text-slate-200">Disetujui</strong>, admin dapat menerbitkannya ke katalog sekolah.</li>
                    <li>&bull; Gunakan filter tab di atas untuk melihat berdasarkan status.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Reject modal --}}
    <template id="rejectModalTpl">
        <div class="relative z-[200] hidden" id="rejectModal">
            <div class="fixed inset-0 z-[200] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 sm:p-8 w-full max-w-md shadow-2xl border border-slate-200 dark:border-slate-800">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-4">Tolak Aplikasi</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">
                        Berikan alasan penolakan yang akan dikirim ke pengembang.
                    </p>
                    <form id="rejectForm" method="POST">
                        @csrf @method('PATCH')
                        <textarea name="rejection_reason" rows="4" required
                            placeholder="Alasan penolakan..."
                            class="w-full border border-slate-200 dark:border-slate-700 rounded-xl p-3 text-sm bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500 focus:border-transparent"></textarea>
                        <div class="mt-6 flex justify-end gap-2">
                            <button type="button" onclick="closeRejectModal()" class="btn-minimal-secondary">Batal</button>
                            <button type="submit" class="btn-minimal-danger bg-rose-600 hover:bg-rose-700 text-white !border-transparent">Tolak Aplikasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <script>
        function rejectApp(appId) {
            const tpl = document.getElementById('rejectModalTpl');
            let modal = document.getElementById('rejectModal');
            if (!modal) {
                modal = tpl.content.firstElementChild.cloneNode(true);
                modal.id = 'rejectModal';
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            const form = document.getElementById('rejectForm');
            form.action = '{{ route("admin.marketplace.reject", "__ID__") }}'.replace('__ID__', appId);
        }
        function closeRejectModal() {
            const modal = document.getElementById('rejectModal');
            if (modal) modal.remove();
        }
    </script>
</x-admin-layout>
