# 🔧 Debug Upload Foto Hero Banner

## Masalah
Title bisa disimpan, tapi saat upload foto tidak berhasil.

---

## ✅ Langkah Debug di Server:

### Step 1: Aktifkan Debug Mode
```bash
cd /home/u77oazzk/public_html/educate
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
echo "✅ Debug aktif"
```

### Step 2: Coba Upload Foto di Browser
1. Buka Chrome normal → Login → Pengaturan Homepage
2. Edit Hero Banner
3. Pilih gambar **kecil** (< 500KB)
4. Klik Simpan
5. Screenshot pesan error yang muncul

### Step 3: Cek Log
```bash
tail -30 storage/logs/laravel.log
```

Kirim screenshot error + output log! 🙏