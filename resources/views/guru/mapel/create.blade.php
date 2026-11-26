<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('guru.mapel.index') }}" class="text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition">← Kembali</a>
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Tambah Mata Pelajaran
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm">
        <form method="POST" action="{{ route('guru.mapel.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Nama Mapel *</label>
                    <input type="text" name="nama" required value="{{ old('nama') }}" placeholder="Contoh: Matematika" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                    @error('nama') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Kode (opsional)</label>
                    <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: MTK" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">
                    @error('kode') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Deskripsi (opsional)</label>
                    <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat mapel…" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm text-slate-900 dark:text-slate-100 focus:ring-brand-500 focus:border-brand-500">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="primary-button">Simpan Mapel</button>
                <a href="{{ route('guru.mapel.index') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
