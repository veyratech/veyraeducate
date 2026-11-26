<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Ajukan Aplikasi Baru
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Aplikasi akan direview oleh admin sebelum muncul di katalog sekolah.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm max-w-2xl">
        <form method="POST" action="{{ route('developer.apps.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" value="Nama Aplikasi" />
                <input type="text" name="name" id="name" required
                    placeholder="Contoh: E-Library Interaktif"
                    class="text-input w-full mt-1" value="{{ old('name') }}">
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="slug" value="Slug (URL ID)" />
                <input type="text" name="slug" id="slug" required
                    placeholder="contoh: elibrary-interaktif"
                    class="text-input w-full mt-1" value="{{ old('slug') }}">
                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">
                    Digunakan sebagai identifikasi unik dalam URL. Huruf kecil, angka, strip, dan underscore saja.
                </p>
                <x-input-error :messages="$errors->get('slug')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="description" value="Deskripsi" />
                <textarea name="description" id="description" rows="4"
                    placeholder="Ceritakan singkat tentang aplikasi Anda..."
                    class="text-input w-full mt-1">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="category" value="Kategori" />
                    <select name="category" id="category" required class="text-input w-full mt-1">
                        <option value="akademik" {{ old('category', 'akademik') === 'akademik' ? 'selected' : '' }}>Akademik</option>
                        <option value="keuangan" {{ old('category') === 'keuangan' ? 'selected' : '' }}>Keuangan</option>
                        <option value="perpustakaan" {{ old('category') === 'perpustakaan' ? 'selected' : '' }}>Perpustakaan</option>
                        <option value="kesiswaan" {{ old('category') === 'kesiswaan' ? 'selected' : '' }}>Kesiswaan</option>
                        <option value="kepegawaian" {{ old('category') === 'kepegawaian' ? 'selected' : '' }}>Kepegawaian</option>
                        <option value="ekskul" {{ old('category') === 'ekskul' ? 'selected' : '' }}>Ekskul</option>
                        <option value="komunikasi" {{ old('category') === 'komunikasi' ? 'selected' : '' }}>Komunikasi</option>
                        <option value="umum" {{ old('category', 'umum') === 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="lainnya" {{ old('category') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    <x-input-error :messages="$errors->get('category')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="icon" value="Icon" />
                    <input type="text" name="icon" id="icon" value="{{ old('icon', 'app') }}"
                        class="text-input w-full mt-1">
                    <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">
                        Contoh: book-open, calculator, chat-bubble-left-right
                    </p>
                    <x-input-error :messages="$errors->get('icon')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="access_url" value="Akses URL (opsional)" />
                    <input type="url" name="access_url" id="access_url"
                        placeholder="https://contoh.com/app"
                        class="text-input w-full mt-1" value="{{ old('access_url') }}">
                    <x-input-error :messages="$errors->get('access_url')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="demo_url" value="Demo URL (opsional)" />
                    <input type="url" name="demo_url" id="demo_url"
                        placeholder="https://contoh.com/demo"
                        class="text-input w-full mt-1" value="{{ old('demo_url') }}">
                    <x-input-error :messages="$errors->get('demo_url')" class="mt-1" />
                </div>
            </div>

            <div>
                <x-input-label for="documentation_url" value="Dokumentasi URL (opsional)" />
                <input type="url" name="documentation_url" id="documentation_url"
                    placeholder="https://contoh.com/docs"
                    class="text-input w-full mt-1" value="{{ old('documentation_url') }}">
                <x-input-error :messages="$errors->get('documentation_url')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="price_idr" value="Harga (Rp)" />
                    <input type="number" name="price_idr" id="price_idr" min="0"
                        placeholder="0 jika gratis"
                        class="text-input w-full mt-1" value="{{ old('price_idr', 0) }}">
                    <x-input-error :messages="$errors->get('price_idr')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="revenue_share_percent" value="Revenue Share Developer (%)" />
                    <input type="number" name="revenue_share_percent" id="revenue_share_percent" min="10" max="90"
                        value="{{ old('revenue_share_percent', 80) }}"
                        class="text-input w-full mt-1">
                    <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">
                        Persentase pendapatan yang Anda terima dari setiap penjualan.
                    </p>
                    <x-input-error :messages="$errors->get('revenue_share_percent')" class="mt-1" />
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="primary-button">
                    Ajukan untuk Review
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
