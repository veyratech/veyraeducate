# 🔧 Debug Upload Foto Hero Banner

## Masalah
Title bisa disimpan, tapi saat upload foto tidak berhasil.

---

## ✅ Langkah 1: Aktifkan Debug Mode di Server

```bash
cd /home/u77oazzk/public_html/educate

sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
echo "✅ Debug mode aktif"
```

---

## ✅ Langkah 2: Coba Upload Foto Kecil

1. Buka Chrome normal (bukan incognito)
2. Login → Pengaturan Homepage
3. Klik **Edit** pada Hero Banner
4. Pilih gambar **yang sangat kecil** (< 200KB, format JPG saja)
5. Klik **Simpan**
6. **Screenshot** pesan error yang muncul di halaman!

---

## ✅ Langkah 3: Cek Log Server

Setelah mencoba simpan dan dapat error, jalankan command ini:

```bash
tail -50 storage/logs/laravel.log | grep -v "backup\|scheduled" | tail -20
```

Kirimkan ke saya:
1. Screenshot pesan error dari browser
2. Output command di atas

🙏