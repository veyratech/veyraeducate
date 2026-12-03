# 🔧 Fix View Path — Gunakan storage_path()

## Perubahan
`config/view.php` diubah dari `realpath()` ke `storage_path()` agar tidak error saat folder belum ada.

## Jalankan di Server:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download file terbaru
curl -o config/view.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/view.php"

# 2. Pastikan folder views ada
mkdir -p storage/framework/views

# 3. Clear semua cache
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/cache/*
rm -rf storage/framework/views/*

# 4. Re-cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache

# 5. Test
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```