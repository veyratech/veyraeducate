# 🔧 Fix HTTP 500 - Langkah Lengkap

## Masalah
Halaman error 500 setelah kita hapus file PWA dan edit blade files.

---

## ✅ Solusi Lengkap — Jalankan Urutan Ini:

### Step 1: Restore File PWA
```bash
cd /home/u77oazzk/public_html/educate
curl -o public/manifest.json "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/manifest.json"
curl -o public/sw.js "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/sw.js"
ls -la public/manifest.json public/sw.js
```

### Step 2: Restore Blade Files dari Git (jika ada masalah)
```bash
git checkout HEAD -- resources/views/layouts/
echo "Blade files restored"
```

### Step 3: Hapus Include PWA dengan Cara Aman
```bash
# Hapus baris @include('partials.pwa-head') dengan lebih aman
sed -i "/partials\.pwa-head/d" resources/views/layouts/admin-guest.blade.php
sed -i "/partials\.pwa-head/d" resources/views/layouts/admin.blade.php
sed -i "/partials\.pwa-head/d" resources/views/layouts/app.blade.php
sed -i "/partials\.pwa-head/d" resources/views/layouts/guest.blade.php
sed -i "/partials\.pwa-head/d" resources/views/layouts/marketing.blade.php

# Verifikasi sudah dihapus
grep -r "pwa-head" resources/views/ && echo "Masih ada!" || echo "✅ Sudah dihapus semua"
```

### Step 4: Clear & Rebuild Cache
```bash
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/cache/*
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### Step 5: Test
```bash
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "Home: %{http_code}\n" https://educate.veyracreative.site/
```

Harusnya: **Login: 200** dan **Home: 200**

Kirim output dari semua step! 🙏
