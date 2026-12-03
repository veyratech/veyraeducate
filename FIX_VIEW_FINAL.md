# 🔧 Fix View Path — Step by Step

## Masalah
`realpath()` di `config/view.php` return `false` kalau folder belum ada → config cache simpan nilai `false` → `view:cache` error terus.

## Solusi
Ganti ke `storage_path()` yang selalu return string valid.

---

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download file terbaru
curl -o config/view.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/view.php"

# 2. Buat folder views kalo belum ada
mkdir -p storage/framework/views

# 3. Hapus semua cache lama
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/cache/*
rm -rf storage/framework/views/*

# 4. Cache ulang
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:clear
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
```

## Debug Kalau Masih Error

```bash
# Cek isi config.view.compiled setelah cache dibuat
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="echo config('view.compiled') ?: 'EMPTY';"
```

Harusnya muncul path seperti:
```
/home/u77oazzk/storage/framework/views
```
