# 🔧 Fix Hero Banner 500 Error

## Masalah
Hero banner masih error 500 saat disimpan.

---

## ✅ Langkah Debug:

### Step 1: Pastikan Debug Mode Aktif
```bash
cd /home/u77oazzk/public_html/educate

cat .env | grep APP_DEBUG
```

Harusnya muncul: `APP_DEBUG=true`

❌ Kalau masih `false`, ubah:
```bash
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
```

### Step 2: Clear Semua Cache
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### Step 3: Coba Simpan Hero Banner Lagi
1. Buka browser normal (bukan incognito)
2. Login → Pengaturan Homepage
3. Edit Hero Banner
4. Ganti foto → klik Simpan
5. **Screenshot pesan error lengkap** yang muncul!

Kalau muncul stack trace, kirimkan ke saya! 🙏

---

## Atau Cek Log File:
```bash
tail -100 storage/logs/laravel.log
```

Kirim output log-nya juga!
