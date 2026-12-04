# 🔧 Fix Upload Foto Hero — Debug + Solusi

## Masalah
Title bisa disimpan, tapi saat upload foto muncul error/500.

---

## ✅ Langkah 1: Aktifkan Debug Mode

```bash
cd /home/u77oazzk/public_html/educate

sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
echo "✅ Debug aktif"
```

---

## ✅ Langkah 2: Test Upload via Browser (Sedikit Saja!)

1. Buka Chrome normal → Login
2. Pengaturan Homepage → Edit Hero Banner
3. Pilih gambar **KECIL SEKALI** (< 200KB, format JPG biasa)
4. Klik **Simpan**
5. **Screenshot pesan error** yang muncul!

---

## ✅ Langkah 3: Cek Log Terbaru

Setelah mencoba simpan dan dapat error, jalankan:

```bash
tail -50 storage/logs/laravel.log | grep -v "backup\|scheduled" | tail -20
```

Kirimkan screenshot error + output log ke saya! 🙏