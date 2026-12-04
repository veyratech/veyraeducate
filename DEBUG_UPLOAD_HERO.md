# 🔧 Debug Upload Foto Hero Banner

## Masalah
Title bisa disimpan, tapi saat upload foto muncul error atau tidak tersimpan.

---

## ✅ Langkah Debug di Server:

### Step 1: Cek Log Setelah Coba Upload
```bash
cd /home/u77oazzk/public_html/educate

# Coba upload foto di browser dulu, lalu cek log
tail -50 storage/logs/laravel.log | grep -i "hero\|upload\|image\|error" | tail -20
```

### Step 2: Test Upload via Artisan dengan File Asli
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
use Illuminate\Support\Facades\Storage;

// Test upload file
\$path = Storage::disk('public')->putFile('homepage', new \Symfony\Component\HttpFoundation\File\UploadedFile('/tmp/test.png', 'test.png', 'image/png'));
echo 'Path: ' . \$path . PHP_EOL;

// Test simpan ke section
\$section = App\Models\HomepageSection::where('section_type','hero')->first();
if(\$section) {
    \$section->update(['content' => array_merge(\$section->content ?? [], ['image_url' => '/storage/' . \$path])]);
    echo 'Section updated!' . PHP_EOL;
}
"
```

### Step 3: Test Tampilkan Image URL
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$section = App\Models\HomepageSection::where('section_type','hero')->first();
if(\$section) {
    echo 'Image URL: ' . \$section->imageUrl() . PHP_EOL;
    echo 'Content keys: ' . implode(', ', array_keys(\$section->content ?? [])) . PHP_EOL;
}
"
```

Kirim output dari **Step 1 dan 3**! 🔍