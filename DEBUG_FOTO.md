# 🔧 Debug Foto Tidak Tampil di Hero Banner

## Masalah
Foto sudah di-upload dan tersimpan di storage, tapi tidak tampil di halaman.

---

## ✅ Langkah Debug:

### Step 1: Cek Isi Database
```bash
cd /home/u77oazzk/public_html/educate

/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$section = App\Models\HomepageSection::where('section_type','hero')->first();
if(\$section) {
    echo 'ID: ' . \$section->id . PHP_EOL;
    echo 'Title: ' . \$section->title . PHP_EOL;
    echo PHP_EOL . 'CONTENT:' . PHP_EOL;
    echo json_encode(\$section->content, JSON_PRETTY_PRINT) . PHP_EOL;
    echo PHP_EOL . 'image_url raw: ' . (\$section->content['image_url'] ?? 'NULL') . PHP_EOL;
    echo 'bg_image_url raw: ' . (\$section->content['bg_image_url'] ?? 'NULL') . PHP_EOL;
    echo PHP_EOL . 'Resolved imageUrl: ' . \$section->imageUrl() . PHP_EOL;
}
"
```

### Step 2: Cek File yang Ada di Storage
```bash
ls -la storage/app/public/homepage/
echo "---"
ls -la storage/app/public/homepage/bg/
```

### Step 3: Cek Browser Console
1. Buka browser Chrome
2. Tekan **F12** → tab **Console**
3. Lihat ada error merah? Screenshot!

### Step 4: Test Akses Gambar Langsung
```bash
# Dapatkan nama file terakhir
FILE=$(ls -t storage/app/public/homepage/*.png 2>/dev/null | head -1 | xargs basename)
echo "Testing file: $FILE"

# Test akses
curl -sI "https://educate.veyracreative.site/storage/homepage/$FILE" | head -5
```

Kirim output dari **Step 1, 2, dan 4**! 🔍
