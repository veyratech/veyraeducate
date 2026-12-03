# 🔧 Troubleshoot Error 500 Halaman Edit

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

### Step 2: Test Akses Edit via Terminal
```bash
# Ambil section ID pertama
SECTION_ID=$(curl -s https://educate.veyracreative.site/admin/beranda | grep -o 'href="/admin/beranda/[0-9]*/edit"' | head -1 | grep -o '[0-9]*')

if [ -n "$SECTION_ID" ]; then
    echo "Testing section ID: $SECTION_ID"
    curl -s -D- "https://educate.veyracreative.site/admin/beranda/$SECTION_ID/edit" | head -30
else
    echo "Tidak ada section yang ditemukan"
fi
```

### Step 3: Cek Log Error Terbaru
```bash
tail -50 storage/logs/laravel.log
```

### Step 4: Test Model Accessor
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

Kirim output dari **Step 1 dan Step 4**! 🙏
