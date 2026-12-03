# 🔧 Fix: View Path Not Found — Cara Deploy

## Langkah 1: Update dari GitHub

```bash
cd /home/u77oazzk/public_html/educate
git pull origin main
```

Kalau error "detached HEAD", jalankan dulu:
```bash
git checkout main
git pull origin main
```

## Langkah 2: Clear Cache & Re-cache

```bash
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

Harusnya muncul:
```
INFO  Views cached successfully.
```

## Langkah 3: Test Website

```bash
curl -s -o /dev/null -w "%{http_code}" https://educate.veyracreative.site/admin/login
```

Harusnya muncul `200` atau `302`.

---

## ❓ Kalau Masih Error?

Coba cek baris baru di `bootstrap/app.php`:
```bash
grep "withViews" bootstrap/app.php
```

Harus muncul:
```php
->withViews(
    views: [
        __DIR__.'/../resources/views',
    ],
),
```
