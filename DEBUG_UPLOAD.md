# 🔧 Debug Upload Foto Hero Banner

## Masalah
Title bisa disimpan, tapi saat upload foto tidak berhasil (muncul status 500).

---

## ✅ Langkah Debug di Server:

### Step 1: Aktifkan Debug Mode Dulu
```bash
cd /home/u77oazzk/public_html/educate
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
grep APP_DEBUG .env
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
echo "✅ Debug aktif"
```

### Step 2: Coba Upload Foto Kecil (< 1MB)
1. Buka browser Chrome normal
2. Login → Pengaturan Homepage
3. Edit Hero Banner
4. Pilih file gambar yang **kecil saja** (di bawah 1MB, format PNG/JPG biasa)
5. Klik **Simpan**
6. **Screenshot pesan error** yang muncul!

### Step 3: Cek Log Setelah Gagal
```bash
tail -50 storage/logs/laravel.log | grep -v "backup\|scheduled" | tail -20
```

Kirim screenshot error + output log! 🔍