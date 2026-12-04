# 🔧 Fix Error 500 — Langkah Debug & Perbaikan

## Ringkasan Masalah
Error: `tempnam(): file created in the system's temporary directory`
Penyebab: Web server (LiteSpeed) tidak bisa menulis ke `/tmp`.

---

## ✅ Cara Cepat di Server:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download index.php terbaru dari GitHub
curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"
echo "✅ index.php updated"

# 2. Buat folder yang dibutuhkan
mkdir -p storage/tmp
chmod 777 storage/tmp
mkdir -p storage/framework/views
echo "✅ Folders dibuat"

# 3. Clear semua cache
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "✅ Cache cleared"

# 4. Test halaman login
curl -s "https://educate.veyracreative.site/admin/login" | head -20
```

Kirim output dari **Step 4**! 🙏