<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Aplikasi Saya
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Kelola aplikasi yang Anda ajukan ke marketplace Veyra Educate.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('developer.apps.create') }}" class="primary-button">
            Ajukan Aplikasi Baru
        </a>
    </div>

    <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Slug</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Kategori</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Harga</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Dibuat</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                    @forelse ($apps as $app)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100 font-medium">{{ $app->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400 font-mono">{{ $app->slug }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ ucfirst($app->category) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 dark:text-slate-100">{{ $app->formatPrice() }}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs
                                    @if($app->status === 'pending') bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-700/50
                                    @elseif($app->status === 'approved') bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-700/50
                                    @else bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-700/50 @endif">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $app->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right text-sm">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('developer.apps.show', $app) }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">Lihat</a>
                                    @if($app->status === 'pending')
                                        <a href="{{ route('developer.apps.edit', $app) }}" class="text-xs font-semibold text-slate-600 dark:text-slate-400 hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('developer.apps.destroy', $app) }}" onsubmit="return confirm('Yakin ingin menghapus aplikasi ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-600 dark:text-red-400 hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">
                                Belum ada aplikasi yang diajukan.
                                <a href="{{ route('developer.apps.create') }}" class="font-semibold text-brand-600 dark:text-brand-400 ml-2">Buat aplikasi pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $apps->links() }}
    </div>
</x-app-layout>
