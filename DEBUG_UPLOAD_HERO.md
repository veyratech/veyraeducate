# 🔧 Debug Upload Foto Hero Banner

## Masalah
Title bisa disimpan, tapi saat upload foto tidak berhasil.

---

## ✅ Langkah 1: Cek Setting Upload di Server

```bash
cd /home/u77oazzk/public_html/educate

/opt/cpanel/ea-php84/root/usr/bin/php -i | grep -E "upload|max_exec|memory"
```

Kirim output-nya!

---

## ✅ Langkah 2: Coba Upload dengan Gambar SANGAT KECIL

Coba gunakan gambar yang **sangat kecil** (< 100KB, format PNG/JPG biasa).

1. Buka Chrome normal → Login → Pengaturan Homepage
2. Edit Hero Banner  
3. Pilih gambar sangat kecil
4. Klik Simpan
5. Screenshot hasilnya!

---

## ✅ Langkah 3: Aktifkan Debug & Cek Log

```bash
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
```

Lalu coba upload lagi dan kirim screenshot error + log:
```bash
tail -30 storage/logs/laravel.log
```

🙏