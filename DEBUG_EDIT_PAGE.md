# 🔧 Debug Edit Page 500 Error

## Masalah
Halaman edit hero banner return 500 Internal Server Error.

---

## ✅ Langkah Debug di Server:

### Step 1: Test Render View via Tinker
```bash
cd /home/u77oazzk/public_html/educate

/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$section = App\Models\HomepageSection::where('section_type', 'hero')->first();
if(\$section) {
    echo 'Section: ' . \$section->title . PHP_EOL;
    try {
        \$view = view('admin.homepage.edit', compact('section'));
        echo 'View OK' . PHP_EOL;
    } catch(Exception \$e) {
        echo 'ERROR: ' . \$e->getMessage() . PHP_EOL;
    }
}
"
```

### Step 2: Cek Log Setelah Akses Edit
```bash
# Akses halaman edit di browser dulu, lalu cek log
tail -50 storage/logs/laravel.log | head -30
```

### Step 3: Test dengan Model Binding Langsung
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
// Simulasikan route model binding
\$section = App\Models\HomepageSection::find(1);
echo 'Found: ' . (\$section ? \$section->title : 'NOT FOUND') . PHP_EOL;

// Test semua akses ke properti
if(\$section) {
    echo 'ID: ' . \$section->id . PHP_EOL;
    echo 'Key: ' . \$section->key . PHP_EOL;
    echo 'Type: ' . \$section->section_type . PHP_EOL;
    echo 'Label: ' . \$section->section_type_label . PHP_EOL;
    echo 'Content: ' . json_encode(\$section->content) . PHP_EOL;
}
"
```

Kirim output dari **Step 1 dan 3**! 🙏
