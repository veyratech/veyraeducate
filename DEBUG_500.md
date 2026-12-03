# 🔧 Debug HTTP 500 — Langkah per Langkah

Masuk dulu:
```bash
cd /home/u77oazzk/public_html/educate
```

## Langkah 1: Cek Baris Error di Atas Stack Trace

File log yang kamu kirim cuma menampilkan **bagian bawah** (stack trace). Cari error message-nya di **atas** trace tersebut.

Jalankan ini untuk lihat 30 baris terakhir lengkap:
```bash
tail -50 storage/logs/laravel.log
```

Cari baris pertama yang berisi `[2026-...]` — di situ ada pesan error sebenarnya. Bisa juga seperti:
- `View [xxx] not found`
- `Class 'xxx' not found`
- `SQLSTATE[...]: ...`
- `TokenMismatchException`

---

## Langkah 2: Test Satu Per Satu Command

Jalankan command ini **satu per satu**, lihat mana yang error:

```bash
PHP=/opt/cpanel/ea-php84/root/usr/bin/php

# Test 1: clear semua cache dulu
$PHP artisan optimize:clear

# Test 2: cek apakah config cache berhasil
$PHP artisan config:cache

# Test 3: cek apakah route cache berhasil
$PHP artisan route:cache

# Test 4: cek apakah view cache berhasil (ini yang sering gagal)
$PHP artisan view:cache

# Test 5: cek apakah migrate sudah jalan
$PHP artisan migrate:status
```

Catat **baris error pertamanya** dan kirim ke saya!

---

## Langkah 3: Cek Syntax Blade (Penyebab Umum view:cache Gagal)

Kalau `view:cache` gagal, berarti ada syntax error di salah satu file blade. Cari dengan:

```bash
# Cari file blade yang mungkin bermasalah
find resources/views -name "*.blade.php" | head -20
```

Jika command di atas tidak jalan di terminal cPanel, coba cara lain:

```bash
# Jalankan view:clear dulu, lalu test halaman satu per satu
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:clear

# Setelah itu coba akses website, lihat error yang muncul
```

---

## Langkah 4: Pastikan Database Tables Sudah Ada

```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan migrate:status
```

Harusnya muncul daftar migration dengan status `Ran`. Kalau ada yang `Pending`, jalankan:
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan migrate --force
```

---

## Langkah 5: Cek APP_KEY

```bash
grep APP_KEY .env
```

Harusnya muncul:
```
APP_KEY=base64:Xjzl1KR0+Pkc8gsvnZ86lGRwtgBKVJgXxExosR8SKbU=
```

Kalau kosong atau hilang, generate baru:
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan key:generate
```

---

## 📋 Kirim ke Saya:
Setelah menjalankan Langkah 2, kirimkan **output lengkap** command mana yang error + pesan error-nya!
