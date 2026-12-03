# 🔧 Fix Tanpa Git — Update Manual

Karena folder project kamu bukan git repo, lakukan ini:

## Langkah 1: Download File yang Sudah Diperbaiki

```bash
cd /home/u77oazzk/public_html/educate

# Download bootstrap/app.php terbaru dari GitHub
wget -O bootstrap/app.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/bootstrap/app.php"
```

Kalau wget tidak tersedia, coba pakai curl:
```bash
curl -o bootstrap/app.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/bootstrap/app.php"
```

## Langkah 2: Verifikasi Isi File

```bash
grep "withViews" bootstrap/app.php
```

Harus muncul:
```php
->withViews(
```

## Langkah 3: Clear & Re-cache

```bash
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

## Langkah 4: Test Website

```bash
curl -s -o /dev/null -w "%{http_code}" https://educate.veyracreative.site/admin/login
```

Harusnya `200` atau `302`.
