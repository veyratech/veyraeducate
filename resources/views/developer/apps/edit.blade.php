<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white">
                    Ubah Aplikasi
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Edit detail aplikasi "{{ $marketplaceApp->name }}".
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white dark:bg-slate-850 rounded-2xl p-6 sm:p-7 border border-slate-100 dark:border-slate-800 shadow-sm max-w-2xl">
        <form method="POST" action="{{ route('developer.apps.update', $marketplaceApp) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <x-input-label for="name" value="Nama Aplikasi" />
                <input type="text" name="name" id="name" required
                    class="text-input w-full mt-1" value="{{ old('name', $marketplaceApp->name) }}">
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="slug" value="Slug (URL ID)" />
                <input type="text" name="slug" id="slug" required
                    class="text-input w-full mt-1" value="{{ old('slug', $marketplaceApp->slug) }}">
                <x-input-error :messages="$errors->get('slug')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="description" value="Deskripsi" />
                <textarea name="description" id="description" rows="4"
                    class="text-input w-full mt-1">{{ old('description', $marketplaceApp->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="category" value="Kategori" />
                    <select name="category" id="category" required class="text-input w-full mt-1">
                        <option value="akademik" {{ old('category', $marketplaceApp->category) === 'akademik' ? 'selected' : '' }}>Akademik</option>
                        <option value="keuangan" {{ old('category', $marketplaceApp->category) === 'keuangan' ? 'selected' : '' }}>Keuangan</option>
                        <option value="perpustakaan" {{ old('category', $marketplaceApp->category) === 'perpustakaan' ? 'selected' : '' }}>Perpustakaan</option>
                        <option value="kesiswaan" {{ old('category', $marketplaceApp->category) === 'kesiswaan' ? 'selected' : '' }}>Kesiswaan</option>
                        <option value="kepegawaian" {{ old('category', $marketplaceApp->category) === 'kepegawaian' ? 'selected' : '' }}>Kepegawaian</option>
                        <option value="ekskul" {{ old('category', $marketplaceApp->category) === 'ekskul' ? 'selected' : '' }}>Ekskul</option>
                        <option value="komunikasi" {{ old('category', $marketplaceApp->category) === 'komunikasi' ? 'selected' : '' }}>Komunikasi</option>
                        <option value="umum" {{ old('category', $marketplaceApp->category) === 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="lainnya" {{ old('category', $marketplaceApp->category) === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    <x-input-error :messages="$errors->get('category')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="icon" value="Icon" />
                    <input type="text" name="icon" id="icon" value="{{ old('icon', $marketplaceApp->icon) }}"
                        class="text-input w-full mt-1">
                    <x-input-error :messages="$errors->get('icon')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="access_url" value="Akses URL (opsional)" />
                    <input type="url" name="access_url" id="access_url"
                        class="text-input w-full mt-1" value="{{ old('access_url', $marketplaceApp->access_url) }}">
                    <x-input-error :messages="$errors->get('access_url')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="demo_url" value="Demo URL (opsional)" />
                    <input type="url" name="demo_url" id="demo_url"
                        class="text-input w-full mt-1" value="{{ old('demo_url', $marketplaceApp->demo_url) }}">
                    <x-input-error :messages="$errors->get('demo_url')" class="mt-1" />
                </div>
            </div>

            <div>
                <x-input-label for="documentation_url" value="Dokumentasi URL (opsional)" />
                <input type="url" name="documentation_url" id="documentation_url"
                    class="text-input w-full mt-1" value="{{ old('documentation_url', $marketplaceApp->documentation_url) }}">
                <x-input-error :messages="$errors->get('documentation_url')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="price_idr" value="Harga (Rp)" />
                    <input type="number" name="price_idr" id="price_idr" min="0"
                        class="text-input w-full mt-1" value="{{ old('price_idr', $marketplaceApp->price_idr) }}">
                    <x-input-error :messages="$errors->get('price_idr')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="revenue_share_percent" value="Revenue Share Developer (%)" />
                    <input type="number" name="revenue_share_percent" id="revenue_share_percent" min="10" max="90"
                        value="{{ old('revenue_share_percent', $marketplaceApp->revenue_share_percent) }}"
                        class="text-input w-full mt-1">
                    <x-input-error :messages="$errors->get('revenue_share_percent')" class="mt-1" />
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="primary-button">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
