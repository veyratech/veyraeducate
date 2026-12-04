# 🔧 Debug Upload Foto Hero Banner

## Masalah
Title bisa disimpan, tapi saat upload foto tidak berhasil.

---

## ✅ Langkah 1: Cek Setting Upload di Server

```bash
cd /home/u77oazzk/public_html/educate

# Cek setting upload PHP
/opt/cpanel/ea-php84/root/usr/bin/php -i | grep -E "upload|max_exec|memory"
```

Harusnya muncul seperti ini:
- upload_max_filesize => 2M (ini sangat kecil!)
- post_max_size => 8M
- memory_limit => 128M

---

## ✅ Langkah 2: Coba Upload dengan Gambar Kecil

Jika upload_max_filesize = 2M, berarti gambar harus **di bawah 2MB**.
Coba gunakan gambar yang sangat kecil (thumbnail) saja.

1. Buka Chrome normal → Login → Pengaturan Homepage
2. Edit Hero Banner
3. Pilih gambar **sangat kecil** (< 500KB)
4. Klik Simpan
5. Screenshot hasilnya!

---

## ✅ Langkah 3: Aktifkan Debug (jika belum)

```bash
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
```

Lalu coba upload lagi dan kirim screenshot error! 🙏