<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Moderasi Marketplace
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Tinjau aplikasi yang diajukan oleh pengembang pihak ketiga.
                </p>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.marketplace.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status', 'pending') === 'pending' ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Pending</a>
            <a href="{{ route('admin.marketplace.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status') === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Disetujui</a>
            <a href="{{ route('admin.marketplace.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status') === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Ditolak</a>
            <a href="{{ route('admin.marketplace.index', ['status' => 'all']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request()->query('status') === 'all' ? 'bg-slate-200 text-slate-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
        </div>
    </x-slot>

    <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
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
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100 font-medium">{{ $app->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ optional($app->developer)->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ ucfirst($app->category) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $app->formatPrice() }}</td>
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

    {{-- Reject modal --}}
    <div x-data="{ open: false, appId: null }"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm"
         @click.outside="open = false">
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-8 w-full max-w-md shadow-2xl border border-slate-200 dark:border-slate-800">
            <h3 class="text-lg font-black text-slate-900 dark:text-white mb-4">Tolak Aplikasi</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300 mb-6">
                Berikan alasan penolakan yang akan dikirim ke pengembang.
            </p>

            <form method="POST" action="" x-bind:action="'{{ route('admin.marketplace.reject', '__ID__') }}'.replace('__ID__', appId)">
                @csrf @method('PATCH')
                <input type="hidden" name="rejection_reason" x-model="reason">
                <textarea name="rejection_reason" x-model="reason" rows="4"
                    class="w-full text-input mt-2 border border-slate-200 dark:border-slate-700 rounded-xl"></textarea>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white hover:bg-rose-700">Terima Penolakan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function rejectApp(id) {
            const data = { open: true, appId: id, reason: '' };
            Object.assign(window, { rejectModalData: data });
            document.dispatchEvent(new CustomEvent('open-reject-modal', { detail: data }));
        }
    </script>
</x-app-layout>
