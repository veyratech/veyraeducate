# 🔧 Debug Simpan Hero Banner — Panduan Lengkap

## Masalah
Error 500 saat klik simpan di halaman edit Hero Banner.

---

## ✅ Langkah Debug:

### Langkah 1: Pastikan Debug Mode Masih Aktif
```bash
cd /home/u77oazzk/public_html/educate
grep APP_DEBUG .env
```
Harusnya: `APP_DEBUG=true`

Kalau masih false, ubah:
```bash
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
```

---

### Langkah 2: Coba Simpan dengan Browser — Screenshot Error

1. Buka Chrome normal (bukan incognito)
2. Login → Pengaturan Homepage
3. Klik **Edit** pada Hero Banner
4. Ubah salah satu field (contoh: ganti title jadi "Test Hero Simpan")
5. **JANGAN upload foto dulu** — cuma ubah text saja
6. Klik **Simpan**

Tulis pesan error yang muncul di halaman!

---

### Langkah 3: Test Simpan Tanpa Upload Foto
Coba simpan HANYA mengubah text (tanpa upload gambar):
1. Edit Hero Banner
2. Ubah Title saja
3. Klik Simpan
4. Apakah berhasil atau masih error?

---

### Langkah 4: Cek Log Setelah Coba Simpan
```bash
tail -50 storage/logs/laravel.log | grep -i "hero\|homepage\|exception\|error\|failed"
```

Kirim output command Langkah 4 ke saya! 🙏