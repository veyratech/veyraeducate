# 🔧 Debug Error 500 Saat Simpan Homepage Section

## Masalah
Error 500 saat klik simpan di halaman edit homepage section.

---

## ✅ Langkah Debug:

### Step 1: Aktifkan Debug Mode Sementara
```bash
cd /home/u77oazzk/public_html/educate

# Edit .env
nano .env
```

Cari baris ini dan ubah:
```
APP_DEBUG=false
```
Jadi:
```
APP_DEBUG=true
```

Simpan (Ctrl+O, Enter, Ctrl+X).

### Step 2: Clear Cache Setelah Ubah Debug
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### Step 3: Coba Simpan Lagi
1. Buka browser normal (bukan incognito)
2. Login → masuk ke Pengaturan Homepage
3. Klik Edit salah satu section
4. Ganti foto → klik Simpan
5. Lihat pesan error lengkap yang muncul

### Step 4: Kirim Screenshot Error
Kirimkan screenshot pesan error yang muncul!

---

## Atau Cek Log File:
```bash
tail -100 storage/logs/laravel.log
```

Kirim outputnya juga! 🙏
