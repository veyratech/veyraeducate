<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    {{ $marketplaceApp->name }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ $marketplaceApp->slug }} &bull; Diajukan oleh {{ $marketplaceApp->developer->name }}
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.marketplace.index') }}" class="secondary-button text-sm px-4 py-2">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Detail Aplikasi</h3>

            <dl class="space-y-3">
                <div class="flex justify-between">
                    <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</dt>
                    <dd class="text-xs font-medium">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs
                            @if($marketplaceApp->status === 'pending') bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300
                            @elseif($marketplaceApp->status === 'approved') bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300
                            @else bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 @endif">
                            {{ ucfirst($marketplaceApp->status) }}
                        </span>
                    </dd>
                </div>

                <div class="flex justify-between">
                    <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Kategori</dt>
                    <dd class="text-xs text-slate-900 dark:text-slate-100">{{ ucfirst($marketplaceApp->category) }}</dd>
                </div>

                <div class="flex justify-between">
                    <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Harga</dt>
                    <dd class="text-xs text-slate-900 dark:text-slate-100">{{ $marketplaceApp->formatPrice() }}</dd>
                </div>

                <div class="flex justify-between">
                    <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Revenue Share</dt>
                    <dd class="text-xs text-slate-900 dark:text-slate-100">{{ $marketplaceApp->revenueShareLabel() }}</dd>
                </div>

                <div class="flex justify-between">
                    <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Pengembang</dt>
                    <dd class="text-xs text-slate-900 dark:text-slate-100">{{ $marketplaceApp->developer->name }}</dd>
                </div>

                <div class="flex justify-between">
                    <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Email Pengembang</dt>
                    <dd class="text-xs text-slate-900 dark:text-slate-100">{{ $marketplaceApp->developer->email }}</dd>
                </div>

                @if($marketplaceApp->status === 'approved')
                    <div class="flex justify-between">
                        <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Disetujui oleh</dt>
                        <dd class="text-xs text-slate-900 dark:text-slate-100">{{ optional($marketplaceApp->approver)->name ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Tanggal Approval</dt>
                        <dd class="text-xs text-slate-900 dark:text-slate-100">{{ optional($marketplaceApp->approved_at)->format('d M Y H:i') ?? '-' }}</dd>
                    </div>
                @endif

                @if($marketplaceApp->status === 'rejected')
                    <div class="flex justify-between">
                        <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Alasan Penolakan</dt>
                        <dd class="text-xs text-slate-900 dark:text-slate-100 italic">{{ $marketplaceApp->rejection_reason ?? '-' }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Deskripsi</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-wrap">{{ $marketplaceApp->description ?? '-' }}</p>
        </div>

        <div class="lg:col-span-2 bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Link</h3>
            <div class="space-y-2">
                @if($marketplaceApp->access_url)
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase w-24">Akses URL</span>
                        <a href="{{ $marketplaceApp->access_url }}" target="_blank" class="text-xs text-brand-600 dark:text-brand-400 hover:underline break-all">{{ $marketplaceApp->access_url }}</a>
                    </div>
                @endif

                @if($marketplaceApp->demo_url)
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase w-24">Demo URL</span>
                        <a href="{{ $marketplaceApp->demo_url }}" target="_blank" class="text-xs text-brand-600 dark:text-brand-400 hover:underline break-all">{{ $marketplaceApp->demo_url }}</a>
                    </div>
                @endif

                @if($marketplaceApp->documentation_url)
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase w-24">Dokumentasi</span>
                        <a href="{{ $marketplaceApp->documentation_url }}" target="_blank" class="text-xs text-brand-600 dark:text-brand-400 hover:underline break-all">{{ $marketplaceApp->documentation_url }}</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-sm font-black text-slate-900 dark:text-white mb-4">Aksi Moderasi</h3>
            <div class="flex flex-wrap gap-3">
                @if($marketplaceApp->status === 'pending')
                    <form method="POST" action="{{ route('admin.marketplace.approve', $marketplaceApp) }}" class="inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="primary-button">
                            Setujui Aplikasi
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.marketplace.reject', $marketplaceApp) }}" class="inline">
                        @csrf @method('PATCH')
                        <div class="relative">
                            <button type="button" class="secondary-button px-4 py-2" onclick="this.nextElementSibling.showModal()">
                                Tolak Aplikasi
                            </button>
                            <dialog class="modal modal-open border border-rose-500 bg-rose-50/5 text-rose-900 shadow-lg rounded-2xl">
                                <div class="modal-box p-6">
                                    <h3 class="font-bold text-lg mb-4">Yakin menolak "{{ $marketplaceApp->name }}"?</h3>
                                    <textarea name="rejection_reason" rows="3" class="w-full text-input mb-4 border border-rose-200/50 rounded-xl" placeholder="Alasan penolakan..."></textarea>
                                    <div class="justify-end gap-2">
                                        <button class="btn btn-sm btn-secondary" onclick="this.closest('dialog').close()">Batal</button>
                                        <button type="submit" class="btn btn-sm btn-rose">Yakin, Tolak</button>
                                    </div>
                                </div>
                                <form method="dialog" class="modal-backdrop">
                                    <button>close</button>
                                </form>
                            </dialog>
                        </div>
                        @csrf @method('PATCH')
                    </form>
                @endif

                @if($marketplaceApp->status === 'approved')
                    <form method="POST" action="{{ route('admin.marketplace.publish', $marketplaceApp) }}" class="inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-semibold shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5">
                            Terbitkan ke Katalog
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
