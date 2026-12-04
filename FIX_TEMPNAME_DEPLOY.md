# 🔧 Fix tempnam() Error — Panduan Deploy

## Masalah
Error: `tempnam(): file created in the system's temporary directory`
Penyebab: Web server (LiteSpeed) tidak bisa menulis ke `/tmp` milik root.

## ✅ Solusi Sudah Diperbaiki di GitHub

File `public/index.php` sudah ditambahkan code untuk override folder temp.

---

## Langkah Deploy di Server:

### 1. Download index.php Terbaru
```bash
cd /home/u77oazzk/public_html/educate
curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"
echo "✅ index.php downloaded"
```

### 2. Buat Folder Temp yang Aman
```bash
mkdir -p storage/tmp
chmod 777 storage/tmp
echo "✅ Folder storage/tmp dibuat"
```

### 3. Clear Cache
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "✅ Cache cleared"
```

### 4. Test
```bash
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

Harusnya muncul: `200`

### 5. Test Simpan Hero Banner
Buka browser → Login → Edit Hero Banner → Simpan perubahan
Seharusnya **TIDAK ADA ERROR** lagi! 🎉

Kirim output dari **Step 4**! 🙏