# 🔧 Debug Simpan Hero Banner — Bahasa Indonesia

## Masalah
Error 500 saat klik "Simpan" di halaman edit Hero Banner (saat ganti background atau foto model).

---

## ✅ Langkah 1: Aktifkan Debug Mode di Server

Di terminal server, jalankan:
```bash
cd /home/u77oazzk/public_html/educate

# Pastikan APP_DEBUG=true
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
grep APP_DEBUG .env

# Clear semua cache
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
```

---

## ✅ Langkah 2: Coba Simpan + Screenshot Error

1. Buka Chrome **normal** (bukan incognito)
2. Login → masuk ke **Pengaturan Homepage**
3. Klik **Edit** pada Hero Banner
4. **Ubah salah satu teks saja** (contoh: ubah Title)
5. Klik **Simpan**
6. **Screenshot** apa yang muncul di halaman!

Kalau muncul pesan error, tulis atau screenshot pesan tersebut.

---

## ✅ Langkah 3: Cek Log Setelah Gagal

Setelah mencoba simpan dan dapat error, jalankan di terminal:

```bash
tail -50 storage/logs/laravel.log
```

Kirim **seluruh output** command di atas ke saya!

---

## ✅ Langkah 4: Test Upload Foto Sendiri

Mungkin masalahnya spesifik di upload foto. Coba:

1. Edit Hero Banner
2. **HANYA ubah title** (tanpa upload foto apapun)
3. Klik Simpan
4. Apakah berhasil atau masih error?

Lalu coba lagi:
1. Edit Hero Banner
2. **Upload foto baru** (pilih file gambar kecil dulu, < 1MB)
3. Klik Simpan
4. Apakah berhasil atau error?

Tulis hasilnya untuk kedua test di atas! 🙏