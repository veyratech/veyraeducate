<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Database\Seeders\HomepageSectionSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomepageSectionController extends Controller
{
    /**
     * Display a listing of homepage sections.
     */
    public function index(): View
    {
        $sections = HomepageSection::query()->ordered()->get();

        return view('admin.homepage.index', compact('sections'));
    }

    /**
     * Show the form for creating a new section.
     */
    public function create(): View
    {
        $nextOrder = (HomepageSection::query()->max('order_position') ?? 0) + 1;

        return view('admin.homepage.create', compact('nextOrder'));
    }

    /**
     * Store a newly created section.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'section_type' => ['required', 'string', 'in:custom_banner,custom_content,features,faq,cta,trust_strip,testimonials,app_showcase,workflow,ecosystem'],
            'order_position' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'bg_image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'item_images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'step_images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'testimonial_avatars.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
        ], [
            'title.required' => 'Judul container wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'section_type.required' => 'Pilih jenis container terlebih dahulu.',
            'section_type.in' => 'Jenis container tidak valid.',
            'image.max' => 'Ukuran foto tidak boleh melebihi 40 MB.',
            'bg_image_file.max' => 'Ukuran background tidak boleh melebihi 40 MB.',
            'item_images.*.max' => 'Ukuran item image tidak boleh melebihi 40 MB.',
            'step_images.*.max' => 'Ukuran step image tidak boleh melebihi 40 MB.',
            'testimonial_avatars.*.max' => 'Ukuran avatar tidak boleh melebihi 40 MB.',
            'image.mimes' => 'Format foto harus JPG, PNG, WEBP, atau GIF.',
            'bg_image_file.mimes' => 'Format background harus JPG, PNG, WEBP, atau GIF.',
        ]);

        try {
            $warnings = [];
            $content = $this->extractContentFromRequest($request, $validated['section_type'], [], $warnings);

            $nextOrder = $validated['order_position'] ?? ((HomepageSection::query()->max('order_position') ?? 0) + 1);

            HomepageSection::query()->create([
                'key' => 'custom_'.time(),
                'title' => $validated['title'],
                'section_type' => $validated['section_type'],
                'order_position' => $nextOrder,
                'is_active' => $request->boolean('is_active', true),
                'content' => $content,
            ]);

            $msg = 'Container baru berhasil ditambahkan ke homepage!';
            if (! empty($warnings)) {
                $msg .= ' (Perhatian: ' . implode('; ', $warnings) . ')';
            }
            $redirect = redirect()->route('admin.homepage-sections.index')->with('status', $msg);
            if (! empty($warnings)) {
                $redirect->with('upload_warnings', $warnings);
            }
            return $redirect;
        } catch (\Throwable $e) {
            \Log::error('HomepageSection store failed: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'title' => $validated['title'] ?? null,
                'type' => $validated['section_type'] ?? null,
                'has_image' => $request->hasFile('image'),
            ]);

            return back()->withErrors(['__global' => 'Gagal menyimpan: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Show the form for editing the specified section.
     */
    public function edit(HomepageSection $section): View
    {
        return view('admin.homepage.edit', compact('section'));
    }

    /**
     * Update the specified section.
     */
    public function update(Request $request, HomepageSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'order_position' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'bg_image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'item_images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'step_images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
            'testimonial_avatars.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:40960'],
        ], [
            'title.required' => 'Judul container wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'order_position.required' => 'Urutan tampil wajib diisi.',
            'image.max' => 'Ukuran foto tidak boleh melebihi 40 MB.',
            'bg_image_file.max' => 'Ukuran background tidak boleh melebihi 40 MB.',
            'item_images.*.max' => 'Ukuran item image tidak boleh melebihi 40 MB.',
            'step_images.*.max' => 'Ukuran step image tidak boleh melebihi 40 MB.',
            'testimonial_avatars.*.max' => 'Ukuran avatar tidak boleh melebihi 40 MB.',
            'image.mimes' => 'Format foto harus JPG, PNG, WEBP, atau GIF.',
            'bg_image_file.mimes' => 'Format background harus JPG, PNG, WEBP, atau GIF.',
        ]);

        $warnings = [];
        $content = $this->extractContentFromRequest($request, $section->section_type, $section->content ?? [], $warnings);

        try {
            $section->update([
                'title' => $validated['title'],
                'order_position' => (int) $validated['order_position'],
                'is_active' => $request->boolean('is_active'),
                'content' => $content,
            ]);

            $msg = "Container '{$section->title}' berhasil diperbarui!";
            if (! empty($warnings)) {
                $msg .= ' (Perhatian: ' . implode('; ', $warnings) . ')';
            }
            $redirect = redirect()->route('admin.homepage-sections.index')->with('status', $msg);
            if (! empty($warnings)) {
                $redirect->with('upload_warnings', $warnings);
            }
            return $redirect;
        } catch (\Throwable $e) {
            \Log::error('HomepageSection update failed: '.$e->getMessage(), [
                'section_id' => $section->id,
                'trace' => $e->getTraceAsString(),
                'has_image' => $request->hasFile('image'),
            ]);

            return back()->withErrors(['__global' => 'Gagal menyimpan: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified section from storage.
     */
    public function destroy(HomepageSection $section): RedirectResponse
    {
        $title = $section->title;
        $section->delete();

        return redirect()->route('admin.homepage-sections.index')
            ->with('status', "Container '{$title}' berhasil dihapus dari homepage.");
    }

    /**
     * Toggle active status of a section.
     */
    public function toggle(HomepageSection $section): RedirectResponse
    {
        $section->update([
            'is_active' => ! $section->is_active,
        ]);

        $statusText = $section->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.homepage-sections.index')
            ->with('status', "Container '{$section->title}' berhasil {$statusText}.");
    }

    /**
     * Move section position up or down.
     */
    public function move(Request $request, HomepageSection $section): RedirectResponse
    {
        $direction = $request->input('direction', 'up');

        if ($direction === 'up') {
            $neighbor = HomepageSection::query()
                ->where('order_position', '<', $section->order_position)
                ->orderByDesc('order_position')
                ->first();
        } else {
            $neighbor = HomepageSection::query()
                ->where('order_position', '>', $section->order_position)
                ->orderBy('order_position')
                ->first();
        }

        if ($neighbor) {
            $currentPos = $section->order_position;
            $neighborPos = $neighbor->order_position;

            // If same positions somehow, enforce difference
            if ($currentPos === $neighborPos) {
                $neighborPos = $direction === 'up' ? $currentPos - 1 : $currentPos + 1;
            }

            $section->update(['order_position' => $neighborPos]);
            $neighbor->update(['order_position' => $currentPos]);
        }

        return redirect()->route('admin.homepage-sections.index')
            ->with('status', "Urutan container '{$section->title}' berhasil dipindahkan.");
    }

    /**
     * Reset sections to default seed data.
     */
    public function resetToDefault(): RedirectResponse
    {
        (new HomepageSectionSeeder)->run();

        return redirect()->route('admin.homepage-sections.index')
            ->with('status', 'Susunan container homepage berhasil dipulihkan ke pengaturan default!');
    }

    /**
     * Extract and parse content fields based on section type.
     *
     * @param  array<string, mixed>  $existing
     * @return array<string, mixed>
     */
    private function extractContentFromRequest(Request $request, string $sectionType, array $existing = [], array &$warnings = []): array
    {
        $content = $existing;

        // Handle section-level image/illustration upload safely without requiring ext-fileinfo
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file->isValid()) {
                // Save directly to public/images/homepage for web access
                $destination = public_path('images/homepage');
                if (! is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $ext = $file->getClientOriginalExtension();
                $filename = $originalName . '_' . time() . '.' . $ext;
                $file->move($destination, $filename);
                $content['image_url'] = '/images/homepage/'.$filename;
            } else {
                $errCode = $file->getError();
                $msg = match ($errCode) {
                    \UPLOAD_ERR_INI_SIZE, \UPLOAD_ERR_FORM_SIZE => 'Foto "' . $file->getClientOriginalName() . '" terlalu besar (maksimal 40 MB).',
                    \UPLOAD_ERR_PARTIAL => 'Upload foto "' . $file->getClientOriginalName() . '" terputus. Coba unggah ulang.',
                    \UPLOAD_ERR_NO_TMP_DIR => 'Server kekurangan ruang sementara. Silakan coba lagi nanti.',
                    \UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke server. Periksa izin direktori.',
                    default => 'Gagal mengunggah foto "' . $file->getClientOriginalName() . '". Kode error: #' . $errCode,
                };
                if (!$request->filled('image_url_manual')) {
                    $warnings[] = $msg;
                }
                // Kalau ada URL manual, abaikan error dan pakai URL manual
            }
            if ($request->filled('image_url_manual')) {
                $content['image_url'] = $request->input('image_url_manual');
            }
        } elseif ($request->filled('image_url_manual')) {
            $content['image_url'] = $request->input('image_url_manual');
        }

        if ($request->boolean('remove_image')) {
            unset($content['image_url']);
        }

        if ($request->has('image_position')) {
            $content['image_position'] = $request->input('image_position', 'right');
        }

        // Handle Background customization (applicable to any section)
        if ($request->has('bg_type')) {
            $content['bg_type'] = $request->input('bg_type', 'default');
        }
        if ($request->has('bg_color')) {
            $content['bg_color'] = $request->input('bg_color', '#0f172a');
        }
        if ($request->has('bg_overlay')) {
            $content['bg_overlay'] = $request->input('bg_overlay', 'dark-60');
        }
        if ($request->has('text_mode')) {
            $content['text_mode'] = $request->input('text_mode', 'auto');
        }

        // Handle custom background image upload safely without ext-fileinfo
        if ($request->hasFile('bg_image_file')) {
            $bgFile = $request->file('bg_image_file');
            if ($bgFile->isValid()) {
                $bgDestination = public_path('images/homepage/bg');
                if (! is_dir($bgDestination)) {
                    mkdir($bgDestination, 0755, true);
                }
                $originalName = pathinfo($bgFile->getClientOriginalName(), PATHINFO_FILENAME);
                $ext = $bgFile->getClientOriginalExtension();
                $bgFilename = $originalName . '_' . time() . '.' . $ext;
                $bgFile->move($bgDestination, $bgFilename);
                $content['bg_image_url'] = '/images/homepage/bg/'.$bgFilename;
            } else {
                $errCode = $bgFile->getError();
                $msg = match ($errCode) {
                    \UPLOAD_ERR_INI_SIZE, \UPLOAD_ERR_FORM_SIZE => 'Background "' . $bgFile->getClientOriginalName() . '" terlalu besar (maksimal 40 MB).',
                    \UPLOAD_ERR_PARTIAL => 'Upload background "' . $bgFile->getClientOriginalName() . '" terputus. Coba unggah ulang.',
                    \UPLOAD_ERR_NO_TMP_DIR => 'Server kekurangan ruang sementara. Silakan coba lagi nanti.',
                    \UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file background ke server. Periksa izin direktori.',
                    default => 'Gagal mengunggah background "' . $bgFile->getClientOriginalName() . '". Kode error: #' . $errCode,
                };
                if (!$request->filled('bg_image_url_manual')) {
                    $warnings[] = $msg;
                }
            }
            if ($request->filled('bg_image_url_manual')) {
                $content['bg_image_url'] = $request->input('bg_image_url_manual');
            }
        }

        if ($request->boolean('remove_bg_image')) {
            unset($content['bg_image_url']);
            if (($content['bg_type'] ?? '') === 'custom_image') {
                $content['bg_type'] = 'default';
            }
        }

        switch ($sectionType) {
            case 'hero':
                $content['lead'] = $request->input('lead', $content['lead'] ?? '');
                $content['highlight'] = $request->input('highlight', $content['highlight'] ?? '');
                $content['tail'] = $request->input('tail', $content['tail'] ?? '');
                $content['description'] = $request->input('description', $content['description'] ?? '');
                $content['primary_btn_text'] = $request->input('primary_btn_text', $content['primary_btn_text'] ?? 'Daftar sekolah');
                $content['primary_btn_url'] = $request->input('primary_btn_url', $content['primary_btn_url'] ?? '/register');
                $content['secondary_btn_text'] = $request->input('secondary_btn_text', $content['secondary_btn_text'] ?? 'Lihat demo');
                $content['secondary_btn_url'] = $request->input('secondary_btn_url', $content['secondary_btn_url'] ?? '/demo');
                $content['show_banner'] = $request->boolean('show_banner', $content['show_banner'] ?? true);
                break;

            case 'custom_banner':
                $content['badge'] = $request->input('badge', $content['badge'] ?? '');
                $content['title'] = $request->input('title_text') ?: $request->input('banner_title', $request->input('content_title', $content['title'] ?? ''));
                $content['subtitle'] = $request->input('content_subtitle', $content['subtitle'] ?? '');
                $content['theme'] = $request->input('theme', $content['theme'] ?? 'brand'); // brand, dark, emerald, gold
                $content['btn_text'] = $request->input('content_btn_text', $content['btn_text'] ?? '');
                $content['btn_url'] = $request->input('content_btn_url', $content['btn_url'] ?? '');
                break;

            case 'custom_content':
                $content['badge'] = $request->input('badge', $content['badge'] ?? '');
                $content['title'] = $request->input('title_text') ?: $request->input('heading', $request->input('content_title', $content['title'] ?? ''));
                $content['subtitle'] = $request->input('content_subtitle', $content['subtitle'] ?? '');
                $content['body_html'] = $request->input('content_body_html', $content['body_html'] ?? '');
                $content['btn_text'] = $request->input('content_btn_text', $content['btn_text'] ?? '');
                $content['btn_url'] = $request->input('content_btn_url', $content['btn_url'] ?? '');
                $content['theme'] = $request->input('theme', $content['theme'] ?? 'light');
                break;

            case 'features':
                $content['badge'] = $request->input('badge', 'Fitur');
                $content['title'] = $request->input('content_title', 'Fitur Unggulan');
                $content['subtitle'] = $request->input('content_subtitle', '');
                if ($request->has('items') && is_array($request->input('items'))) {
                    $items = array_values(array_filter($request->input('items'), fn ($item) => ! empty($item['title'])));
                    if ($request->hasFile('item_images')) {
                        $itemDest = public_path('images/homepage/items');
                        if (! is_dir($itemDest)) {
                            mkdir($itemDest, 0755, true);
                        }
                        foreach ($request->file('item_images') as $iIdx => $itemFile) {
                            if ($itemFile && $itemFile->isValid() && isset($items[$iIdx])) {
                                $oname = pathinfo($itemFile->getClientOriginalName(), PATHINFO_FILENAME);
                                $ext = $itemFile->getClientOriginalExtension();
                                $iFilename = $oname . '_' . time() . '.' . $ext;
                                $itemFile->move($itemDest, $iFilename);
                                $items[$iIdx]['image_url'] = '/images/homepage/items/'.$iFilename;
                            } elseif ($itemFile && !$itemFile->isValid()) {
                                $warnings[] = 'Gagal mengunggah gambar item #' . ($iIdx + 1) . ': ' . $itemFile->getClientOriginalName();
                            }
                        }
                    }
                    $content['items'] = $items;
                }
                break;

            case 'workflow':
                $content['badge'] = $request->input('badge', 'Cara kerja');
                $content['title'] = $request->input('content_title', '');
                $content['subtitle'] = $request->input('content_subtitle', '');
                if ($request->has('steps') && is_array($request->input('steps'))) {
                    $steps = array_values(array_filter($request->input('steps'), fn ($step) => ! empty($step['title'])));
                    if ($request->hasFile('step_images')) {
                        $stepDest = public_path('images/homepage/steps');
                        if (! is_dir($stepDest)) {
                            mkdir($stepDest, 0755, true);
                        }
                        foreach ($request->file('step_images') as $sIdx => $stepFile) {
                            if ($stepFile && $stepFile->isValid() && isset($steps[$sIdx])) {
                                $oname = pathinfo($stepFile->getClientOriginalName(), PATHINFO_FILENAME);
                                $ext = $stepFile->getClientOriginalExtension();
                                $sFilename = $oname . '_' . time() . '.' . $ext;
                                $stepFile->move($stepDest, $sFilename);
                                $steps[$sIdx]['image_url'] = '/images/homepage/steps/'.$sFilename;
                            } elseif ($stepFile && !$stepFile->isValid()) {
                                $warnings[] = 'Gagal mengunggah gambar langkah #' . ($sIdx + 1) . ': ' . $stepFile->getClientOriginalName();
                            }
                        }
                    }
                    $content['steps'] = $steps;
                }
                break;

            case 'ecosystem':
                $content['badge'] = $request->input('badge', 'Ekosistem');
                $content['title'] = $request->input('content_title', '');
                $content['subtitle'] = $request->input('content_subtitle', '');
                if ($request->has('items') && is_array($request->input('items'))) {
                    $items = array_values(array_filter($request->input('items'), fn ($item) => ! empty($item['title'])));
                    if ($request->hasFile('item_images')) {
                        $itemDest = public_path('images/homepage/items');
                        if (! is_dir($itemDest)) {
                            mkdir($itemDest, 0755, true);
                        }
                        foreach ($request->file('item_images') as $iIdx => $itemFile) {
                            if ($itemFile && $itemFile->isValid() && isset($items[$iIdx])) {
                                $oname = pathinfo($itemFile->getClientOriginalName(), PATHINFO_FILENAME);
                                $ext = $itemFile->getClientOriginalExtension();
                                $iFilename = $oname . '_' . time() . '.' . $ext;
                                $itemFile->move($itemDest, $iFilename);
                                $items[$iIdx]['image_url'] = '/images/homepage/items/'.$iFilename;
                            } elseif ($itemFile && !$itemFile->isValid()) {
                                $warnings[] = 'Gagal mengunggah gambar item #' . ($iIdx + 1) . ': ' . $itemFile->getClientOriginalName();
                            }
                        }
                    }
                    $content['items'] = $items;
                }
                break;

            case 'pricing':
                $content['badge'] = $request->input('badge', 'Harga');
                $content['title'] = $request->input('title', 'Paket langganan transparan');
                $content['subtitle'] = $request->input('subtitle', '');
                break;

            case 'faq':
                $content['badge'] = $request->input('badge', 'FAQ');
                $content['title'] = $request->input('content_title', 'Pertanyaan yang sering diajukan');
                $content['subtitle'] = $request->input('content_subtitle', '');
                if ($request->has('items') && is_array($request->input('items'))) {
                    $content['items'] = array_values(array_filter($request->input('items'), fn ($item) => ! empty($item['q'])));
                }
                break;

            case 'cta':
                $content['badge'] = $request->input('badge', 'Siap mulai');
                $content['title'] = $request->input('content_title', '');
                $content['subtitle'] = $request->input('content_subtitle', '');
                $content['btn_text'] = $request->input('content_btn_text', 'Daftar sekolah');
                $content['btn_url'] = $request->input('content_btn_url', '/register');
                $content['wa_text'] = $request->input('wa_text', 'Konsultasi WhatsApp');
                $content['wa_url'] = $request->input('wa_url', 'https://wa.me/6285707074778');
                break;

            case 'trust_strip':
                if ($request->has('items') && is_array($request->input('items'))) {
                    $items = array_values(array_filter($request->input('items'), fn ($item) => ! empty($item['title'])));
                    if ($request->hasFile('item_images')) {
                        $itemDest = public_path('images/homepage/items');
                        if (! is_dir($itemDest)) {
                            mkdir($itemDest, 0755, true);
                        }
                        foreach ($request->file('item_images') as $iIdx => $itemFile) {
                            if ($itemFile && $itemFile->isValid() && isset($items[$iIdx])) {
                                $oname = pathinfo($itemFile->getClientOriginalName(), PATHINFO_FILENAME);
                                $ext = $itemFile->getClientOriginalExtension();
                                $iFilename = $oname . '_' . time() . '.' . $ext;
                                $itemFile->move($itemDest, $iFilename);
                                $items[$iIdx]['image_url'] = '/images/homepage/items/'.$iFilename;
                            } elseif ($itemFile && !$itemFile->isValid()) {
                                $warnings[] = 'Gagal mengunggah gambar item #' . ($iIdx + 1) . ': ' . $itemFile->getClientOriginalName();
                            }
                        }
                    }
                    $content['items'] = $items;
                }
                break;

            case 'testimonials':
                $content['badge'] = $request->input('badge', 'Testimoni');
                $content['title'] = $request->input('content_title', 'Dipercaya oleh puluhan sekolah & yayasan di Indonesia');
                $content['subtitle'] = $request->input('content_subtitle', '');
                $rawTestimonials = $request->input('testimonials', $request->input('items', []));
                if (is_array($rawTestimonials)) {
                    $testimonials = array_values(array_filter($rawTestimonials, fn ($item) => ! empty($item['quote']) || ! empty($item['name'])));
                    if ($request->hasFile('testimonial_avatars')) {
                        $avatarDest = public_path('images/homepage/testimonials');
                        if (! is_dir($avatarDest)) {
                            mkdir($avatarDest, 0755, true);
                        }
                        foreach ($request->file('testimonial_avatars') as $tIdx => $avatarFile) {
                            if ($avatarFile && $avatarFile->isValid() && isset($testimonials[$tIdx])) {
                                $oname = pathinfo($avatarFile->getClientOriginalName(), PATHINFO_FILENAME);
                                $ext = $avatarFile->getClientOriginalExtension();
                                $aFilename = $oname . '_' . time() . '.' . $ext;
                                $avatarFile->move($avatarDest, $aFilename);
                                $testimonials[$tIdx]['avatar_url'] = '/images/homepage/testimonials/'.$aFilename;
                            } elseif ($avatarFile && !$avatarFile->isValid()) {
                                $warnings[] = 'Gagal mengunggah avatar testimoni #' . ($tIdx + 1) . ': ' . $avatarFile->getClientOriginalName();
                            }
                        }
                    }
                    $content['items'] = $testimonials;
                    $content['testimonials'] = $testimonials;
                }
                break;

            case 'app_showcase':
                $content['badge'] = $request->input('badge', 'Katalog Aplikasi');
                $content['title'] = $request->input('content_title', 'Ragam Aplikasi Siap Tanam untuk Sekolah Anda');
                $content['subtitle'] = $request->input('content_subtitle', '');
                $content['source_mode'] = $request->input('source_mode', 'custom');
                if ($request->has('items') && is_array($request->input('items'))) {
                    $items = array_values(array_filter($request->input('items'), fn ($item) => ! empty($item['name']) || ! empty($item['title'])));
                    // Normalize 'title' to 'name' if provided
                    foreach ($items as &$it) {
                        if (empty($it['name']) && ! empty($it['title'])) {
                            $it['name'] = $it['title'];
                        }
                    }
                    unset($it);

                    if ($request->hasFile('item_images')) {
                        $appDest = public_path('images/homepage/apps');
                        if (! is_dir($appDest)) {
                            mkdir($appDest, 0755, true);
                        }
                        foreach ($request->file('item_images') as $iIdx => $appFile) {
                            if ($appFile && $appFile->isValid() && isset($items[$iIdx])) {
                                $oname = pathinfo($appFile->getClientOriginalName(), PATHINFO_FILENAME);
                                $ext = $appFile->getClientOriginalExtension();
                                $aFilename = $oname . '_' . time() . '.' . $ext;
                                $appFile->move($appDest, $aFilename);
                                $items[$iIdx]['image_url'] = '/images/homepage/apps/'.$aFilename;
                            } elseif ($appFile && !$appFile->isValid()) {
                                $warnings[] = 'Gagal mengunggah gambar aplikasi #' . ($iIdx + 1) . ': ' . $appFile->getClientOriginalName();
                            }
                        }
                    }
                    $content['items'] = $items;
                }
                break;

            default:
                // Merge any additional simple inputs
                foreach ($request->except(['_token', '_method', 'title', 'order_position', 'is_active', 'section_type', 'image', 'content_title', 'content_subtitle', 'content_body_html', 'content_btn_text', 'content_btn_url']) as $key => $val) {
                    if (is_scalar($val)) {
                        $content[$key] = $val;
                    }
                }
                break;
        }

        return $content;
    }
}
