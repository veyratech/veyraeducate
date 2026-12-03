# 🔧 Fix Hero Banner Error 500

## Langkah Debug di Server:

### 1. Cek Apakah Debug Mode Sudah Aktif
```bash
cd /home/u77oazzk/public_html/educate
cat .env | grep APP_DEBUG
```

Kalau masih `APP_DEBUG=false`, ubah jadi:
```bash
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
```

### 2. Clear Cache Setelah Ubah Debug
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### 3. Coba Simpan Hero Banner Lagi
Setelah debug aktif, coba simpan hero banner. Kalau ada error, akan muncul **pesan error lengkap** di halaman (bukan cuma "500 Internal Server Error").

### 4. Screenshot atau Copy Error
Kirimkan pesan error yang muncul ke saya! 🙏

Biasanya akan seperti:
- `SQLSTATE[...]: ...` (database error)
- `Call to undefined method...` (code error)
- `Maximum execution time exceeded` (timeout)
