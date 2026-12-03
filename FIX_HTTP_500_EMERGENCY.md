# 🔧 Fix HTTP 500 Error - Langkah Darurat

## Masalah
Halaman kembali error 500 setelah menghapus file PWA.

---

## ✅ Solusi Cepat — Jalankan Urutan Ini di Terminal:

### Step 1: Restore File PWA yang Terhapus
```bash
cd /home/u77oazzk/public_html/educate

# Download ulang file PWA dari GitHub
curl -o public/manifest.json "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/manifest.json"
curl -o public/sw.js "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/sw.js"
```

### Step 2: Verifikasi File Ada
```bash
ls -la public/manifest.json public/sw.js
```

Harusnya muncul:
```
-rw-r--r-- 1 ... public/manifest.json
-rw-r--r-- 1 ... public/sw.js
```

### Step 3: Clear Cache Ulang
```bash
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### Step 4: Test Halaman
```bash
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "Home: %{http_code}\n" https://educate.veyracreative.site/
```

Harusnya muncul:
```
Login: 200
Home: 200
```

---

## ⚠️ Catatan Penting
Setelah mengembalikan file PWA, browser akan mendaftarkan service worker baru.
Untuk menghindari masalah offline lagi, lakukan:

1. **Clear semua cookie dan cache** di browser
2. Atau gunakan **Incognito Mode** untuk testing
3. Atau **unregister service worker** via DevTools

Kalau masih error, kirimkan output dari Step 1-4! 🙏
