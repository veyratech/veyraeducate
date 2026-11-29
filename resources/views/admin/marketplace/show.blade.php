<x-admin-layout title="{{ $marketplaceApp->name }} — Admin {{ config('app.name') }}">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Marketplace</p>
                <h2 class="mt-1 text-xl font-bold leading-tight text-ink dark:text-slate-100">{{ $marketplaceApp->name }}</h2>
                <p class="mt-1 text-sm text-muted dark:text-slate-400">{{ $marketplaceApp->slug }} &bull; Diajukan oleh {{ $marketplaceApp->developer->name }}</p>
            </div>
            <a href="{{ route('admin.marketplace.index') }}" class="btn-minimal-secondary shrink-0">Kembali</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="container-site space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Detail --}}
                <div class="card-minimal p-5 stagger-in">
                    <p class="eyebrow mb-4">Detail Aplikasi</p>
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
                            <div class="flex flex-col gap-1">
                                <dt class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Alasan Penolakan</dt>
                                <dd class="text-xs text-slate-700 dark:text-slate-300 italic">{{ $marketplaceApp->rejection_reason ?? '-' }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Deskripsi --}}
                <div class="card-minimal p-5 stagger-in" style="animation-delay: 100ms;">
                    <p class="eyebrow mb-4">Deskripsi</p>
                    <p class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-wrap">{{ $marketplaceApp->description ?? '-' }}</p>
                </div>

                {{-- Link --}}
                <div class="lg:col-span-2 card-minimal p-5 stagger-in" style="animation-delay: 150ms;">
                    <p class="eyebrow mb-4">Link</p>
                    <div class="space-y-2">
                        @if($marketplaceApp->access_url)
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase w-24 shrink-0">Akses URL</span>
                                <a href="{{ $marketplaceApp->access_url }}" target="_blank" class="text-xs text-brand-600 dark:text-brand-400 hover:underline break-all">{{ $marketplaceApp->access_url }}</a>
                            </div>
                        @endif
                        @if($marketplaceApp->demo_url)
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase w-24 shrink-0">Demo URL</span>
                                <a href="{{ $marketplaceApp->demo_url }}" target="_blank" class="text-xs text-brand-600 dark:text-brand-400 hover:underline break-all">{{ $marketplaceApp->demo_url }}</a>
                            </div>
                        @endif
                        @if($marketplaceApp->documentation_url)
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase w-24 shrink-0">Dokumentasi</span>
                                <a href="{{ $marketplaceApp->documentation_url }}" target="_blank" class="text-xs text-brand-600 dark:text-brand-400 hover:underline break-all">{{ $marketplaceApp->documentation_url }}</a>
                            </div>
                        @endif
                        @if(! $marketplaceApp->access_url && ! $marketplaceApp->demo_url && ! $marketplaceApp->documentation_url)
                            <p class="text-xs text-slate-400 dark:text-slate-500">Belum ada link yang diisi pengembang.</p>
                        @endif
                    </div>
                </div>

                {{-- Aksi Moderasi --}}
                <div class="lg:col-span-2 card-minimal p-5 stagger-in" style="animation-delay: 200ms;">
                    <p class="eyebrow mb-4">Aksi Moderasi</p>
                    <div class="flex flex-wrap gap-3">
                        @if($marketplaceApp->status === 'pending')
                            <form method="POST" action="{{ route('admin.marketplace.approve', $marketplaceApp) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-minimal-primary">Setujui Aplikasi</button>
                            </form>

                            <button type="button" onclick="document.getElementById('rejectModal-{{ $marketplaceApp->id }}').showModal()" class="btn-minimal-danger bg-rose-600 hover:bg-rose-700 text-white border-transparent">Tolak Aplikasi</button>
                        @elseif($marketplaceApp->status === 'approved')
                            <form method="POST" action="{{ route('admin.marketplace.publish', $marketplaceApp) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-minimal-primary">Terbitkan ke Katalog Sekolah</button>
                            </form>
                        @endif
                    </div>

                    {{-- Reject modal (native dialog) --}}
                    <dialog id="rejectModal-{{ $marketplaceApp->id }}" class="modal backdrop:bg-slate-900/60 backdrop:backdrop-blur-sm">
                        <div class="card-minimal p-6 sm:p-8 w-full max-w-md shadow-2xl">
                            <h3 class="text-lg font-bold text-ink dark:text-slate-100 mb-4">Yakin menolak "{{ $marketplaceApp->name }}"?</h3>
                            <form method="POST" action="{{ route('admin.marketplace.reject', $marketplaceApp) }}">
                                @csrf @method('PATCH')
                                <textarea name="rejection_reason" rows="3" required
                                    placeholder="Alasan penolakan (wajib diisi)..."
                                    class="w-full border border-slate-200 dark:border-slate-700 rounded-xl p-3 text-sm bg-white dark:bg-slate-800 text-ink dark:text-slate-100 focus:ring-2 focus:ring-rose-500 focus:border-transparent mt-2"></textarea>
                                <div class="mt-6 flex justify-end gap-2">
                                    <button type="button" onclick="this.closest('dialog').close()" class="btn-minimal-secondary">Batal</button>
                                    <button type="submit" class="btn-minimal-danger bg-rose-600 hover:bg-rose-700 text-white !border-transparent">Yakin, Tolak</button>
                                </div>
                            </form>
                        </div>
                    </dialog>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
