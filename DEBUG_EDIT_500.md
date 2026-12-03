# 🔧 Troubleshoot Error 500 Halaman Edit Homepage

## Masalah
Error 500 saat klik "Edit" di halaman homepage section.

---

## ✅ Langkah Debug di Server:

### Step 1: Cek Database Ada Data Tidaknya
```bash
cd /home/u77oazzk/public_html/educate

/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$sections = App\Models\HomepageSection::all();
echo 'Total sections: ' . \$sections->count() . PHP_EOL;
foreach(\$sections as \$s) {
    echo '- ID: ' . \$s->id . ', Key: ' . \$s->key . ', Type: ' . \$s->section_type . PHP_EOL;
}
"
```

### Step 2: Test Model Accessor
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$section = App\Models\HomepageSection::first();
if(\$section) {
    echo 'Title: ' . \$section->title . PHP_EOL;
    echo 'Type Label: ' . \$section->section_type_label . PHP_EOL;
    echo 'Content: ' . json_encode(\$section->content) . PHP_EOL;
} else {
    echo 'No sections found';
}
"
```

### Step 3: Cek Log Error Terbaru
```bash
tail -50 storage/logs/laravel.log
```

Kirim output dari **Step 1 dan Step 3**! 🙏
