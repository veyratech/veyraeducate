# 🔧 Final Fix — Deploy Langkah demi Langkah

## Masalah: Error 500 Saat Simpan Hero Banner

Error aslinya: `tempnam(): file created in the system's temporary directory`
Penyebab: LiteSpeed web server di cPanel tidak punya akses tulis ke `/tmp`.

---

## ✅ Solusi Sudah Di-push ke GitHub!

Silakan jalankan command berikut **satu per satu** di terminal server:

### Step 1: Download index.php Terbaru
```bash
cd /home/u77oazzk/public_html/educate
curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"
echo "Step 1 done"
```

### Step 2: Buat Folder Temp yang Aman
```bash
mkdir -p storage/tmp
chmod 777 storage/tmp
ls -la storage/ | grep tmp
echo "Step 2 done"
```

### Step 3: Clear Cache
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "Step 3 done"
```

### Step 4: Test Login Page
```bash
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

Harusnya outputnya: `200`

### Step 5: Test Homepage
```bash
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/beranda
```

Harusnya outputnya: `302` (redirect ke login, itu normal)

### Step 6: Test Simpan Hero Banner
1. Buka Chrome normal (bukan incognito)
2. Login → Admin Panel → Pengaturan Homepage
3. Klik **Edit** pada Hero Banner
4. Ubah salah satu field (contoh: ubah Title)
5. Klik **Simpan**
6. Seharusnya muncul pesan "Berhasil diperbarui!" tanpa error! 🎉

---

## 📋 Kalau Masih Ada Error

Cek log terbaru:
```bash
tail -50 storage/logs/laravel.log | head -30
```

Kirim output-nya ke saya! 🙏