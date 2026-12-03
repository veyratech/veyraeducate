# 🔧 Troubleshoot HTTP 500 — Jalankan di Terminal cPanel!

Masuk dulu ke folder project:
```bash
cd /home/u77oazzk/public_html/educate
```

## 1️⃣ Cek Apakah .env Sudah Ada & Benar
```bash
cat .env | head -30
```

Harus muncul seperti ini (minimal):
```
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=u77oazzk_educate
DB_USERNAME=u77oazzk_educate
DB_PASSWORD=13februari2009
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

❌ **Kalau .env belum ada**, buat dari .env.production:
```bash
cp .env.production .env
```

## 2️⃣ Test Koneksi Database
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="echo DB::connection()->getDatabaseName();"
```
- Kalau muncul `u77oazzk_educate` ✅ = koneksi berhasil
- Kalau error ❌ = credential salah atau database belum dibuat

## 3️⃣ Hapus Cache Lama & Buat Cache Baru
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

## 4️⃣ Cek Error Lengkap (jika masih 500)
```bash
tail -50 storage/logs/laravel.log
```

Cari baris yang ada `ERROR` atau `exception` — biasanya akan jelas kenapa error.

## 5️⃣ Pastikan Folder Storage Bisa Ditulis
```bash
chmod -R 775 storage/ bootstrap/cache/
chown -R u77oazzk:u77oazzk storage/ bootstrap/cache/
```

## 6️⃣ Test Login Admin Langsung (untuk cek auth)
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$user = App\Models\User::where('email', '[EMAIL_REDACTED]')->first();
if(\$user) { echo 'User exists: '.\$user->name.PHP_EOL; } else { echo 'User not found'.PHP_EOL; }
"
```

---

## 📋 Checklist Cepat

| No | Perintah | Harus Berhasil |
|---|---|---|
| 1 | `cat .env \| grep APP_KEY` | Muncul base64... |
| 2 | `cat .env \| grep DB_DATABASE` | Muncul `u77oazzk_educate` |
| 3 | `php artisan tinker --execute="echo DB::getDatabaseName();"` | Muncul `u77oazzk_educate` |
| 4 | `php artisan migrate:status` | Tabel sudah ada semua |
| 5 | `tail -5 storage/logs/laravel.log` | Tidak ada ERROR baru |

Setelah semua OK → refresh browser: **https://educate.veyracreative.site/admin/login**
