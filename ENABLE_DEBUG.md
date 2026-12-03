# 🔧 Enable Debug Mode untuk Lihat Error

## Langkah-Langkah:

### 1. Aktifkan Debug Mode
```bash
cd /home/u77oazzk/public_html/educate
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
grep APP_DEBUG .env
```

Harusnya muncul: `APP_DEBUG=true`

### 2. Clear Semua Cache
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### 3. Coba Simpan Hero Banner Lagi
1. Buka browser normal (bukan incognito)
2. Login → Pengaturan Homepage
3. Edit Hero Banner
4. Ganti foto → klik Simpan
5. **Catat pesan error lengkap** yang muncul di halaman!

Biasanya akan muncul stack trace seperti:
```
Illuminate\Database\QueryException
SQLSTATE[...]: ...
```

atau

```
TypeError: ...
```

### 4. Kirim Output Error
Kirimkan pesan error lengkap ke saya! 🙏
